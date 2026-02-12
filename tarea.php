<?php
/**
 * Funciones para consumir la PokéAPI (API REST pública).
 * 
 * @author JMMM
 * @version 1.0
 */

/**
 * Obtiene los datos de un Pokémon desde la PokéAPI.
 *
 * @param string $nombre Nombre o ID del Pokémon a buscar.
 * @return array|null Datos del Pokémon o null si no se encuentra.
 */
function obtenerPokemon($nombre) {
    $url = "https://pokeapi.co/api/v2/pokemon/" . strtolower(trim($nombre));
    $respuesta = file_get_contents($url);
    if (!$respuesta) return null;
    return json_decode($respuesta, true);
}

/**
 * Obtiene la descripción en español de un Pokémon.
 *
 * @param int $id ID del Pokémon.
 * @return string Descripción del Pokémon.
 */
function obtenerDescripcion($id) {
    $url = "https://pokeapi.co/api/v2/pokemon-species/" . $id;
    $respuesta = file_get_contents($url);
    if (!$respuesta) return "Descripción no disponible.";

    $datos = json_decode($respuesta, true);

    foreach ($datos['flavor_text_entries'] as $entrada) {
        if ($entrada['language']['name'] === 'es') {
            return str_replace(["\n", "\f", "\r"], " ", $entrada['flavor_text']);
        }
    }

    return "Descripción no disponible.";
}

/**
 * Obtiene los datos de los Pokémon destacados usando caché en archivo JSON.
 * Si el archivo de caché existe y tiene menos de 24 horas, se usan los datos
 * cacheados en lugar de hacer múltiples llamadas a la API.
 *
 * @param array $ids Lista de IDs de Pokémon a obtener.
 * @return array Lista de datos de Pokémon.
 */
function obtenerDestacadosConCache($ids) {
    $archivo_cache = __DIR__ . '/cache_pokemon.json';
    $duracion_cache = 86400; // 24 horas en segundos

    // Comprobar si existe caché válida
    if (file_exists($archivo_cache)) {
        $edad = time() - filemtime($archivo_cache);
        if ($edad < $duracion_cache) {
            $contenido = file_get_contents($archivo_cache);
            $datos = json_decode($contenido, true);
            if ($datos !== null) {
                return $datos;
            }
        }
    }

    // No hay caché válida: obtener datos de la API
    $resultados = [];
    foreach ($ids as $id) {
        $pokemon = obtenerPokemon($id);
        if ($pokemon !== null) {
            // Guardar solo los campos necesarios para las tarjetas
            $resultados[] = [
                'id' => $pokemon['id'],
                'name' => $pokemon['name'],
                'types' => $pokemon['types'],
                'sprites' => [
                    'front_default' => $pokemon['sprites']['front_default'],
                    'official_artwork' => $pokemon['sprites']['other']['official-artwork']['front_default'] ?? $pokemon['sprites']['front_default']
                ]
            ];
        }
    }

    // Guardar en caché
    file_put_contents($archivo_cache, json_encode($resultados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    return $resultados;
}
