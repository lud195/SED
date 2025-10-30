<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SED - Sistema Electoral Digital</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-celeste: #0099e6; 
            --dark-celeste: #0077c2; 
            --light-celeste: #d9f0ff; 
            --background-gradient-start: #0056b3; /* Un azul más oscuro para el gradiente */
            --background-gradient-end: #00bcd4;   /* Un azul cian para el gradiente */
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            text-align: center;
            overflow: hidden; /* Para que el background animado no cree scroll */
            
            /* --- ¡NUEVO FONDO "AURA" ANIMADO! --- */
            /* Fondo base azul oscuro */
            background-color: #003366; 
            /* Capas de gradientes radiales (las "auras") */
            background-image: 
                radial-gradient(circle at 15% 85%, var(--background-gradient-end) 0%, transparent 50%),
                radial-gradient(circle at 85% 20%, var(--background-gradient-start) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, var(--primary-celeste) 0%, transparent 40%);
            
            background-size: 300% 300%; /* Fondo grande para que se mueva */
            animation: gradientAnimation 20s ease infinite; /* Animación más lenta */
        }

        @keyframes gradientAnimation {
            /* Ahora se mueve en diagonal */
            0%   { background-position: 0% 0%; }
            50%  { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        .container {
            position: relative;
            z-index: 10;
            padding: 2rem;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.1;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        p {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 2.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        /* Botón "Empezar" con efecto de aura (sin cambios) */
        .btn-empezar {
            padding: 1.2rem 3rem;
            font-size: 1.4rem;
            font-weight: 700;
            border-radius: 50px; /* Botón ovalado */
            border: none;
            background: linear-gradient(90deg, #00bfff, #007bff); /* Un gradiente vibrante */
            color: white;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            text-decoration: none; /* Quita el subrayado del link */
            display: inline-block; /* Para que el aura funcione bien */
            box-shadow: 0 0 15px rgba(0, 191, 255, 0.5); /* Sombra inicial */
            
            /* Animación del Aura */
            animation: pulseAura 2s infinite cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .btn-empezar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 191, 255, 0.8);
        }

        @keyframes pulseAura {
            0% {
                box-shadow: 0 0 15px rgba(0, 191, 255, 0.5);
            }
            50% {
                box-shadow: 0 0 35px rgba(0, 191, 255, 0.9);
            }
            100% {
                box-shadow: 0 0 15px rgba(0, 191, 255, 0.5);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            h1 { font-size: 2.5rem; }
            p { font-size: 1.2rem; }
            .btn-empezar { 
                padding: 1rem 2rem; 
                font-size: 1.2rem; 
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>SED - Sistema Electoral Digital</h1>
        <p>Bienvenido</p>
        <a href="{{ route('welcome') }}" class="btn-empezar">Empezar</a>
    </div>
</body>
</html>

