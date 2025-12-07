<?php
    $host="localhost";
    $dbname="commers";
    $username="root";
    $password="";
    
    try{ 
        $conn= new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);   

    } catch(PDOException $e){
        die("Error de la conexion: " .$e->getMessage());
    }

?>