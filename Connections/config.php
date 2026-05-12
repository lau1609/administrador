<?php
# Connect MySQL
$server_source = "local"; // 'local' or 'remote'

$hostname_connectMySql = "localhost";

if($server_source == 'local'):
$rootPath = 'https://localhost/atlastest/';
$database_connectMySql = "pueblost_bd";
$username_connectMySql = "root";
$password_connectMySql = "";
else:
$rootPath = 'https://sitio/'; 
$database_connectMySql = "atlas_bd";
$username_connectMySql = "";
$password_connectMySql = "";
endif;
// echo  $database_connectMySql, $username_connectMySql, $password_connectMySql;
$connectMySql = new mysqli($hostname_connectMySql, $username_connectMySql, $password_connectMySql, $database_connectMySql);

//  var_dump($concnectMySql);

if (mysqli_connect_errno()) {
    printf("Conexi&oacute;n fallida: %s\n", mysqli_connect_error());
    exit();
}

$GLOBALS['connectMySql'] = $connectMySql;
$GLOBALS['thisDomain'] = 'http://testgoogle.free.nf/';
mysqli_query($connectMySql,"SET NAMES 'utf8'");
mysqli_query($connectMySql,"SET lc_time_names = 'es_MX'");

// Zona: México
setlocale(LC_TIME, 'es_MX');
date_default_timezone_set('America/Chihuahua');
?>