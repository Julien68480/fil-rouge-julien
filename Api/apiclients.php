<?php
$Pseudo = 'Julien';
$MDP = 'Raisnoco68';
try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}


foreach ($mysqlShop->query('SELECT * FROM clients') as $infoClient) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Nom: " . htmlspecialchars($infoClient['nom']) . "</li>";
    echo "<li>" . "Pseudo: " . htmlspecialchars($infoClient['pseudo']) . "</li>";
    echo "<li>" . "Mail: " . htmlspecialchars($infoClient['mail']) . "</li>";
    echo "<li>" . "Adresse: " . htmlspecialchars($infoClient['adresse']) . "</li>";
    echo "<li>" . "Age: " . htmlspecialchars($infoClient['age']) . "</li>";
    echo "<input type=button id='" . htmlspecialchars($infoClient['id_client']) . "' value='Commande' class='btn-commande pop'>";
    echo "</ul>
    </div>";
}
echo "<section>
        <div class='fondPopUp'>
                <div class='listecommande' id='listecommande'>
                </div> 
                <div class='button'>
                <button id='fermeture'>X</button>
                </div>
        </div>
    </section>";
?>


<script>
    const openPopup = () => {
        const popup = document.querySelector(".fondPopUp");
        popup.classList.add("active-popup");
    };

    const closePopup = () => {
        const popup = document.querySelector(".fondPopUp");
        popup.classList.remove("active-popup");
    };

    document.addEventListener('DOMContentLoaded', () => {
        // Boutons d'ouverture (classe .pop)
        const openButtons = document.querySelectorAll(".pop");
        openButtons.forEach(btn => {
            btn.addEventListener('click', openPopup);
        });

        // Bouton de fermeture (id="fermeture")
        const closeButton = document.getElementById("fermeture");
        if (closeButton) {
            closeButton.addEventListener('click', closePopup);
        }
    });
</script>
