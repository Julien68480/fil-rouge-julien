<header class="header">
    <?php
    session_start();
    ?>

    <img class="logo" src="image/logo-sap.png">
    <h1 class="titre">System Applications and Products</h1>
    <?php
    if (isset($_SESSION['admin'])) {
        if ($_SESSION['admin'] == 1) {
            echo '<a href ="creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Créer un utilisateur</button></a>';
        }
    }
    ?>
</header>