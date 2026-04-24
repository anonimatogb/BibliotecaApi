<?php

header('Content-Type: application/json');

try {
    require_once 'db/db.php';
    require_once 'models/Livro.php';
    require_once 'controllers/LivroController.php';
    $db = (new Database())->conectar();
    $model = new Livro($db);
    $controller = new LivroController($model);

    require_once 'routes/api.php';


} catch (throwable $erro) {
    error_log($erro->getMessage());

    http_response_code(500);
    echo json_encode([
        "erro"=>true,
        "mensagem"=>"Ocorreu um erro inesperado. Por favor, tente novamente mais tarde."
    ]);
}
