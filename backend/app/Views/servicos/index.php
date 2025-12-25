<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Serviços - Barbearia MN</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <style>
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-new { background: var(--accent-gold); color: var(--primary-black); padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .table-container { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 20px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: var(--primary-black); color: #fff; }
        .actions a { margin-right: 10px; text-decoration: none; font-weight: bold; }
        .btn-edit { color: #007bff; }
        .btn-delete { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-actions">
            <h1>Gerenciar Serviços</h1>
            <div>
                <a href="<?= BASE_URL ?>/dashboard" class="btn-hero" style="padding: 10px 20px; font-size: 14px; margin-right: 10px;">Voltar</a>
                <a href="<?= BASE_URL ?>/servicos/create" class="btn-new">+ Novo Serviço</a>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Duração (min)</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['servicos'] as $servico): ?>
                    <tr>
                        <td><?= $servico['id'] ?></td>
                        <td><?= $servico['nome'] ?></td>
                        <td>R$ <?= number_format($servico['preco'], 2, ',', '.') ?></td>
                        <td><?= $servico['duracao_minutos'] ?> min</td>
                        <td class="actions">
                            <a href="<?= BASE_URL ?>/servicos/edit/<?= $servico['id'] ?>" class="btn-edit">Editar</a>
                            <a href="<?= BASE_URL ?>/servicos/delete/<?= $servico['id'] ?>" class="btn-delete" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
