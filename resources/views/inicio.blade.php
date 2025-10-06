<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inicio - Sistema de Votación</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Estilos generales */
    body { 
        background-color: #f0f2f5; 
        font-family: Arial, sans-serif; 
    }

    /* Header */
    .header { 
        background-color: #4c4cff; 
        color: white; 
        border-radius: 0 0 20px 20px; 
        padding: 20px; 
    }

    /* Botón de usuario */
    #user-btn {
        background-color: white;
        border: 1px solid #ccc;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    /* Menú flotante del usuario */
    #user-menu a:hover, #user-menu button:hover {
        background-color: #f0f0f0;
        border-radius: 5px;
    }

    /* Cards de información */
    .info-card {
        background-color: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        transition: transform 0.2s;
    }
    .info-card:hover { transform: translateY(-5px); }
    .info-card h5 { color: #4c4cff; }
    .info-card p { color: #555; }

    /* --- INICIO ESTILOS DEL CHATBOT GEMINI (Reemplazado) --- */

    /* Estilos del Chat Flotante */
    #chatbot-card {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 90%;
        max-width: 380px;
        height: 500px; /* Altura ajustada para el chat */
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        display: none; /* Oculto por defecto */
        flex-direction: column;
        overflow: hidden;
    }

    #chat-messages {
        flex-grow: 1;
        padding: 15px;
        overflow-y: auto;
        background-color: #f9fafb;
        display: flex;
        flex-direction: column;
    }

    .message {
        max-width: 85%;
        padding: 10px 14px;
        border-radius: 18px;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .user-message {
        background-color: #4c4cff;
        color: white;
        align-self: flex-end;
        margin-left: auto;
        border-bottom-right-radius: 4px;
    }

    .bot-message {
        background-color: #e5e7eb;
        color: #374151;
        align-self: flex-start;
        margin-right: auto;
        border-bottom-left-radius: 4px;
    }

    #chatbot-btn {
        background-color: #4c4cff;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 1001;
        transition: transform 0.2s;
    }
    #chatbot-btn:hover { transform: scale(1.05); }

    /* --- FIN ESTILOS DEL CHATBOT GEMINI --- */


    /* Footer */
    footer {
        margin-top: 40px;
        text-align: center;
        color: #555;
        padding: 20px;
    }

    /* Botón principal */
    .btn-votar {
        background-color: #28a745;
        color: white;
        font-weight: bold;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .btn-votar:hover { transform: translateY(-3px); }
</style>
</head>
<body>

<!-- Header -->
<div class="header text-center">
    <div class="d-flex justify-content-between align-items-center">
        <span class="fs-3">☰</span>

        <!-- Botón de usuario -->
        <div class="position-relative">
            <button id="user-btn"><span class="fs-5">👤</span></button>
            <div id="user-menu" class="card shadow-sm p-2" style="position:absolute; top:50px; right:0; display:none; min-width:150px;">
                <a href="{{ route('perfil') }}" class="d-block p-2 text-decoration-none text-dark">Ir a tu perfil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="d-block p-2 text-dark btn btn-link w-100 text-start">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </div>

    <h4 class="mt-3">¡Hola, {{ $usuario->nombre }}!</h4>
    <p>Bienvenido al sistema de votación digital seguro y rápido.</p>
</div>

<div class="container mt-4">
    <!-- Estado del usuario -->
    <div class="card shadow-sm p-3 mb-3">
        <h5 class="mb-0">Tus datos</h5>
        <small>Email: {{ $usuario->email }}</small>
    </div>

    <!-- Cards de guía y beneficios -->
    <div class="info-card">
        <h5>🗳 Cómo votar</h5>
        <p>Selecciona tu candidato o propuesta, confirma tu voto y recibe un comprobante digital. Fácil y rápido.</p>
    </div>

    <div class="info-card">
        <h5>✅ Beneficios de usar la app</h5>
        <p>Vota desde tu dispositivo sin filas, tu voto es seguro y privado, y la app es intuitiva y confiable.</p>
        </div>

    <div class="info-card">
        <h5>🔒 Seguridad</h5>
        <p>Todos tus datos están protegidos con cifrado y medidas de seguridad avanzadas. Tu voto no puede ser alterado.</p>
    </div>

    <div class="info-card">
        <h5>💬 Soporte y ayuda</h5>
        <p>Si tienes dudas, nuestro ChatBot está disponible para guiarte en todo momento. También puedes consultar las preguntas frecuentes.</p>
    </div>

    <!-- Botón principal para votar -->
    <div class="d-grid gap-2 mt-3">
        <a href="/votar" class="btn btn-votar w-100">Empezar a Votar</a>
    </div>

    <!-- Botón para mostrar la gráfica -->
    <div class="d-grid gap-2 mt-3">
        <button id="mostrar-grafica" class="btn btn-info w-100" disabled>Ver resultados (disponible después de la votación)</button>
    </div>

    <!-- Card con la gráfica -->
    <div id="grafica-votos-card" class="card shadow-sm p-3 mt-3" style="display:none;">
        <h5>Resultados de votación</h5>
        <canvas id="graficaVotos" width="400" height="200"></canvas>
    </div>
</div>

<!-- --- INICIO COMPONENTE CHATBOT GEMINI --- -->

<!-- Botón de Chatbot Flotante -->
<div id="chatbot-btn" onclick="toggleChatbot()">
    <!-- Icono de mensaje -->
    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.42 8.42 0 0 1 7.4 8.4z"></path>
    </svg>
</div>

<!-- Chatbot Card (Modal) -->
<div id="chatbot-card">
    <!-- Encabezado del chat -->
    <div class="bg-[#4c4cff] text-white p-4 flex justify-between items-center rounded-t-lg">
        <h3 class="text-lg font-bold">Asistente de Votación (Gemini)</h3>
        <button onclick="toggleChatbot()" class="text-white hover:opacity-75">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
    
    <!-- Contenedor de mensajes -->
    <div id="chat-messages">
        <!-- Mensajes irán aquí -->
    </div>

    <!-- Entrada de texto -->
    <div class="p-4 border-t border-gray-200">
        <div id="loading-indicator" class="text-center text-sm text-gray-500 mb-2" style="display:none;">
            Cargando respuesta...
        </div>
        <!-- El formulario usa flex y clases de Tailwind, que deberían ser compatibles con Bootstrap en este contexto -->
        <form id="chat-form" class="d-flex">
            <input type="text" id="user-input" class="form-control me-2 p-3 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-[#4c4cff]" placeholder="Escribe tu pregunta sobre la votación...">
            <button type="submit" id="send-button" class="btn btn-primary bg-[#4c4cff] text-white p-3 rounded-r-lg hover:bg-indigo-600 transition duration-150">
                <!-- Icono de envío -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </form>
    </div>
</div>

<!-- --- FIN COMPONENTE CHATBOT GEMINI --- -->


<!-- Footer -->
<footer>
    <p>Soporte: soporte@votacionapp.com | Tel: 0800-123-4567</p>
    <p>© 2025 Sistema de Votación Digital. Todos los derechos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    // Toggle menú usuario
    const userBtn = document.getElementById('user-btn');
    const userMenu = document.getElementById('user-menu');
    userBtn.addEventListener('click', () => {
        userMenu.style.display = userMenu.style.display === 'none' ? 'block' : 'none';
    });


    // --- INICIO LÓGICA CHATBOT GEMINI ---

    // ------------------------------------------------------------------
    // 1. CONFIGURACIÓN DEL CHATBOT
    // ------------------------------------------------------------------

    // *** ¡CLAVE DE API INSERTADA AQUÍ! ***
    const apiKey = "AIzaSyAI1OqK8hyILZcA6Y_Th6f7y1xd9xOMGCo"; 
    
    // URL del modelo de Gemini
    const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-05-20:generateContent?key=${apiKey}`;

    // Persona del Asistente
    const systemPrompt = "Actúa como un asistente de soporte amigable para una aplicación de votación digital llamada 'Sistema de Votación Digital'. Tu objetivo es responder preguntas sobre el proceso, la seguridad, los candidatos (usa candidatos de ejemplo: Candidato A, B, C) y los requisitos. Responde de forma concisa y útil, usando un tono profesional pero accesible. Debes usar el idioma español.";

    // Elementos del DOM
    const chatMessages = document.getElementById('chat-messages');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('user-input');
    const loadingIndicator = document.getElementById('loading-indicator');
    const sendButton = document.getElementById('send-button');
    const chatbotCard = document.getElementById('chatbot-card');

    let chatHistory = [];
    let isRequestInProgress = false;

    // ------------------------------------------------------------------
    // 2. FUNCIONES DE UI Y LÓGICA
    // ------------------------------------------------------------------

    function toggleChatbot() {
        chatbotCard.style.display = chatbotCard.style.display === 'flex' ? 'none' : 'flex';
        // Mostrar mensaje de bienvenida solo si el chat se abre y está vacío
        if (chatbotCard.style.display === 'flex' && chatHistory.length === 0) {
            appendMessage("Hola, soy tu Asistente de Votación Gemini. Estoy aquí para resolver tus dudas sobre el proceso. ¿Cómo puedo ayudarte?", 'bot');
            chatHistory.push({ role: "model", parts: [{ text: "Hola, soy tu Asistente de Votación Gemini. Estoy aquí para resolver tus dudas sobre el proceso. ¿Cómo puedo ayudarte?" }] });
        }
        if (chatbotCard.style.display === 'flex') {
            input.focus();
        }
    }

    function appendMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', sender === 'user' ? 'user-message' : 'bot-message');
        
        // Función simple para manejar texto en Markdown (negritas y saltos de línea)
        const htmlText = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                             .replace(/(\n)/g, '<br>');
        
        messageDiv.innerHTML = htmlText;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight; // Scroll automático al final
    }

    // Lógica para enviar el mensaje y llamar a la API
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const userText = input.value.trim();
        if (!userText || isRequestInProgress) return;

        // Si la clave no es válida, mostramos un error directo. 
        // Ya que la clave está hardcodeada, verificamos si es la clave de ejemplo.
        if (apiKey === "TU_CLAVE_PERSONAL_AQUÍ" || apiKey === "") {
             appendMessage("Error: Por favor, inserta tu clave de API de Gemini en el código JavaScript antes de usar el chatbot.", 'bot');
             return;
        }

        // Estado de bloqueo y UI
        isRequestInProgress = true;
        input.value = '';
        input.disabled = true;
        sendButton.disabled = true;
        loadingIndicator.style.display = 'block';

        appendMessage(userText, 'user');
        
        // Agregar mensaje del usuario al historial
        chatHistory.push({ role: "user", parts: [{ text: userText }] });

        try {
            const payload = {
                contents: chatHistory,
                // Usamos Google Search para grounding, por si se pregunta algo de actualidad
                tools: [{ "google_search": {} }],
                systemInstruction: { parts: [{ text: systemPrompt }] },
            };
            
            // Función de ayuda para reintentar la llamada API (backoff exponencial)
            const fetchWithRetry = async (url, options, retries = 3) => {
                for (let i = 0; i < retries; i++) {
                    const response = await fetch(url, options);
                    if (response.ok) return response;
                    
                    if (i < retries - 1) {
                        // Espera con backoff exponencial
                        const delay = Math.pow(2, i) * 1000 + Math.random() * 500;
                        await new Promise(resolve => setTimeout(resolve, delay));
                        continue;
                    }
                    // Si falla el último reintento, lanza el error
                    throw new Error(`Error HTTP: ${response.status}`);
                }
                throw new Error("Fallo la llamada API después de varios reintentos.");
            };

            const response = await fetchWithRetry(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            const candidate = result.candidates?.[0];
            let botResponseText = "Lo siento, no pude obtener una respuesta de mi sistema. Esto suele ocurrir si la clave de API no está habilitada en Google Cloud. ¿Puedes reformular la pregunta?";

            if (candidate && candidate.content?.parts?.[0]?.text) {
                botResponseText = candidate.content.parts[0].text;
            }

            appendMessage(botResponseText, 'bot');
            
            // Agregar la respuesta del bot al historial para contexto futuro
            chatHistory.push({ role: "model", parts: [{ text: botResponseText }] });

        } catch (error) {
            console.error("Error al comunicarse con la API de Gemini:", error);
            // Mensaje de error general, ya que los errores 400/403 suelen ser por la clave/habilitación
            appendMessage("Hubo un error de conexión con el servidor. Por favor, revisa tu clave de API y la habilitación de la API de Generative Language en Google Cloud.", 'bot');
        } finally {
            // Revertir estado de bloqueo y UI
            isRequestInProgress = false;
            input.disabled = false;
            sendButton.disabled = false;
            loadingIndicator.style.display = 'none';
            input.focus();
        }
    });

    // Iniciar con el chat oculto
    window.onload = () => {
        // Aseguramos que toggleChatbot exista si alguien hace click antes de que se cargue todo
    };

    // --- FIN LÓGICA CHATBOT GEMINI ---


    // Registrar plugin de Chart.js
    Chart.register(ChartDataLabels);

    // Datos de ejemplo para la gráfica
    const datosVotos = {
        labels: ['Candidato A', 'Candidato B', 'Candidato C'],
        datasets: [{
            label: 'Cantidad de votos',
            data: [12, 19, 7],
            backgroundColor: [
                'rgba(76, 76, 255, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)'
            ],
            borderColor: [
                'rgba(76, 76, 255, 1)',
                'rgba(40, 167, 69, 1)',
                'rgba(255, 193, 7, 1)'
            ],
            borderWidth: 2,
            borderRadius: 6
        }]
    };

    const config = {
        type: 'bar',
        data: datosVotos,
        options: {
            responsive: true,
            animation: { duration: 1500, easing: 'easeOutBounce' },
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Resultados de votación', font: { size: 18 } },
                tooltip: { enabled: true },
                datalabels: { anchor: 'end', align: 'top', color: '#000', font: { weight: 'bold' }, formatter: v => v }
            },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 5 }, grid: { color: '#ddd' } }, x: { grid: { display: false } } }
        },
        plugins: [ChartDataLabels]
    };

    // Crear gráfica
    const graficaVotos = new Chart(document.getElementById('graficaVotos'), config);

    // Mostrar botón de resultados
    const votacionFinalizada = true; // cambiar en producción
    const botonGrafica = document.getElementById('mostrar-grafica');
    if (votacionFinalizada) botonGrafica.disabled = false;

    botonGrafica.addEventListener('click', () => {
        const card = document.getElementById('grafica-votos-card');
        card.style.display = card.style.display === 'none' ? 'block' : 'none';
    });
</script>
</body>
</html>
