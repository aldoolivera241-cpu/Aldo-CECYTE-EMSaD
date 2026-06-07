<?php
    $conn = mysqli_connect("localhost", "root", "", "bdemsad34");

    if(!$conn){
        die("Error de conexión: " . mysqli_connect_error());
    }
    echo "Conexión exitosa ";
?>