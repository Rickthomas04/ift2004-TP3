<?php 
require 'init.php';
$numerouser = "";
$mdpuser = "";
$type = "";
$connexion = false;
?>
<html>
<head>
<title> Connexion  Sports-par-bus inc.</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
<body>
<?php include 'entete.php';?>
<form method="post" action="index.php">
<p>
Numéro d'utilisateur  <input type="text" name="numero" value="" />
Mot de passe <input type="text" name="motdepasse" value="" />
<input type="submit" value="Connexion" />
</p>
</form>
<?php
if (isset($_POST['numero']) and isset($_POST['motdepasse']))
{
$numerouser = $_POST["numero"];
$mdpuser = $_POST["motdepasse"];
if (in_array($numerouser, $admin))
{
  $type = "(Administrateur)";
} else if (in_array($numerouser, $guide))
{
    $type = "(Guide)";
} else if (in_array($numerouser, $client))
{
    $type = "(Client)";
} else {
    echo "Ce numéro d'utilisateur n'existe pas";
}
$stid = oci_parse($conn, 'select MOT_DE_PASSE_UTI from TP2_UTILISATEUR where NO_UTILISATEUR ='. $numerouser);
oci_execute($stid);
while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS))
{
if ($row['MOT_DE_PASSE_UTI'] === $mdpuser)
{
    $connexion = true;
    $_SESSION['utilisateur_ID'] = $numerouser;
    $_SESSION['utilisateur_type'] = $type;
    if (($type == '(Administrateur)') or ($type == '(Guide)'))
    {
        $stnomguide = oci_parse($conn, 'select NOM_GUI from TP2_GUIDE where NO_GUIDE =' . $numerouser);
        oci_execute($stnomguide);
        while ($row2 = oci_fetch_array($stnomguide, OCI_ASSOC+OCI_RETURN_NULLS))
        {
            $_SESSION['utilisateur_nom'] = $row2['NOM_GUI'];
        }
    } else if ($type == '(Client)') {
        $stnomclient = oci_parse($conn, 'select PRENOM_CLI, NOM_CLI from TP2_CLIENT where NO_CLIENT =' . $numerouser);
        oci_execute($stnomclient);
        while ($row2 = oci_fetch_array($stnomclient, OCI_ASSOC+OCI_RETURN_NULLS))
        {
            $_SESSION['utilisateur_nom'] = $row2['PRENOM_CLI'] . ' ' . $row2['NOM_CLI'];
        }
    }
} else {
    echo "Le mot de passe est incorrect";
}
}
}
?>
<?php include 'footer.php'; ?>
</body>
</head>
</html>
<?php 
if(($type == '(Client)' or $type == '(Administrateur)') and ($connexion == true))
{
   header('Location: liste_reservations.php');
    exit;
} else if (($connexion == true) and ($type == '(Guide)'))
{
    header('Location: liste_voyages.php');
    exit;
}
?>
