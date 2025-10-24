<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="BaseDeDonne/ActuBaseDeDonne.js" defer></script>
    <script type="module" src="javascript/popupcommande.js" defer></script>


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
echo "<li>" . "Pseudo: " . htmlspecialchars($client['pseudo']) . "</li>";
echo "<li>" . "Mail: " . htmlspecialchars($client['mail']) . "</li>";
echo "<li>" . "Adresse: " . htmlspecialchars($client['adresse']) . "</li>";
echo "<li>" . "Age: " . htmlspecialchars($client['age']) . "</li>";

echo '          
<form id="connexion" class="connexion" method="POST" action="Utilisateur/identification.php">
    <h2> Rajout commande</h2></br></br>

<select name="produit" id="produit">
  <option value="">--Produit--</option>';
  foreach ($mysqlShop->query('SELECT produit FROM produits') as $produit){
    echo '<option value="'.htmlspecialchars($produit['produit']).'">'.htmlspecialchars($produit['produit']).'</option>';
  }
echo '</select></br></br>';



echo '<select name="payement" id="payement">
<option value="">--Payement--</option>
<option value="virementBancaire">Virement bancaire</option>
<option value="carteBancaire">Carte bancaire</option>
<option value="cash">Cash</option>
<option value="cheque">Chéque</option>
</select></br></br>';

//     <input type="submit" class="btnCommande" id="btnCommande" value="Commande"></br></br>
//     ' . $today = date("j/n/Y");
// ' 
// </form>';





// foreach ($mysqlShop->query('SELECT produit FROM produits') as $produit)
// echo "<p>" . "Nom: " . htmlspecialchars($produit['produit']) . "</p>";

?>