<?php
$host="localhost";
$User="root";
$pass="";
$db="gestion_cafeteria";
$conexion=mysqli_connect($host,$User,$pass,$db);
if(!$conexion){
    echo"conexion fallida";
}
?>