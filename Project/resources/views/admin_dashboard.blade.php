{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Welkom, {{ auth()->user()->name ?? 'user' }}.</p>
    <p> Dit is het admin dashboard, hier kunnen admins een overzicht vinden van alle events en drafts. </p>
@endsection