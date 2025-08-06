<?php 

namespace App\Services;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class DocumentationService {

    protected static function getURL() {
        return env('DOCUMENT_GENERATOR_API_HOST');
    }

    protected static function getAPIKeyHeader() {
        return env('DOCUMENT_GENERATOR_API_KEY_HEADER');
    }

    protected static function getAPIKey() {
        return env('DOCUMENT_GENERATOR_API_KEY');
    }

    public static function generateDocument(string $type, array $data) {
        $url = self::getURL();
        $generateDocumentRoute = match($type) {
            'offer-letter'          => 'offer-letter',
            'land-ownership'        => 'land-ownership-confirmation',
            'land-ownership-no-gvh' => 'land-ownership-confirmation-no-gvh',
            'land-sale-agreement'   => 'land-sale-agreement',
            default                 => ''
        };

        $response = Http::acceptJson()
            ->withHeaders([
                self::getAPIKeyHeader() => self::getAPIKey()
            ])
            ->baseUrl($url)
            ->post("/generate/{$generateDocumentRoute}", $data);
                
        if($response->status() === Response::HTTP_OK || $response->status() === Response::HTTP_CREATED)
        {
            return [
                'status' => true,
                'data'   => $response->json()['data']
            ];
        }

        return [
            'status'  => false,
            'message' => $response->json()['message'] ?? null
        ];
    }


}