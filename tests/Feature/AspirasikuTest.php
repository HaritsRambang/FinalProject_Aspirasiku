<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Models\Attachment;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use App\Services\ComplaintService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AspirasikuTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $admin;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->category = Category::create(['name' => 'Fasilitas Kampus']);
        Storage::fake('local');
    }

    private function data(array $extra = []): array
    {
        return array_merge(['category_id' => $this->category->id, 'type' => 'complaint', 'title' => 'AC ruang kelas rusak',
            'description' => 'Saluran air tersumbat dan perlu diperiksa oleh pengelola desa.',
            'latitude'=>-7.6666911,'longitude'=>112.5380782,
            'attachments'=>[UploadedFile::fake()->image('bukti.png')]], $extra);
    }

    private function complaint(?User $owner = null): Complaint
    {
        return app(ComplaintService::class)->save($owner ?? $this->user, $this->data(), []);
    }

    public function test_public_pages_and_guest_redirect(): void
    {
        $this->get('/')->assertOk()->assertSee('Desa Pacet');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_registration_ignores_role_and_hashes_password(): void
    {
        $this->post('/register', ['name' => 'Pengguna Baru', 'email' => 'baru@example.test', 'password' => 'Password123!',
            'password_confirmation' => 'Password123!', 'role' => 'admin'])->assertRedirect('/dashboard');
        $u = User::where('email', 'baru@example.test')->firstOrFail();
        $this->assertSame('user', $u->role);
        $this->assertTrue(Hash::check('Password123!', $u->password));
        $this->assertAuthenticatedAs($u);
    }

    public function test_duplicate_registration_and_invalid_password_are_rejected(): void
    {
        $this->post('/register', ['name' => 'Duplikat', 'email' => $this->user->email, 'password' => 'abc', 'password_confirmation' => 'abc'])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_invalid_and_logout(): void
    {
        $this->post('/login', ['email' => $this->user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $this->user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'no@example.test', 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => 'no@example.test', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_user_cannot_access_any_admin_action(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->user);
        foreach (['/admin/dashboard', '/admin/categories', '/admin/reports', '/admin/complaints'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/admin/categories', ['name' => 'Blocked', 'is_active' => 1])->assertForbidden();
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'verified'])->assertForbidden();
        $this->post('/admin/complaints/'.$c->id.'/responses', ['message' => 'Blocked'])->assertForbidden();
    }

    public function test_all_authenticated_pages_render_for_both_roles(): void
    {
        $c = $this->complaint();
        foreach ([$this->user, $this->admin] as $u) {
            $this->actingAs($u);
            foreach (['/dashboard', '/complaints', '/complaints/'.$c->id, '/profile', '/help'] as $url) {
                $this->get($url)->assertOk();
            }
        }
        foreach (['/admin/categories', '/admin/reports', '/admin/complaints'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs($this->user)->get('/complaints/create')->assertOk();
        $this->get('/complaints/'.$c->id.'/edit')->assertOk();
    }

    public function test_complaint_with_private_evidence_is_persisted_atomically(): void
    {
        $this->actingAs($this->user)->post('/complaints', $this->data(['attachments' => [UploadedFile::fake()->image('bukti.jpg')]]))->assertRedirect();
        $c = Complaint::firstOrFail();
        $this->assertSame(ComplaintStatus::Submitted, $c->status);
        $this->assertSame(1, $c->histories()->count());
        $this->assertSame(1, $c->attachments()->count());
        $this->assertLessThanOrEqual(40, strlen($c->ticket_number));
        Storage::disk('local')->assertExists($c->attachments->first()->file_path);
        $this->get('/attachments/'.$c->attachments->first()->id)->assertOk()->assertDownload('bukti.jpg');
    }

    public function test_invalid_or_inactive_category_and_future_date_rejected(): void
    {
        $this->actingAs($this->user)->post('/complaints', [])->assertSessionHasErrors(['title', 'description', 'category_id', 'type']);
        $this->category->update(['is_active' => false]);
        $this->post('/complaints', $this->data(['incident_date' => now()->addDay()->format('Y-m-d')]))->assertSessionHasErrors(['category_id', 'incident_date']);
        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_executable_oversize_and_excessive_uploads_rejected(): void
    {
        $this->actingAs($this->user);
        foreach ([
            [UploadedFile::fake()->create('shell.php', 2, 'application/x-php')],
            [UploadedFile::fake()->image('big.jpg')->size(5121)],
            array_map(fn ($i) => UploadedFile::fake()->image('img'.$i.'.png'), range(1, 4)),
        ] as $files) {
            $this->post('/complaints', $this->data(['attachments' => $files]))->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_cross_user_complaints_and_evidence_are_forbidden(): void
    {
        $c = app(ComplaintService::class)->save($this->user, $this->data(), [UploadedFile::fake()->image('bukti.png')]);
        $other = User::factory()->create();
        $this->actingAs($other);
        $this->get('/complaints/'.$c->id)->assertForbidden();
        $this->get('/attachments/'.$c->attachments->first()->id)->assertForbidden();
        $this->patch('/complaints/'.$c->id, $this->data())->assertForbidden();
        $this->patch('/complaints/'.$c->id.'/cancel')->assertForbidden();
        $this->get('/complaints')->assertDontSee($c->ticket_number);
    }

    public function test_edit_and_cancel_only_submitted_report(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->user);
        $this->patch('/complaints/'.$c->id, $this->data(['title' => 'Judul laporan diperbarui']))->assertRedirect();
        $this->assertSame('Judul laporan diperbarui', $c->fresh()->title);
        $this->patch('/complaints/'.$c->id.'/cancel')->assertRedirect();
        $this->assertSame(ComplaintStatus::Cancelled, $c->fresh()->status);
        $this->assertSame(2, $c->histories()->count());
        $this->patch('/complaints/'.$c->id, $this->data())->assertForbidden();
        $this->get('/complaints/'.$c->id.'/edit')->assertForbidden();
    }

    public function test_complete_admin_lifecycle_and_final_response(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->admin);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'resolved', 'notes' => 'Tidak boleh melompat'])->assertSessionHasErrors('status');
        $statusUrl = '/admin/complaints/'.$c->id.'/status';
        $planUrl = '/admin/complaints/'.$c->id.'/follow-up';
        $plan = [
            'follow_up_assignee' => 'Tim fasilitas desa',
            'follow_up_action' => 'Periksa kondisi di lokasi dan jadwalkan perbaikan.',
            'follow_up_due_on' => now()->addDays(3)->toDateString(),
        ];
        $this->patch($statusUrl, ['status' => 'verified'])->assertRedirect();
        $this->patch($statusUrl, ['status' => 'processing'])
            ->assertSessionHasErrors(array_keys($plan));
        $this->assertSame(ComplaintStatus::Verified, $c->fresh()->status);
        $this->assertSame(2, $c->histories()->count());
        $this->patch($statusUrl, ['status' => 'processing'] + $plan)->assertSessionHasNoErrors();
        $this->actingAs($this->user)->get('/complaints/'.$c->id)
            ->assertOk()->assertSee($plan['follow_up_assignee'])->assertSee($plan['follow_up_action'])
            ->assertDontSee('Simpan Rencana');
        $this->patch($planUrl, $plan)->assertForbidden();
        $this->actingAs($this->admin);
        $this->patch($planUrl, array_replace($plan, ['follow_up_due_on' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('follow_up_due_on');
        $plan['follow_up_assignee'] = 'Petugas fasilitas';
        $this->patch($planUrl, $plan)->assertSessionHasNoErrors();
        $this->assertSame('Petugas fasilitas', $c->fresh()->follow_up_assignee);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'resolved'])->assertSessionHasErrors('notes');
        $this->assertSame(ComplaintStatus::Processing, $c->fresh()->status);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'resolved', 'notes' => 'AC telah diperbaiki.'])->assertRedirect();
        $this->assertSame(ComplaintStatus::Resolved, $c->fresh()->status);
        $this->assertNotNull($c->fresh()->resolved_at);
        $this->patch($planUrl, $plan)->assertSessionHasErrors('status');
        $this->assertSame('Petugas fasilitas', $c->fresh()->follow_up_assignee);
        $this->assertSame(4, $c->histories()->count());
        $this->assertDatabaseHas('responses', ['complaint_id' => $c->id, 'message' => 'AC telah diperbaiki.']);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'processing'])->assertSessionHasErrors('status');
    }

    public function test_stale_repeated_transition_does_not_duplicate_history(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->admin);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'verified'])->assertRedirect();
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'verified'])->assertSessionHasErrors('status');
        $this->assertSame(2, $c->histories()->count());
        $this->actingAs($this->user)->patch('/complaints/'.$c->id, $this->data())->assertForbidden();
    }

    public function test_rejection_requires_reason_and_admin_cannot_cancel(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->admin);
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'rejected'])->assertSessionHasErrors('notes');
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'cancelled'])->assertForbidden();
        $this->patch('/admin/complaints/'.$c->id.'/status', ['status' => 'rejected', 'notes' => 'Laporan duplikat'])->assertRedirect();
        $this->assertSame(ComplaintStatus::Rejected, $c->fresh()->status);
    }

    public function test_admin_responses_are_validated_and_html_is_escaped(): void
    {
        $c = $this->complaint();
        $this->actingAs($this->admin);
        $this->post('/admin/complaints/'.$c->id.'/responses', ['message' => '   '])->assertSessionHasErrors('message');
        $this->post('/admin/complaints/'.$c->id.'/responses', ['message' => '<script>alert(1)</script>'])->assertRedirect();
        $this->get('/complaints/'.$c->id)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_category_crud_and_protection_of_used_category(): void
    {
        $this->actingAs($this->admin)->post('/admin/categories', ['name' => 'Baru', 'is_active' => 1])->assertRedirect();
        $cat = Category::where('name', 'Baru')->firstOrFail();
        $this->patch('/admin/categories/'.$cat->id, ['name' => 'Diubah', 'is_active' => 0])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'Diubah', 'is_active' => 0]);
        $this->delete('/admin/categories/'.$cat->id)->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
        $this->complaint();
        $this->delete('/admin/categories/'.$this->category->id)->assertSessionHasErrors('category');
        $this->patch('/admin/categories/'.$this->category->id, ['name' => $this->category->name, 'is_active' => 0])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $this->category->id, 'is_active' => 0]);
    }

    public function test_filtered_dashboard_and_reports_use_same_counts(): void
    {
        $a = $this->complaint();
        $b = $this->complaint();
        app(ComplaintService::class)->transition($a, $this->admin, 'verified', null);
        $this->actingAs($this->admin);
        $this->get('/dashboard?status=verified')->assertOk()->assertViewHas('total', 1)->assertViewHas('counts', fn ($c) => $c->get('verified') === 1);
        $this->get('/admin/reports?status=verified')->assertOk()->assertViewHas('counts', fn ($c) => $c->sum() === 1);
        $this->get('/complaints?q=missing')->assertOk()->assertDontSee($a->ticket_number)->assertDontSee($b->ticket_number);
        $this->get('/dashboard?from=2099-01-01')->assertViewHas('rate', null)->assertViewHas('total', 0);
        $this->get('/admin/reports/export?status=verified')->assertOk()->assertDownload();
        $this->get('/dashboard?from=bad-date')->assertSessionHasErrors('from');
    }

    public function test_attachment_cleanup_and_database_rollback_on_write_failure(): void
    {
        $count = 0;
        Attachment::creating(function () use (&$count) {
            if (++$count === 2) {
                throw new \RuntimeException('Simulated storage metadata failure');
            }
        });
        try {
            app(ComplaintService::class)->save($this->user, $this->data(), [UploadedFile::fake()->image('a.png'), UploadedFile::fake()->image('b.png')]);
            $this->fail('Expected transaction failure');
        } catch (\RuntimeException $e) {
            $this->assertSame('Simulated storage metadata failure', $e->getMessage());
        } finally {
            Attachment::flushEventListeners();
        }
        $this->assertDatabaseCount('complaints', 0);
        $this->assertDatabaseCount('attachments', 0);
        $this->assertDatabaseCount('status_histories', 0);
        $this->assertCount(0, Storage::disk('local')->allFiles());
    }

    public function test_existing_attachments_count_toward_limit(): void
    {
        $c = app(ComplaintService::class)->save($this->user, $this->data(), array_map(fn ($n) => UploadedFile::fake()->image($n.'.png'), range(1, 3)));
        $this->actingAs($this->user)->patch('/complaints/'.$c->id, $this->data(['attachments' => [UploadedFile::fake()->image('extra.png')]]))->assertSessionHasErrors('attachments');
        $this->assertSame(3, $c->attachments()->count());
    }

    public function test_resolution_ratio_excludes_rejected_and_cancelled(): void
    {
        foreach (['resolved', 'resolved', 'processing', 'rejected', 'cancelled'] as $status) {
            $c = $this->complaint();
            $c->forceFill(['status' => $status])->save();
        }
        $this->actingAs($this->admin)->get('/dashboard')->assertViewHas('rate', 67)->assertViewHas('total', 5);
        $this->get('/complaints?handling=1')->assertViewHas('complaints', fn ($c) => $c->total() === 1);
        $this->get('/admin/reports?to=2099-01-01')->assertOk()->assertViewHas('complaints', fn ($c) => $c->total() === 5);
    }
}
