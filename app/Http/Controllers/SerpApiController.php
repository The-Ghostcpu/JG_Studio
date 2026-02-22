<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Controlador de SerpApi
 *
 * Gestiona las consultas a la API de SerpApi para búsquedas locales de Google.
 *
 * @package App\Http\Controllers
 */
class SerpApiController extends Controller
{
    /**
     * Realiza una búsqueda local usando SerpApi
     *
     * Consulta la API de SerpApi para obtener resultados de búsqueda local de Google.
     * Permite personalizar la consulta, ubicación, idioma y dominio de Google.
     *
     * @param Request $request Petición HTTP con parámetros de búsqueda
     * @return \Illuminate\Http\JsonResponse
     */
    public function local(Request $request)
    {
        $key = config('services.serpapi.key');
        if (empty($key)) {
            return response()->json(['error' => 'SerpApi key no configurada.'], 500);
        }

        $query = $request->query('q', 'barberia');
        $location = $request->query('location', 'Ciudad de Mexico, Mexico');
        $hl = $request->query('hl', 'es');
        $gl = $request->query('gl', 'mx');
        $googleDomain = $request->query('google_domain', 'google.com');

        $response = Http::get('https://serpapi.com/search.json', [
            'engine' => 'google_local',
            'q' => $query,
            'location' => $location,
            'google_domain' => $googleDomain,
            'hl' => $hl,
            'gl' => $gl,
            'api_key' => $key,
        ]);

        if (!$response->ok()) {
            return response()->json([
                'error' => 'Error consultando SerpApi.',
                'status' => $response->status(),
            ], $response->status());
        }

        return response()->json($response->json());
    }
}
