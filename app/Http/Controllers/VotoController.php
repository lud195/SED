<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ComprobanteVotoMail;

class VotoController extends Controller
{
    // Mostrar la página de votación
    public function index()
    {
        $user = Auth::user();
        $yaVoto = (bool) ($user->ha_votado ?? false);

        return view('votar', compact('yaVoto'));
    }

    // Guardar el voto
    public function guardar(Request $request)
    {
        $user = Auth::user();

        if ($user->ha_votado) {
            return redirect()->route('inicio')->with('error', 'Ya has emitido tu voto.');
        }

        $request->validate([
            'candidato' => 'required|string'
        ]);

        // Crear el voto anónimo
        Voto::create([
            'nombre_candidato'  => $request->candidato,
            'partido_candidato' => $request->candidato
        ]);

        // Generar el comprobante único y guardar en usuario
        $numeroComprobante = 'COMP-' . strtoupper(uniqid());
        $user->ha_votado = true;
        $user->numero_comprobante = $numeroComprobante;
        $user->save();

        // Enviar comprobante por mail
        if ($user->email) {
            Mail::to($user->email)->send(new ComprobanteVotoMail($numeroComprobante));
        }

        return redirect()->route('voto.confirmado')->with('comprobante', $numeroComprobante);
    }

    // Mostrar la confirmación del voto
    public function mostrarConfirmacion()
    {
        return view('voto-confirmado');
    }

    // Mostrar el comprobante en pantalla
    public function mostrarComprobante()
    {
        $user = Auth::user();

        if (!$user->ha_votado) {
            return redirect()->route('inicio')->with('info', 'Aún no has votado. Emite tu voto para ver tu comprobante.');
        }

        $numeroComprobante = $user->numero_comprobante;

        return view('comprobante', compact('numeroComprobante'));
    }

    // Reenviar el comprobante por email
    public function enviarComprobante()
    {
        $user = Auth::user();

        if (!$user->ha_votado) {
            return back()->with('error', 'Aún no has votado. No hay comprobante para enviar.');
        }

        if (!$user->email) {
            return back()->with('error', 'No hay un correo asociado a tu cuenta.');
        }

        Mail::to($user->email)->send(new ComprobanteVotoMail($user->numero_comprobante));

        return back()->with('success', 'Comprobante enviado a tu email: ' . $user->email);
    }
}
