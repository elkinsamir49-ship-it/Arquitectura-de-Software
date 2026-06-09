<?php

class TimeoutException extends RuntimeException {}

class HttpClient {
 
    public function request(string $method, string $url, array $data = [], array $options = []): array {
    
        if (str_contains($url, 'user-service')) {
            return ['id' => 1, 'name' => 'Elkin', 'email' => 'elkin@example.com'];
        }
        if (str_contains($url, 'order-service')) {
            return ['order_id' => 42, 'status' => 'pending', 'items' => ['Laptop', 'Monitor']];
        }
        if (str_contains($url, 'payment-service')) {
            return ['payment_id' => 'pay_abc123', 'status' => 'approved', 'amount' => 1349.49];
        }
        throw new RuntimeException("Servicio desconocido: $url");
    }
}

class ApiGateway {
    private array $servicesUrls = [
        'users'    => 'http://user-service/api/users',
        'orders'   => 'http://order-service/api/orders',
        'payments' => 'http://payment-service/api/payments'
    ];

    public function __construct(private HttpClient $http) {}

    public function route(string $service, string $method, string $endpoint = '', array $data = []): array {
        if (!array_key_exists($service, $this->servicesUrls)) {
            return [
                'status' => 404,
                'error'  => "Servicio '$service' no encontrado"
            ];
        }

        $baseUrl = $this->servicesUrls[$service];
        $fullUrl = $endpoint ? rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/') : $baseUrl;

        $startTime = microtime(true);

        try {
            $options  = ['timeout' => 3.0];
            $response = $this->http->request($method, $fullUrl, $data, $options);

            $responseTime = microtime(true) - $startTime;
            $this->logRequest($method, $service, $responseTime);

            return [
                'status' => 200,
                'data'   => $response
            ];

        } catch (TimeoutException $e) {
            $responseTime = microtime(true) - $startTime;
            $this->logRequest($method, $service, $responseTime);

            return [
                'status' => 504,
                'error'  => "Gateway Timeout: El servicio '$service' no respondió a tiempo."
            ];

        } catch (Exception $e) {
            $responseTime = microtime(true) - $startTime;
            $this->logRequest($method, $service, $responseTime);

            return [
                'status' => 500,
                'error'  => "Internal Gateway Error: " . $e->getMessage()
            ];
        }
    }

    private function logRequest(string $method, string $service, float $responseTime): void {
        $formattedTime = round($responseTime, 4);
        $date          = date('Y-m-d H:i:s');
        echo "[{$date}] LOG: Method: {$method} | Service: {$service} | Response Time: {$formattedTime}s\n";
    }
}

$gateway = new ApiGateway(new HttpClient());

$services = [
    ['users',    'GET',  '',        []],
    ['orders',   'GET',  '',        []],
    ['payments', 'POST', '',        ['amount' => 1349.49]],
    ['orders',   'GET',  '42',      []],
];

foreach ($services as [$service, $method, $endpoint, $data]) {
    $result = $gateway->route($service, $method, $endpoint, $data);
    if (isset($result['error'])) {
        echo "  ERROR {$result['status']}: {$result['error']}\n";
    } else {
        echo "  OK {$result['status']}: " . json_encode($result['data']) . "\n";
    }
    echo "\n";
}

$result = $gateway->route('inventory', 'GET');
echo "  ERROR {$result['status']}: {$result['error']}\n";
