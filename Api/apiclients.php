<?php

$url = "https://filrouge.uha4point0.fr/V2/shop/clients";

$curl = curl_init();

curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$data = curl_exec($curl);

curl_close($curl);

$results = json_decode($data, true);


foreach ($results as $infoClients) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Nom: " . htmlspecialchars($infoClients['nom']) . "</li>"; 
    echo "<li>" . "Pseudo: " . htmlspecialchars($infoClients['pseudo']) . "</li>";
    echo "<li>" . "Mail: " . htmlspecialchars($infoClients['mail']) . "</li>";
    echo "<li>" . "Adresse: " . htmlspecialchars($infoClients['adresse']) . "</li>";
    echo "<li>" . "Age: " . htmlspecialchars($infoClients['age']) . "</li>";
    echo "<input type=button id=" . htmlspecialchars($infoClients['id']) . " value='Commande' class='btn-commande'>";
    echo "</ul>";
    echo "<div class=listeCommandeToute>";
    echo "<div class='listecommande' id='listecommande-" . $infoClients['id'] . "'></div>";
    echo "</div></div>";
}
