<?php

namespace App\Http\Controllers;

class HotelController extends Controller
{
    public function index()
    {
        $json = file_get_contents(
            storage_path('app/hoteles.json')
        );

        $hoteles = json_decode($json, true);

        return view('hoteles.index', compact('hoteles'));
    }
}