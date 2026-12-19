<?php

namespace Tests\Feature;

use App\Models\{User,Offre,Candidature};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruitmentTest extends TestCase
{
    use RefreshDatabase;

    private function employer()
    {
        $user = User::factory()->create(['role'=>'entreprise']);
        $user->entreprise()->create(['name'=>'Atlas','email'=>$user->email]);
        return $user;
    }

    private function publish(User $employer)
    {
        $this->actingAs($employer)->post('/offres', [
            'title'=>'Ingénierie API','location'=>'Rabat','description'=>'Tests et documentation','type'=>'stage',
        ])->assertRedirect('/offres');
        return Offre::sole();
    }

    public function test_application_permissions_and_decisions(): void
    {
        Storage::fake('local');
        $owner = $this->employer();
        $other = $this->employer();
        $offer = $this->publish($owner);
        $student = User::factory()->create(['role'=>'student']);
        $this->actingAs($student)->post('/offres')->assertForbidden();
        $this->post('/favoris/'.$offer->id)->assertRedirect();
        $this->get('/offres?saved=1')->assertOk()->assertSee('Ingénierie');
        $this->post('/favoris/'.$offer->id);
        $this->get('/offres?saved=1')->assertDontSee('Ingénierie');
        $apply = '/offres/'.$offer->id.'/apply';
        $this->post($apply, ['cv'=>UploadedFile::fake()->create('invalid.txt',10,'text/plain')])->assertSessionHasErrors('cv');
        foreach ([1,2] as $attempt) {
            $this->post($apply,['cv'=>UploadedFile::fake()->create('cv.pdf',45,'application/pdf')])->assertRedirect();
        }
        $item = Candidature::sole();
        Storage::disk('local')->assertExists($item->cv);
        $this->assertCount(1,Storage::disk('local')->allFiles());
        $this->get('/mes-candidatures')->assertOk()->assertSee('En attente');
        $this->get('/mes-candidatures/'.$item->id.'/cv')->assertDownload('CV.pdf');
        $this->actingAs(User::factory()->create(['role'=>'student']))->get('/mes-candidatures/'.$item->id.'/cv')->assertNotFound();
        $cv = '/entreprise/candidatures/'.$item->id.'/cv';
        $decision = '/candidatures/'.$item->id;
        $this->actingAs($other)->get($cv)->assertNotFound();
        $this->post($decision.'/accept')->assertNotFound();
        $this->delete('/offres/'.$offer->id)->assertNotFound();
        $this->actingAs($owner)->get($cv)->assertDownload();
        $this->get('/entreprise/candidatures?q=API')->assertOk()->assertSee($student->name);
        $this->post($decision.'/accept')->assertRedirect();
        $this->post($decision.'/refuse')->assertSessionHas('error');
        $this->assertSame('accepted',$item->refresh()->status);
        $this->delete('/offres/'.$offer->id)->assertSessionHas('error');
        $this->assertDatabaseCount('offres',1);
        $this->actingAs($student)->delete('/profile',['password'=>'password'])->assertRedirect('/');
        Storage::disk('local')->assertMissing($item->cv);
    }

    public function test_dashboards_and_offer_crud(): void
    {
        $owner = $this->employer();
        $offer = $this->publish($owner);
        foreach (['/dashboard','/entreprise/profile','/offres/create','/offres/'.$offer->id.'/edit'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->put('/offres/'.$offer->id, [
            'title'=>'UX','location'=>'Safi','description'=>'Prototype','type'=>'alternance','is_published'=>0,
        ])->assertRedirect('/offres');
        $this->assertDatabaseHas('offres',['title'=>'UX','is_published'=>false]);
        $this->delete('/offres/'.$offer->id)->assertRedirect();
        $this->assertDatabaseCount('offres',0);
        $this->actingAs(User::factory()->create(['role'=>'admin']))->get('/dashboard')->assertOk()->assertSee('Dernières inscriptions');
        $this->get('/entreprise/candidatures')->assertForbidden();
    }

    public function test_demo_disabled_on_regular_installation(): void
    {
        $this->post('/demo/student')->assertNotFound();
        $this->post('/demo/admin')->assertNotFound();
        $this->assertGuest();
    }
}
