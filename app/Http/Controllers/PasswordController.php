<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function reset(Request $request)
    {
        return response()->json([
            'mensaje' => 'Solicitud de recuperación recibida.'
        ]);
    }
}