<?php
   
    session_start();

    $usuario_autenticado = false;

    $usuarios_app = [
        ["email" => "mirandaromario09@gmail.com", "senha" => "1234"],
        ["email" => "mirandaromario@gmail.com", "senha" => "1234"]
    ];

    foreach ($usuarios_app as $user){
        if ($user["email"] == $_POST["email"] && $user["senha"] == $_POST["senha"] ){
            $usuario_autenticado = true;
        }
    }

    if ($usuario_autenticado){
        echo "Autenticado";
        $_SESSION["autenticado"] = "SIM";
        $_SESSION["email"] = $_POST["email"];
        header("Location: home.php");
    } else {
        $_SESSION["autenticado"] = "NAO";
        header("Location: index.php?login=erro");
    }
?>