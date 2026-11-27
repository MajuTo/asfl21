@extends('layouts.admin')
@section('admin-content')
    {{ Aire::open()->multipart()->route('admin.partner.update', $partner->id)->put() }}
        {{ Aire::bind($partner) }}
        {{ Aire::input('partnerName', 'Nom')->placeholder("Nom du lien...")->required() }}
        {{ Aire::input('contact', 'Contact')->placeholder("Contact...") }}
        {{ Aire::file('logo_file', 'Logo')->placeholder("Logo du partenaire...") }}
        {{ Aire::checkbox('delete_logo', 'Effacer le logo') }}
        {{ Aire::submit('Enregistrer')->addClass('float-end btn-pink') }}
    {{ Aire::close() }}
    @if($partner->logo)
        <img src="{{ asset($partner->logo) }}" alt="Logo de {{ $partner->partnerName }}" class="admin_logo_edit">
    @endif
@endsection
