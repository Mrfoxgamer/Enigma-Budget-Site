{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\Events.blade.php --}}
@extends('layouts.app')

@section('title', 'Events')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
    <link rel="stylesheet" href="{{ asset('css/event_form.css') }}">
@endpush

@section('content')
    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    @endif
    <div class="form-container">
        <h1>Nieuw Draft</h1>
        <form method="POST" action="{{ route('drafts.store') }}">
            @csrf
            <div>
                <label>Naam</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label>Locatie</label>
                <input type="text" name="location" value="{{ old('location') }}">
            </div>
            <div>
                <label>Datum</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" required>
            </div>
            <div>
                <label>Type</label>
                <input type="text" name="type" value="{{ old('type') }}">
            </div>
            <div>
                <label>Winst / Verlies</label>
                <input type="number" name="profit_loss" value="{{ old('profit_loss', 0) }}" step="0.01">
            </div>
            <div>
                <label>Idee van</label>
                <input type="text" name="idea_from" value="{{ old('idea_from') }}">
            </div>
            <button type="submit">Maak Draft</button>
        </form>
    </div>
@endsection