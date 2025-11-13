<?php
require 'usuarios.php';
require 'config_email.php';
$mensagemTela = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    if ($email === '') {
        $mensagemTela = 'Preencha o e-mail de cadastro.';
    } else {
        $usuarioEncontrado = null;
        foreach ($usuarios as $u) {
            if ($u['email'] === $email) {
                $usuarioEncontrado = $u;
                break;
            }
        }
        if ($usuarioEncontrado) {
            $novaSenhaTemporaria = 'Fatec2025SI';
            $assunto = 'Recuperação de Senha';
            $mensagemEmail = '
                <h3>Recuperação de Senha</h3>
                <p>Sua senha foi resetada.</p>
                <p>Sua nova senha temporária é: <strong>' . $novaSenhaTemporaria . '</strong></p>
                <p>Recomendamos alterá-la após o próximo acesso.</p>
            ';
            if (enviarEmail('marcos.sousa12@fatec.sp.gov.br', $assunto, $mensagemEmail)) {
                $mensagemTela = 'E-mail de recuperação enviado para ' . htmlspecialchars($email) . '.';
            } else {
                $mensagemTela = 'Erro ao enviar e-mail de recuperação. Verifique a configuração do servidor.';
            }
        } else {
            $mensagemTela = 'E-mail não encontrado em nossa base de usuários.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Esqueci a Senha</title>
</head>
<body>
    <h2>Recuperação de Senha</h2>
    <?php if ($mensagemTela != ''): ?>
        <p><?php echo $mensagemTela; ?></p>
    <?php endif; ?>
    <form method="post" action="esqueci_senha.php">
        <label>E-mail de cadastro:</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Recuperar Senha</button>
    </form>
    <p><a href="login.php">Voltar para Login</a></p>
</body>
</html>
