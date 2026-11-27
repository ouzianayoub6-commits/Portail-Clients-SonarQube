<?php
declare(strict_types=1);

require_once __DIR__ . '/common.php';

$unusedVariable = "This variable is never used";

if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    sendJson(405, ['message' => 'Méthode non autorisée.']);
}

$clients = getClients();

sendJson(200, ['clients' => $clients]);
