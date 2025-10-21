<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="Utilisateur/suppressionUser.js" defer></script>

</head>

<body class="body">
    <div class="wrapper">
        <?php require_once(__DIR__ . '/footerHeader/header.php') ?>;
        <main class="main">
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
                if (($Administrateur['superAdministrateur']== 0)) {
                    echo "<div class=listeAdmin>";
                    echo "<ul class='ulAdmin'>";
                    echo "<li>" . "Utilisateur: " . htmlspecialchars($Administrateur['utilisateur']) . "</li></br>";
                    echo "<input type=button id=" . htmlspecialchars($Administrateur['id_administrateur']) . " value='supprimer' class='supUser '>
                </div>";
                    $id_admin = $Administrateur['id_administrateur'];
                }
            }
            echo '<a href="creationUtilisateur.php"><button class="creationUser btn-formulaire" id="boutoncreationuser">Retour</button></a>';
            ?>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php') ?>;
    </div>
</body>

</html>