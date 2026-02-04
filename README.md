# service-status-maintenance

#Prova Esame


#Motivo del doc.

    Descrizione di come testare una funzione.

   - Dopo aver creato il file "status.php", ci va inserito il codice da testare;

-----------------------------------------------------------------------------------------------------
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

-----------------------------------------------------------------------------------------------------------


##Come testarlo da terminale

	- php status.php 
    - php status.php api
    - php status.php database

     Bisogna aprire il terminale e lanciare, uno per volta, i 3 comandi sopra indicati.

##Output atteso (esempio):

    Se tutti i test vengono eseguiti correttamente ed il file e corretto, il terminale deve restituire le seguebti risposte.

    Servizio demo: pronto
    Servizio api: pronto
    Servizio database: pronto

