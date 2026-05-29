<?php
require 'db.php';

$stmt = $pdo->query(
    "SELECT id, titulo, responsavel, prioridade, status, prazo, criado_em
       FROM tarefas
      ORDER BY
        FIELD(prioridade,'alta','media','baixa'),
        prazo ASC"
);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Lista de Tarefas';
require 'header.php';

$prioridade_label = ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'];
$status_label     = ['pendente' => 'Pendente', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluída'];
?>

<?php if (empty($tarefas)): ?>
    <div class="empty-state">
        <p>Nenhuma tarefa cadastrada.</p>
        <a href="/create.php" class="btn btn-primary">Criar primeira tarefa</a>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Responsável</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Prazo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tarefas as $t): ?>
                <tr>
                    <td class="id-col"><?= $t['id'] ?></td>
                    <td class="title-col"><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><?= htmlspecialchars($t['responsavel']) ?></td>
                    <td>
                        <span class="badge badge-prioridade-<?= $t['prioridade'] ?>">
                            <?= $prioridade_label[$t['prioridade']] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-status-<?= $t['status'] ?>">
                            <?= $status_label[$t['status']] ?>
                        </span>
                    </td>
                    <td><?= $t['prazo'] ? date('d/m/Y', strtotime($t['prazo'])) : '—' ?></td>
                    <td class="actions">
                        <a href="/edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <form method="post" action="/delete.php" onsubmit="return confirm('Excluir esta tarefa?')">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>
