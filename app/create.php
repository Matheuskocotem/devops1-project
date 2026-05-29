<?php
require 'db.php';

$errors = [];
$dados  = ['titulo' => '', 'descricao' => '', 'responsavel' => '',
           'prioridade' => 'media', 'status' => 'pendente', 'prazo' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['titulo']      = trim($_POST['titulo']      ?? '');
    $dados['descricao']   = trim($_POST['descricao']   ?? '');
    $dados['responsavel'] = trim($_POST['responsavel'] ?? '');
    $dados['prioridade']  = $_POST['prioridade'] ?? 'media';
    $dados['status']      = $_POST['status']     ?? 'pendente';
    $dados['prazo']       = $_POST['prazo']      ?? '';

    if ($dados['titulo'] === '')      $errors[] = 'Título é obrigatório.';
    if ($dados['responsavel'] === '') $errors[] = 'Responsável é obrigatório.';
    if (!in_array($dados['prioridade'], ['baixa','media','alta']))
        $errors[] = 'Prioridade inválida.';
    if (!in_array($dados['status'], ['pendente','em_andamento','concluida']))
        $errors[] = 'Status inválido.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO tarefas (titulo, descricao, responsavel, prioridade, status, prazo)
             VALUES (:titulo, :descricao, :responsavel, :prioridade, :status, :prazo)"
        );
        $stmt->execute([
            ':titulo'      => $dados['titulo'],
            ':descricao'   => $dados['descricao'] ?: null,
            ':responsavel' => $dados['responsavel'],
            ':prioridade'  => $dados['prioridade'],
            ':status'      => $dados['status'],
            ':prazo'       => $dados['prazo'] ?: null,
        ]);
        header('Location: /');
        exit;
    }
}

$pageTitle = 'Nova Tarefa';
require 'header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card form-card">
    <form method="post" action="/create.php" novalidate>
        <div class="form-group">
            <label for="titulo">Título <span class="required">*</span></label>
            <input type="text" id="titulo" name="titulo" maxlength="100"
                   value="<?= htmlspecialchars($dados['titulo']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3"><?= htmlspecialchars($dados['descricao']) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="responsavel">Responsável <span class="required">*</span></label>
                <input type="text" id="responsavel" name="responsavel" maxlength="100"
                       value="<?= htmlspecialchars($dados['responsavel']) ?>" required>
            </div>
            <div class="form-group">
                <label for="prazo">Prazo</label>
                <input type="date" id="prazo" name="prazo"
                       value="<?= htmlspecialchars($dados['prazo']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prioridade">Prioridade</label>
                <select id="prioridade" name="prioridade">
                    <option value="baixa"  <?= $dados['prioridade']==='baixa'  ? 'selected':'' ?>>Baixa</option>
                    <option value="media"  <?= $dados['prioridade']==='media'  ? 'selected':'' ?>>Média</option>
                    <option value="alta"   <?= $dados['prioridade']==='alta'   ? 'selected':'' ?>>Alta</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="pendente"     <?= $dados['status']==='pendente'     ? 'selected':'' ?>>Pendente</option>
                    <option value="em_andamento" <?= $dados['status']==='em_andamento' ? 'selected':'' ?>>Em andamento</option>
                    <option value="concluida"    <?= $dados['status']==='concluida'    ? 'selected':'' ?>>Concluída</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <a href="/" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar Tarefa</button>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
