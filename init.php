<?php
session_start();
date_default_timezone_set("America/Toronto");
$conn = oci_connect('C##ALROB163', 'bd537199528', 'fsg-p-ora01.fsg.ulaval.ca:1521/ora19c.fsg.ulaval.ca', 'AL32UTF8');
$stid = oci_parse($conn, 'select * from TP2_UTILISATEUR');
oci_execute($stid);
$admin = array();
$guide = array();
$client = array();
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
} 
function changerDate($date){
    $date = str_replace('JAN', '01', $date);
    $date = str_replace('FEB', '02', $date);
    $date = str_replace('MAR', '03', $date);
    $date = str_replace('APR', '04', $date);    
    $date = str_replace('MAY', '05', $date);
    $date = str_replace('JUN', '06', $date);
    $date = str_replace('JUL', '07', $date);
    $date = str_replace('AUG', '08', $date);
    $date = str_replace('SEP', '09', $date);
    $date = str_replace('OCT', '10', $date);
    $date = str_replace('NOV', '11', $date);
    $date = str_replace('DEC', '12', $date);
    $newdate = '20' . substr($date, 6, 2) . '-'. substr($date, 3, 2) . '-' . substr($date, 0, 2);
    return $newdate;
}
function changerTemps($date)
{
    $newdate = changerDate(substr($date, 0, 9)) . ' ' . substr($date, 10, 2) . ':' . substr($date, 13, 2) . ':'. substr($date, 16, 2);
    return $newdate;
}
while ($row = oci_fetch_array($stid, OCI_ASSOC+OCI_RETURN_NULLS))
{
    if ($row['TYPE_UTI'] == 'Guide')
    {
        array_push($guide, $row['NO_UTILISATEUR']);
    }
    else if ($row['TYPE_UTI'] == 'Client')
    {
        array_push($client, $row['NO_UTILISATEUR']);
    }
    else if ($row['TYPE_UTI'] == 'Administrateur')
    {
        array_push($admin, $row['NO_UTILISATEUR']);
    }
}
oci_free_statement($stid);
?>