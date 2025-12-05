<?php

namespace App\Http\Controllers;

use App\Models\Organiser;
use Illuminate\Http\Request;

class OrganiserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $organisers = Organiser::paginate(10);
        return view('organisers.index',compact('organisers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('organisers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'fullName'=>'required|string',
            'email'=>'required|email',
            'phoneNumber'=>'required|string|unique:organisers,phoneNumber'
        ]);
        Organiser::create($request->all());
        return redirect()->route('organisers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Organiser $organiser)
    {
        //
        $events = $organiser->events()->paginate(10);
        return view('organisers.show',compact('organiser','events'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Organiser $organiser)
    {
        //
        return view('organisers.edit',compact('organiser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Organiser $organiser)
    {
        //
        $request->validate([
            'fullName' => 'required|string',
            'email' => 'required|email' ,
            'phoneNumber' => 'required|number|unique:organisers,phoneNumber',
        ]);
        $organiser->update($request->all());
        return redirect()->route('organisers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organiser $organiser)
    {
        //
        $organiser->delete();
        return redirect()->route('organisers.index');
    }
}
