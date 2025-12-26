<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'message' => 'nullable|string|max:1000',
        ]);

        $reservation = Reservation::create($validated);

        return redirect()->route('home')
            ->with('success', 'Votre demande de réservation a été envoyée avec succès ! Nous vous contactons bientôt.');
    }
}
