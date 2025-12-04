<?php
// Ativa exibição de erros para facilitar debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Se os parâmetros 'classe' e 'metodo' foram passados na URL
if (isset($_GET['classe']) && isset($_GET['metodo'])) {
    $classe = $_GET['classe'];                     // Ex: Pessoa
    $metodo = $_GET['metodo'];                     // Ex: show, index etc.
    $nomeController = $classe . "Controller";      // Ex: PessoaController
    $caminhoController = "./Controllers/" . $nomeController . ".php";

    if (file_exists($caminhoController)) {
        require_once $caminhoController;

        if (class_exists($nomeController)) {
            $obj = new $nomeController();

            if (method_exists($obj, $metodo)) {
                // Suporte genérico para métodos com até 1 parâmetro via GET (id)
                if (isset($_GET['id'])) {
                    $obj->$metodo($_GET['id']);
                } else {
                    $obj->$metodo(); // Sem parâmetros
                }
            } else {
                die("Erro: método '$metodo' não encontrado na classe '$nomeController'.");
            }
        } else {
            die("Erro: classe '$nomeController' não encontrada.");
        }
    } else {
        die("Erro: arquivo '$caminhoController' não encontrado.");
    }
} else {
    // Se não há parâmetros, direciona para HomeController@index
    $nomeController = "HomeController";
    $caminhoController = "./Controllers/" . $nomeController . ".php";

    if (file_exists($caminhoController)) {
        require_once $caminhoController;

        if (class_exists($nomeController)) {
            $obj = new $nomeController();

            if (method_exists($obj, 'index')) {
                $obj->index();
            } else {
                die("Erro: método 'index' não encontrado na classe '$nomeController'.");
            }
        } else {
            die("Erro: classe '$nomeController' não encontrada.");
        }
    } else {
        die("Erro: arquivo '$caminhoController' não encontrado.");
    }
}
