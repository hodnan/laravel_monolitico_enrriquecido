<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BinanceConnection implements BinanceInterface
{
    private $apiKey;
    private $apiSecret;
    private $baseUrl;
    private $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId ?? Auth::user()->id;
        $this->apiKey = env("BINANCE_PRD_$userId", false) ? env("BINANCE_API_KEY_$userId") : env("BINANCE_TESTE_API_KEY_$userId");
        $this->apiSecret = env("BINANCE_PRD_$userId", false) ? env("BINANCE_API_SECRET_$userId") : env("BINANCE_TESTE_API_SECRET_$userId");
        $this->baseUrl = env("BINANCE_PRD_$userId", false) ? self::PROD_URL : self::TEST_URL;
    }

    /**
     * Função auxiliar para requisições assinadas.
     *
     * @param string $method GET ou POST (em minúsculo)
     * @param string $endpoint
     * @param array $params
     * @return array
     */
    protected function signedRequest(string $method, string $endpoint, array $params = [])
    {
        if($this->userId)
            {
                 throw new \Exception('BinanceConnection:  usuário não possui chaves configuradas');
            };

        $params = array_filter($params, fn($value) => !is_null($value) && $value !== '');

        $params['recvWindow'] = 60000;
        $params['timestamp'] = (int) (microtime(true) * 1000);

        $queryString = http_build_query($params, '', '&');
        $signature = hash_hmac('sha256', $queryString, $this->apiSecret);
        $params['signature'] = $signature;

        $url = $this->baseUrl . $endpoint;

        $http = Http::withHeaders(['X-MBX-APIKEY' => $this->apiKey]);

        $method = strtolower($method);

        if ($method === 'get') {
            $url .= '?' . http_build_query($params, '', '&');
            $response = $http->get($url);
        } elseif ($method === 'post') {
            $response = $http->asForm()->post($url, $params);
            Log::info(http_build_query($params, '', '&'));
        } elseif ($method === 'delete') {
            // Para DELETE, params na query string
            $url .= '?' . http_build_query($params, '', '&');
            $response = $http->delete($url);
            Log::info('DELETE: ' . $url); // Log para depuração
        } else {
            throw new \Exception('Método não suportado: ' . $method);
        }

        if ($response->failed()) {
            throw new \Exception('Erro na API: ' . $response->body());
        }

        return $response->json();
    }

    public function getAccount()
    {
        return $this->signedRequest('get', '/api/v3/account');
    }
}
