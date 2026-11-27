<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(405, ['message' => 'Méthode non autorisée.']);
}

$data = readRequestData();
$id = trim((string) ($data['id'] ?? ''));

if ($id === '') {
    sendJson(400, ['message' => 'Identifiant du client manquant.']);
}

$clients = getClients();
$updatedClients = array_values(array_filter(
    $clients,
    static fn (array $client): bool => ($client['id'] ?? '') !== $id
));

if (count($updatedClients) === count($clients)) {
    sendJson(404, ['message' => 'Client introuvable.']);
}

if (!saveClients($updatedClients)) {
    sendJson(500, ['message' => 'Impossible de supprimer le client.']);
}

sendJson(200, ['message' => 'Client supprimé avec succès.']);
