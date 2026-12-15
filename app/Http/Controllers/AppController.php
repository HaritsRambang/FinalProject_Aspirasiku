<?php

namespace App\Http\Controllers;

use App\Enums\ComplaintStatus;
use App\Http\Requests\ComplaintRequest;
use App\Models\Attachment;
use App\Models\Category;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppController extends Controller
{
    private function query(Request $r)
    {
        $r->validate(['q' => 'nullable|string|max:150', 'status' => ['nullable', Rule::enum(ComplaintStatus::class)],
            'category' => 'nullable|integer|exists:categories,id', 'from' => 'nullable|date_format:Y-m-d',
            'to' => array_filter(['nullable', 'date_format:Y-m-d', $r->filled('from') ? 'after_or_equal:from' : null]),
            'handling' => 'nullable|boolean', 'period' => ['nullable', Rule::in(['week', 'month', 'year', 'all'])]]);
        $q = Complaint::query()->when($r->user()->role !== 'admin', fn ($q) => $q->where('user_id', $r->user()->id));
        if ($r->filled('q')) {
            $q->where(fn ($q) => $q->where('title', 'like', '%'.$r->q.'%')->orWhere('ticket_number', 'like', '%'.$r->q.'%'));
        }
        if ($r->filled('status')) {
            $q->where('status', $r->status);
        }
        if ($r->boolean('handling')) {
            $q->whereIn('status', ['verified', 'processing']);
        }
        if ($r->filled('category')) {
            $q->where('category_id', $r->category);
        }
        if ($r->filled('from')) {
            $q->where('created_at', '>=', $r->from.' 00:00:00');
        }
        if ($r->filled('to')) {
            $q->where('created_at', '<=', $r->to.' 23:59:59');
        }
        if ($r->input('period') === 'week') {
            $q->where('created_at', '>=', now()->startOfWeek());
        }
        if ($r->input('period') === 'month') {
            $q->where('created_at', '>=', now()->startOfMonth());
        }
        if ($r->input('period') === 'year') {
            $q->where('created_at', '>=', now()->startOfYear());
        }

        return $q;
    }

    public function dashboard(Request $r)
    {
        $q = $this->query($r);
        $counts = (clone $q)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $total = $counts->sum();
        $denominator = $total - $counts->get('rejected', 0) - $counts->get('cancelled', 0);
        $rate = $denominator ? round($counts->get('resolved', 0) / $denominator * 100) : null;
        $handledRate = $denominator ? round(($counts->get('resolved', 0) + $counts->get('verified', 0) + $counts->get('processing', 0)) / $denominator * 100) : 0;
        $recent = (clone $q)->with(['category', 'user'])->latest()->limit(5)->get();
        $categories = Category::withCount(['complaints' => fn ($cq) => $cq->whereIn('id', (clone $q)->select('id'))])->orderByDesc('complaints_count')->get();
        $activity = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $activity[] = ['label' => ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'][$date->dayOfWeek],
                'total' => (clone $q)->whereDate('created_at', $date)->count(), 'today' => $i === 0];
        }

        return view('dashboard', compact('counts', 'total', 'rate', 'handledRate', 'recent', 'categories', 'activity'));
    }

    public function index(Request $r)
    {
        $complaints = $this->query($r)->with(['category', 'user'])->latest()->paginate(10)->withQueryString();

        return view('complaints.index', ['complaints' => $complaints, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'user', 403);

        return view('complaints.form', ['complaint' => new Complaint, 'categories' => Category::where('is_active', true)->get()]);
    }

    public function store(ComplaintRequest $r, ComplaintService $service)
    {
        $c = $service->save($r->user(), $r->validated(), $r->file('attachments', []));

        return redirect()->route('complaints.show', $c)->with('success', 'Laporan terkirim. Pantau perkembangannya di halaman ini.');
    }

    public function show(Complaint $complaint)
    {
        Gate::authorize('view', $complaint);
        $complaint->load(['category', 'user', 'attachments', 'responses.admin', 'histories.actor']);

        return view('complaints.show', compact('complaint'));
    }

    public function edit(Complaint $complaint)
    {
        Gate::authorize('update', $complaint);
        abort_unless($complaint->status === ComplaintStatus::Submitted, 403);

        return view('complaints.form', ['complaint' => $complaint, 'categories' => Category::where('is_active', true)->get()]);
    }

    public function update(ComplaintRequest $r, Complaint $complaint, ComplaintService $service)
    {
        Gate::authorize('update', $complaint);
        $service->save($r->user(), $r->validated(), $r->file('attachments', []), $complaint);

        return redirect()->route('complaints.show', $complaint)->with('success', 'Laporan diperbarui.');
    }

    public function cancel(Request $r, Complaint $complaint, ComplaintService $service)
    {
        Gate::authorize('update', $complaint);
        $service->transition($complaint, $r->user(), 'cancelled', 'Dibatalkan oleh pelapor.');

        return back()->with('success', 'Laporan dibatalkan. Riwayat tetap tersimpan.');
    }

    public function status(Request $r, Complaint $complaint, ComplaintService $service)
    {
        $data = $r->validate(['status' => ['required', Rule::enum(ComplaintStatus::class)], 'notes' => 'nullable|string|max:5000']);
        $service->transition($complaint, $r->user(), $data['status'], $data['notes'] ?? null,
            $r->only(['follow_up_assignee', 'follow_up_action', 'follow_up_due_on']));

        return back()->with('success', 'Status laporan diperbarui.');
    }

    public function updateFollowUpPlan(Request $r, Complaint $complaint, ComplaintService $service)
    {
        $service->updateFollowUpPlan($complaint, $r->user(),
            $r->only(['follow_up_assignee', 'follow_up_action', 'follow_up_due_on']));

        return back()->with('success', 'Rencana tindak lanjut disimpan.');
    }

    public function respond(Request $r, Complaint $complaint)
    {
        $data = $r->validate(['message' => 'required|string|max:5000']);
        $complaint->responses()->create(['admin_id' => $r->user()->id, 'message' => $data['message']]);

        return back()->with('success', 'Tanggapan berhasil dikirim.');
    }

    public function attachment(Request $request, Attachment $attachment)
    {
        Gate::authorize('view', $attachment->complaint);
        $contents = $attachment->file_contents;
        if (is_resource($contents)) $contents = stream_get_contents($contents);
        if ($contents === null) {
            abort_unless(Storage::disk('local')->exists($attachment->file_path),404);
            $contents = Storage::disk('local')->get($attachment->file_path);
        }
        $inline = $request->boolean('preview');
        if($inline) abort_unless(in_array($attachment->mime_type,['image/jpeg','image/png'],true),415);
        $disposition = \Symfony\Component\HttpFoundation\HeaderUtils::makeDisposition(
            $inline?'inline':'attachment', $attachment->original_name,
            str_replace(['%', '/', '\\'], '_', \Illuminate\Support\Str::ascii($attachment->original_name)) ?: 'lampiran.'.$attachment->id
        );
        return response($contents,200,[
            'Content-Type'=>$attachment->mime_type,'Content-Disposition'=>$disposition,
            'X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store',
        ]);
    }

    public function categories()
    {
        return view('categories', ['categories' => Category::withCount('complaints')->orderBy('name')->get()]);
    }

    public function categorySave(Request $r, ?Category $category = null)
    {
        $data = $r->validate(['name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category?->id)],
            'description' => 'nullable|string|max:1000', 'is_active' => 'required|boolean']);
        DB::transaction(function () use ($category, $data) {
            if ($category) {
                $locked = Category::whereKey($category->id)->lockForUpdate()->firstOrFail();
                $locked->update($data);
            } else {
                Category::create($data);
            }
        });

        return back()->with('success', 'Kategori berhasil disimpan.');
    }

    public function categoryDelete(Category $category)
    {
        DB::transaction(function () use ($category) {
            $locked = Category::whereKey($category->id)->lockForUpdate()->firstOrFail();
            if ($locked->complaints()->exists()) {
                throw ValidationException::withMessages(['category' => 'Kategori terpakai tidak dapat dihapus. Nonaktifkan melalui menu edit.']);
            }
            $locked->delete();
        });

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function reports(Request $r)
    {
        $q = $this->query($r);
        $counts = (clone $q)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $complaints = (clone $q)->with(['category', 'user'])->latest()->paginate(20)->withQueryString();

        return view('reports', ['counts' => $counts, 'complaints' => $complaints, 'categories' => Category::all()]);
    }

    public function export(Request $r)
    {
        $q = $this->query($r)->with('category')->latest();

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fwrite($out, '\\xEF\\xBB\\xBF');
            fputcsv($out, ['Tiket', 'Judul', 'Kategori', 'Status', 'Tanggal']);
            foreach ($q->lazy(200) as $c) {
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+@\\-\\t\\r]/u', $v) ? "'".$v : $v,
                    [$c->ticket_number, $c->title, $c->category->name, $c->status->label(), $c->created_at->format('Y-m-d')]));
            }
            fclose($out);
        }, 'rekap-aspirasiku-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function profile()
    {
        return view('profile');
    }

    public function profileSave(Request $r)
    {
        $data = $r->validate(['name' => 'required|string|max:100', 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($r->user()->id)]]);
        $r->user()->update($data);

        return back()->with('success', 'Profil diperbarui.');
    }
}
