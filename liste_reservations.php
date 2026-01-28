<?php
require 'init.php';
?>
<html>
<head>
<title> Réservations Sports-par-bus inc.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
<body>
<?php include 'entete.php';?>
<?php 
if (isset($_SESSION['erreur']))
{
    echo $_SESSION['erreur'];
    unset($_SESSION['erreur']);
}
if ($_SESSION['utilisateur_type'] == '(Guide)')
{
    $_SESSION['erreur'] = "Vous n'avez pas accès à la page liste_reservation";
    header('Location: liste_voyages.php');
    exit;
}
if ($_SESSION['utilisateur_type'] == '(Client)'){
    $stid_photo = oci_parse($conn, 'select CHEMIN_PHOTO_PROMO_VOY FROM TP2_VOYAGE where DATE_VOYAGE > SYSDATE order by DBMS_RANDOM.VALUE');
    oci_execute($stid_photo);
    $row = oci_fetch_array($stid_photo, OCI_ASSOC+OCI_RETURN_NULLS);
    if ($row) {
        echo '<img src="' . htmlspecialchars($row['CHEMIN_PHOTO_PROMO_VOY']) . '" style="width:100%;">';
    }
    oci_free_statement($stid_photo);
}
?>
<table>
<tr>
<th> Numéro de client </th>
<th> Prénom </th>
<th> Nom </th>
<th> Date du voyage </th>
<th> Numéro d'autobus </th>
<th> Destination </th>
<?php 
$recherche = isset($_SESSION['resultats_recherche']); 
if(isset($_POST['Toutes'])){ 
    unset($_SESSION['resultats_recherche']);
    $recherche = false;
}
 
if ($_SESSION['utilisateur_type'] == '(Administrateur)')
{ ?>
<th> Modifier une réservation </th>
</tr>
<?php 
if ($recherche) { 
    $resultats = $_SESSION['resultats_recherche'];
} else {
$stid = oci_parse($conn, 'select NO_CLIENT, PRENOM_CLI, NOM_CLI, DATE_VOYAGE, NO_AUTOBUS_VOY, DESTINATION_VOY from (select * from TP2_RESERVATION union select * from TP2_RESERVATION_ARCHIVE) 
natural join TP2_CLIENT natural join (select * from TP2_VOYAGE union select * from TP2_VOYAGE_ARCHIVE) order by DATE_VOYAGE desc');
    oci_execute($stid);
    $resultats = [];
    while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS))
    { $resultats[]= $row;
    } oci_free_statement($stid);
}
    foreach ($resultats as $row) { ?>
<tr>
<td><?php echo $row['NO_CLIENT'] ?> </td>
<td><?php echo $row['PRENOM_CLI'] ?></td>
<td><?php echo $row['NOM_CLI'] ?></td>
<td><?php echo $row['DATE_VOYAGE'] ?></td>
<td><?php echo $row['NO_AUTOBUS_VOY'] ?></td>
<td><?php echo $row['DESTINATION_VOY'] ?></td>
<td><a href="reservation.php?noclient=<?php echo $row['NO_CLIENT'];?>&amp;date=<?php echo $row['DATE_VOYAGE'];?>&amp;status=modifier">Modifier</a></td>
</tr>
<?php   }?>
<?php }  ?>
<?php if ($_SESSION['utilisateur_type'] == '(Client)')
{ ?>
<?php $stid = oci_parse($conn, 'select NO_CLIENT, PRENOM_CLI, NOM_CLI, DATE_VOYAGE, NO_AUTOBUS_VOY, DESTINATION_VOY from TP2_RESERVATION natural join TP2_CLIENT natural join TP2_VOYAGE where NO_CLIENT =' . $_SESSION['utilisateur_ID']);
    oci_execute($stid);
    while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS))
    { ?>
<tr>
<td><?php echo $row['NO_CLIENT'] ?> </td>
<td><?php echo $row['PRENOM_CLI'] ?></td>
<td><?php echo $row['NOM_CLI'] ?></td>
<td><?php echo $row['DATE_VOYAGE'] ?></td>
<td><?php echo $row['NO_AUTOBUS_VOY'] ?></td>
<td><?php echo $row['DESTINATION_VOY'] ?></td>
</tr>
<?php  }
     oci_free_statement($stid)?>
<?php } ?>
</table>
<form method="post" action="reservation_rechercher.php">
<p>
<input type="submit"name="Rechercher" value="Rechercher" />
</p>
</form>
<?php if ($recherche) { ?>
<form method="post" action="liste_reservations.php">
<p>
<input type="submit" name="Toutes" value="Toutes" />
</p>
</form>
<?php   }?>
<?php 
if ($_SESSION['utilisateur_type'] == '(Administrateur)')
{?>
<form method="post" action="reservation.php?status=ajout">
<p>
<input type="submit" name="Créer" value="Créer" />
</p>
</form>
<form method="post"  action="liste_reservations.php">
<p>
<input style="display: inline-block;" type="submit" name="Archiver" value="Archiver réservations" />
<input style="display: inline-block;" type="date" name="date" placeholder="Entrez une date" />
</p>
</form>
<?php }?>
<?php if(isset($_POST['Archiver']))
{
    $datebrute = changerDate($_POST['date']);
    $p2 = $_SESSION['utilisateur_ID'];
    if (validateDate($datebrute, 'Y-m-d'))
    {
    $stdate = oci_parse($conn, "select to_date('". $datebrute ." ', 'RRRR-MM-DD') as nom from DUAL");
    oci_execute($stdate);
    while ($row = oci_fetch_array($stdate, OCI_ASSOC+OCI_RETURN_NULLS))
    {
        $p1 = $row['NOM'];
    }
    $starchive = oci_parse($conn, 'begin TP3_SP_ARCHIVER_VOYAGE(:p1, :p2); end;');
    oci_bind_by_name($starchive, ':p1', $p1);
    oci_bind_by_name($starchive, ':p2', $p2);
    oci_execute($starchive);
    } else {
        echo "La date n'est pas valide";
    }
}?>
<?php include 'footer.php';?>
</body>
</head>
</html>