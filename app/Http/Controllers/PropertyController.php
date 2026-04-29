<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function store(Request $request)
{
    Property::create([
        'user_id' => Auth::id(),
        'title' => $request->title,
        'type' => $request->type,
        'region' => $request->region,
        'area' => $request->area,
        'price' => $request->price,
        'rooms' => $request->rooms,
        'description' => $request->description,
    ]);

    return back()->with('success', 'Nyumba imeongezwa!');
}

}
