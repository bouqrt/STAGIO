@extends('layouts.app')
@section('title', 'Vérifier votre adresse')
@section('content')
<section><form class="grid" method="post" action="{{ route('verification.send') }}" >
@csrf

<p>Ouvrez le lien reçu par e-mail pour vérifier votre adresse.</p>
<button>Renvoyer le lien</button>
</form></section>
@endsection
