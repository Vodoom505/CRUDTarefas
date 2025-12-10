<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $prioridade = $_POST['prioridade'] ?? 'Media';
    $status = $_POST['status'] ?? 'Pendente';

    if ($titulo === '') $errors[] = "Título é obrigatório.";

    if (empty($errors)) {
        $ins = $mysqli->prepare("INSERT INTO tarefa (usuario_id, titulo, descricao, prioridade, status) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param('issss', $user_id, $titulo, $descricao, $prioridade, $status);
        if ($ins->execute()) {
            header('Location: tasks.php');
            exit;
        } else {
            $errors[] = "Erro ao salvar tarefa.";
        }
    }
}

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="card">
  <h2>Adicionar tarefa</h2>
  <?php if($errors): ?><div class="message error"><?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?></div><?php endif; ?>
  <form method="post" action="add_task.php">
    <div class="form-row">
      <label for="titulo">Título</label>
      <input id="titulo" name="titulo" required>
    </div>
    <div class="form-row">
      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" rows="4"></textarea>
    </div>
    <div class="form-row">
      <label for="prioridade">Prioridade</label>
      <select id="prioridade" name="prioridade">
        <option>Baixa</option>
        <option selected>Media</option>
        <option>Alta</option>
      </select>
    </div>
    <div class="form-row">
      <label for="status">Status</label>
      <select id="status" name="status">
        <option selected>Pendente</option>
        <option>Em Progresso</option>
        <option>Concluida</option>
      </select>
    </div>
    <button type="submit">Salvar</button>
  </form>
</div>
