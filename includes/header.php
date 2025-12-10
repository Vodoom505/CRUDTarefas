<?php
// header.php - pequeno template com abertura HTML e nav simples
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CRUD Tarefas</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1>CRUD Tarefas</h1>
      <nav>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <a href="tasks.php">Minhas tarefas</a>
          <a href="add_task.php">Adicionar tarefa</a>
          <a href="logout.php">Sair</a>
        <?php else: ?>
          <a href="register.php">Registrar</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
