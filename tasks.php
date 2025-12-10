<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// buscar tarefas do usuario
$stmt = $mysqli->prepare("SELECT id, titulo, descricao, prioridade, status, criado_em FROM tarefa WHERE usuario_id = ? ORDER BY FIELD(prioridade,'Alta','Media','Baixa'), criado_em DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="card">
  <h2>Minhas Tarefas</h2>
  <p class="small">Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?> — gerencie suas tarefas aqui.</p>

  <a class="button" href="add_task.php"><button>+ Nova tarefa</button></a>

  <?php if ($result->num_rows === 0): ?>
    <div class="message small">Nenhuma tarefa ainda. Clique em "Nova tarefa" para começar.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Título</th>
          <th>Prioridade</th>
          <th>Status</th>
          <th>Criado em</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
            <td><?php echo htmlspecialchars($row['prioridade']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td class="small"><?php echo $row['criado_em']; ?></td>
            <td class="actions">
              <button><a href="edit_task.php?id=<?php echo $row['id']; ?>" style="color: inherit; text-decoration: none;">Editar</a></button>
              <!-- form de exclusao -->
              <form style="display:inline" method="post" action="delete_task.php" onsubmit="return confirm('Remover tarefa?');">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button type="submit" class="btn-danger">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

