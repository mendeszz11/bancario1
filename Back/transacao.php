<?php
require_once 'Banco.php';
require_once 'Conta.php';

class Transacao {
    private $conta;
    private $tipo;
    private $valor;
    private $data;
    private $descricao;
    private $pdo;

    public function __construct($conta, $tipo, $valor, $descricao = null) {
        $this->pdo = (new Banco())->getConnection();
        $this->conta = $conta;
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->data = date('Y-m-d H:i:s');
        $this->descricao = $descricao;
    }

    // Método para salvar a transação
    public function salvar() {
        $stmt = $this->pdo->prepare("INSERT INTO transacoes (conta, tipo, valor, data, descricao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$this->conta->getNumero(), $this->tipo, $this->valor, $this->data, $this->descricao]);
    }

    // Método para listar transações de uma conta
    public static function listarPorConta($numeroConta) {
        $pdo = (new Banco())->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM transacoes WHERE conta = ?");
        $stmt->execute([$numeroConta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
