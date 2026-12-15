<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\{User,Category,Complaint};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
class PacetReportTest extends TestCase {
    use RefreshDatabase;
    public function test_required_evidence_coordinates_and_private_access(): void {
        Storage::fake('local');
        $owner=User::factory()->create();$this->actingAs($owner);
        $data=['title'=>'Saluran air tersumbat','description'=>'Saluran air di lingkungan desa perlu diperiksa.','type'=>'complaint','category_id'=>Category::create(['name'=>'Drainase'])->id];
        $this->post('/complaints',$data)->assertSessionHasErrors(['attachments','latitude','longitude']);
        $this->post('/complaints',$data+['latitude'=>91,'longitude'=>181,'attachments'=>[UploadedFile::fake()->create('bukti.pdf',10,'application/pdf')]])->assertSessionHasErrors(['latitude','longitude','attachments.0']);
        $data+=['latitude'=>-7.6666911,'longitude'=>112.5380782];
        $this->post('/complaints',$data+['attachments'=>[UploadedFile::fake()->image('bukti.jpg')]])->assertRedirect();
        $c=Complaint::firstOrFail();$this->assertEquals(-7.6666911,$c->latitude);
        $this->assertEquals(112.5380782,$c->longitude);
        $this->get('/complaints/'.$c->id)->assertOk()->assertSee('data-location-picker',false)->assertSee('112.5380782');
        $this->patch('/complaints/'.$c->id,$data)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(1,$c->attachments()->count());
        $this->actingAs(User::factory()->create())->get('/attachments/'.$c->attachments->first()->id)->assertForbidden();
    }
}
