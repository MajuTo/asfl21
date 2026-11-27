{{-- Layout admin : hérite du layout principal (head, navigation, footer, scripts)
     et n'ajoute que sa partie propre : titre du tableau de bord + menu latéral.
     Les vues admin remplissent la section "admin-content". --}}
@extends('layouts.index')

@section('title')
    <title>ASFL21, Administration</title>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <h1>Tableau de bord Admin</h1>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            @include('admin.menu')
        </div>
        <div class="col-sm-10">
            @yield('admin-content')
        </div>
    </div>
@endsection
