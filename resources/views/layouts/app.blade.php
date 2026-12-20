<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · Stagio</title>
<link href="{{ asset('workspace.css') }}" rel="stylesheet">
</head>
<body>
<header class="bar"><nav aria-label="Navigation principale">
<a class="brand" href="{{ url('/') }}">Stagio<span>.</span></a>
@auth
@php($role=auth()->user()->role)
<div class="links" id="navigation">
@foreach(['dashboard'=>'Vue d’ensemble','offres.index'=>$role==='entreprise'?'Mes offres':'Offres'] + match($role){'student'=>['student.applications'=>'Mes candidatures'],'entreprise'=>['entreprise.candidatures.index'=>'Candidatures','entreprise.create'=>'Entreprise'],default=>[]} + ['profile.edit'=>'Mon compte'] as $route=>$label)
<a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<form method="post" action="{{ route('logout') }}">@csrf<button class="quiet">Déconnexion</button></form>
</div>
@else
<a href="{{ url('/') }}">Accueil</a>
@endauth
</nav></header>
<main class="{{ auth()->guest()?'narrow':'' }}">
@if(config('stagio.demo'))
<div class="notice">Démonstration · Données fictives en lecture seule. <a href="/">Changer de profil</a></div>
@endif
@auth
<small>{{ ['entreprise'=>'Recrutement','student'=>'Espace étudiant','admin'=>'Administration'][$role] ?? 'Mon espace' }} / {{ auth()->user()->name }}</small>
@endauth
<h1>@yield('title')</h1>
@if(session('success') || session('status'))
<div role="status" class="notice">{{ session('success') ?? (['profile-updated'=>'Profil enregistré.','password-updated'=>'Mot de passe modifié.','verification-link-sent'=>'Lien envoyé.'][session('status')] ?? 'Demande enregistrée.') }}</div>
@endif
@if(session('error') || $errors->any() || $errors->userDeletion->any() || $errors->updatePassword->any())
<div role="alert" class="danger">{{ session('error') ?? ($errors->first() ?: 'Vérifiez votre mot de passe.') }}</div>
@endif
@yield('content')
</main>
<script>
document.addEventListener('submit',event=>{
 const f=event.target
 if(f.dataset.confirm&&!confirm(f.dataset.confirm)){event.preventDefault();return}
 f.setAttribute('aria-busy','true')
})
window.addEventListener('pageshow',()=>document.querySelectorAll('[aria-busy]').forEach(f=>f.removeAttribute('aria-busy')))
</script>
</body></html>
