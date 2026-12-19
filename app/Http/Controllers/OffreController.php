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

    private function fields(Request $request): array
    {
        return $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string|max:10000',
            'location'=>'required|string|max:255',
            'type'=>'required|in:stage,alternance',
            'is_published'=>'sometimes|boolean',
        ]) + ['is_published'=>true];
    }

    public function store(Request $request)
    {
        $company = $request->user()->entreprise;
        if (!$company) {
            return redirect()->route('entreprise.create')->with('error','Complétez votre profil entreprise.');
        }
        $company->offres()->create($this->fields($request));
        return redirect()->route('offres.index')->with('success','Offre créée.');
    }

    private function authorizeOwner(Offre $offre): void
    {
        abort_unless($offre->entreprise_id == auth()->user()->entreprise?->id, 404);
    }

    public function edit(Offre $offre)
    {
        $this->authorizeOwner($offre);
        return view('offres.create', compact('offre'));
    }

    public function update(Request $request, Offre $offre)
    {
        $this->authorizeOwner($offre);
        $offre->update($this->fields($request));
        return redirect()->route('offres.index')->with('success','Offre mise à jour.');
    }

    public function destroy(Offre $offre)
    {
        $this->authorizeOwner($offre);
        $deleted = Offre::whereKey($offre)->doesntHave('candidatures')->delete();
        return $deleted ? back()->with('success','Offre supprimée.') :
            back()->with('error','Cette offre contient des candidatures. Suspendez sa publication pour conserver le suivi.');
    }

    public function save(Offre $offre)
    {
        abort_unless($offre->is_published, 404);
        $offre->readers()->toggle([auth()->id()]);
        return back()->with('success','Favoris mis à jour.');
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'saved'=>'nullable|boolean',
            'q' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:100',
            'type' => 'nullable|in:stage,alternance',
        ]);

        $query = Offre::with('entreprise')->latest()->orderByDesc('id');
        if ($request->user()->role === 'entreprise') {
            $query->where('entreprise_id', $request->user()->entreprise?->id);
        } elseif ($request->user()->role !== 'admin') {
            $query->where('is_published', true);
            $query->withExists(['readers as saved'=>fn ($q)=>$q->where('users.id', auth()->id())]);
            if ($request->boolean('saved')) {
                $query->whereHas('readers', fn ($q)=>$q->where('users.id',auth()->id()));
            }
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
