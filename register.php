<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $senha2 = $_POST['senha2'] ?? '';

    if ($nome === '') $errors[] = "Nome é obrigatório.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido.";
    if (strlen($senha) < 6) $errors[] = "Senha deve ter ao menos 6 caracteres.";
    if ($senha !== $senha2) $errors[] = "Senhas não conferem.";

    if (empty($errors)) {
        // checar email ja existente
        $stmt = $mysqli->prepare("SELECT id FROM usuario WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Email já cadastrado.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $nome, $email, $hash);
            if ($ins->execute()) {
                $_SESSION['user_id'] = $ins->insert_id;
                $_SESSION['user_name'] = $nome;
                header('Location: tasks.php');
                exit;
            } else {
                $errors[] = "Erro ao cadastrar (tente novamente).";
            }
        }
    }
}
include 'includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="card">
  <h2>Registrar</h2>
  <?php if($errors): ?>
    <div class="message error">
      <?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
    </div>
  <?php endif; ?>
  <form method="post" action="register.php">
    <div class="form-row">
      <label for="nome">Nome</label>
      <input id="nome" name="nome" required>
    </div>
    <div class="form-row">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required>
    </div>
    <div class="form-row">
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required>
    </div>
    <div class="form-row">
      <label for="senha2">Confirmar senha</label>
      <input id="senha2" name="senha2" type="password" required>
    </div>
    <button type="submit">Registrar</button>
    <button onclick="window.location.href='index.php'">Voltar</button>
  </form>
</div>
