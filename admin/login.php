<?php
session_start();
// Lógica de Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Se já estiver logado, redireciona para o painel
if (isset($_SESSION['admin_logado']) && $_SESSION['admin_logado'] === true) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Painel Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 300px; }
        .login-container h2 { text-align: center; color: #333; }
        .login-container form div { margin-bottom: 1rem; }
        .login-container label { display: block; margin-bottom: 0.5rem; }
        .login-container input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .login-container button { width: 100%; padding: 0.75rem; background-color: #0033a0; /* Azul da sua logo */ color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .login-container button:hover { background-color: #002269; }
        .error { color: red; text-align: center; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Painel Admin</h2>
        <form action="processa_login.php" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
        <?php
        if (isset($_GET['erro'])) {
            echo "<p class='error'>Email ou senha inválidos.</p>";
        }
        ?>
    </div>
</body>
</html>