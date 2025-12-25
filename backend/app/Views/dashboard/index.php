<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barbearia MN</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 36px;
            color: var(--accent-gold);
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--primary-black);
            color: #fff;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pendente { background: #fff3cd; color: #856404; }
        .status-confirmado { background: #d4edda; color: #155724; }
        .status-cancelado { background: #f8d7da; color: #721c24; }

        .btn-back {
            background: var(--primary-black);
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn-action {
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 12px;
            margin-left: 5px;
            color: white;
        }
        .btn-confirm { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }
        .btn-delete { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Painel Administrativo</h1>
            <div>
                <a href="<?= BASE_URL ?>/servicos" class="btn-back" style="background: var(--accent-gold); color: black; margin-right: 10px;">Gerenciar Serviços</a>
                <a href="<?= BASE_URL ?>" class="btn-back">Voltar para o Site</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><?= $data['stats']['total'] ?? 0 ?></h3>
                <p>Total de Agendamentos</p>
            </div>
            <div class="stat-card">
                <h3><?= $data['stats']['pendentes'] ?? 0 ?></h3>
                <p>Pendentes</p>
            </div>
            <div class="stat-card">
                <h3><?= $data['stats']['confirmados'] ?? 0 ?></h3>
                <p>Confirmados</p>
            </div>
            <div class="stat-card">
                <h3><?= $data['stats']['hoje'] ?? 0 ?></h3>
                <p>Agendamentos Hoje</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Cliente</th>
                        <th>Telefone</th>
                        <th>Serviço</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($data['agendamentos']) && !empty($data['agendamentos'])): ?>
                        <?php foreach($data['agendamentos'] as $agendamento): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($agendamento['data_hora'])) ?></td>
                                <td><?= $agendamento['cliente_nome'] ?></td>
                                <td><?= $agendamento['cliente_telefone'] ?></td>
                                <td><?= $agendamento['servico_nome'] ?></td>
                                <td>R$ <?= number_format($agendamento['preco'], 2, ',', '.') ?></td>
                                <td>
                                    <span class="status-badge status-<?= $agendamento['status'] ?>">
                                        <?= ucfirst($agendamento['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($agendamento['status'] == 'pendente'): ?>
                                        <a href="<?= BASE_URL ?>/agendamento/updateStatus/<?= $agendamento['id'] ?>/confirmado" class="btn-action btn-confirm" title="Confirmar">✓</a>
                                        <a href="<?= BASE_URL ?>/agendamento/updateStatus/<?= $agendamento['id'] ?>/cancelado" class="btn-action btn-cancel" title="Cancelar">✕</a>
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>/agendamento/delete/<?= $agendamento['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Excluir agendamento?')" title="Excluir">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Nenhum agendamento encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
