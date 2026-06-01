{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Welkom, {{ auth()->user()->name ?? 'user' }}.</p>
    <p>Hier kun je een overzicht vinden van al je drafts.</p>

    @include('partials.draft_table')
@endsection