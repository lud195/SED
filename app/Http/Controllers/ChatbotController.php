<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\UserController; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; 

class ChatbotController extends Controller
{
    protected $userController;

    public function __construct()
    {
        $this->userController = new UserController();
    }

    public function handle(Request $request)
    {
        try {
            $message = strtolower(trim($request->input('message')));
            $response = '';
            
            $state = $request->session()->get('chatbot_state');

            if ($state == 'awaiting_dni') {
                $response = $this->findVotingPlace($message, $request);
            } else {
                
                $user = Auth::user(); // Obtenemos el usuario logueado

                switch ($message) {
                    case 'hola':
                    case 'menu':
                    case 'saludar':
                        $response = '¡Hola! 👋 Soy tu asistente de votación. ¿Cómo puedo ayudarte?';
                        break;
                    
                    case '¿en qué mesa voto?':
                        if ($user && isset($user['mesa']) && $user['mesa'] !== null) {
                            $response = "¡Hola "."!".ucwords(strtolower($user['nombre']))."! Tu mesa asignada es la **Mesa " . $user['mesa'] . "**. Es la misma que ves en la tarjeta 'Tus Datos'.";
                        } else {
                            $response = 'Parece que no has iniciado sesión o no tienes mesa. Para buscar en el padrón, por favor ingresa tu número de DNI.';
                            $request->session()->put('chatbot_state', 'awaiting_dni');
                        }
                        break;

                    case '¿cómo votar?':
                        $response = 'Es simple: 1. Revisa tus datos. 2. Selecciona tu candidato. 3. Confirma tu voto. ¡Listo!';
                        break;

                    // --- ¡NUEVA FUNCIÓN AÑADIDA! ---
                    case '¿ya voté?':
                        // NOTA: Tu 'VotoController' debe guardar 'ya_voto' => true
                        // en la sesión (Auth::user()) cuando el voto se confirma.
                        if ($user && isset($user['ya_voto']) && $user['ya_voto'] === true) {
                            $response = "¡Sí! Veo en el sistema que ya emitiste tu voto. ¡Gracias por participar!";
                        } else {
                            $response = "Aún no registramos tu voto. Puedes hacerlo desde el botón 'Empezar a Votar' (cuando la votación esté habilitada).";
                        }
                        break;

                    // --- ¡NUEVA FUNCIÓN AÑADIDA! ---
                    case 'info candidatos':
                    case '¿quiénes son los candidatos?':
                        // Puedes cambiar esto por los nombres reales
                        $response = "Se presentan dos listas: <br>
                                     <strong>Lista A:</strong> (Nombre del candidato A) <br>
                                     <strong>Lista B:</strong> (Nombre del candidato B) <br>
                                     Puedes ver sus propuestas en la sección 'Votar'.";
                        break;

                    // --- ¡NUEVA FUNCIÓN AÑADIDA! ---
                    case 'horarios':
                    case '¿cuándo se puede votar?':
                        // Saco las fechas de tu JS de inicio.blade.php
                        $response = "La votación está habilitada desde el 18/10/2025 a las 09:00 hs hasta el 20/10/2025 a las 20:00 hs.";
                        break;

                    case 'gracias':
                        $response = '¡De nada! Un placer ayudarte.';
                        break;

                    default:
                        $response = 'No entendí esa consulta. Puedes elegir una de las opciones o escribir "menu".';
                        break;
                }
            }

            return response()->json(['reply' => $response]);

        } catch (\Exception $e) {
            Log::error('Error en ChatbotController: ' . $e->getMessage() . ' en línea ' . $e->getLine());
            return response()->json(['reply' => 'Lo siento, hubo un error interno. Ya estamos trabajando en ello.'], 500);
        }
    }

    /**
     * Esta función AHORA solo se usará si el usuario NO está logueado
     * e ingresa un DNI manualmente.
     */
    private function findVotingPlace($dni, Request $request)
    {
        if (!is_numeric($dni)) {
            $request->session()->put('chatbot_state', 'awaiting_dni');
            return 'Por favor, ingresa un número de DNI válido (solo números).';
        }

        $users = $this->userController->getUsersArray();
        $foundUser = null;

        foreach ($users as $user) {
            if (isset($user['dni']) && $user['dni'] == $dni) {
                $foundUser = $user;
                break;
            }
        }

        if ($foundUser) {
            if ($foundUser['mesa'] !== null) {
                $reply = "Según el padrón general, el DNI " . $dni . " vota en la **Mesa " . $foundUser['mesa'] . "**. (Nombre: " . $foundUser['nombre'] . ")";
            } else {
                $reply = "El DNI " . $dni . " (" . $foundUser['nombre'] . ") está en el padrón, pero no tiene una mesa asignada en la lista estática.";
            }
            $request->session()->forget('chatbot_state');
            return $reply;
            
        } else {
            $request->session()->put('chatbot_state', 'awaiting_dni');
            return 'No encontramos ese DNI en el padrón general. Por favor, verifica el número.';
        }
    }
}

