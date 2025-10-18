<?php
// Vamos declarar as variáveis de mensagem primeiro
$mensagem_sucesso = '';
$mensagem_erro = '';

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Inclui o banco de dados
    include '../includes/db.php';

    // 2. Pega os dados do formulário
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Validação básica
    if (empty($email) || empty($senha)) {
        $mensagem_erro = "Por favor, preencha todos os campos.";
    } else {
        
        try {
            // 3. VERIFICA SE O EMAIL JÁ EXISTE
            $stmt_check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt_check->execute([$email]);
            
            if ($stmt_check->fetch()) {
                // Se fetch() retornar algo, o email já existe
                $mensagem_erro = "Erro: Este email já está cadastrado.";
            } else {
                
                // 4. Se não existe, GERA O HASH
                // Esta é a função nativa do PHP. PASSWORD_DEFAULT usa BCrypt.
                $hash_senha = password_hash($senha, PASSWORD_DEFAULT);

                // 5. INSERE NO BANCO DE DADOS
                $stmt_insert = $pdo->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");
                $stmt_insert->execute([$email, $hash_senha]);

                // 6. Define a mensagem de sucesso
                $mensagem_sucesso = "Usuário registrado com sucesso! <a href='login.php'>Clique aqui para logar</a>.";
            }

        } catch (PDOException $e) {
            $mensagem_erro = "Erro ao conectar com o banco: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar - Painel Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background-color: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 300px; }
        .login-container h2 { text-align: center; color: #333; }
        .login-container form div { margin-bottom: 1rem; }
        .login-container label { display: block; margin-bottom: 0.5rem; }
        .login-container input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .login-container button { width: 100%; padding: 0.75rem; background-color: #0033a0; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .login-container button:hover { background-color: #002269; }
        .error { color: red; text-align: center; margin-top: 1rem; border: 1px solid red; padding: 10px; border-radius: 4px; }
        .success { color: green; text-align: center; margin-top: 1rem; border: 1px solid green; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Registrar Novo Admin</h2>
        <p style="text-align: center; color: #555;">(Uso temporário)</p>

        <?php
        // Exibe as mensagens de sucesso ou erro aqui
        if (!empty($mensagem_sucesso)) {
            echo "<p class='success'>$mensagem_sucesso</p>";
        }
        if (!empty($mensagem_erro)) {
            echo "<p class='error'>$mensagem_erro</p>";
        }
        ?>

        <form action="register.php" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Registrar</button>
        </form>
        
        <a href="login.php" style="display: block; text-align: center; margin-top: 1rem; color: #0033a0;">Voltar para Login</a>
    </div>
</body>
</html>