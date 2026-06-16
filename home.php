<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$nome = $_SESSION['usuario_nome'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Espaço Lilás</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container dashboard">
        <div class="user-avatar">
            <svg width="45" height="45" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>

        <h1 class="title">Olá, <?php echo htmlspecialchars($nome); ?>!</h1>
        <p class="subtitle">Bem-vinda de volta ao seu espaço seguro</p>

        <div style="margin: 40px 0; background: rgba(255, 179, 198, 0.15); border-radius: 16px; padding: 20px; text-align: left; border: 1px dashed rgba(255, 77, 109, 0.3);">
            <h3 style="color: #ff4d6d; margin-bottom: 8px; font-weight: 600;">Status do Sistema</h3>
            <p style="color: #594047; font-size: 0.95rem; line-height: 1.5;">Você está autenticada com sucesso! Suas senhas foram devidamente criptografadas no banco de dados usando a função <code>password_hash()</code> e validadas de forma segura.</p>
        </div>

        <a href="logout.php" class="btn btn-secondary" style="text-decoration: none;">
            <span>Sair do sistema</span>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
        </a>
    </div>
</body>
</html>
