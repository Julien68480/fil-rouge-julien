<header class="header">
    <img class="logo" src="image/logo-sap.png">
    <h1 class="titre">System Appli and Products</h1>
    <?php
    if (isset($_SESSION['admin'])) {
            echo '<a href ="creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Créer/Modifier un utilisateur</button></a>';
    }
    ?>
</header>