<?php

class LivroController
{

    private $model;
    public function __construct($model)
    {

        $this->model = $model;
    }

    public function index()
    {

        $livros = $this->model->getAll();
        if (isset($livros)) {
            http_response_code(500);
            echo json_encode($livros);
            return;
        }
        echo json_encode($livros);
    }

    public function show($id)
    {
        echo json_encode($this->model->getById($id));
    }

    public function store()
    {
        $dados = json_decode(file_get_contents('php://input'), true);
        $this->model->create($dados);
        echo json_encode(['mensagem' => 'Livro criado com sucesso']);
    }

    public function update()
    {

        $dados = json_decode(file_get_contents('php://input'), true);
        $this->model->update($dados);
        echo json_encode(['mensagem' => 'Livro atualizado com sucseso']);
    }

    public function destroy($id){
      $this->model->delete($dados);
        echo json_encode(['mensagem' => 'Livro deletado com sucseso']);

    
    }
}
