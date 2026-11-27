@extends('layouts.admin')
@section('admin-content')
    {{ Aire::open()->route('admin.activity.store') }}
        {{ Aire::bind($activity) }}
        {{ Aire::input('activityName', 'Nom')->placeholder("Nom de l'activité...")->required() }}
        {{ Aire::textarea('activityDesc', 'Description')->placeholder("Description de l'activité...")->required() }}
        {{ Aire::submit('Ajouter')->addClass('float-end btn-pink') }}
    {{ Aire::close() }}
@endsection
