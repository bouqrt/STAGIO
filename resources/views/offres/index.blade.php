@extends('layouts.app')
@section('title', auth()->user()->role === 'entreprise' ? 'Mes offres' : 'Offres de stage')
@section('subtitle', 'Stages et alternances')
@section('content')

<div class="catalogue">
<section>
<header class="line"><h2>{{ $offres->total() }} {{ $offres->total() > 1 ? 'offres' : 'offre' }}</h2>
@if(auth()->user()->role === 'entreprise' && !config('stagio.demo'))
<a class="btn" href="{{ route('offres.create') }}">Publier une offre</a>
@endif
</header>
<form action="{{ route('offres.index') }}" role="search" class="filters">
<label>Poste ou entreprise<input type="search" name="q" maxlength="100" value="{{ request('q') }}"></label>
<label>Lieu<input name="location" maxlength="100" value="{{ request('location') }}"></label>
<label>Contrat<select name="type">
<option value="">Tous les contrats</option>
<option value="stage" @selected(request('type') === 'stage')>Stage</option>
<option value="alternance" @selected(request('type') === 'alternance')>Alternance</option>
</select></label>
@if(auth()->user()->role==='student' && !config('stagio.demo'))
<label style="display:block"><input type="checkbox" name="saved" value="1" @checked(request()->boolean('saved'))> Mes favoris</label>
@endif
<button>Rechercher</button>
</form>
@if(request()->anyFilled(['q','location','type','saved']))
<a href="{{ route('offres.index') }}">Effacer les filtres</a>
@endif
</section>
@forelse($offres as $offre)
<article>
<header class="line">
<small>{{ $offre->entreprise->name }} · {{ $offre->location }} · {{ ucfirst($offre->type) }}</small>
<small>{{ $offre->is_published ? 'Publication du '.$offre->created_at?->format('d/m/Y') : 'Brouillon' }}</small>
</header>
<h3>{{ $offre->title }}</h3>
<details>
<summary>Voir la mission</summary>
<p>{{ $offre->description }}</p>
@if($offre->entreprise->description)
<p><strong>À propos de {{ $offre->entreprise->name }}</strong><br>{{ $offre->entreprise->description }}</p>
@endif
</details>
@if(auth()->user()->role === 'student')
@unless(config('stagio.demo'))
<form method="post" action="{{ route('saved.toggle',$offre) }}">@csrf<button class="quiet">{{ $offre->saved?'Retirer des favoris':'Ajouter aux favoris' }}</button></form>
@endunless
@if($offre->applied)
<a href="{{ route('student.applications') }}">Suivre ma candidature</a>
@elseif(!config('stagio.demo'))
<form class="filters" action="{{ route('candidatures.store', $offre->id) }}" method="post" enctype="multipart/form-data">
@csrf
<label>CV privé (PDF, DOC ou DOCX, 2 Mo maximum)<input required type="file" name="cv" accept=".pdf,.doc,.docx"></label>
<button aria-label="Postuler à {{ $offre->title }}">Postuler</button>
</form>
@endif
@elseif(auth()->user()->role==='entreprise' && !config('stagio.demo'))
<div class="actions">
<a href="{{ route('offres.edit',$offre) }}">Modifier la mission</a>
<form method="post" action="{{ route('offres.destroy',$offre) }}" data-confirm="Supprimer cette offre ?">@csrf @method('DELETE')<button class="quiet">Supprimer</button></form>
</div>
@endif
</article>
@empty
<section>Aucune offre disponible. <a href="{{ route('dashboard') }}">Retour au tableau de bord</a></section>
@endforelse
{{ $offres->links('partials.pages') }}
</div>
@endsection
