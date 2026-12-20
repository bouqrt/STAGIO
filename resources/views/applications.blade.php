@extends('layouts.app')
@section('title', $company?'Candidatures reçues':'Mes candidatures')
@section('content')
<section>
<form class="filters">
<label>Recherche<input type="search" name="q" maxlength="100" value="{{ request('q') }}" placeholder="{{ $company?'Poste ou candidat':'Poste ou entreprise' }}"></label>
<label>Décision<select name="status"><option value="">Toutes</option>
@foreach(['pending'=>'En attente','accepted'=>'Acceptée','refused'=>'Refusée'] as $key=>$label)
<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>
@endforeach
</select></label><button>Filtrer</button><a href="{{ url()->current() }}">Réinitialiser</a>
</form></section>
<section>
<h2>{{ $candidatures->total() }} résultat(s)</h2>
@forelse($candidatures as $item)
<div class="row">
<div><b>{{ $item->offre->title }}</b><p>{{ $company?$item->user->name:$item->offre->entreprise->name }} · {{ $item->created_at->format('d/m/Y') }}</p>
@if($item->cv && !config('stagio.demo'))
<a href="{{ route($company?'entreprise.candidatures.cv':'student.cv',$item) }}">Télécharger le CV</a>
@endif
</div>
@include('partials.status')
@if($company && $item->status==='pending' && !config('stagio.demo'))
@foreach(['accept'=>'Accepter','refuse'=>'Refuser'] as $action=>$label)
<form method="post" action="{{ route('candidatures.'.$action,$item) }}" data-confirm="{{ $label }} cette candidature ? La décision sera définitive.">@csrf<button class="{{ $action==='refuse'?'quiet':'' }}">{{ $label }}</button></form>
@endforeach
@endif
</div>
@empty
<p>Aucune candidature à afficher.</p><a href="{{ route('offres.index') }}">Parcourir les offres</a>
@endforelse
</section>
{{ $candidatures->links('partials.pages') }}
@endsection
