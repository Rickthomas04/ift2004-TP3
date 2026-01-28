<?php
require 'init.php';
include 'entete.php'; 
if ($_SESSION['utilisateur_type'] == '(Client)')
{
    $_SESSION['erreur'] = "Vous n'avez pas accès à la page reservation";
    header('Location: liste_reservations.php');
    exit;
}
if ($_SESSION['utilisateur_type'] == '(Guide)')
{
    $_SESSION['erreur'] = "Vous n'avez pas accès à la page liste_reservation";
    header('Location: liste_voyages.php');
    exit;
}
if (!isset($_SESSION['mode']) && !isset($_GET['status']))
{
    $_SESSION['erreur'] = "Vous devez passez par la page liste_reservations pour avoir la page reservation";
    header('Location: liste_reservations.php');
    exit;
}
if (!isset($_SESSION['mode']))
{
    $_SESSION['mode'] = $_GET['status'];
}
if (isset($_GET['status']) && ($_SESSION['mode'] != $_GET['status']))
{
    $_SESSION['mode'] = $_GET['status'];
}
if ($_SESSION['mode'] == 'modifier'){
    $no_client = $_GET['noclient'];
    $date_voyage = $_GET['date'];
} else if ($_SESSION['mode'] == 'ajout')
{
    $no_client = '';
    $date_voyage = '';
}
$client_nom_prenom = '';
$no_autobus = '';
$heure_depart ='';
$nombre_jours ='';
if ($_SESSION['mode'] == 'modifier') {
    $stid = oci_parse($conn, "select NO_CLIENT, PRENOM_CLI, NOM_CLI, DATE_VOYAGE, NO_AUTOBUS_VOY, HEURE_DEPART, NB_JOUR_RES from TP2_RESERVATION
    natural join TP2_CLIENT where NO_CLIENT = " . $no_client ." and DATE_VOYAGE = to_date('" . changerDate($date_voyage)."', 'RRRR-MM-DD')");
    oci_execute($stid);
    $row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS);
    if($row) {
        $client_nom_prenom = $row['PRENOM_CLI'] . ' ' . $row['NOM_CLI'];
        $date_voyage = changerDate($row['DATE_VOYAGE']);
        $no_autobus = $row['NO_AUTOBUS_VOY'];
        $heure_depart = $row['HEURE_DEPART'];
        $nombre_jours = $row['NB_JOUR_RES'];
    }
    oci_free_statement($stid);
}

if (isset($_POST['submit'])) {
    $num_client = $_POST['no_client'];
    list($date_voyage, $no_autobus, $heure_depart) = explode('_', $_POST['date_autobus_heure']);
    $nombre_jours = $_POST['nombre_jours'];
    if ($_SESSION['mode'] == 'ajout') {
        $stid = oci_parse($conn, "insert into TP2_RESERVATION (NO_CLIENT, DATE_VOYAGE, NO_AUTOBUS_VOY, HEURE_DEPART, NB_JOUR_RES) values (". $num_client. ", to_date('". $date_voyage. "', 'RRRR-MM-DD'), ". $no_autobus. ", to_timestamp('" . changerTemps($heure_depart) . "', 'RRRR-MM-DD HH:MI:SS') , " .$nombre_jours . ")");
    } else if ($_SESSION['mode'] == 'modifier'){
        $stid = oci_parse($conn, "update TP2_RESERVATION SET NO_AUTOBUS_VOY = ". $no_autobus. ", HEURE_DEPART = to_timestamp('" . changerTemps($heure_depart) . "', 'RRRR-MM-DD HH:MI:SS'), NB_JOUR_RES = " .$nombre_jours . " where NO_CLIENT = ". $num_client. " and DATE_VOYAGE = to_date('". $date_voyage. "', 'RRRR-MM-DD')");
    }
    oci_execute($stid);
    oci_free_statement($stid);
    header('Location: liste_reservations.php');
    exit;
}
?>
<html>
<head>
<title>Sports-par-bus inc.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
<form method="post" action="reservation.php?<?php if($_SESSION['mode'] == 'modifier') echo 'noclient=' . htmlspecialchars($no_client) . '&date=' . htmlspecialchars($date_voyage); ?>">
<p>
<label for="no_client">Client :</label>
<select name="no_client" id="no_client">
<?php
            $stid_clients = oci_parse($conn, "select NO_CLIENT, PRENOM_CLI, NOM_CLI from TP2_CLIENT");
            oci_execute($stid_clients);
            while ($ligne = oci_fetch_array($stid_clients, OCI_ASSOC+OCI_RETURN_NULLS)) {
                $selectionne = '';
                if ($ligne['NO_CLIENT'] == $no_client) {
                    $selectionne = 'selected';
                } 
echo "<option value=\"{$ligne['NO_CLIENT']}\" $selectionne> {$ligne['NO_CLIENT']} - {$ligne['PRENOM_CLI']}  {$ligne['NOM_CLI']}</option>";
 } ?>
<?php oci_free_statement($stid_clients);?>
</select>
</p>
<p>
<label for="date_autobus_heure">Date de voyage, autobus et heure de départ :</label>
<select name="date_autobus_heure" id="date_autobus_heure">
<option value="">Sélectionnez une date, un autobus et une heure de départ</option>
<?php
            $stid_departs = oci_parse($conn, "select to_char(DATE_VOYAGE, 'RRRR-MM-DD') as DATE_VOYAGE, NO_AUTOBUS_VOY, HEURE_DEPART 
            from TP2_DEPART order by DATE_VOYAGE, NO_AUTOBUS_VOY, HEURE_DEPART");
            oci_execute($stid_departs);
            while ($ligne = oci_fetch_array($stid_departs, OCI_ASSOC+OCI_RETURN_NULLS)) {
                $selectionne = '';
                if ($ligne['DATE_VOYAGE'] == $date_voyage && $ligne['NO_AUTOBUS_VOY'] == $no_autobus && $ligne['HEURE_DEPART'] == $heure_depart) {
                    $selectionne = 'selected';
                }
                echo "<option value=\"{$ligne['DATE_VOYAGE']}_{$ligne['NO_AUTOBUS_VOY']}_{$ligne['HEURE_DEPART']}\" $selectionne>{$ligne['DATE_VOYAGE']} - Autobus: {$ligne['NO_AUTOBUS_VOY']} - Heure: {$ligne['HEURE_DEPART']}</option>";
            }
            oci_free_statement($stid_departs);
            ?>
</select>
</p>
<p>
<label for="nombre_jours">Nombre de jours :</label>
<input type="text" name="nombre_jours" id="nombre_jours" value="<?php echo htmlspecialchars($nombre_jours); ?>">
</p>
<p>
<input type="submit" name="submit" value="OK">
<a href="liste_reservations.php"><button type="button">Annuler</button></a>
</p>
</form>
<?php include 'footer.php'; ?>
</body>
</html>
