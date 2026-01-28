<?php
require 'init.php';
if ($_SESSION['utilisateur_type'] == '(Client)')
{
    $_SESSION['erreur'] = "Vous n'avez pas accès à la page voyage";
    header('Location: liste_reservations.php');
    exit;
}
if (!isset($_POST['voyage_selectionne']))
{
    $_SESSION['erreur'] = 'Veuiller choisir un voyage';
    header('Location: liste_voyages.php');
    exit;
}
list($date_voyage, $no_autobus) = explode('_', $_POST['voyage_selectionne']);

$date_voyage_formatee = changerDate($date_voyage);

$stid = oci_parse($conn, "select V.DATE_VOYAGE, V.NO_AUTOBUS_VOY, V.DESTINATION_VOY, G.NOM_GUI, V.HEURE_REPAS_VOY, V.HEURE_RETOUR_VOY,
                          T.NOM_TRA, A.MARQUE_AUT, A.ANNEE_AUT, A.NB_PLACE_AUT, A.NO_SERIE_AUTOBUS, V.CHEMIN_PHOTO_PROMO_VOY, V.NOTE_VOY
                          from TP2_VOYAGE V
                          join TP2_GUIDE G on V.NO_GUIDE = G.NO_GUIDE
                          join TP2_AUTOBUS A on V.NO_SERIE_AUTOBUS = A.NO_SERIE_AUTOBUS
                          join TP2_TRANSPORTEUR T on A.CODE_TRANSPORTEUR = T.CODE_TRANSPORTEUR
                          where V.NO_AUTOBUS_VOY = :no_autobus and V.DATE_VOYAGE = to_date(:date_voyage, 'RRRR-MM-DD')");
oci_bind_by_name($stid, ':no_autobus', $no_autobus);
oci_bind_by_name($stid, ':date_voyage', $date_voyage_formatee);
oci_execute($stid);

$row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS);

if (!$row) {
    echo "Détails du voyage introuvables.";
    exit;
}

?>
 
<html>
<head>
<title>Détails du voyage - Sports-par-bus inc.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
<?php include 'entete.php'; ?>
 
<p>Détails du voyage</p>
<p>Numéro d'autobus : <?php echo $row['NO_AUTOBUS_VOY']; ?></p>
<p>Date du voyage : <?php echo $row['DATE_VOYAGE']; ?></p>
<p>Destination : <?php echo $row['DESTINATION_VOY']; ?></p>
<p>Guide : <?php echo $row['NOM_GUI']; ?></p>
<p>Heure de repas : <?php echo changerTemps($row['HEURE_REPAS_VOY']); ?></p>
<p>Heure de retour : <?php echo changerTemps($row['HEURE_RETOUR_VOY']); ?></p>
<p>Transporteur : <?php echo $row['NOM_TRA']; ?></p>
<p>Marque : <?php echo $row['MARQUE_AUT']; ?></p>
<p>Année : <?php echo $row['ANNEE_AUT']; ?></p>
<p>Nombre de places : <?php echo $row['NB_PLACE_AUT']; ?></p>
<p>Numéro de série : <?php echo $row['NO_SERIE_AUTOBUS']; ?></p>
<p>Note : <?php echo $row['NOTE_VOY']; ?></p>
<?php if ($row['CHEMIN_PHOTO_PROMO_VOY']) { ?>
<p>Promotion :<br><img src="<?php echo htmlspecialchars($row['CHEMIN_PHOTO_PROMO_VOY']); ?>" style="width:100%;"></p>
<?php } ?>
 
<p><a href="liste_voyages.php">Retour à la liste des voyages</a></p>
 
<?php include 'footer.php'; ?>
</body>
</html>
<?php 
oci_free_statement($stid);
?>
