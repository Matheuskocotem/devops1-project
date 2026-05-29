<?php
require 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = :id");
$stmt->execute([':id' => $id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header('Location: /');
    exit;
}

$errors = [];
$dados  = $tarefa;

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
            "UPDATE tarefas
                SET titulo=:titulo, descricao=:descricao, responsavel=:responsavel,
                    prioridade=:prioridade, status=:status, prazo=:prazo
              WHERE id=:id"
        );
        $stmt->execute([
            ':titulo'      => $dados['titulo'],
            ':descricao'   => $dados['descricao'] ?: null,
            ':responsavel' => $dados['responsavel'],
            ':prioridade'  => $dados['prioridade'],
            ':status'      => $dados['status'],
            ':prazo'       => $dados['prazo'] ?: null,
            ':id'          => $id,
        ]);
        header('Location: /');
        exit;
    }
}

$pageTitle = 'Editar Tarefa';
require 'header.php';
?>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card form-card">
    <form method="post" action="/edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="form-group">
            <label for="titulo">Título <span class="required">*</span></label>
            <input type="text" id="titulo" name="titulo" maxlength="100"
                   value="<?= htmlspecialchars($dados['titulo']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3"><?= htmlspecialchars($dados['descricao'] ?? '') ?></textarea>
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
                       value="<?= htmlspecialchars($dados['prazo'] ?? '') ?>">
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
            <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
        </div>
    </form>
</div>

<?php require 'footer.php'; ?>
