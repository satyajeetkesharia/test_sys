<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Survey;
use Illuminate\Http\Request;

class NEventController extends Controller
{
    /**
     * Display all events
     */
    public function index()
    {  
        $events = Event::withCount('registrations')
            ->latest()
            ->get();

        return view('events.index', compact('events'));
    }



    /**
     * Show create event form
     */
    public function create()
    {
        $surveys = Survey::all();

        return view('events.create', compact('surveys'));
    }

    /**
     * Save event
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_name' => 'required|max:255',
            'event_date' => 'required|date',
            'event_type' => 'required|in:Online,Offline',
        ]);

        Event::create([
            'event_name' => $request->event_name,
            'event_date' => $request->event_date,
            'event_type' => $request->event_type,

            // If no survey selected, generate random survey id
            'survey_id' => $request->survey_id ?: rand(1, 1000),
        ]);

        return redirect('/events')
            ->with('success', 'Event created successfully.');
    }

    /**
     * Show single event
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);

        return view('events.show', compact('event'));
    }

    /**
     * Edit event
     */
    public function edit($id)
    {
        $event = Event::findOrFail($id);

        $surveys = Survey::all();

        return view(
            'events.edit',
            compact('event', 'surveys')
        );
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'event_name' => 'required|max:255',
            'event_date' => 'required|date',
            'event_type' => 'required|in:Online,Offline',
        ]);

        $event->update([
            'event_name' => $request->event_name,
            'event_date' => $request->event_date,
            'event_type' => $request->event_type,
            'survey_id' => $request->survey_id,
        ]);

        return redirect('/events')
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Delete event
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        $event->delete();

        return redirect('/events')
            ->with('success', 'Event deleted successfully.');
    }
}