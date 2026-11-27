<?php
declare(strict_types=1);

/**
 * Retourne une réponse JSON puis arrête le script.
 */
function sendJson(int $status, array $data): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Lit les clients enregistrés dans le fichier JSON.
 */
function getClients(): array
{
    $file = __DIR__ . '/../data/clients.json';

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $clients = json_decode($content ?: '[]', true);

    return is_array($clients) ? $clients : [];
}

/**
 * Enregistre la liste des clients dans le fichier JSON.
 */
function saveClients(array $clients): bool
{
    $file = __DIR__ . '/../data/clients.json';
    $json = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents($file, $json . PHP_EOL, LOCK_EX) !== false;
}

/**
 * Lit et valide les données JSON envoyées par le navigateur.
 */
function readRequestData(): array
{
    $content = file_get_contents('php://input');
    $data = json_decode($content ?: '', true);

    if (!is_array($data)) {
        sendJson(400, ['message' => 'Données JSON invalides.']);
    }

    return $data;
}

/**
 * Vérifie les champs obligatoires d'un client.
 */
function validateClient(array $data): array
{
    $name = trim((string) ($data['name'] ?? ''));
    $email = trim((string) ($data['email'] ?? ''));
    $phone = trim((string) ($data['phone'] ?? ''));

    if ($name === '' || $email === '' || $phone === '') {
        sendJson(400, ['message' => 'Tous les champs sont obligatoires.']);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(400, ['message' => 'Adresse e-mail invalide.']);
    }

    return [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ];
}
