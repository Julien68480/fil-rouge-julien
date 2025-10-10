<?php
$url = "https://filrouge.uha4point0.fr/V2/shop/commandes";

$curl = curl_init();

curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$reponse = curl_exec($curl);

curl_close($curl);

header('Content-Type: application/json'); 
// explique que la réponse sera sous forme de JSON
echo $reponse;
exit;
?>
<!-- permet de sécurisé la connexion a l'API côté serveur (presque)  -->
