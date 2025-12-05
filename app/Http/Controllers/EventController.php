<?php

namespace App\Http\Controllers;

use App\Enums\EventType;
use App\Models\Event;
use App\Models\Organiser;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $events = Event::with('organiser')->paginate(10);
        return view('events.index',compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $organisers = Organiser::all();
        $types = EventType::cases();
        return view('events.create',compact('organisers','types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|min:20',
            'type' => 'required',
            'organiser_id' => 'required',
            'date' => 'required',
        ]);
        Event::create($request->all());
        return redirect()->route('events.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
        return view('events.show',compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
        $organisers = Organiser::all();
        $types = EventType::cases();
        return view('events.edit',compact('organisers','types','event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        //
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|min:20',
            'type' => 'required',
            'organiser_id' => 'required',
            'date' => 'required',
        ]);
        $event->update($request->all());
        return redirect()->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        //$
        $event->delete();
        return redirect()->route('events.index');
    }
}
