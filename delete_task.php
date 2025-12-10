<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    if ($id > 0) {
        $del = $mysqli->prepare("DELETE FROM tarefa WHERE id = ? AND usuario_id = ?");
        $del->bind_param('ii', $id, $user_id);
        $del->execute();
    }
}
header('Location: tasks.php');
exit;
