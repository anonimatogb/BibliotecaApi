<?php

$request = $_SERVER['REQUEST_URI'];

$ip = $_SERVER['REMOTE_ADDR'];

$method = $_SERVER['REQUEST_METHOD'];

$request = explode('/', trim($request, "/"));

if ($request[1] !== 'livros') {
    echo json_encode([
        "erro" => "Rota não encontrada"
    ]);
    exit;

    $id = $request[2] ?? null;

    switch ($method) {
        case 'GET':
            if ($id) {
                $controller->show($id);
            } else {
                $controller->index();
            }
            break;
        case 'POST':
            $controller->store();
            break;
        case 'PUT':
            $controller->update($id);
            break;
        case 'DELETE':
            $controller->delete($id);
            break;
        default:
            echo json_encode([
                "erro" => "Método HTTP não suportado"
            ]);
    }
}
