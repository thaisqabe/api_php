<?php

    header("Content-Type: application/json");

    $metodo = $_SERVER["REQUEST_METHOD"];

    $arquivo = "usuarios.json";

    if (!file_exists($arquivo)){
        file_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
    }

    $usuarios =  json_decode(file_get_contents($arquivo), true);
    // $usuarios = [
    //     ["id" => 1, "nome" => "fulano", "email" => "fulano@email"],
    //     ["id" => 2, "nome" => "nicole", "email" => "nicole@email"]
    // ];

    switch ($metodo) {
        case 'GET':
            // echo " ações de get";
            echo json_encode($usuarios);
            break;
        
        case 'POST':
            // echo " ações de post";
            $dados = json_decode(file_get_contents('php://input'), true);
            // print_r($dados);
            $novoUsuario= [
                "id" => $dados["id"],
                "nome" => $dados["nome"],
                "email" => $dados["email"],
            ];

            array_push($usuarios, $novoUsuario);
            echo json_encode('Usuáio inserido com sucesso');
            print_r($usuarios);
            break;
        default:
        echo "método não encontrado";
        break;
    };



    // echo json_encode($usuarios);



?>
