<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Client SOAP in PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .result-box { background-color: #f4f4f4; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        h1 { color: #333; }
        h2 { color: #0056b3; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h1>Risultati dal Server SOAP (Java)</h1>

<?php
// 1. Configurazione: Inserisci qui l'URL esatto del tuo WSDL
$wsdlUrl = "http://localhost:8080/calcolatrice?wsdl";

try {
    // 2. Creazione del Proxy
    // Disabilitiamo la cache del WSDL per assicurarci di leggere sempre l'ultima versione durante lo sviluppo
    $opzioni = array(
        'exceptions' => true // Permette di catturare gli errori nel blocco catch
    );
    $client = new SoapClient($wsdlUrl, $opzioni);

    // --- CHIAMATA 1: Metodo "Hello" ---
    echo "<div class='result-box'>";
    echo "<h2>1. Test Metodo 'Hello'</h2>";

    $nome = "Visitatore";
    // NOTA: JAX-WS in Java si aspetta spesso i parametri chiamati 'arg0', 'arg1', ecc.
    $parametriHello = array('arg0' => $nome);
    $rispostaHello = $client->hello($parametriHello);

    // In Java JAX-WS, l'oggetto restituito solitamente si trova dentro la proprietà 'return'
    echo "<p>Risposta dal server: <strong>" . $rispostaHello->return . "</strong></p>";
    echo "</div>";


    // --- CHIAMATA 2: Metodo "Operazioni" ---
    echo "<div class='result-box'>";
    echo "<h2>2. Test Metodo 'Operazioni'</h2>";

    // 1. Prepara i parametri (i numeri da inviare)
    $num1 = 10;
    $num2 = 2;
    $parametri = array('arg0' => $num1, 'arg1' => $num2);

    // 2. CHIAMA IL METODO CORRETTO: "calcolaTutto" (non "risultati")
    $risposta = $client->calcolaTutto($parametri);

    // 3. ESTRAI I DATI: L'oggetto 'Risultati' si trova dentro la proprietà 'return'
    $dati = $risposta->return;

    // 4. Stampa a video
    echo "<ul>";
    echo "<li>Numero1: " . $num1 .  "</li>";
    echo "<li>Numero2: " . $num2 .  "</li>";
    echo "<li>Somma: " . $dati->somma . "</li>";
    echo "<li>Differenza: " . $dati->differenza . "</li>";
    echo "<li>Prodotto: " . $dati->prodotto . "</li>";
    echo "<li>Divisione: " . $dati->divisione . "</li>";
    echo "</ul>";

} catch (SoapFault $e) {
    // Gestione degli errori (es. server Java spento o WSDL errato)
    echo "<div class='result-box error'>";
    echo "<h2>Errore di Connessione SOAP</h2>";
    echo "<p>Dettaglio errore: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>

</body>
</html>