@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('content')
@php($role=auth()->user()->role)
@php($labels=['users'=>'Comptes','students'=>'Étudiants','entreprises'=>'Entreprises','offers'=>'Offres','applications'=>'Candidatures','accepted'=>'Acceptées','pending'=>'En attente','refused'=>'Refusées'])
<div class="metrics">
@foreach($stats as $key=>$count)
<section><small>{{ $labels[$key] }}</small><strong>{{ $count }}</strong></section>
@endforeach
</div>
<div class="split">
<section>
<div class="line"><h2>Dernières candidatures</h2>
@if($role!=='admin')
<a href="{{ route($role==='student'?'student.applications':'entreprise.candidatures.index') }}">Tout voir</a>
@endif
</div>
@forelse($recentCandidatures as $item)
<div class="row"><div><b>{{ $item->offre->title }}</b><p>{{ $role==='student'?$item->offre->entreprise->name:$item->user->name }} · {{ $item->created_at->format('d/m/Y') }}</p></div>
@include('partials.status')
</div>
@empty
<p>Vous n’avez pas encore de candidature.</p>
@endforelse
</section>
<section>
<div class="line"><h2>{{ $role==='entreprise'?'Mes missions':'Offres récentes' }}</h2><a href="{{ route('offres.index') }}">Catalogue</a></div>
@forelse($recentOffers as $offer)
<div class="row"><div><a href="{{ route('offres.index',['q'=>mb_substr($offer->title,0,100)]) }}">{{ $offer->title }}</a><p>{{ $offer->entreprise->name }} · {{ $offer->location }}</p></div></div>
@empty
<p>Aucune offre pour le moment.</p>
@endforelse
@if($role==='entreprise' && !config('stagio.demo'))
<a class="btn" href="{{ route('offres.create') }}">Créer une offre</a>
@endif
</section>
</div>
@if($role==='admin')
<section><h2>Dernières inscriptions</h2>
@foreach($recentUsers as $person)
<div class="row"><b>{{ $person->name }}</b>{{ ['student'=>'Étudiant','entreprise'=>'Entreprise','admin'=>'Administrateur'][$person->role] }}</div>
@endforeach
</section>
@endif
@endsection
