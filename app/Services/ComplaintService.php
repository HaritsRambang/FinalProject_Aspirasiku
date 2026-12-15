<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ComplaintService
{
    public function save(User $user, array $data, array $files, ?Complaint $existing = null): Complaint
    {
        $paths = [];
        try {
            return DB::transaction(function () use ($user, $data, $files, $existing, &$paths) {
                $c = $existing ? Complaint::whereKey($existing->id)->lockForUpdate()->firstOrFail() : new Complaint;
                if ($existing) {
                    abort_unless($c->user_id === $user->id && $c->status === ComplaintStatus::Submitted, 403);
                } else {
                    $c->user_id = $user->id;
                    $c->ticket_number = 'ASP-'.now()->format('Ymd').'-'.Str::upper((string) Str::ulid());
                    // 4 + 8 + 1 + 26 = 39 characters.
                    $c->status = ComplaintStatus::Submitted;
                }
                $category = Category::whereKey($data['category_id'])->lockForUpdate()->firstOrFail();
                if (! $category->is_active) {
                    throw ValidationException::withMessages(['category_id' => 'Kategori sudah dinonaktifkan.']);
                }
                if ($c->exists && $c->attachments()->count() + count($files) > 3) {
                    throw ValidationException::withMessages(['attachments' => 'Maksimal tiga lampiran per laporan.']);
                }
                $c->fill(collect($data)->except('attachments')->all());
                $c->save();
                foreach ($files as $file) {
                    $path = $file->store('evidence', 'local');
                    if (! $path) {
                        throw new \RuntimeException('Penyimpanan lampiran gagal.');
                    }
                    $paths[] = $path;
                    $c->attachments()->create(['original_name' => $file->getClientOriginalName(), 'file_path' => $path,
                        'mime_type' => $file->getMimeType(), 'file_size' => $file->getSize(),
                        'file_contents' => file_get_contents($file->getRealPath())]);
                }
                if (! $existing) {
                    $c->histories()->create(['changed_by' => $user->id, 'new_status' => 'submitted', 'notes' => 'Laporan berhasil diajukan.']);
                }

                return $c;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($paths);
            throw $e;
        }
    }

    public function transition(Complaint $complaint, User $actor, string $target, ?string $notes, array $plan = []): void
    {
        DB::transaction(function () use ($complaint, $actor, $target, $notes, $plan) {
            $c = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();
            $next = ComplaintStatus::tryFrom($target);
            $allowedActor = $target === 'cancelled' ? ($actor->role === 'user' && $actor->id === $c->user_id) : $actor->role === 'admin';
            abort_unless($allowedActor, 403);
            if (! $next || ! in_array($next, $c->status->next(), true)) {
                throw ValidationException::withMessages(['status' => 'Status laporan sudah berubah atau transisi tidak diizinkan.']);
            }
            if (in_array($target, ['rejected', 'resolved']) && ! trim($notes ?? '')) {
                throw ValidationException::withMessages(['notes' => 'Alasan penolakan atau tanggapan akhir wajib diisi.']);
            }
            $previous = $c->status->value;
            $c->status = $next;
            if ($next === ComplaintStatus::Processing) {
                $c->forceFill($this->validateFollowUpPlan($plan));
            }
            if ($target === 'resolved') {
                $c->resolved_at = now();
                $c->responses()->create(['admin_id' => $actor->id, 'message' => $notes]);
            }
            $c->save();
            $c->histories()->create(['changed_by' => $actor->id, 'previous_status' => $previous, 'new_status' => $target, 'notes' => $notes]);
        });
    }

    public function updateFollowUpPlan(Complaint $complaint, User $actor, array $plan): void
    {
        abort_unless($actor->role === 'admin', 403);

        DB::transaction(function () use ($complaint, $plan) {
            $locked = Complaint::whereKey($complaint->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== ComplaintStatus::Processing) {
                throw ValidationException::withMessages(['status' => 'Rencana hanya dapat diubah selama laporan berstatus Diproses.']);
            }
            $locked->forceFill($this->validateFollowUpPlan($plan))->save();
        });
    }

    private function validateFollowUpPlan(array $plan): array
    {
        return Validator::make($plan, [
            'follow_up_assignee' => ['required', 'string', 'max:120'],
            'follow_up_action' => ['required', 'string', 'max:5000'],
            'follow_up_due_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ], [
            'required' => ':attribute wajib diisi.',
            'follow_up_due_on.date_format' => 'Isi target penyelesaian dengan tanggal yang valid.',
            'follow_up_due_on.after_or_equal' => 'Target penyelesaian tidak boleh sebelum hari ini.',
        ], [
            'follow_up_assignee' => 'Penanggung jawab',
            'follow_up_action' => 'Rencana tindakan',
            'follow_up_due_on' => 'Target penyelesaian',
        ])->validate();
    }
}
