<?php
session_start();

// Verifica se o usuário está logado na sessão
if (!isset($_SESSION['usuario'])) {
    header('Location: 15d_login.php');
    exit;
}

$usuario = $_SESSION['usuario'];
$cor = $_SESSION['cor'] ?? '#ffffff';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?php echo htmlspecialchars($usuario); ?></title>
    <style>
        body {
            background-color: <?php echo htmlspecialchars($cor); ?>;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            transition: background-color 0.3s ease;
        }
        .profile-card {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 400px;
        }
        h1 { margin-top: 0; color: #333; }
        p { color: #666; }
        .btn-logout {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #dc3545;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-logout:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="profile-card">
    <h1>Bem-vindo, <?php echo htmlspecialchars($usuario); ?>!</h1>
    <p>Sua sessão está ativa e a cor de fundo personalizada foi aplicada com sucesso.</p>
    <a href="15d_logout.php" class="btn-logout">Sair do Sistema</a>
</div>

</body>
</html>