
<?php

require_once(__DIR__ . '/../Utilisateur/identifiant.php');

try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}

if (isset($_GET['page']) && !empty($_GET['page'])) {
    $currentPage = (int) strip_tags($_GET['page']);
} else {
    $currentPage = 1;
}

$sql = 'SELECT COUNT(*) AS nbClients FROM clients';

$query = $mysqlShop->prepare($sql);
$query->execute();
$result = $query->fetch();
$nbClients = (int) $result['nbClients'];
$parPage = 4;
$pages = ceil($nbClients / $parPage);
$offset = $parPage * ($currentPage - 1);



foreach ($mysqlShop->query('SELECT * FROM clients ORDER BY id_client LIMIT ' . $parPage . ' OFFSET ' . $offset) as $infoClient) {
    echo "<div class=clientCommande>";
    echo "<ul class='infoClient'>";
    echo "<li>" . "Nom: " . htmlspecialchars($infoClient['nom']) . "</li>";
    echo "<li>" . "Pseudo: " . htmlspecialchars($infoClient['pseudo']) . "</li>";
    echo "<li>" . "Mail: " . htmlspecialchars($infoClient['mail']) . "</li>";
    echo "<li>" . "Adresse: " . htmlspecialchars($infoClient['adresse']) . "</li>";
    echo "<li>" . "Age: " . htmlspecialchars($infoClient['age']) . "</li>";
    echo "<input type=button id='" . htmlspecialchars($infoClient['id_client']) . "' value='Voir commande' class='btn-commande popcommande'>";
    echo "<a href='ajoutCommande.php?id_client=" . htmlspecialchars($infoClient['id_client']) . "' target='_blank'><input type=button id='" . htmlspecialchars($infoClient['id_client']) . "' value='Rajout commande' class='btn-rajoutCommande'></a>";
    echo "</ul>
    </div>";
}
for ($i = 1; $i <= $pages; $i++) {
    echo "<a href=\"Page1.php?page=$i\"> $i/ </a>";
}
echo "<section>
        <div class='fondPopUp'>
                <div class='listecommande' id='listecommande'>
                </div> 
                <div class='button'>
                <button class ='fermeture' id='fermeture'>Retour</button>
                </div>
        </div>
        
    </section>";
?>