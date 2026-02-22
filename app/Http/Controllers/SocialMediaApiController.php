<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Controlador de Redes Sociales
 *
 * Gestiona la obtención y presentación de información de redes sociales
 * incluyendo Instagram (vía API), YouTube (vía API) y redes estáticas.
 *
 * @package App\Http\Controllers
 */
class SocialMediaApiController extends Controller
{
    /**
     * Redes sociales estáticas (no requieren API)
     *
     * @var array
     */
    private array $staticSocials = [
        [
            'name' => 'Facebook',
            'username' => '@lienzo',
            'url' => 'https://www.facebook.com/?locale=es_LA',
            'icon' => 'facebook',
        ],
        [
            'name' => 'YouTube',
            'username' => '@OldGameBox',
            'url' => 'https://www.youtube.com/@OldGameBox',
            'icon' => 'youtube',
        ],
        [
            'name' => 'X',
            'username' => '@lienzo_mx',
            'url' => 'https://x.com/?lang=es',
            'icon' => 'twitter',
        ],
        [
            'name' => 'Whatsapp',
            'username' => '55 5510 4500',
            'url' => 'https://www.whatsapp.com/?lang=es',
            'icon' => 'whatsapp',
        ],
    ];

    /**
     * Endpoint principal de redes sociales
     *
     * Retorna JSON si se solicita vía API, o una vista si se accede vía web.
     * Incluye información de Instagram, YouTube y redes estáticas.
     *
     * @return JsonResponse|View
     */
    public function index(): JsonResponse|View
    {
        $instagramProfile = $this->resolveInstagramProfile();
        
        $socials = $this->buildSocialsArray($instagramProfile);

        if (request()->expectsJson()) {
            return $this->respondJson($socials);
        }

        return $this->respondView($socials);
    }

    /**
     * Construye el array completo de redes sociales
     *
     * @param array $instagramProfile Perfil de Instagram resuelto
     * @return array Array con todas las redes sociales
     */
    private function buildSocialsArray(array $instagramProfile): array
    {
        $instagram = [
            [
                'name' => 'Instagram',
                'username' => $instagramProfile['username'],
                'url' => $instagramProfile['url'],
                'icon' => 'instagram',
            ],
        ];

        return array_merge($instagram, $this->staticSocials);
    }

