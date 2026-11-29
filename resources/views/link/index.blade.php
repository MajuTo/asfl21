@section('title')
    <title>ASFL21, Liens Utiles de l'association des sages-femmes libérales de côte d'or</title>
@endsection
@extends('layouts.index')
@section('content')
<section id="liensutile">
    <div class="row g-4">
        {{-- Image à côté de la liste (masquée sous 992px) --}}
        <h1>Liens utiles</h1>
        <p class="liens-intro">Des adresses de confiance pour vous accompagner avant, pendant et après votre grossesse.</p>
        <div class="col-lg-5 d-none d-lg-block">
            <img class="img-fluid rounded liensutile-img" src="{{ asset('assets/img/pregnant-collection/pregant-little-girl.jpg') }}" alt="femme enceinte avec petite fille">
        </div>
        <div class="col-lg-7">

            @if($links->isNotEmpty())
                @foreach($links as $link)
                    <div>
                        <a href="{{ $link->link }}" target="_blank" rel="noopener noreferrer">{{ $link->linkName }}</a>
                        <div class="lien-meta">
                                <span>
                                @if($link->fullAddress())
                                    <i class="fa fa-map-marker" aria-hidden="true"></i> {{ $link->fullAddress() }}
                                @endif
                                </span>
                            @if($link->formattedPhone())
                                <a href="{{ $link->phoneHref() }}"><i class="fa fa-phone" aria-hidden="true"></i> {{ $link->formattedPhone() }}</a>
                            @endif
                        </div>
                    </div>
                    @if(!$loop->last)<hr>@endif
                @endforeach
            @else
                <p class="text-center">Aucun lien pour le moment.</p>
            @endif
        </div>
    </div>
</section>
@endsection
