<?php
require_once "conexao.php";

class Categoria {
    private $id;
    private $nome;

    // Getters
    public function getId() {
        return $this->id;
    }
    public function getNome() {
        return $this->nome;
    }

    //Método: listar categorias
    public static function listarTodas() {
        $conexao = Conexao::getConexao();
        $sql = "SELECT id_categoria AS id, nome_categoria AS nome FROM cad_categorias ORDER BY nome";
        $stmt = $conexao->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, "Categoria");
    }
}
?>