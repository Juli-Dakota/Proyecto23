<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. INICIALIZACIÓN DE SEGURIDAD (Garantiza que $message exista)
        $message = "Error en la carga. Revisa el código de Carbon."; 

        // 2. Lógica de Carbon
        try {
            $today = Carbon::now(); 
            $birthday = Carbon::create($today->year, 11, 23);
            
            if ($today->isSameDay($birthday)) {
                $message = '🎉 ¡FELIZ CUMPLEAÑOS, MI AMOR! 🎉';
            } elseif ($today->greaterThan($birthday)) {
                $message = '✨ ¡El festejo continúa! ✨';
            } else {
                // Código Corregido (sin decimales)
                $daysLeft = ceil($today->diffInDays($birthday));
                $message = " ¡Faltan solo {$daysLeft} días para tu cumpleaños! ";
            }
        } catch (\Exception $e) {
            // Si falla, se queda el mensaje de seguridad.
        }

        return view('welcome', compact('message')); 
    }
}