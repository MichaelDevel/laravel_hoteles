<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReservaController extends Controller
{
    public function create()
    {
        return view('reserva');
    }

    public function store(Request $request)
    {
        $response = Http::post(
            'https://jsonplaceholder.typicode.com/posts',
            [
                'title' => $request->hotel,
                'body' => 'Reserva para ' . $request->personas . ' personas'
            ]
        );

        return back()->with(
            'success',
            'Reserva registrada correctamente'
        );
    }
}