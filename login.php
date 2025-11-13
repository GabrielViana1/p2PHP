<?php
session_start();
require 'usuarios.php';
require 'config_email.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senha  = isset($_POST['senha']) ? trim($_POST['senha']) : '';
    if ($email === '' || $senha === '') {
        $erro = 'Preencha usuário (e-mail) e senha.';
    } else {
        $usuarioEncontrado = null;
        foreach ($usuarios as $u) {
            if ($u['email'] === $email) {
                $usuarioEncontrado = $u;
                break;
            }
        }
        if ($usuarioEncontrado && password_verify($senha, $usuarioEncontrado['senha'])) {
            $_SESSION['usuario_logado'] = $usuarioEncontrado['email'];
            $_SESSION['usuario_nome']   = $usuarioEncontrado['nome'];
            $dataHora = date('d/m/Y H:i:s');
            $assunto = 'Acesso bem-sucedido ao Sistema';
            $mensagem = '
                <h3>Acesso bem-sucedido ao Sistema</h3>
                <p>Um usuário efetuou login com sucesso no sistema.</p>
                <p><strong>E-mail do usuário:</strong> ' . htmlspecialchars($usuarioEncontrado['email']) . '</p>
                <p><strong>Data e hora do acesso:</strong> ' . $dataHora . '</p>
            ';
            enviarEmail('marcos.sousa12@fatec.sp.gov.br', $assunto, $mensagem);
            header('Location: home.php');
            exit;
        } else {
            $erro = 'Usuário ou senha inválidos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - P2</title>
</head>
<body>
    <h2>Tela de Login</h2>
    <?php if ($erro != ''): ?>
        <p style="color:red;"><?php echo $erro; ?></p>
    <?php endif; ?>
    <form method="post" action="login.php">
        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>
        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
    <p>
        <a href="esqueci_senha.php">Esqueci a Senha</a>
    </p>
</body>
</html>
