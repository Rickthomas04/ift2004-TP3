<?php require 'init.php';
 include 'entete.php';
 if ($_SESSION['utilisateur_type'] == '(Client)')
 {
     $_SESSION['erreur'] = "Vous n'avez pas accès à la page liste_voyages";
     header('Location: liste_reservations.php');
     exit;
 }
 if (isset($_SESSION['erreur']))
 {
     echo $_SESSION['erreur'];
     unset($_SESSION['erreur']);
 }
if ($_SESSION['utilisateur_type'] == '(Guide)') {

 

$stid = oci_parse($conn, "select DATE_VOYAGE, NO_AUTOBUS_VOY, DESTINATION_VOY
                          from TP2_VOYAGE
                          where NO_GUIDE = " . $_SESSION['utilisateur_ID'] . "
                          order by DATE_VOYAGE desc");
oci_execute($stid);
}?>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
<form method="post" action="voyage.php">
<select name="voyage_selectionne" size="20">
<?php 
        if (isset($stid)) {
            while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS)) { 
                echo '<option value="' . htmlspecialchars($row['DATE_VOYAGE']) . '_' . htmlspecialchars($row['NO_AUTOBUS_VOY']) . '">';
                echo 'Date: ' . htmlspecialchars($row['DATE_VOYAGE']) . ' | Autobus: ' . htmlspecialchars($row['NO_AUTOBUS_VOY']) . ' | Destination: ' . htmlspecialchars($row['DESTINATION_VOY']);
                echo '</option>';
            }
            oci_free_statement($stid);
        } else {
            echo '<option value="">Aucun voyage disponible</option>';
        }
        ?>
</select>
<p>
<input type="submit" name="details" value="Détails">
</p>
</form>
<?php include 'footer.php'; ?>
</body>
</html>