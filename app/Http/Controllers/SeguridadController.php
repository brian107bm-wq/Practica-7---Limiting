<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SeguridadController extends Controller
{
    public function index()
    {
        $ejemplos = [

            // Vulnerable
            'vulnerable' =>
                DB::raw("SELECT * FROM users WHERE email = '$email'"),

            // Seguro (ejemplos para la práctica)
            'seguro1' =>
                "User::where('email', \$email)->first();",

            'seguro2' =>
                "DB::select('SELECT * FROM orders WHERE id = ?', [\$id]);",

            'seguro3' =>
                "Producto::whereRaw('nombre = ?', [\$nombre])->get();",

        ];

        return view('sqlinjection', compact('ejemplos'));
    }
}