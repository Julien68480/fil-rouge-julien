<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="javascript/ajoutCommande.js" defer></script>
</head>
<h1>En Dév...</h1>


<?php

$option = ['option' => ['min_range' => 1]];
if (isset($_GET['id_client']) && filter_var($_GET['id_client'], FILTER_VALIDATE_INT, $option) !== false) {
}

require_once(__DIR__ . '/Utilisateur/identifiant.php');

try {
    $mysqlShop = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion base : ' . $e->getMessage());
}
$idClient = $_GET['id_client'];

$stmt = $mysqlShop->prepare('SELECT * FROM clients WHERE id_client = :id');
$stmt->execute(['id' => $idClient]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<div class=clientCommande>";
echo "<ul class='infoClient'>";
echo "<li>" . "Nom: " . htmlspecialchars($client['nom']) . "</li>";
echo "<li>" . "Mail: " . htmlspecialchars($client['mail']) . "</li>";
echo "<li>" . "Adresse: " . htmlspecialchars($client['adresse']) . "</li>
        </ul>";

echo '<h2> Rajout commande</h2></br></br>          
<form id="commande" class="commande" method="POST"> 
  <table>';
    foreach ($mysqlShop->query("SELECT produit, id_produits FROM produits") as $produit) {
    echo '<tr><td><label for='. htmlspecialchars($produit['id_produits']) .'> '. htmlspecialchars($produit["produit"]) .'<label></td>
    <td><input id='. htmlspecialchars($produit['id_produits']) .' type="checkbox" value='. htmlspecialchars($produit['id_produits']) .'  name="produit"></td></tr>';
    };
echo '</table></br>';

echo '<select name="payement" id="payement">
<option value="">--Payement--</option>
<option value="virementBancaire">Virement bancaire</option>
<option value="carteBancaire">Carte bancaire</option>
<option value="cash">Cash</option>
<option value="cheque">Chéque</option>
</select></br></br>';


echo '<select name="enseigne" id="enseigne">
  <option value="">--Enseigne--</option>
  <option value="https://upload.wikimedia.org/wikipedia/en/thumb/1/12/Carrefour_logo_no_tag.svg/97px-Carrefour_logo_no_tag.svg.png">Carrefour</option>
<option value="https://upload.wikimedia.org/wikipedia/en/thumb/d/d2/Pizza_Hut_logo.svg/254px-Pizza_Hut_logo.svg.png">Pizza Hut</option>
<option value="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Ikea_logo.svg/249px-Ikea_logo.svg.png">Ikea</option>
<option value="https://upload.wikimedia.org/wikipedia/en/7/78/Système_U_2009.jpg">Système U</option>
</select></br></br>';



echo '</br></br><input action="Api/APIajoutcommande.php" type="submit" class="btnCommande" id="btnCommande" value="Commande"></br></br>
</form>';


?>


