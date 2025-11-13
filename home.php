<?php
session_start();
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login.php');
    exit;
}
$nome = $_SESSION['usuario_nome'];
$email = $_SESSION['usuario_logado'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área Restrita</title>
</head>
<body>
    <h2>Área Restrita</h2>
    <p>Bem-vindo(a), <?php echo htmlspecialchars($nome); ?> (<?php echo htmlspecialchars($email); ?>)</p>
    <p>Você está logado no sistema.</p>
    <p><a href="logout.php">Sair</a></p>
</body>
</html>
