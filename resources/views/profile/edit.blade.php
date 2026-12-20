@extends('layouts.app')
@section('title', 'Mon compte')
@section('content')
@if(config('stagio.demo'))
<section><h2>{{ $user->name }}</h2><p>{{ $user->email }}</p></section>
@else
<div class="split">
<section><form class="grid" method="post" action="{{ route('profile.update') }}" >
@csrf
@method('PATCH')
<h2>Informations personnelles</h2><label>Nom<input name="name" type="text" required value="{{ old('name',$user->name) }}">@error('name')<span class="error">{{ $message }}</span>@enderror</label><label>Adresse e-mail<input name="email" type="email" required value="{{ old('email',$user->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
<button>Enregistrer</button>
</form></section>
<section><form class="grid" method="post" action="{{ route('password.update') }}" >
@csrf
@method('PUT')
<h2>Sécurité</h2><label>Mot de passe actuel<input name="current_password" type="password" required >@error('current_password')<span class="error">{{ $message }}</span>@enderror</label><label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label><label>Confirmer le mot de passe<input name="password_confirmation" type="password" required >@error('password_confirmation')<span class="error">{{ $message }}</span>@enderror</label>
<button>Modifier le mot de passe</button>
</form></section>
</div>
<details><summary>Fermer mon compte</summary>
<section><form class="grid" method="post" action="{{ route('profile.destroy') }}" data-confirm="Confirmer la suppression définitive de votre compte ?">
@csrf
@method('DELETE')
<p>Vos données et candidatures seront définitivement supprimées.</p><label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label>
<button>Supprimer mon compte</button>
</form></section>
</details>
@endif
@endsection
