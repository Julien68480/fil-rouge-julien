<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="BaseDeDonne/ActuBaseDeDonne.js" defer></script>
    <script type="module" src="javascript/popupadmin.js" defer></script>

</head>

<?php 
    require_once(__DIR__ . '/Utilisateur/identifiant.php'); 

try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}
foreach ($mysqlShop->query('SELECT * FROM administrateur') as $Administrateur) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Utilisateur: " . htmlspecialchars($Administrateur['utilisateur']) . "</li></br>";
    echo "<li>" . "Super Admin: " . htmlspecialchars($Administrateur['superAdministrateur']) . "</li></br>
    <input type=button id=" . htmlspecialchars($Administrateur['id_administrateur'])." value='modifier' class='modUser'></br></br>
    <input type=button id=supUser value='supprimer' class='supUser '>
    </div>";
    $id_admin = $Administrateur['id_administrateur'];
}
echo "<section>
    <div class='fondPopUp'>
            <div class='listecommande' id='listecommande'>";
                foreach ($mysqlShop->query('SELECT * FROM administrateur') as $Administrateur) {
                    if ($Administrateur['id_administrateur']== $id_admin)
                    echo '<div class=clientCommande>
                <form action="Utilisateur/ajoutUtilisateur.php" class="formNewUser" method="POST">
                    <input type="text" class="nouvelleUtilisateur" name="nouvelleUtilisateur" placeholder="Utilisateur"></br></br>
                    <input type="password" class="MDPUtilisateur" name="MDPUtilisateur" placeholder="Mot de passe"></br></br>
                    <input type="submit" value="Modification Utilisateur" class="creationUtilisateur">
                </form>
                    </div>';
                }
            echo "</div> 
            <div class='button'>
            <button id='fermeture'>X</button>
        </div>
    </div>
</section>";
?>
</html>