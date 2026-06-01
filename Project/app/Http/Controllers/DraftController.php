<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Event;

class DraftController extends Controller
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
            ->where('status','Draft')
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

        return view('events.events', compact('events', 'sort', 'order'));
    }

    public function create()
    {
        return view('drafts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'event_date' => 'required|date',
            'type' => 'nullable|string|max:100',
            'profit_loss' => 'nullable|numeric',
            'idea_from' => 'nullable|string|max:255',
        ]);

        DB::table('events')->insert([
            'name' => $data['name'],
            'location' => $data['location'] ?? null,
            'event_date' => $data['event_date'],
            'type' => $data['type'] ?? null,
            'profit_loss' => $data['profit_loss'] ?? 0,
            'idea_from' => $data['idea_from'] ?? null,
            'status' => "Draft",
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('drafts.index')->with('success', 'draft aangemaakt.');
    }
}