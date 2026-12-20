<?php

namespace Tests\Feature;

use App\Models\{Candidature, Entreprise, Offre, User};
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DemoAccessTest extends TestCase
{
    public function test_demo_is_isolated_and_rejects_writes(): void
    {
        config(['database.connections.demo.database'=>':memory:', 'stagio.demo'=>true]);
        DB::setDefaultConnection('demo');
        $this->artisan('migrate', ['--database'=>'demo','--force'=>true])->assertSuccessful();
        $this->seed(DemoSeeder::class);
        $this->assertSame(15,Entreprise::count());
        $this->assertSame(30,Offre::count());
        $this->assertSame(20,User::where('role','student')->count());
        $this->assertSame(100,Candidature::count());
        $this->assertSame(3,Candidature::distinct()->count('status'));
        $this->get('/')->assertSee('Découvrir la démo');
        $this->post('/demo/student')->assertRedirect('/dashboard');
        $this->assertSame('student',auth()->user()->role);
        $this->post('/favoris/1')->assertForbidden();
        $this->post('/offres/1/apply')->assertForbidden();
        $this->delete('/profile')->assertForbidden();
        $this->post('/demo/entreprise')->assertRedirect('/dashboard');
        $this->assertSame('entreprise',auth()->user()->role);
        $this->post('/offres')->assertForbidden();
        $this->post('/candidatures/1/accept')->assertForbidden();
        $this->post('/logout')->assertRedirect('/');
        $this->post('/register')->assertForbidden();
        $this->assertSame(35,User::count());
    }
}
