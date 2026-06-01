{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\Events.blade.php --}}
@extends('layouts.app')

@section('title', 'Events')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
@endpush

@section('content')
    <h1>Events</h1>
    <p>Overzicht van alle events.</p>

    <div class="events-toolbar">
        <form method="GET" action="{{ url('/events') }}" class="events-filters">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Zoek naam, locatie of idee">
            <input type="text" name="type" value="{{ request('type') }}" placeholder="Filter type">

            <select name="sort">
                <option value="date" @selected(request('sort', 'date') === 'date')>Datum</option>
                <option value="name" @selected(request('sort') === 'name')>Naam</option>
                <option value="location" @selected(request('sort') === 'location')>Locatie</option>
                <option value="type" @selected(request('sort') === 'type')>Type</option>
                <option value="profit_loss" @selected(request('sort') === 'profit_loss')>Winst/verlies</option>
                <option value="idea" @selected(request('sort') === 'idea')>Idee van</option>
            </select>

            <select name="order">
                <option value="desc" @selected(request('order', 'desc') === 'desc')>Aflopend</option>
                <option value="asc" @selected(request('order') === 'asc')>Oplopend</option>
            </select>

            <button type="submit">Filter</button>
            <a href="{{ url('/events') }}" class="button">Reset</a>
        </form>
        <div >
            <a class="button" href="{{ url('/events/create') }}">Nieuw event</a>
        </div>
    </div>

    @include('partials.event_table')
@endsection