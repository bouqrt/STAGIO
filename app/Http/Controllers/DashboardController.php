<?php

namespace App\Http\Controllers;

use App\Models\{Candidature, Offre, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $offers = Offre::with('entreprise');
        $applications = Candidature::with(['offre.entreprise','user']);
        $stats = [];
        $recentUsers = collect();
        if ($user->role === 'admin') {
            $counts = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total','role');
            $stats = ['users'=>$counts->sum(), 'students'=>$counts['student'] ?? 0, 'entreprises'=>$counts['entreprise'] ?? 0];
            $recentUsers = User::latest()->limit(5)->get();
        } elseif ($user->role === 'entreprise') {
            $id = $user->entreprise?->id;
            $offers->where('entreprise_id', $id);
            $applications->whereHas('offre', fn ($q) => $q->where('entreprise_id', $id));
        } else {
            abort_unless($user->role === 'student', 403);
            $offers->where('is_published', true);
            $applications->where('user_id', $user->id);
        }

        $counts = (clone $applications)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $stats += ['offers'=>$offers->count(), 'applications'=>$counts->sum(), 'pending'=>$counts['pending'] ?? 0, 'accepted'=>$counts['accepted'] ?? 0];
        if ($user->role !== 'admin') {
            $stats['refused'] = $counts['refused'] ?? 0;
        }
        $recentOffers = $offers->latest()->limit(5)->get();
        $recentCandidatures = $applications->latest()->limit(5)->get();

        return view('dashboard', compact('stats','recentUsers','recentOffers','recentCandidatures'));
    }
}
