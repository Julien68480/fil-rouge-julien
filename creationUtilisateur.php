<?php
if (isset($_SESSION['nomIdentifiant'])) {
    if ($_SESSION['admin'] == 1) {
        echo '<a href ="creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Créer un utilisateur</button></a>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="BaseDeDonne/ActuBaseDeDonne.js" defer></script>

</head>

<body class="body">

    <div class="wrapper">
        <?php require_once(__DIR__ . '/footerHeader/header.php'); ?>
        <main class="main">
            <h1 class="donneeClient">
                Ajout nouvelle utilisateur:
            </h1></br>
            <div class="formulaireNouvelleUtilisateur">
                <form class="formNewUser" method="POST">
                    <input type="text" class="nouvelleUtilisateur" name="nouvelleUtilisateur" placeholder="Utilisateur"></br></br>
                    <input type="password" class="MDPUtilisateur" name="MDPUtilisateur" placeholder="Mot de passe"></br></br>
                    <input type="submit" value="creation Utilisateur" class="creationUtilisateur">
                </form>
            </div>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
    </div>
</body>

</html>