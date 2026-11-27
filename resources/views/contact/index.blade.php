@section('title')
    <title>ASFL21, Contactez l'Association des Sages-Femmes Libérales de Côte d'Or</title>
@endsection
@extends('layouts.index')
@section('content')
    <!-- Page Title -->
    <h1>Contactez nous</h1>

    <address id="contact-add">
        <span class="contact-name">Association des Sages-Femmes Libérales de Côte d'Or</span>
        <span class="numbers">27 A Boulevard des Bourroches, 21000 DIJON</span>
        <span>Tél : <a class="numbers" href="tel:+33611102704">06 11 10 27 04</a></span>
    </address>

    <!-- Contact Us -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div id="contact-add-form">
                {{ Aire::open()->route('sendcontact') }}
                    {{ Aire::input('name', 'Votre nom*')->placeholder('Votre nom ...')->required() }}
                    {{ Aire::email('email', 'Votre email*')->placeholder('Votre email ...')->required() }}
                    {{ Aire::input('subject', 'Votre sujet*')->placeholder('Votre sujet ...')->required() }}
                    {{ Aire::textarea('message', 'Votre message*')->placeholder('Votre message ...')->required() }}
                    {{ Aire::checkbox('pro', 'Je suis un professionnel') }}
                    <x-captcha />
                    <x-honeypot />
                    {{ Aire::submit('Envoyer')->addClass('float-end btn btn-pink') }}
                {{ Aire::close() }}
            </div>
        </div>
        {{-- À droite du formulaire sur grand écran, en dessous sur mobile/tablette --}}
        <div class="col-lg-5">
            <div class="map" id="contact-map"></div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function initialize() {
          let myLatlng = new google.maps.LatLng(47.30695956607417, 5.019860923828873);
          let mapOptions = {
            zoom: 15,
            center: myLatlng
          }
          let map = new google.maps.Map(document.getElementById('contact-map'), mapOptions);

          new google.maps.Marker({
              position: myLatlng,
              map: map,
              title: 'ASFL21'
          });
        }

        google.maps.event.addDomListener(window, 'load', initialize);
    </script>
@endsection