    /**
     * Genera respuesta JSON para peticiones API
     *
     * @param array $socials Array de redes sociales
     * @return JsonResponse
     */
    private function respondJson(array $socials): JsonResponse
    {
        return response()->json([
            'data' => $socials,
            'youtube' => $this->youtubeFeedData(),
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Genera vista para peticiones web
     *
     * @param array $socials Array de redes sociales
     * @return View
     */
    private function respondView(array $socials): View
    {
        return view('socials.index', [
            'socials'        => $socials,
            'instagramToken' => (string) config('services.instagram.token', ''),
            'youtubeFeed'    => $this->youtubeFeedData(),
            'updatedAt'      => now()->toIso8601String(),
        ]);
    }

    /**
     * Obtiene datos del feed de YouTube
     *
     * Consulta la API de YouTube para obtener los últimos videos del canal.
     * Si falla o no está configurado, retorna datos de fallback.
     *
     * @return array Datos del canal y videos
     */
    private function youtubeFeedData(): array
    {
        $apiKey = (string) config('services.youtube.key', '');
        $channelId = (string) config('services.youtube.channel_id', '');
        $channelHandle = ltrim((string) config('services.youtube.channel_handle', ''), '@');
        $maxResults = max(1, min((int) config('services.youtube.max_results', 6), 12));

        if (empty($apiKey) || (empty($channelId) && empty($channelHandle))) {
            return $this->fallbackYoutubeFeedData();
        }

        try {
            $channelQuery = [
                'part' => 'snippet,contentDetails',
                'key' => $apiKey,
            ];

            if (!empty($channelId)) {
                $channelQuery['id'] = $channelId;
            } else {
                $channelQuery['forHandle'] = $channelHandle;
            }

            $channelResponse = Http::timeout(12)->get('https://www.googleapis.com/youtube/v3/channels', $channelQuery);

            if (!$channelResponse->successful()) {
                return $this->fallbackYoutubeFeedData();
            }

            $channelItem = $channelResponse->json('items.0');
            $resolvedChannelId = (string) ($channelItem['id'] ?? $channelId);
            $uploadsPlaylistId = (string) ($channelItem['contentDetails']['relatedPlaylists']['uploads'] ?? '');
            $channelTitle = (string) ($channelItem['snippet']['title'] ?? 'Canal de YouTube');

            if (empty($uploadsPlaylistId)) {
                return $this->fallbackYoutubeFeedData();
            }

            $playlistResponse = Http::timeout(12)->get('https://www.googleapis.com/youtube/v3/playlistItems', [
                'part' => 'snippet,contentDetails',
                'playlistId' => $uploadsPlaylistId,
                'maxResults' => $maxResults,
                'key' => $apiKey,
            ]);

            if (!$playlistResponse->successful()) {
                return $this->fallbackYoutubeFeedData();
            }

            $items = $playlistResponse->json('items', []);
            $videoIds = [];

            foreach ($items as $item) {
                $id = (string) ($item['contentDetails']['videoId'] ?? '');
                if (!empty($id)) {
                    $videoIds[] = $id;
                }
            }

            $videoStats = [];
            if (!empty($videoIds)) {
                $videoResponse = Http::timeout(12)->get('https://www.googleapis.com/youtube/v3/videos', [
                    'part' => 'contentDetails,statistics',
                    'id' => implode(',', $videoIds),
                    'key' => $apiKey,
                ]);

                if ($videoResponse->successful()) {
                    foreach (($videoResponse->json('items', [])) as $video) {
                        $id = (string) ($video['id'] ?? '');
                        if (empty($id)) {
                            continue;
                        }

                        $videoStats[$id] = [
                            'duration' => $this->formatIso8601Duration((string) ($video['contentDetails']['duration'] ?? '')),
                            'views' => $this->formatViews((string) ($video['statistics']['viewCount'] ?? '')),
                        ];
                    }
                }
            }

            $videos = [];
            foreach ($items as $item) {
                $videoId = (string) ($item['contentDetails']['videoId'] ?? '');
                if (empty($videoId)) {
                    continue;
                }

                $snippet = $item['snippet'] ?? [];
                $videos[] = [
                    'video_id' => $videoId,
                    'title' => (string) ($snippet['title'] ?? 'Video sin titulo'),
                    'thumbnail' => $this->resolveYouTubeThumbnail($snippet),
                    'published_at' => (string) ($snippet['publishedAt'] ?? ''),
                    'duration' => (string) ($videoStats[$videoId]['duration'] ?? '--:--'),
                    'views' => (string) ($videoStats[$videoId]['views'] ?? 'Sin vistas'),
                ];
            }

            if (empty($videos)) {
                return $this->fallbackYoutubeFeedData();
            }

            return [
                'channel_title' => $channelTitle,
                'channel_url' => 'https://www.youtube.com/channel/' . rawurlencode($resolvedChannelId),
                'videos' => $videos,
            ];
        } catch (Throwable $exception) {
            report($exception);
            return $this->fallbackYoutubeFeedData();
        }
    }

    /**
     * Resuelve la mejor miniatura disponible de un video de YouTube
     *
     * @param array $snippet Snippet del video de YouTube
     * @return string URL de la miniatura
     */
    private function resolveYouTubeThumbnail(array $snippet): string
    {
        return (string) (
            $snippet['thumbnails']['maxres']['url']
            ?? $snippet['thumbnails']['high']['url']
            ?? $snippet['thumbnails']['medium']['url']
            ?? $snippet['thumbnails']['default']['url']
            ?? ''
        );
    }

    /**
     * Formatea una duración ISO 8601 a formato legible (HH:MM:SS o MM:SS)
     *
     * @param string $iso8601Duration Duración en formato ISO 8601 (ej: PT4M7S)
     * @return string Duración formateada
     */
    private function formatIso8601Duration(string $iso8601Duration): string
    {
        if (empty($iso8601Duration)) {
            return '--:--';
        }

        try {
            $interval = new \DateInterval($iso8601Duration);
            $hours = ($interval->d * 24) + $interval->h;
            $minutes = str_pad((string) $interval->i, 2, '0', STR_PAD_LEFT);
            $seconds = str_pad((string) $interval->s, 2, '0', STR_PAD_LEFT);

            if ($hours > 0) {
                return $hours . ':' . $minutes . ':' . $seconds;
            }

            return $interval->i . ':' . $seconds;
        } catch (Throwable $exception) {
            return '--:--';
        }
    }

    /**
     * Formatea el contador de vistas con separadores de miles
     *
     * @param string $count Número de vistas
     * @return string Vistas formateadas
     */
    private function formatViews(string $count): string
    {
        if ($count === '' || !is_numeric($count)) {
            return 'Sin vistas';
        }

        return number_format((int) $count, 0, '.', ',') . ' vistas';
    }

    /**
     * Datos de fallback para el feed de YouTube
     *
     * Se usa cuando la API no está disponible o falla.
     *
     * @return array Datos de ejemplo del canal
     */
    private function fallbackYoutubeFeedData(): array
    {
        return [
            'channel_title' => 'Old Game Box',
            'channel_url' => 'https://www.youtube.com/@OldGameBox',
            'videos' => [
                [
                    'video_id' => 'vFcS080VYQ0',
                    'title' => 'Lo basico sobre Cafe',
                    'thumbnail' => 'https://i.ytimg.com/vi/vFcS080VYQ0/maxresdefault.jpg',
                    'published_at' => '2016-03-05T00:00:00Z',
                    'duration' => '4:07',
                    'views' => '2,322,675 vistas',
                ],
                [
                    'video_id' => 'epMDcqKoQys',
                    'title' => 'Bebidas espresso explicadas',
                    'thumbnail' => 'https://i.ytimg.com/vi/epMDcqKoQys/hqdefault.jpg',
                    'published_at' => '2022-01-01T00:00:00Z',
                    'duration' => '7:38',
                    'views' => '9,900,000 vistas',
                ],
                [
                    'video_id' => 'k1dU1_Gp-po',
                    'title' => 'El mejor tutorial de cafe (parte 1)',
                    'thumbnail' => 'https://i.ytimg.com/vi/k1dU1_Gp-po/hqdefault.jpg',
                    'published_at' => '2025-10-01T00:00:00Z',
                    'duration' => '24:10',
                    'views' => '106,000 vistas',
                ],
            ],
        ];
    }

    /**
     * Resuelve el perfil de Instagram usando la API de Instagram Graph
     *
     * Si no hay token configurado o falla la petición, retorna datos por defecto.
     *
     * @return array Array con username y URL del perfil
     */
    private function resolveInstagramProfile(): array
    {
        $defaultUrl  = (string) config('services.instagram.profile_url', 'https://www.instagram.com/');
        $accessToken = (string) config('services.instagram.token');

        $defaultData = [
            'username' => '@lienzo.barberia',
            'url'      => $defaultUrl,
        ];

        if (empty($accessToken)) {
            return $defaultData;
        }

        try {
            $response = $this->fetchInstagramProfileRequest($accessToken);
        } catch (Throwable $exception) {
            report($exception);
            return $defaultData;
        }

        if (!$response->successful()) {
            return $defaultData;
        }

        $username = $this->extractUsername($response);

        if (empty($username)) {
            return $defaultData;
        }

        return [
            'username' => $this->formatUsername($username),
            'url'      => $this->buildInstagramUrl($username),
        ];
    }

    /**
     * Realiza la petición HTTP a la API de Instagram
     *
     * @param string $accessToken Token de acceso de Instagram
     * @return \Illuminate\Http\Client\Response
     */
    private function fetchInstagramProfileRequest(string $accessToken): \Illuminate\Http\Client\Response
    {
        return Http::timeout(8)->get('https://graph.instagram.com/me', [
            'fields'       => 'id,username',
            'access_token' => $accessToken,
        ]);
    }

    /**
     * Extrae el username de la respuesta de Instagram
     *
     * @param \Illuminate\Http\Client\Response $response Respuesta de la API
     * @return string Username extraído
     */
    private function extractUsername($response): string
    {
        return trim((string) $response->json('username'));
    }

    /**
     * Formatea el username agregando @ al inicio si no lo tiene
     *
     * @param string $username Username a formatear
     * @return string Username formateado
     */
    private function formatUsername(string $username): string
    {
        return '@' . ltrim($username, '@');
    }

    /**
     * Construye la URL completa del perfil de Instagram
     *
     * @param string $username Username de Instagram
     * @return string URL completa del perfil
     */
    private function buildInstagramUrl(string $username): string
    {
        return 'https://www.instagram.com/' . rawurlencode($username) . '/';
    }
}

