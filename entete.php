<?php
if (session_status() == PHP_SESSION_NONE){
    session_start();
}

if (!isset($_SESSION['utilisateur_ID'])) {
    $_SESSION['utilisateur_ID']= "";
    $_SESSION['utilisateur_nom']= "";
    $_SESSION['utilisateur_type'] = "";
}
if(isset($_GET['deconnexion'])){
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
 
<html>
<head>
<title> Sports-par-bus inc.</title>
</head>
<body>
<?php echo "<div style='text-align:right'>"; ?>
		Bienvenue <?php echo $_SESSION['utilisateur_nom'];?>
<?php echo $_SESSION['utilisateur_type'];?>
<a href="entete.php?deconnexion=true">Déconnecter</a>
<?php echo "<div style='text-align:left'>"; ?>
</body>