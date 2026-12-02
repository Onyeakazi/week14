<?php 
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $name = htmlspecialchars($_POST['name']);

        echo "Email: " . $email . "<br>";  
        echo "Password: " . $password . "<br>";
        echo "Name: " . $name . "<br>";
    }


?>