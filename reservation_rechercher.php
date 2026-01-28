<?php
require 'init.php';
if ($_SESSION['utilisateur_type'] == '(Guide)')
{
    $_SESSION['erreur'] = "Vous n'avez pas accès à la page reservation_rechercher";
    header('Location: liste_voyages.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rechercher'])) {
    $destination = $_POST['destination'];
    $nom_client = $_POST['nom_client'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $conditions = array();
    
    if (!empty($destination)) {
        $conditions[] = "DESTINATION_VOY like '%$destination%'";
    }
    if (!empty($nom_client)) {
        $conditions[] = "(PRENOM_CLI like '%$nom_client%' or NOM_CLI like '%$nom_client%')";
    }
    if (!empty($date_debut)) {
        $date_debut = changerDate($date_debut);
        $conditions[] = "DATE_VOYAGE >= TO_DATE('$date_debut', 'RRRR-MM-DD')";
    }
    if (!empty($date_fin)) {
        $date_fin = changerDate($date_fin);
        $conditions[] = "DATE_VOYAGE <= TO_DATE('$date_fin', 'RRRR-MM-DD')";
    }
    
    if ($_SESSION['utilisateur_type'] == '(Client)') {
        $conditions[] = "NO_CLIENT = " . $_SESSION['utilisateur_ID'];
    }
    
    $condition_existe = "";
    if (!empty($conditions)) {
        $condition_existe = "WHERE " . implode(" AND ", $conditions);
    }
    
    $stid = oci_parse($conn, "select NO_CLIENT, PRENOM_CLI, NOM_CLI, DATE_VOYAGE, NO_AUTOBUS_VOY, DESTINATION_VOY
                               from (select * from TP2_RESERVATION union select * from TP2_RESERVATION_ARCHIVE)
                               natural join TP2_CLIENT
                               natural join (select * from TP2_VOYAGE union select * from TP2_VOYAGE_ARCHIVE)
                               $condition_existe
                               order by DATE_VOYAGE desc");
                               oci_execute($stid);
                               $resultats = [];
                               while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS)) {
                                   $resultats[] = $row;
                               }
                               $_SESSION['resultats_recherche'] = $resultats;
                               oci_free_statement($stid);
                               header('Location: liste_reservations.php');
                               exit;
}
?>
 
<html>
<head>
<title>Rechercher des réservations - Sports-par-bus inc.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
<?php include 'entete.php'; ?>
 
<form method="post" action="reservation_rechercher.php">
<p>
<label for="destination">Destination :</label>
<input type="text" id="destination" name="destination">
</p>
<p>
<label for="nom_client">Nom du client :</label>
<input type="text" id="nom_client" name="nom_client">
</p>
<p>
<label for="date_debut">Date de début :</label>
<input type="date" id="date_debut" name="date_debut">
</p>
<p>
<label for="date_fin">Date de fin :</label>
<input type="date" id="date_fin" name="date_fin">
</p>
<p>
<input type="submit" name="rechercher" value="OK">
<a href="liste_reservations.php"><button type="button">Annuler</button></a>
</p>
</form>
 
<?php include 'footer.php'; ?>
</body>
</html>
 