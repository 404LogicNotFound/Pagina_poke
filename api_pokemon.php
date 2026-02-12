<?php
/**
 * Página de consumo de API REST pública - PokéAPI
 *
 * Esta página consume la API pública de PokéAPI (https://pokeapi.co/)
 * para mostrar información sobre Pokémon en una interfaz visual atractiva.
 * Las funciones de acceso a la API se importan desde tarea.php
 *
 * @author JMMM
 * @version 1.0
 */

require_once 'tarea.php';

/**
 * Devuelve el color de fondo según el tipo del Pokémon.
 *
 * @param string $tipo Nombre del tipo en inglés.
 * @return string Código de color hexadecimal.
 */
function colorPorTipo($tipo) {
    $colores = [
        'fire' => '#F08030', 'water' => '#6890F0', 'grass' => '#78C850',
        'electric' => '#F8D030', 'ice' => '#98D8D8', 'fighting' => '#C03028',
        'poison' => '#A040A0', 'ground' => '#E0C068', 'flying' => '#A890F0',
        'psychic' => '#F85888', 'bug' => '#A8B820', 'rock' => '#B8A038',
        'ghost' => '#705898', 'dark' => '#705848', 'dragon' => '#7038F8',
        'steel' => '#B8B8D0', 'fairy' => '#EE99AC', 'normal' => '#A8A878',
    ];
    return $colores[$tipo] ?? '#68A090';
}

/**
 * Traduce el nombre del tipo al español.
 *
 * @param string $tipo Nombre del tipo en inglés.
 * @return string Nombre del tipo en español.
 */
function traducirTipo($tipo) {
    $t = [
        'fire' => 'Fuego', 'water' => 'Agua', 'grass' => 'Planta',
        'electric' => 'Eléctrico', 'ice' => 'Hielo', 'fighting' => 'Lucha',
        'poison' => 'Veneno', 'ground' => 'Tierra', 'flying' => 'Volador',
        'psychic' => 'Psíquico', 'bug' => 'Bicho', 'rock' => 'Roca',
        'ghost' => 'Fantasma', 'dark' => 'Siniestro', 'dragon' => 'Dragón',
        'steel' => 'Acero', 'fairy' => 'Hada', 'normal' => 'Normal',
    ];
    return $t[$tipo] ?? ucfirst($tipo);
}

// --- Lógica principal ---
$busqueda = isset($_GET['pokemon']) ? $_GET['pokemon'] : '';
$pokemonBuscado = null;
$descripcion = '';
$error = '';

if (!empty($busqueda)) {
    $pokemonBuscado = obtenerPokemon($busqueda);
    if ($pokemonBuscado === null) {
        $error = "No se encontró ningún Pokémon con el nombre o ID: \"" . htmlspecialchars($busqueda) . "\"";
    } else {
        $descripcion = obtenerDescripcion($pokemonBuscado['id']);
    }
}

