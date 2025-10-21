<header class="header">
    <img class="logo" src="image/logo-sap.png">
    <h1 class="titre">System Appli and Products</h1>
    <?php

    if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
        echo '<a href ="creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Créer/Modifier un utilisateur</button></a>';
    }

    echo '
    <div id="heure" class="heure"></div>

    <script>
    function afficherHeure() {
    const options = { 
        weekday: "long", day: "numeric", month: "long", year: "numeric",
        hour: "2-digit", minute: "2-digit", second: "2-digit",
        hour12: false
    };
    const now = new Date();
    // Utiliser uniquement toLocaleDateString avec les options pour tout
    const heureFormatee = now.toLocaleDateString("fr-FR", options);
    document.getElementById("heure").textContent = heureFormatee;
    }

    setInterval(afficherHeure, 1000);
    afficherHeure();
    </script>
    ';
    ?>
</header>
<div id="ww_432bc81c4c078" v='1.3' loc='id' a='{"t":"ticker","lang":"fr","sl_lpl":1,"ids":["wl3631"],"font":"Arial","sl_ics":"one_a","sl_sot":"celsius","cl_bkg":"image","cl_font":"#FFFFFF","cl_cloud":"#FFFFFF","cl_persp":"#81D4FA","cl_sun":"#FFC107","cl_moon":"#FFC107","cl_thund":"#FF5722"}'>Plus de prévisions: <a href="https://meteolongue.com/paris_meteo_25_jours/" id="ww_432bc81c4c078_u" target="_blank">Prevision meteo a 25 jours</a></div>
<script async src="https://app3.weatherwidget.org/js/?id=ww_432bc81c4c078"></script>