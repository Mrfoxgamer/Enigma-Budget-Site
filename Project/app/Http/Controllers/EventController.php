<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $sortMap = [
            'name' => 'name',
            'location' => 'location',
            'date' => 'event_date',
            'type' => 'type',
            'profit_loss' => 'profit_loss',
            'idea' => 'idea_from',
        ];

        $sort = $request->string('sort')->toString() ?: 'date';
        $order = $request->string('order')->toString() === 'asc' ? 'asc' : 'desc';

        $events = Event::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('idea_from', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', 'like', '%' . $request->string('type')->toString() . '%');
            })
            ->orderBy($sortMap[$sort] ?? 'event_date', $order)
            ->paginate(10)
            ->withQueryString();

        return view('events', compact('events', 'sort', 'order'));
    }
}