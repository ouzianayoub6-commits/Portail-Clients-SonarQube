<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

$debugmode=true;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(405, ['message' => 'Méthode non autorisée.']);
}

$data = readRequestData();
$id = trim((string) ($data['id'] ?? ''));

if ($id === '') {
    sendJson(400, ['message' => 'Identifiant du client manquant.']);
}

$clientData = validateClient($data);
$clients = getClients();
$clientFound = false;

foreach ($clients as &$client) {
    if (($client['id'] ?? '') === $id) {
        $client = array_merge($client, $clientData);
        $clientFound = true;
        break;
    }
}
unset($client);

if (!$clientFound) {
    sendJson(404, ['message' => 'Client introuvable.']);
}

if (!saveClients($clients)) {
    sendJson(500, ['message' => 'Impossible de modifier le client.']);
}

sendJson(200, ['message' => 'Client modifié avec succès.']);
