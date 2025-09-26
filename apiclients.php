<?php

$url = "https://filrouge.uha4point0.fr/V2/shop/clients";

$curl = curl_init();

curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$data = curl_exec($curl);

curl_close($curl);

$results = json_decode($data, true);


foreach ($results as $result) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Nom: " . $result['nom'] . "</li>";
    echo "<li>" . "Pseudo: " . $result['pseudo'] . "</li>";
    echo "<li>" . "Mail: " . $result['mail'] . "</li>";
    echo "<li>" . "Adresse: " . $result['adresse'] . "</li>";
    echo "<li>" . "Age: " . $result['age'] . "</li>";
    echo "<input type=button id=" . $result['id'] . " value='Commande' class='btn-commande'>";
    echo "</ul>";
    echo "<div class=listeCommandeToute>";
    echo "<div class='listecommande' id='listecommande-" . $result['id'] . "'></div>";
    echo "</div></div>";
}
