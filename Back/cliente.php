<?php
require_once 'Banco.php';

class Cliente {
    private $id;
    private $usuario;
    private $senha;
    private $tel;
    private $pdo;

    public function __construct($id = null, $usuario = null, $senha = null, $tel = null) {
        $this->pdo = (new Banco())->getConnection();
        $this->id = $id;
        $this->usuario = $usuario;
        $this->senha = $senha;
        $this->tel = $tel;
    }

    // Método para salvar o cliente no banco
    public function salvar() {
        if ($this->id) {
            // Atualiza o cliente existente
            $stmt = $this->pdo->prepare("UPDATE cliente SET usuario = ?, senha = ?, tel = ? WHERE id = ?");
            $stmt->execute([$this->usuario, $this->senha, $this->tel, $this->id]);
        } else {
            // Insere um novo cliente
            $stmt = $this->pdo->prepare("INSERT INTO cliente (usuario, senha, tel) VALUES (?, ?, ?)");
            $stmt->execute([$this->usuario, $this->senha, $this->tel]);
            $this->id = $this->pdo->lastInsertId();
        }
    }

    // Método para buscar um cliente pelo ID
    public static function buscarPorId($id) {
        $pdo = (new Banco())->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM cliente WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return new Cliente($data['id'], $data['usuario'], $data['senha'], $data['tel']);
    }

    public function getId() {
        return $this->id;
    }

    public function getUsuario() {
        return $this->usuario;
    }

    public function getSenha() {
        return $this->senha;
    }

    public function getTel() {
        return $this->tel;
    }
}
?>
