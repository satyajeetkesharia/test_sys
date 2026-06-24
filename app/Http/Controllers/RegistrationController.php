<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{


    

    public function create($eventId)
    {
        $event = Event::findOrFail($eventId);

        return view('registrations.create', compact('event'));
    }

    public function register(Request $request, $eventId)
    {
        $participant = Participant::create([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        EventRegistration::create([
            'event_id'       => $eventId,
            'participant_id' => $participant->id,
            'registered_at'  => now(),
        ]);

        return redirect('/events')
            ->with('success', 'Registered Successfully');
    }

    public function checkIn($id)
    {
        $registration = EventRegistration::findOrFail($id);

        $registration->update([
            'checked_in' => 1
        ]);

        return back();
    }

    public function checkOut($id)
    {
        $registration = EventRegistration::findOrFail($id);

        $registration->update([
            'checked_out' => 1
        ]);

        return back();
    }


//ssssssssssssssssssssssssssss  remove it
    public function index($eventId)
    {
        $event = \App\Models\Event::findOrFail($eventId);

        $registrations = \App\Models\EventRegistration::with('participant')
            ->where('event_id', $eventId)
            ->get();

        return view(
            'registrations.index',
            compact('event', 'registrations')
        );
    }





}