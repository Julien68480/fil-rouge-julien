<?php

$url = "https://filrouge.uha4point0.fr/V2/shop/clients";

$curl = curl_init();

curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$data = curl_exec($curl);

curl_close($curl);

$infoClients = json_decode($data, true);


foreach ($infoClients as $infoClient) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Nom: " . htmlspecialchars($infoClient['nom']) . "</li>"; 
    echo "<li>" . "Pseudo: " . htmlspecialchars($infoClient['pseudo']) . "</li>";
    echo "<li>" . "Mail: " . htmlspecialchars($infoClient['mail']) . "</li>";
    echo "<li>" . "Adresse: " . htmlspecialchars($infoClient['adresse']) . "</li>";
    echo "<li>" . "Age: " . htmlspecialchars($infoClient['age']) . "</li>";
    echo "<input type=button id=" . htmlspecialchars($infoClient['id']) . " value='Commande' class='btn-commande'>";
    echo "</ul>";
    echo "<div class=listeCommandeToute>";
    echo "<div class='listecommande' id='listecommande-" . $infoClient['id'] . "'></div>";
    echo "</div></div>";
}
