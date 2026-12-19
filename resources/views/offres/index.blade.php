@extends('layouts.app')
@section('title', auth()->user()->role === 'entreprise' ? 'Mes offres' : 'Offres de stage')
@section('subtitle', 'Stages et alternances')
@section('content')
<style>
.catalogue{color:#102654;line-height:1.55;overflow-wrap:anywhere}
.catalogue form,.catalogue header{display:flex;gap:1rem;align-items:end;flex-wrap:wrap}
.catalogue label{display:grid;flex:1 1 10rem;min-width:0;font-weight:600;gap:.35rem}
.catalogue input,.catalogue select{width:100%;min-width:0;border:1px solid #8899b6;border-radius:6px;padding:.65rem;background:white;color:#132950}
.catalogue button,.catalogue .publish{background:#3746c5;color:white;font-weight:600;padding:.75rem 1rem;border-radius:6px}
.catalogue button:hover{background:#243395}
.catalogue a:not(.publish),.catalogue summary{color:#3644bb;text-decoration:underline;cursor:pointer}
.catalogue header{justify-content:space-between;align-items:center}
.catalogue h2,.catalogue h3{font-weight:700;font-size:1.25rem}
.catalogue article,.catalogue section{padding:1.35rem;background:white;border:1px solid #dae2ef;border-radius:10px;margin-bottom:1rem}
.catalogue small{font-weight:600;color:#455579}
.catalogue summary,.catalogue details p,.catalogue form{margin-top:1rem}
.catalogue details p{white-space:pre-line}
.catalogue :focus-visible{outline:3px solid #6178ee;outline-offset:3px}
</style>
<div class="catalogue">
<section>
<header><h2>{{ $offres->total() }} {{ $offres->total() > 1 ? 'offres' : 'offre' }}</h2>
@if(auth()->user()->role === 'entreprise')
<a class="publish" href="{{ route('offres.create') }}">Publier une offre</a>
@endif
</header>
<form action="{{ route('offres.index') }}" role="search">
<label>Poste ou entreprise<input type="search" name="q" maxlength="100" value="{{ request('q') }}"></label>
<label>Lieu<input name="location" maxlength="100" value="{{ request('location') }}"></label>
<label>Contrat<select name="type">
<option value="">Tous les contrats</option>
<option value="stage" @selected(request('type') === 'stage')>Stage</option>
<option value="alternance" @selected(request('type') === 'alternance')>Alternance</option>
</select></label>
<button>Rechercher</button>
</form>
@if(request()->anyFilled(['q','location','type']))
<a href="{{ route('offres.index') }}">Effacer les filtres</a>
@endif
</section>
@forelse($offres as $offre)
<article>
<header>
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
@if($offre->applied)
<a href="{{ route('student.applications') }}">Suivre ma candidature</a>
@else
<form action="{{ route('candidatures.store', $offre->id) }}" method="post" enctype="multipart/form-data">
@csrf
<label>CV privé (PDF, DOC ou DOCX, 2 Mo maximum)<input required type="file" name="cv" accept=".pdf,.doc,.docx"></label>
<button aria-label="Postuler à {{ $offre->title }}">Postuler</button>
</form>
@endif
@endif
</article>
@empty
<section>Aucune offre disponible. <a href="{{ route('dashboard') }}">Retour au tableau de bord</a></section>
@endforelse
{{ $offres->links() }}
</div>
@endsection
