<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    // Show the form used to create an offer.
    public function create()
    {
        return view('offres.create');
    }

    // Store a new offer for the connected entreprise.
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'type' => 'required|in:stage,alternance',
        ]);

        $entreprise = auth()->user()->entreprise;

        if (! $entreprise) {
            return redirect()->route('entreprise.create')->with('error', 'Create your entreprise profile first.');
        }

        Offre::create([
            'entreprise_id' => $entreprise->id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'type' => $request->type,
            'is_published' => true,
        ]);

        return redirect()->route('offres.index')->with('success', 'Offer created successfully.');
    }


    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'type' => 'nullable|in:stage,alternance',
        ]);

        $query = Offre::with('entreprise')->latest()->orderByDesc('id');
        if ($request->user()->role === 'entreprise') {
            $query->where('entreprise_id', $request->user()->entreprise?->id);
        } elseif ($request->user()->role !== 'admin') {
            $query->where('is_published', true);
            $query->withExists(['candidatures as applied' => fn ($q) => $q->where('user_id', $request->user()->id)]);
        }

        if (filled($filters['q'] ?? null)) {
            $term = '%'.$filters['q'].'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)
                ->orWhereHas('entreprise', fn ($company) => $company->where('name', 'like', $term)));
        }
        if (filled($filters['location'] ?? null)) {
            $query->where('location', 'like', '%'.$filters['location'].'%');
        }
        if (filled($filters['type'] ?? null)) {
            $query->where('type', $filters['type']);
        }

        return view('offres.index', ['offres' => $query->paginate(12)->withQueryString()]);
    }
}
