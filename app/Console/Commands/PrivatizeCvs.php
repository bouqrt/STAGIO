<?php

namespace App\Console\Commands;

use App\Models\Candidature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizeCvs extends Command
{
    protected $signature = 'stagio:private-cvs {--apply}';
    protected $description = 'Contrôler et transférer les CV publics vers le stockage privé';

    public function handle(): int
    {
        $source = Storage::disk('public');
        $target = Storage::disk('local');
        $count = 0;
        foreach (Candidature::whereNotNull('cv')->lazyById() as $application) {
            $path = $application->cv;
            if (!str_starts_with($path, 'cvs/') || str_contains($path,'..')) {
                $this->error("Chemin non reconnu pour la candidature {$application->id}");
                return self::FAILURE;
            }
            if (!$source->exists($path)) {
                if (!$target->exists($path)) {
                    $this->error("Fichier absent pour la candidature {$application->id}");
                    return self::FAILURE;
                }
                continue;
            }
            $count++;
            if (!$this->option('apply')) {
                continue;
            }
            $bytes = $source->get($path);
            if (!is_string($bytes) || $bytes === '' ||
                (!$target->exists($path) && !$target->put($path, $bytes)) ||
                $target->get($path) !== $bytes || !$source->delete($path)) {
                $this->error("Transfert incomplet pour la candidature {$application->id}");
                return self::FAILURE;
            }
        }
        $this->info("CV publics détectés : $count");
        return self::SUCCESS;
    }
}
