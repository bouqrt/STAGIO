<?php

namespace Tests\Feature;

use App\Models\Entreprise;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OfferSearchTest extends TestCase
{
    use RefreshDatabase;

    private function offer(User $owner, string $title, bool $published = true): Offre
    {
        $company = Entreprise::firstOrCreate(['user_id' => $owner->id], [
            'name' => 'Atelier Indigo', 'email' => $owner->email,
        ]);

        return $company->offres()->create([
            'title' => $title, 'location' => 'Safi', 'description' => 'Développement web',
            'type' => 'stage', 'is_published' => $published,
        ]);
    }

    public function test_drafts_are_unavailable_to_students(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create(['role' => 'entreprise']);
        $draft = $this->offer($owner, 'PrivateDraft', false);
        $this->offer($owner, 'PublicRole');
        $this->actingAs(User::factory()->create(['role' => 'student']));
        $this->get('/dashboard')->assertOk()->assertDontSee('PrivateDraft');
        $this->get('/offres?q=Indigo&location=Safi&type=stage')->assertOk()
            ->assertSee('PublicRole')->assertDontSee('PrivateDraft');
        $this->get('/offres?type=alternance')->assertOk()->assertDontSee('PublicRole');
        $this->post("/offres/{$draft->id}/apply", [
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
        ])->assertNotFound();
        $this->assertDatabaseCount('candidatures', 0);
    }

    public function test_company_search_never_returns_another_employers_offers(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create(['role' => 'entreprise']);
        $this->offer($owner, 'MyRole');
        $this->offer(User::factory()->create(['role' => 'entreprise']), 'OtherRole');
        $this->actingAs($owner)->get('/offres?q=Indigo')->assertOk()
            ->assertSee('MyRole')->assertDontSee('OtherRole');
        $this->get('/offres?type=invalid')->assertSessionHasErrors('type');
    }
}