// Pokémon destacados para la página de inicio (IDs fijos para velocidad)
$destacados_ids = [25, 1, 4, 7, 6, 9, 150, 133, 143, 94, 149, 130];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pokédex interactiva que consume la PokéAPI para mostrar información de Pokémon">
    <title>Pokédex - API REST</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2250%22 cy=%2250%22 r=%2248%22 fill=%22%23e94560%22/><path d=%22M2 50h96a48 48 0 0 1-96 0Z%22 fill=%22white%22/><circle cx=%2250%22 cy=%2250%22 r=%2216%22 fill=%22white%22 stroke=%22%23e94560%22 stroke-width=%228%22/><line x1=%222%22 y1=%2250%22 x2=%2298%22 y2=%2250%22 stroke=%22%23e94560%22 stroke-width=%228%22/></svg>">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0f0f1a;
            --bg-secondary: #1a1a2e;
            --bg-card: #16213e;
            --text-primary: #e8e8e8;
            --text-secondary: #a0a0b8;
            --accent: #e94560;
            --accent-glow: rgba(233, 69, 96, 0.4);
            --gold: #f0c040;
            --radius: 20px;
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        }


        body {
            font-family: 'Outfit', sans-serif;
            background: #0f0f1a;
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ===== PIXEL ART ANIMATED BACKGROUND ===== */

        /* Layer 1: Subtle pixel grid pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(233, 69, 96, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(233, 69, 96, 0.03) 1px, transparent 1px);
            background-size: 24px 24px;
            z-index: 0;
            pointer-events: none;
        }

        /* Layer 2: Radial glow accents */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 600px 400px at 15% 20%, rgba(233, 69, 96, 0.06), transparent),
                radial-gradient(ellipse 500px 500px at 85% 80%, rgba(104, 144, 240, 0.06), transparent),
                radial-gradient(ellipse 400px 300px at 50% 50%, rgba(240, 192, 64, 0.04), transparent);
            z-index: 0;
            pointer-events: none;
            animation: glowShift 12s ease-in-out infinite alternate;
        }

        @keyframes glowShift {
            0% { opacity: 0.6; }
            50% { opacity: 1; }
            100% { opacity: 0.7; }
        }

        /* Animated stars / particles container */
        .bg-stars {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-stars .star {
            position: absolute;
            border-radius: 50%;
            background: white;
            animation: twinkle var(--dur) ease-in-out infinite;
            opacity: 0;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.1; transform: scale(0.8); }
            50% { opacity: var(--max-op, 0.7); transform: scale(1.2); }
        }

        /* Floating Pokémon pixel sprites */
        .bg-pokemon {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            opacity: 0.18;
            animation:
                pokemonDrift var(--drift-dur, 30s) linear infinite,
                pokemonSway var(--sway-dur, 6s) ease-in-out infinite;
        }

        .bg-pokemon img {
            width: var(--size, 64px);
            height: var(--size, 64px);
            image-rendering: pixelated;
            filter: brightness(1.1) saturate(1.2);
        }

        @keyframes pokemonDrift {
            0% {
                transform: translateY(110vh);
            }
            100% {
                transform: translateY(-15vh);
            }
        }

        @keyframes pokemonSway {
            0%, 100% { margin-left: 0; }
            50% { margin-left: var(--sway, 20px); }
        }

        /* Pixel sparkle accents */
        .bg-pixel-sparkle {
            position: fixed;
            z-index: 0;
            pointer-events: none;
            width: 4px;
            height: 4px;
            background: var(--color, #e94560);
            box-shadow:
                0 0 6px var(--color, #e94560),
                0 0 12px var(--color, #e94560);
            animation: pixelFloat var(--dur, 15s) linear infinite;
            opacity: 0;
        }

        @keyframes pixelFloat {
            0% { opacity: 0; transform: translateY(100vh) translateX(0); }
            10% { opacity: 0.6; }
            90% { opacity: 0.6; }
            100% { opacity: 0; transform: translateY(-10vh) translateX(var(--drift, 30px)); }
        }

        /* ===== CONTAINER ===== */
        .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* ===== HEADER ===== */
        .header {
            text-align: center;
            padding: 50px 20px 30px;
            animation: fadeInDown 0.8s ease-out;
        }

        .header h1 {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #e94560, #f0c040, #6890F0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            margin-bottom: 8px;
            text-shadow: none;
        }

        .header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
            font-weight: 300;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .header .pokeball-icon {
            display: inline-block;
            width: 50px;
            height: 50px;
            margin-bottom: 15px;
            animation: spin 4s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== SEARCH BAR ===== */
        .search-section {
            display: flex;
            justify-content: center;
            margin: 30px 0 50px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .search-form {
            display: flex;
            gap: 0;
            width: 100%;
            max-width: 550px;
            position: relative;
        }

        .search-form input {
            flex: 1;
            padding: 18px 25px;
            border: 2px solid rgba(233, 69, 96, 0.3);
            border-right: none;
            border-radius: var(--radius) 0 0 var(--radius);
            background: rgba(26, 26, 46, 0.8);
            backdrop-filter: blur(10px);
            color: var(--text-primary);
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 400;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-form input::placeholder {
            color: var(--text-secondary);
            font-weight: 300;
        }

        .search-form input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        .search-form button {
            padding: 18px 35px;
            background: linear-gradient(135deg, #e94560, #c73652);
            border: 2px solid var(--accent);
            border-radius: 0 var(--radius) var(--radius) 0;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .search-form button:hover {
            background: linear-gradient(135deg, #ff5a7a, #e94560);
            box-shadow: 0 0 25px var(--accent-glow);
            transform: scale(1.02);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== ERROR MESSAGE ===== */
        .error-msg {
            text-align: center;
            padding: 20px 30px;
            background: rgba(233, 69, 96, 0.1);
            border: 1px solid rgba(233, 69, 96, 0.3);
            border-radius: var(--radius);
            color: #ff6b81;
            font-size: 1.05rem;
            margin-bottom: 40px;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-10px); }
            40% { transform: translateX(10px); }
            60% { transform: translateX(-5px); }
            80% { transform: translateX(5px); }
        }

        /* ===== POKEMON DETAIL CARD ===== */
        .pokemon-detail {
            background: linear-gradient(145deg, rgba(22, 33, 62, 0.9), rgba(26, 26, 46, 0.95));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 30px;
            padding: 50px;
            margin-bottom: 60px;
            display: flex;
            gap: 50px;
            align-items: center;
            box-shadow: var(--shadow), 0 0 60px rgba(233, 69, 96, 0.05);
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .pokemon-detail::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(233, 69, 96, 0.08), transparent 70%);
            pointer-events: none;
        }

        .pokemon-detail .image-section {
            flex-shrink: 0;
            width: 280px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .pokemon-detail .image-section::before {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(233, 69, 96, 0.15), transparent);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.15); opacity: 0.8; }
        }

        .pokemon-detail .image-section img {
            width: 250px;
            height: 250px;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.5));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .pokemon-detail .info-section {
            flex: 1;
        }

        .pokemon-detail .pokemon-id {
            color: var(--accent);
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .pokemon-detail .pokemon-name {
            font-size: 3rem;
            font-weight: 800;
            text-transform: capitalize;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .pokemon-detail .pokemon-desc {
            color: var(--text-secondary);
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 25px;
            font-weight: 300;
        }

        .types-container {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .type-badge {
            padding: 8px 22px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: white;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-item .stat-label {
            color: var(--text-secondary);
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            min-width: 55px;
        }

        .stat-bar-bg {
            flex: 1;
            height: 8px;
            background: rgba(255,255,255,0.06);
            border-radius: 10px;
            overflow: hidden;
        }

        .stat-bar {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--accent), var(--gold));
            background-size: 200% 100%;
            position: relative;
            overflow: hidden;
            transition: width 1.5s ease-out;
            box-shadow: 0 0 10px var(--accent-glow);
        }

        .stat-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                45deg,
                rgba(255,255,255,0.15) 25%,
                transparent 25%,
                transparent 50%,
                rgba(255,255,255,0.15) 50%,
                rgba(255,255,255,0.15) 75%,
                transparent 75%,
                transparent
            );
            background-size: 20px 20px;
            animation: moveStripes 2s linear infinite;
        }

        @keyframes moveStripes {
            0% { background-position: 0 0; }
            100% { background-position: 40px 0; }
        }

        .stat-item .stat-value {
            font-weight: 700;
            font-size: 0.9rem;
            min-width: 30px;
            text-align: right;
        }

        /* Physical info */
        .physical-info {
            display: flex;
            gap: 30px;
            margin-top: 25px;
        }

        .physical-item {
            text-align: center;
            padding: 15px 25px;
            background: rgba(255,255,255,0.04);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.06);
        }

        .physical-item .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gold);
        }

        .physical-item .label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        /* ===== GRID TITLE ===== */
        .section-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 40px;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--gold));
            margin: 12px auto 0;
            border-radius: 3px;
        }

        /* ===== POKEMON CARDS GRID ===== */
        .pokemon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 60px;
        }

        .pokemon-card {
            background: linear-gradient(160deg, rgba(22, 33, 62, 0.8), rgba(26, 26, 46, 0.9));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: var(--radius);
            padding: 25px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            display: block;
            animation: fadeInUp 0.5s ease-out both;
        }

        .pokemon-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            border-radius: var(--radius) var(--radius) 0 0;
            transition: height 0.3s ease;
        }

        .pokemon-card:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 30px var(--accent-glow);
            border-color: rgba(233, 69, 96, 0.6);
            background: linear-gradient(160deg, rgba(30, 40, 70, 0.9), rgba(35, 35, 60, 0.95));
        }

        .pokemon-card:hover::before {
            height: 100%;
            opacity: 0.1;
        }

        .pokemon-card .card-id {
            position: absolute;
            top: 12px;
            right: 15px;
            font-size: 0.75rem;
            font-weight: 700;
            color: rgba(255,255,255,0.15);
            letter-spacing: 1px;
        }

        .pokemon-card img {
            width: 130px;
            height: 130px;
            margin: 5px auto 10px;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.4));
            transition: transform 0.4s ease;
        }

        .pokemon-card:hover img {
            transform: scale(1.15) translateY(-5px);
        }

        .pokemon-card .card-name {
            font-size: 1.15rem;
            font-weight: 700;
            text-transform: capitalize;
            margin-bottom: 10px;
        }

        .pokemon-card .card-types {
            display: flex;
            gap: 6px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .pokemon-card .card-type {
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }

        /* Stagger animation */
        .pokemon-card:nth-child(1) { animation-delay: 0.05s; }
        .pokemon-card:nth-child(2) { animation-delay: 0.1s; }
        .pokemon-card:nth-child(3) { animation-delay: 0.15s; }
        .pokemon-card:nth-child(4) { animation-delay: 0.2s; }
        .pokemon-card:nth-child(5) { animation-delay: 0.25s; }
        .pokemon-card:nth-child(6) { animation-delay: 0.3s; }
        .pokemon-card:nth-child(7) { animation-delay: 0.35s; }
        .pokemon-card:nth-child(8) { animation-delay: 0.4s; }
        .pokemon-card:nth-child(9) { animation-delay: 0.45s; }
        .pokemon-card:nth-child(10) { animation-delay: 0.5s; }
        .pokemon-card:nth-child(11) { animation-delay: 0.55s; }
        .pokemon-card:nth-child(12) { animation-delay: 0.6s; }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 300;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer a {
            color: var(--accent);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: var(--gold);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header h1 { font-size: 2.5rem; }
            
            .pokemon-detail {
                flex-direction: column;
                padding: 30px 25px;
                text-align: center;
            }

            .pokemon-detail .image-section {
                width: 200px;
                height: 200px;
            }

            .pokemon-detail .image-section img {
                width: 180px;
                height: 180px;
            }

            .pokemon-detail .pokemon-name {
                font-size: 2.2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .physical-info {
                justify-content: center;
            }

            .types-container {
                justify-content: center;
            }

            .pokemon-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 15px;
            }
        }

        /* ===== LOADING ===== */
        .loading {
            display: none;
            text-align: center;
            padding: 60px;
        }

        .loading .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(233, 69, 96, 0.2);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 15px;
        }

        /* ===== API INFO BADGE ===== */
        .api-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: rgba(233, 69, 96, 0.1);
            border: 1px solid rgba(233, 69, 96, 0.2);
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--accent);
            margin-bottom: 20px;
            font-weight: 500;
        }

        .api-badge .dot {
            width: 8px;
            height: 8px;
            background: #4caf50;
            border-radius: 50%;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* ===== BACK BUTTON ===== */
        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 30px;
            background: linear-gradient(135deg, rgba(104, 144, 240, 0.2), rgba(104, 144, 240, 0.1));
            border: 2px solid rgba(104, 144, 240, 0.4);
            border-radius: 50px;
            color: #6890F0;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }

        .btn-volver:hover {
            background: linear-gradient(135deg, rgba(104, 144, 240, 0.35), rgba(104, 144, 240, 0.2));
            border-color: #6890F0;
            box-shadow: 0 0 20px rgba(104, 144, 240, 0.3);
            transform: translateX(-5px);
        }

        .btn-volver-container {
            text-align: center;
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>

    <!-- ===== ANIMATED BACKGROUND ELEMENTS ===== -->
    <!-- Twinkling stars -->
    <div class="bg-stars">
        <script>
            // Generate random twinkling stars
            (function() {
                const container = document.querySelector('.bg-stars');
                for (let i = 0; i < 45; i++) {
                    const star = document.createElement('div');
                    star.className = 'star';
                    const size = Math.random() * 3 + 1;
                    star.style.cssText = `
                        width: ${size}px;
                        height: ${size}px;
                        top: ${Math.random() * 100}%;
                        left: ${Math.random() * 100}%;
                        --dur: ${Math.random() * 4 + 2}s;
                        --max-op: ${Math.random() * 0.5 + 0.3};
                        animation-delay: ${Math.random() * 5}s;
                    `;
                    container.appendChild(star);
                }
            })();
        </script>
    </div>

    <!-- Floating Pokémon pixel art sprites -->
    <div class="bg-pokemon" style="left: 5%; --drift-dur: 28s; --sway-dur: 5s; --size: 72px; --sway: 25px; animation-delay: 0s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 18%; --drift-dur: 35s; --sway-dur: 7s; --size: 80px; --sway: -30px; animation-delay: -10s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/6.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 32%; --drift-dur: 26s; --sway-dur: 4.5s; --size: 56px; --sway: 18px; animation-delay: -5s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/94.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 48%; --drift-dur: 32s; --sway-dur: 6s; --size: 60px; --sway: -22px; animation-delay: -18s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/133.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 62%; --drift-dur: 30s; --sway-dur: 5.5s; --size: 76px; --sway: 28px; animation-delay: -8s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/150.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 75%; --drift-dur: 34s; --sway-dur: 7.5s; --size: 64px; --sway: -20px; animation-delay: -22s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/1.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 85%; --drift-dur: 27s; --sway-dur: 5s; --size: 70px; --sway: 15px; animation-delay: -14s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/130.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 93%; --drift-dur: 31s; --sway-dur: 6.5s; --size: 68px; --sway: -25px; animation-delay: -3s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/149.png" alt="" loading="lazy">
    </div>
    <!-- More Pokémon sprites -->
    <div class="bg-pokemon" style="left: 2%; --drift-dur: 33s; --sway-dur: 5.5s; --size: 58px; --sway: 20px; animation-delay: -12s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/7.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 14%; --drift-dur: 29s; --sway-dur: 6s; --size: 62px; --sway: -18px; animation-delay: -25s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/4.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 38%; --drift-dur: 36s; --sway-dur: 8s; --size: 54px; --sway: 22px; animation-delay: -16s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/39.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 52%; --drift-dur: 40s; --sway-dur: 7s; --size: 74px; --sway: -15px; animation-delay: -30s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/143.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 68%; --drift-dur: 27s; --sway-dur: 5s; --size: 50px; --sway: 30px; animation-delay: -20s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/151.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 42%; --drift-dur: 30s; --sway-dur: 5.5s; --size: 66px; --sway: -28px; animation-delay: -7s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/448.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 22%; --drift-dur: 33s; --sway-dur: 6.5s; --size: 60px; --sway: 24px; animation-delay: -28s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/197.png" alt="" loading="lazy">
    </div>
    <div class="bg-pokemon" style="left: 80%; --drift-dur: 38s; --sway-dur: 7s; --size: 82px; --sway: -20px; animation-delay: -15s;">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/384.png" alt="" loading="lazy">
    </div>

    <!-- Pixel sparkle particles -->
    <div class="bg-pixel-sparkle" style="left: 12%; --color: #e94560; --dur: 18s; --drift: 40px; animation-delay: 0s;"></div>
    <div class="bg-pixel-sparkle" style="left: 25%; --color: #6890F0; --dur: 22s; --drift: -30px; animation-delay: -4s;"></div>
    <div class="bg-pixel-sparkle" style="left: 40%; --color: #f0c040; --dur: 16s; --drift: 50px; animation-delay: -9s;"></div>
    <div class="bg-pixel-sparkle" style="left: 55%; --color: #78C850; --dur: 20s; --drift: -20px; animation-delay: -2s;"></div>
    <div class="bg-pixel-sparkle" style="left: 68%; --color: #e94560; --dur: 24s; --drift: 35px; animation-delay: -12s;"></div>
    <div class="bg-pixel-sparkle" style="left: 80%; --color: #F8D030; --dur: 19s; --drift: -45px; animation-delay: -7s;"></div>
    <div class="bg-pixel-sparkle" style="left: 35%; --color: #A040A0; --dur: 21s; --drift: 25px; animation-delay: -15s;"></div>
    <div class="bg-pixel-sparkle" style="left: 90%; --color: #6890F0; --dur: 17s; --drift: -35px; animation-delay: -10s;"></div>

    <div class="container">

        <!-- Header -->
        <header class="header">
            <svg class="pokeball-icon" viewBox="0 0 100 100">
                <!-- Top half (red) -->
                <path d="M50 2 A48 48 0 0 1 98 50 H62 A12 12 0 0 0 38 50 H2 A48 48 0 0 1 50 2 Z" fill="rgba(233,69,96,0.25)" stroke="#e94560" stroke-width="3"/>
                <!-- Bottom half (white/empty) -->
                <path d="M2 50 H38 A12 12 0 0 0 62 50 H98 A48 48 0 0 1 2 50 Z" fill="rgba(255,255,255,0.05)" stroke="#e94560" stroke-width="3"/>
                <!-- Center button -->
                <circle cx="50" cy="50" r="8" fill="rgba(233,69,96,0.3)" stroke="#e94560" stroke-width="3"/>
            </svg>
            <h1>Pokédex</h1>
            <p>Servicio Web — PokéAPI REST</p>
            <div class="api-badge">
                <span class="dot"></span>
                API conectada — pokeapi.co
            </div>
        </header>

        <!-- Search -->
        <section class="search-section">
            <form class="search-form" method="GET" action="">
                <input 
                    type="text" 
                    name="pokemon" 
                    placeholder="Buscar Pokémon por nombre o número..."
                    value="<?php echo htmlspecialchars($busqueda); ?>"
                    autocomplete="off"
                >
                <button type="submit">Buscar</button>
            </form>
        </section>

        <?php if (!empty($error)): ?>
            <div class="error-msg">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($busqueda)): ?>
            <div class="btn-volver-container">
                <a href="api_pokemon.php" class="btn-volver">← Volver a todos</a>
            </div>
        <?php endif; ?>

        <?php if ($pokemonBuscado !== null): ?>
            <!-- Detail Card -->
            <section class="pokemon-detail">
                <div class="image-section">
                    <img 
                        src="<?php echo $pokemonBuscado['sprites']['other']['official-artwork']['front_default'] 
                              ?? $pokemonBuscado['sprites']['front_default']; ?>" 
                        alt="<?php echo htmlspecialchars($pokemonBuscado['name']); ?>"
                    >
                </div>
                <div class="info-section">
                    <div class="pokemon-id">#<?php echo str_pad($pokemonBuscado['id'], 4, '0', STR_PAD_LEFT); ?></div>
                    <h2 class="pokemon-name"><?php echo htmlspecialchars($pokemonBuscado['name']); ?></h2>
                    <p class="pokemon-desc"><?php echo htmlspecialchars($descripcion); ?></p>
                    
                    <div class="types-container">
                        <?php foreach ($pokemonBuscado['types'] as $tipo): ?>
                            <span class="type-badge" style="background: <?php echo colorPorTipo($tipo['type']['name']); ?>;">
                                <?php echo traducirTipo($tipo['type']['name']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>

                    <div class="stats-grid">
                        <?php foreach ($pokemonBuscado['stats'] as $stat): 
                            $porcentaje = min(($stat['base_stat'] / 255) * 100, 100);
                            $nombres_stats = [
                                'hp' => 'HP',
                                'attack' => 'ATK',
                                'defense' => 'DEF',
                                'special-attack' => 'SP.A',
                                'special-defense' => 'SP.D',
                                'speed' => 'SPD'
                            ];
                            $nombre_stat = $nombres_stats[$stat['stat']['name']] ?? $stat['stat']['name'];
                        ?>
                            <div class="stat-item">
                                <span class="stat-label"><?php echo $nombre_stat; ?></span>
                                <div class="stat-bar-bg">
                                    <div class="stat-bar" style="width: <?php echo $porcentaje; ?>%;"></div>
                                </div>
                                <span class="stat-value"><?php echo $stat['base_stat']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="physical-info">
                        <div class="physical-item">
                            <div class="value"><?php echo $pokemonBuscado['weight'] / 10; ?> kg</div>
                            <div class="label">Peso</div>
                        </div>
                        <div class="physical-item">
                            <div class="value"><?php echo $pokemonBuscado['height'] / 10; ?> m</div>
                            <div class="label">Altura</div>
                        </div>
                        <div class="physical-item">
                            <div class="value"><?php echo $pokemonBuscado['base_experience'] ?? '??'; ?></div>
                            <div class="label">Exp. Base</div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Featured Pokémon Grid -->
        <h2 class="section-title">
            <?php echo ($pokemonBuscado !== null) ? 'Otros Pokémon' : 'Pokémon Destacados'; ?>
        </h2>

        <div class="pokemon-grid">
            <?php 
                $destacados = obtenerDestacadosConCache($destacados_ids);
                foreach ($destacados as $p): 
                $tipo_principal = $p['types'][0]['type']['name'];
                $color = colorPorTipo($tipo_principal);
            ?>
                <a class="pokemon-card" href="?pokemon=<?php echo $p['name']; ?>">
                    <div class="card-id">#<?php echo str_pad($p['id'], 3, '0', STR_PAD_LEFT); ?></div>
                    <div style="position:absolute;top:0;left:0;right:0;height:4px;background:<?php echo $color; ?>;border-radius:var(--radius) var(--radius) 0 0;"></div>
                    <img 
                        src="<?php echo $p['sprites']['official_artwork']; ?>" 
                        alt="<?php echo htmlspecialchars($p['name']); ?>"
                        loading="lazy"
                    >
                    <div class="card-name"><?php echo htmlspecialchars($p['name']); ?></div>
                    <div class="card-types">
                        <?php foreach ($p['types'] as $t): ?>
                            <span class="card-type" style="background: <?php echo colorPorTipo($t['type']['name']); ?>;">
                                <?php echo traducirTipo($t['type']['name']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>
                Datos obtenidos de <a href="https://pokeapi.co/" target="_blank">PokéAPI</a> 
                mediante <code>file_get_contents()</code> — API REST pública y gratuita.
            </p>
            <p style="margin-top: 8px;">RA8_f — Servicios y Aplicaciones Web &bull; JMMM</p>
        </footer>

    </div>

</body>
</html>
