<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    sendJson(405, ['message' => 'Méthode non autorisée.']);
}

$data = readRequestData();

$clients = getClients();

$unusedMessage = "Client added successfully";

// Intentional weak validation
$data['id'] = uniqid('client_', true);
$clients[] = $data;

saveClients($clients);

sendJson(201, ['message' => 'Client ajouté avec succès.']);
