<?php
session_start();

// Se o usuário já estiver logado, redireciona diretamente para o perfil
if (isset($_SESSION['usuario'])) {
    header('Location: 15d_perfil.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? 'admin');
    $senha = trim($_POST['senha'] ?? '123');
    $cor = $_POST['cor'] ?? '#ffffff';

    if (!empty($usuario) && !empty($senha)) {
        try {
            // Conexão com o banco de dados 'exercicio'
            $pdo = new PDO('mysql:host=localhost;dbname=exercicio;charset=utf8', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Consulta o usuário na tabela 'usuarios'
            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE usuario = :usuario');
            $stmt->execute([':usuario' => $usuario]);
            $dadosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Valida a senha (suporta texto simples e hash gerado por password_hash)
            if ($dadosUsuario && (password_verify($senha, $dadosUsuario['senha']) || $senha === $dadosUsuario['senha'])) {
                $_SESSION['usuario'] = $dadosUsuario['usuario'];
                $_SESSION['cor'] = $cor;

                header('Location: 15d_perfil.php');
                exit;
            } else {
                $erro = 'Usuário ou senha incorretos!';
            }
        } catch (PDOException $e) {
            $erro = 'Erro de conexão com o banco de dados: ' . $e->getMessage();
        }
    } else {
        $erro = 'Preencha todos os campos!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Exercício</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background-color: #f4f4f4; }
        .login-card { background: #ffffff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 320px; }
        .erro { color: #d9534f; background-color: #f2dede; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="password"], input[type="color"] { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        input[type="color"] { height: 40px; cursor: pointer; }
        button { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login</h2>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form action="15d_login.php" method="POST">
        <div class="campo">
            <label for="usuario">Usuário:</label>
            <input type="text" id="usuario" name="usuario" required>
        </div>

        <div class="campo">
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <div class="campo">
            <label for="cor">Cor de Fundo do Perfil:</label>
            <input type="color" id="cor" name="cor" value="#e0f7fa">
        </div>

        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>