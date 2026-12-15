<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\{User,Category,Attachment};
use App\Services\ComplaintService;
class AttachmentPreviewTest extends TestCase {
    use RefreshDatabase;
    public function test_database_image_preview_survives_missing_disk_and_is_authorized(): void {
        Storage::fake('local');
        $owner=User::factory()->create();$admin=User::factory()->create(['role'=>'admin']);
        $image=UploadedFile::fake()->image('kondisi.png');$bytes=file_get_contents($image->getRealPath());
        $c=app(ComplaintService::class)->save($owner,['category_id'=>Category::create(['name'=>'Jalan'])->id,'type'=>'complaint','title'=>'Kondisi jalan lingkungan','description'=>'Jalan lingkungan perlu diperiksa oleh pengelola.','latitude'=>-7.666,'longitude'=>112.538],[$image]);
        $file=$c->attachments()->first();
        $this->assertSame($bytes,Attachment::find($file->id)->file_contents);
        $this->assertArrayNotHasKey('file_contents',$file->getAttributes());
        Storage::disk('local')->delete($file->file_path);
        foreach([$owner,$admin] as $actor) {
            $this->actingAs($actor)->get('/attachments/'.$file->id.'?preview=1')->assertOk()->assertHeader('Content-Type','image/png')->assertContent($bytes)->assertHeader('Content-Disposition','inline; filename=kondisi.png');
            $this->get('/attachments/'.$file->id)->assertDownload('kondisi.png');
            $this->get('/complaints/'.$c->id)->assertOk()->assertSee('data-evidence-image',false);
        }
        $this->actingAs(User::factory()->create())->get('/attachments/'.$file->id.'?preview=1')->assertForbidden();
        $this->post('/logout');$this->get('/attachments/'.$file->id.'?preview=1')->assertRedirect('/login');
    }
}
