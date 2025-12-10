<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: tasks.php'); exit; }

// carregar tarefa e checar posse
$stmt = $mysqli->prepare("SELECT id, titulo, descricao, prioridade, status FROM tarefa WHERE id = ? AND usuario_id = ?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    header('Location: tasks.php');
    exit;
}
$t = $res->fetch_assoc();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $prioridade = $_POST['prioridade'] ?? 'Media';
    $status = $_POST['status'] ?? 'Pendente';

    if ($titulo === '') $errors[] = "Título é obrigatório.";

    if (empty($errors)) {
        $upd = $mysqli->prepare("UPDATE tarefa SET titulo = ?, descricao = ?, prioridade = ?, status = ?, atualizado_em = NOW() WHERE id = ? AND usuario_id = ?");
        $upd->bind_param('ssssii', $titulo, $descricao, $prioridade, $status, $id, $user_id);
        if ($upd->execute()) {
            header('Location: tasks.php');
            exit;
        } else {
            $errors[] = "Erro ao atualizar tarefa.";
        }
    }
}

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="card">
  <h2>Editar tarefa</h2>
  <?php if($errors): ?><div class="message error"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div><?php endif; ?>

  <form method="post" action="edit_task.php?id=<?php echo $id; ?>">
    <div class="form-row">
      <label for="titulo">Título</label>
      <input id="titulo" name="titulo" value="<?php echo htmlspecialchars($t['titulo']); ?>" required>
    </div>
    <div class="form-row">
      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" rows="4"><?php echo htmlspecialchars($t['descricao']); ?></textarea>
    </div>
    <div class="form-row">
      <label for="prioridade">Prioridade</label>
      <select id="prioridade" name="prioridade">
        <option <?php if($t['prioridade']=='Baixa') echo 'selected'; ?>>Baixa</option>
        <option <?php if($t['prioridade']=='Media') echo 'selected'; ?>>Media</option>
        <option <?php if($t['prioridade']=='Alta') echo 'selected'; ?>>Alta</option>
      </select>
    </div>
    <div class="form-row">
      <label for="status">Status</label>
      <select id="status" name="status">
        <option <?php if($t['status']=='Pendente') echo 'selected'; ?>>Pendente</option>
        <option <?php if($t['status']=='Em Progresso') echo 'selected'; ?>>Em Progresso</option>
        <option <?php if($t['status']=='Concluida') echo 'selected'; ?>>Concluida</option>
      </select>
    </div>
    <button type="submit">Atualizar</button>
  </form>
</div>

