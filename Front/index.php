<?php
require_once '../Back/cliente.php';
require_once '../Back/conta.php';
require_once '../Back/transacao.php';

// Buscar a conta do cliente (exemplo: conta 1)
$conta = Conta::buscarPorNumero(1); // Troque 1 pelo número da conta do cliente logado

// Processar depósito
if (isset($_POST['depositar'])) {
    $valor = floatval($_POST['valor_deposito']);
    $conta->depositar($valor, "Depósito via interface");
}

// Processar saque
if (isset($_POST['sacar'])) {
    $valor = floatval($_POST['valor_saque']);
    try {
        $conta->sacar($valor, "Saque via interface");
    } catch (Exception $e) {
        echo '<div style="color:red;">' . $e->getMessage() . '</div>';
    }
}

// Processar transferência
if (isset($_POST['transferir'])) {
    $valor = floatval($_POST['valor_transferencia']);
    $numeroDestino = intval($_POST['conta_destino']);
    $contaDestino = Conta::buscarPorNumero($numeroDestino);
    try {
        $conta->transferir($valor, $contaDestino, "Transferência via interface");
    } catch (Exception $e) {
        echo '<div style="color:red;">' . $e->getMessage() . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itaú - Sistema Bancário</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">itaú</div>
            <div class="user-info">
                <div>
                    <div style="font-size: 14px; opacity: 0.9;">Olá,</div>
                    <div style="font-size: 18px; font-weight: 600;">João Silva</div>
                </div>
                <div class="user-avatar">JS</div>
            </div>
        </div>

        <div class="content">

            <div class="balance-card">
                <div class="balance-label">Saldo disponível</div>
                <div class="balance-amount">R$ <?php echo number_format($conta->getSaldo(), 2, ',', '.'); ?></div>
                <div class="account-number">Conta Corrente • Nº <?php echo $conta->getNumero(); ?></div>
            </div>

            <form method="post" style="margin-bottom:20px;">
                <h3>Depósito</h3>
                <input type="number" name="valor_deposito" step="0.01" required>
                <button type="submit" name="depositar">Depositar</button>
            </form>

            <form method="post" style="margin-bottom:20px;">
                <h3>Saque</h3>
                <input type="number" name="valor_saque" step="0.01" required>
                <button type="submit" name="sacar">Sacar</button>
            </form>

            <form method="post" style="margin-bottom:20px;">
                <h3>Transferência</h3>
                <input type="number" name="valor_transferencia" step="0.01" required>
                <input type="number" name="conta_destino" placeholder="Número da conta destino" required>
                <button type="submit" name="transferir">Transferir</button>
            </form>

            <div class="actions-grid">
                <div class="action-btn" onclick="openModal('deposito')">
                    <div class="action-icon">💰</div>
                    <div class="action-label">Depósito</div>
                </div>
                <div class="action-btn" onclick="openModal('saque')">
                    <div class="action-icon">💵</div>
                    <div class="action-label">Saque</div>
                </div>
                <div class="action-btn" onclick="openModal('transferencia')">
                    <div class="action-icon">↔️</div>
                    <div class="action-label">Transferência</div>
                </div>
                <div class="action-btn" onclick="openModal('pix')">
                    <div class="action-icon">⚡</div>
                    <div class="action-label">Pix</div>
                </div>
                <div class="action-btn" onclick="openModal('pagamentos')">
                    <div class="action-icon">📄</div>
                    <div class="action-label">Pagamentos</div>
                </div>
                <div class="action-btn" onclick="openModal('extrato')">
                    <div class="action-icon">📊</div>
                    <div class="action-label">Extrato</div>
                </div>
            </div>

            <div class="transactions-section">
                <div class="section-title">
                    📋 Últimas transações
                </div>
                <div class="transaction-item deposito">
                    <div class="transaction-info">
                        <div class="transaction-icon">↓</div>
                        <div class="transaction-details">
                            <div class="transaction-type">Depósito</div>
                            <div class="transaction-date">Hoje, 14:30</div>
                        </div>
                    </div>
                    <div class="transaction-value">+ R$ 500,00</div>
                </div>
                <div class="transaction-item saque">
                    <div class="transaction-info">
                        <div class="transaction-icon">↑</div>
                        <div class="transaction-details">
                            <div class="transaction-type">Saque</div>
                            <div class="transaction-date">Hoje, 15:45</div>
                        </div>
                    </div>
                    <div class="transaction-value">- R$ 200,00</div>
                </div>
                <div class="transaction-item deposito">
                    <div class="transaction-info">
                        <div class="transaction-icon">⚡</div>
                        <div class="transaction-details">
                            <div class="transaction-type">Pix Recebido</div>
                            <div class="transaction-date">Ontem, 10:15</div>
                        </div>
                    </div>
                    <div class="transaction-value">+ R$ 1.250,00</div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalTitle">Realizar operação</div>
            <div class="form-group">
                <label class="form-label">Valor (R$)</label>
                <input type="number" class="form-input" placeholder="0,00" step="0.01">
            </div>
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <input type="text" class="form-input" placeholder="Digite uma descrição (opcional)">
            </div>
            <button class="btn-primary" onclick="processTransaction()">Confirmar</button>
            <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
        </div>
    </div>

    <script>
        function openModal(type) {
            const modal = document.getElementById('modal');
            const modalTitle = document.getElementById('modalTitle');
            
            const titles = {
                'deposito': 'Realizar Depósito',
                'saque': 'Realizar Saque',
                'transferencia': 'Realizar Transferência',
                'pix': 'Realizar Pix',
                'pagamentos': 'Pagamentos',
                'extrato': 'Extrato Completo'
            };
            
            modalTitle.textContent = titles[type] || 'Realizar operação';
            modal.classList.add('active');
        }

        function closeModal() {
            const modal = document.getElementById('modal');
            modal.classList.remove('active');
        }

        function processTransaction() {
            alert('Transação processada com sucesso!');
            closeModal();
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
