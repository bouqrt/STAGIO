<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Stagio — Stages et alternances</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#fafbff;color:#10274e;font:1rem/1.6 system-ui,sans-serif}
nav,main,footer{width:min(1110px,90%);margin:auto}
nav,.actions{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
nav{padding:1.5rem 0;border-bottom:1px solid #d6dfee}
.logo{font-size:1.55rem;letter-spacing:-.06em;font-weight:850}
.logo span{color:#4543ce}
a{color:#3738b5;font-weight:650;text-underline-offset:.25em}
a:focus-visible{outline:3px solid #6366f1;outline-offset:5px}
main{display:grid;align-items:center;gap:3rem;padding:clamp(3rem,8vw,7rem) 0}
h1{font-size:clamp(2.55rem,5.3vw,4.8rem);letter-spacing:-.055em;line-height:1.05;margin:.35em 0}
p{color:#455675;max-width:48ch;font-size:1.09rem}
small{color:#4543ce;text-transform:uppercase;letter-spacing:.12em;font-weight:750}
.actions{justify-content:flex-start;margin-top:2rem}
.primary{padding:.85rem 1.35rem;background:#3637bd;color:white;text-decoration:none;border-radius:7px;transition:background .2s}
.primary:hover{background:#242482}
aside{background:#10274e;color:white;border-radius:16px;padding:clamp(1.4rem,3vw,2.6rem)}
aside h2{margin:0 0 1.6rem;font-size:1.5rem}
ol{list-style:none;padding:0;margin:0}
li{display:grid;grid-template-columns:2rem 1fr;gap:1rem;align-items:baseline;border-top:1px solid #344b71;padding:1.2rem 0}
li b{color:#b2bcff;font-variant-numeric:tabular-nums}
li span{display:block;color:#d1dcf1;font-size:.95rem;margin-top:.25rem}
footer{border-top:1px solid #d6dfee;padding:2rem 0}
footer p{max-width:75ch}
@media(min-width:850px){main{grid-template-columns:1.25fr 1fr}}
</style>
</head>
<body>
<nav aria-label="Navigation principale">
<div class="logo">Stagio<span>.</span></div>
@if(config('stagio.demo') && auth()->guest())
<a href="#demo">Accès démo</a>
@elseif(auth()->check())
<a href="{{ route('dashboard') }}">Mon tableau de bord</a>
@else
<a href="{{ route('login') }}">Se connecter</a>
@endif
</nav>
<main>
<section>
<small>Stages et alternances</small>
<h1>Trouvez votre prochaine mission.</h1>
<p>Choisissez un métier, une ville et un contrat. Envoyez votre CV à l’entreprise et suivez sa réponse sur Stagio.</p>
<div class="actions" id="demo">
@if(config('stagio.demo') && auth()->guest())
<form method="post" action="{{ route('demo.start','student') }}">@csrf<button class="primary" style="border:0;font:inherit;cursor:pointer">Découvrir la démo</button></form>
<a href="#entreprises">Je recrute</a>
<small>Données fictives · Lecture seule</small>
@elseif(auth()->check())
<a class="primary" href="{{ route('offres.index') }}">Voir les offres</a>
@if(config('stagio.demo'))
<form method="post" action="{{ route('demo.start',auth()->user()->role==='student'?'entreprise':'student') }}">@csrf<button class="primary">Changer de profil</button></form>
@endif
@else
<a class="primary" href="{{ route('register') }}">Créer mon compte</a>
<a href="#entreprises">Je recrute</a>
@endif
</div>
</section>
<aside>
<h2>Votre parcours en trois étapes</h2>
<ol>
<li><b>01</b><div>Affinez votre recherche<span>Filtrez les offres selon vos critères.</span></div></li>
<li><b>02</b><div>Envoyez votre candidature<span>Joignez un CV adapté à la mission.</span></div></li>
<li><b>03</b><div>Suivez les décisions<span>Consultez vos candidatures en attente, acceptées ou refusées.</span></div></li>
</ol>
</aside>
</main>
<footer id="entreprises">
<strong>Vous recrutez des stagiaires ?</strong>
<p>Présentez votre entreprise, publiez vos missions et consultez les CV reçus depuis votre espace de recrutement.</p>
@if(config('stagio.demo') && auth()->guest())
<form method="post" action="{{ route('demo.start','entreprise') }}">@csrf<button class="primary" style="border:0;font:inherit;cursor:pointer">Explorer l’espace entreprise</button></form>
@elseif(auth()->guest())
<a href="{{ route('register') }}">Créer un compte entreprise</a>
@endif
</footer>
</body>
</html>
