<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id, nome, senha FROM usuario WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $nome, $hash);
        if ($stmt->fetch()) {
            if (password_verify($senha, $hash)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $nome;
                header('Location: tasks.php');
                exit;
            } else {
                $errors[] = "Credenciais incorretas.";
            }
        } else {
            $errors[] = "Usuário não encontrado.";
        }
    }
}
include 'includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<div class="card">
  <h2>Login</h2>
  <?php if($errors): ?>
    <div class="message error">
      <?php foreach($errors as $e) echo "<div>".htmlspecialchars($e)."</div>"; ?>
    </div>
  <?php endif; ?>
  <form method="post" action="index.php">
    <div class="form-row">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required>
    </div>
    <div class="form-row">
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" required>
    </div>
    <button type="submit">Entrar</button>
  </form>
</div>

