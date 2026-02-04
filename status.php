<?php

declare(strict_types=1);

/**
 * Restituisce una stringa di stato del servizio.
 */
function serviceStatus(string $serviceName): string
{
    return "Servizio {$serviceName}: pronto";
}

$serviceName = $argv[1] ?? 'demo';
echo serviceStatus($serviceName) . PHP_EOL;



/* 

Come testarlo da terminale
•	php status.php
•	php status.php api
•	php status.php database
Output atteso (esempio):
Servizio api: pronto
Servizio database: pronto
*/  