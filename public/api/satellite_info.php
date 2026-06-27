<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$n2yo_token = getenv('N2YO_TOKEN');
if (!$n2yo_token) {
    $env_path = __DIR__ . '/../../.env';
    if (file_exists($env_path)) {
        foreach (file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with($line, '#')) continue;
            if (str_contains($line, '=')) {
                [$key, $value] = explode('=', $line, 2);
                if (trim($key) === 'N2YO_TOKEN') {
                    $n2yo_token = trim($value);
                    break;
                }
            }
        }
    }
}
$sat_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$sat_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Parametr id jest wymagany']);
    exit;
}

$url = "https://api.n2yo.com/rest/v1/satellite/tle/{$sat_id}?apiKey={$n2yo_token}";
$response = file_get_contents($url);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Błąd połączenia z API N2YO']);
    exit;
}

$data = json_decode($response, true);

echo json_encode([
    'sat_id'  => $data['info']['satid'] ?? null,
    'satname' => $data['info']['satname'] ?? null,
    'tle'     => $data['tle'] ?? null
]);
