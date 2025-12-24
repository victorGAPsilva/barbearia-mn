<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Serviço - Barbearia MN</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
    <style>
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: var(--primary-black); color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Serviço</h1>
        <form action="<?= BASE_URL ?>/servicos/update/<?= $data['servico']['id'] ?>" method="POST">
            <div class="form-group">
                <label>Nome do Serviço</label>
                <input type="text" name="nome" value="<?= $data['servico']['nome'] ?>" required>
            </div>
            <div class="form-group">
                <label>Descrição</label>
                <textarea name="descricao" rows="3"><?= $data['servico']['descricao'] ?></textarea>
            </div>
            <div class="form-group">
                <label>Preço (R$)</label>
                <input type="number" name="preco" step="0.01" value="<?= $data['servico']['preco'] ?>" required>
            </div>
            <div class="form-group">
                <label>Duração (minutos)</label>
                <input type="number" name="duracao" value="<?= $data['servico']['duracao_minutos'] ?>" required>
            </div>
            <button type="submit" class="btn-save">Atualizar Serviço</button>
            <a href="<?= BASE_URL ?>/servicos" style="display: block; text-align: center; margin-top: 15px; color: #666;">Cancelar</a>
        </form>
    </div>
</body>
</html>
