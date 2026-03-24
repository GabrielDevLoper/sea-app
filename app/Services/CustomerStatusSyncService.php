<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CustomerStatusSyncService
{
    /**
     * Comunica-with a API Externa para verificação da situação utilizando o documento do cliente.
     *
     * @param string $document
     * @return string|null
     */
    public function fetchStatusFromApi(string $document): ?string
    {
        try {
            // Remove pontuação para enviar um dado limpo para a API
            $cleanDocument = preg_replace('/[^0-9]/', '', $document);

            // TODO: Ajuste o endpoint conforme a API real que o sistema for utilizar.
            $response = Http::timeout(5)->get(config('services.external_api.url', 'https://api.exemplo.com/v1/customers/status'), [
                'document' => $cleanDocument
            ]);

            if ($response->successful() && $response->json('situation')) {
                return $response->json('situation'); // ex: 'Ativo', 'Bloqueado', etc.
            }
        } catch (\Exception $e) {
            Log::error("Erro na integração CustomerStatusSyncService: Falha ao buscar situação do documento $document. Error: " . $e->getMessage());
        }

        return null;
    }
}
