<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        throw_unless(config('stagio.demo') && DB::getDefaultConnection() === 'demo', 'Base de démonstration requise.');
        DB::transaction(function () {
            if (User::exists()) {
                throw_unless(User::count() === 35, 'Base de démonstration non vide.');
                return;
            }
            $cities = ['Casablanca','Rabat','Safi','Marrakech','Tanger'];
            $missions = [
                ['Développement Laravel','Concevoir une API de suivi des commandes et écrire ses tests fonctionnels.'],
                ['Design produit','Tester les parcours sur mobile et enrichir la bibliothèque de composants Figma.'],
                ['Analyse de données','Analyser les ventes avec SQL et présenter un tableau de bord mensuel.'],
                ['Développement React','Créer des composants accessibles pour notre espace client et mesurer leurs performances.'],
                ['Assurance qualité','Automatiser les tests de réservation avec Playwright et documenter les anomalies.'],
                ['Marketing numérique','Préparer une campagne de lancement et mesurer les conversions par canal.'],
            ];
            $offers = [];
            $names = ['Atlas Pixel','Zellige Studio','Sillage Data','Noria Labs','Safi Créative','Argan Numérique','Rif Mobilité','Ocre Conseil','Cap Médina','Tissage Cloud','Bleu Détroit','Palmier Logiciels','Épure Atlas','Amal Services','Dune Réseaux'];
            foreach ($names as $i => $name) {
                $owner = $this->account('entreprise', $i, $name);
                $city = $cities[$i % 5];
                $company = $owner->entreprise()->create([
                    'name'=>$name, 'email'=>$owner->email, 'address'=>$city,
                    'description'=>"Notre équipe à $city accompagne les PME dans la transformation de leurs services. Chaque stagiaire bénéficie d’un mentor et d’un atelier hebdomadaire.",
                ]);
                foreach ([0,1] as $j) {
                    [$title,$mission] = $missions[($i*2+$j)%6];
                    $offer = $company->offres()->create([
                        'title'=>$title, 'location'=>$city, 'type'=>$j ? 'alternance' : 'stage',
                        'description'=>$mission.' Durée de '.($j ? '12 mois en rythme alterné.' : '4 mois à temps plein.'),
                        'is_published'=>true,
                    ]);
                    $offer->created_at = now()->subDays(30-$i);
                    $offer->save();
                    $offers[] = $offer;
                }
            }
            foreach (explode(',', 'Lina Amrani,Yassine Belkadi,Nour Alaoui,Adam Mansouri,Imane Fassi,Omar Saidi,Salma Idrissi,Mehdi Bennis,Inès Tazi,Rayan Naciri,Hiba Khalil,Anas Rami,Sara Farah,Ali Tahiri,Maya Ziani,Idriss Omari,Leïla Haddad,Amine Raji,Naïma Lahlou,Zakaria Sami') as $i=>$name) {
                $student = $this->account('student', $i, $name);
                foreach ([0,1,2,3,4] as $j) {
                    $offer = $offers[($i*7+$j*3)%30];
                    $application = $student->candidatures()->create([
                        'offre_id'=>$offer->id, 'status'=>['pending','accepted','refused','pending','pending'][($i+$j)%5],
                    ]);
                    $application->created_at = now()->subDays($j+1);
                    $application->save();
                }
            }
        });
    }

    private function account(string $role, int $index, string $name): User
    {
        return User::create(compact('role','name') + [
            'email'=>"$role$index@example.invalid", 'password'=>Str::random(48),
        ]);
    }
}
