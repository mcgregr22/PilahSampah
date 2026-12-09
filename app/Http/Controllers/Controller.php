<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Identitas peserta anonim berbasis sesi browser (tanpa login atau daftar akun).
     */
    protected function participantId(Request $request): string
    {
        if (! $request->session()->has('participant_id')) {
            $request->session()->put('participant_id', (string) Str::uuid());
        }

        return (string) $request->session()->get('participant_id');
    }
}
