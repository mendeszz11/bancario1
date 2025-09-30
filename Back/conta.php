<?php
require_once 'Banco.php';
require_once 'Cliente.php';

class Conta {
    private $numero;
    private $titular;
    private $tipoConta;
    private $saldo;
    private $pdo;

    public function __construct($numero = null, $titular = null, $tipoConta = 'conta_corrente', $saldo = 0) {
        $this->pdo = (new Banco())->getConnection();
        $this->numero = $numero;
        $this->titular = $titular;
        $this->tipoConta = $tipoConta;
        $this->saldo = $saldo;
    }

    // Método para criar uma conta
    public function criar() {
        if ($this->numero) {
            throw new Exception("Conta já existe");
        }

        $stmt = $this->pdo->prepare("INSERT INTO conta (titular, tipo_conta, saldo) VALUES (?, ?, ?)");
        $stmt->execute([$this->titular, $this->tipoConta, $this->saldo]);
        $this->numero = $this->pdo->lastInsertId();
    }

    // Método para depositar
    public function depositar($valor, $descricao = null) {
        $this->saldo += $valor;
        $stmt = $this->pdo->prepare("UPDATE conta SET saldo = ? WHERE numero = ?");
        $stmt->execute([$this->saldo, $this->numero]);
        require_once 'transacao.php';
        $transacao = new Transacao($this, 'deposito', $valor, $descricao);
        $transacao->salvar();
    }

    // Método para sacar
    public function sacar($valor, $descricao = null) {
        if ($this->saldo < $valor) {
            throw new Exception("Saldo insuficiente");
        }
        $this->saldo -= $valor;
        $stmt = $this->pdo->prepare("UPDATE conta SET saldo = ? WHERE numero = ?");
        $stmt->execute([$this->saldo, $this->numero]);
        require_once 'transacao.php';
        $transacao = new Transacao($this, 'saque', $valor, $descricao);
        $transacao->salvar();
    }
    // Método para transferir entre contas
    public function transferir($valor, $contaDestino, $descricao = null) {
        if ($this->saldo < $valor) {
            throw new Exception("Saldo insuficiente para transferência");
        }
        // Debita da conta origem
        $this->saldo -= $valor;
        $stmt = $this->pdo->prepare("UPDATE conta SET saldo = ? WHERE numero = ?");
        $stmt->execute([$this->saldo, $this->numero]);
        require_once 'transacao.php';
        $transacaoOrigem = new Transacao($this, 'transferencia_envio', $valor, $descricao);
        $transacaoOrigem->salvar();

        // Credita na conta destino
        $contaDestino->saldo += $valor;
        $stmt2 = $this->pdo->prepare("UPDATE conta SET saldo = ? WHERE numero = ?");
        $stmt2->execute([$contaDestino->saldo, $contaDestino->numero]);
        $transacaoDestino = new Transacao($contaDestino, 'transferencia_recebimento', $valor, $descricao);
        $transacaoDestino->salvar();
    }

    // Método para registrar transação removido (agora usando a classe Transacao)

    // Método para buscar a conta pelo número
    public static function buscarPorNumero($numero) {
        $pdo = (new Banco())->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM conta WHERE numero = ?");
        $stmt->execute([$numero]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return new Conta($data['numero'], $data['titular'], $data['tipo_conta'], $data['saldo']);
    }

    public function getNumero() {
        return $this->numero;
    }

    public function getSaldo() {
        return $this->saldo;
    }

    public function getTipoConta() {
        return $this->tipoConta;
    }
}
?>
