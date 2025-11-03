<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function show()
    {
        return view('form');
    }

    public function submit(Request $request)
    {
        // Validate input
        $data = $request->validate([
            'message' => 'required|string|max:500',
        ]);

        // You could save to DB here if needed
        // Example: Feedback::create($data);

        // Trigger BotMan on next page load
        session()->flash('botman_trigger', true);

        return redirect()->route('dashboard');
    }
}