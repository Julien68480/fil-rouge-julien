<?php 
require_once(__DIR__ . '/../Utilisateur/identifiant.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);

if(isset($_GET['page']) && !empty($_GET['page'])){
    $currentPage = (int) strip_tags($_GET['page']);
}else{
    $currentPage = 1;
}

$sql = 'SELECT COUNT(*) AS nbClients FROM clients';
$query = $db->prepare($sql);
$query->execute();
$result = $query->fetch();
$nbClients = (int) $result['nbClients'];
$parPage = 4;
$pages = ceil($nbClients / $parPage);
$offset = $parPage*($_GET['page']-1);
'SELECT * FROM clients ORDER BY id_client LIMIT '.$parPage.'OFFSET' .$offset;

for ($i=1; $i<=$pages;$i++)
    echo "<a href=\"\"$i/";
}
?>