@extends('layouts.app')
@section('title', 'Profil entreprise')
@section('content')
@if(config('stagio.demo'))
<section><h2>{{ $entreprise->name }}</h2><p>{{ $entreprise->address }}</p><p>{{ $entreprise->description }}</p></section>
@else
<section><form class="grid" method="post" action="{{ route('entreprise.store') }}" >
@csrf

<label>Raison sociale<input name="name" type="text" required value="{{ old('name',$entreprise?->name) }}">@error('name')<span class="error">{{ $message }}</span>@enderror</label>
<label>Adresse e-mail<input name="email" type="email" required value="{{ old('email',$entreprise?->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
<label>Adresse<input name="address" type="text"  value="{{ old('address',$entreprise?->address) }}">@error('address')<span class="error">{{ $message }}</span>@enderror</label>
<label>Téléphone<input name="phone" type="text"  value="{{ old('phone',$entreprise?->phone) }}">@error('phone')<span class="error">{{ $message }}</span>@enderror</label><label>Présentation<textarea name="description">{{ old('description',$entreprise?->description) }}</textarea></label>
<button>Enregistrer le profil</button>
</form></section>
@endif
@endsection
