<?php

    header("Content-Type: application/json");

    $metodo = $_SERVER["REQUEST_METHOD"];

    echo "Método de requisição: " .$metodo;

    switch ($metodo) {
        case 'GET':
            echo " ações de get";
            break;
        
        case 'POST':
            echo " ações de post";
            break;
        default:
        echo "método não encontrado";
        break;
    }

    // $usuarios = [
    //     ["id" => 1, "nome" => "fulano", "email" => "fulano@email"],
    //     ["id" => 2, "nome" => "nicole", "email" => "nicole@email"]
    // ];

    // echo json_encode($usuarios);



?>
