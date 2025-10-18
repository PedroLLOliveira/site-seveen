<?php
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email']) && isset($_POST['senha'])) {
        $email = $_POST['email'];
        $senha_digitada = $_POST['senha']; // Renomeei para clareza

        try {
            // Busca o usuário no banco pelo email
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            // Verifica se o usuário existe E se a senha está correta
            if ($usuario && password_verify($senha_digitada, $usuario['senha'])) {
                
                // Se tudo estiver correto, cria a sessão
                $_SESSION['admin_logado'] = true;
                $_SESSION['admin_id'] = $usuario['id'];
                $_SESSION['admin_email'] = $usuario['email'];

                // Redireciona para o painel principal
                header("Location: index.php");
                exit;

            } else {
                
                // --- DEBUG PARA VER POR QUE FALHOU ---
                // Se chegou aqui, ou o usuário não existe ou a senha está errada.
                // Vamos descobrir qual dos dois é:

                if (!$usuario) {
                    echo "DEBUG: Usuário não encontrado no banco de dados.";
                    die();
                } else {
                    echo "DEBUG: Usuário encontrado, mas a senha está errada.<br>";
                    echo "Senha digitada: " . $senha_digitada . "<br>";
                    echo "Hash no banco: " . $usuario['senha'] . "<br>";
                    echo "Resultado do password_verify: ";
                    var_dump(password_verify($senha_digitada, $usuario['senha']));
                    die();
                }
                
                //----------------------------------------

                // Se os dados estiverem errados, volta para o login com msg de erro
                // (O código de debug acima vai parar antes de chegar aqui)
                header("Location: login.php?erro=1");
                exit;
            }

        } catch (PDOException $e) {
            die("Erro ao processar login: " . $e->getMessage());
        }
    } else {
        header("Location: login.php");
        exit;
    }
}
?>