<?php

class Livro
{

    private $pdo;

    private $tabela = 'livros';

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        try {
            $stmt = $this->pdo->query("SELECT * FROM {$this->tabela}");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $erro) {
            echo "Erro ao buscar livros: " . $erro->getMessage();
            return [
                'erro' => true,
                'menssagem' => 'Erro ao buscar livros: ' . $erro->getMessage()
            ];
        }
    }

    public function getById($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->tabela} WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $erro) {
            echo "Erro ao buscar livro: " . $erro->getMessage();
            return [
                'erro' => true,
                'menssagem' => 'Erro ao buscar livro: ' . $erro->getMessage()
            ];
        }
    }

public function create($dados)
    {
       try {
            $ip_usuario = $_SERVER['REMOTE_ADDR'] ?? 'IP não disponível';
            $stmt = $this->pdo->prepare("INSERT INTO {$this->tabela} (nome, categoria, paginas, ip) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $dados->nome,
                $dados->categoria,
                $dados->paginas,
                $ip_usuario
]);
return[
    'erro' => false,
    'menssagem' => "Livro criado com sucesso"
];
        } catch (PDOException $erro) {
            echo "Erro ao criar livro: " . $erro->getMessage();
            return [
                'erro' => true,
                'menssagem' => 'Erro ao criar livro: ' . $erro->getMessage()
            ];

        }
    }

public function update($id, $dados)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE {$this->tabela} SET nome = ?, categoria = ?, paginas = ? WHERE id = ?");
            $stmt->execute([
                $dados->nome,
                $dados->categoria,
                $dados->paginas,
                $id
            ]);
            return [
                'erro' => false,
                'menssagem' => 'Livro atualizado com sucesso'
            ];
        } catch (PDOException $erro) {
            echo "Erro ao atualizar livro: " . $erro->getMessage();
            return [
                'erro' => true,
                'menssagem' => 'Erro ao atualizar livro: ' . $erro->getMessage()
            ];
        }
    }

    public function delete($id)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->tabela} WHERE id = ?");
            $stmt->execute([$id]);
            return [
                'erro' => false,
                'menssagem' => 'Livro deletado com sucesso'
            ];
        } catch (PDOException $erro) {
            echo "Erro ao deletar livro: " . $erro->getMessage();
            return [
                'erro' => true,
                'menssagem' => 'Erro ao deletar livro: ' . $erro->getMessage()
            ];
        }
    }

}
