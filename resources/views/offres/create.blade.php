@extends('layouts.app')
@section('title', isset($offre)?'Modifier une offre':'Créer une offre')
@section('content')
<section><form class="grid" method="post" action="{{ isset($offre)?route('offres.update',$offre):route('offres.store') }}" >
@csrf

@isset($offre) @method('PUT') @endisset
<label>Intitulé<input name="title" type="text" required value="{{ old('title',$offre->title ?? '') }}">@error('title')<span class="error">{{ $message }}</span>@enderror</label>
<label>Lieu<input name="location" type="text" required value="{{ old('location',$offre->location ?? '') }}">@error('location')<span class="error">{{ $message }}</span>@enderror</label>
<label>Contrat<select name="type"><option value="stage">Stage</option><option value="alternance" @selected(old('type',$offre->type ?? '')==='alternance')>Alternance</option></select></label>
<label>Mission<textarea required maxlength="10000" name="description">{{ old('description',$offre->description ?? '') }}</textarea></label>
<label>Visibilité<select name="is_published"><option value="1">Publiée</option><option value="0" @selected(!old('is_published',$offre->is_published ?? true))>Brouillon ou offre suspendue</option></select></label>
<button>Enregistrer</button>
</form></section>
@endsection
