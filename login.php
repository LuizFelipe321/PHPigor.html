<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (!empty($email) && !empty($senha)) {
        try {
            $sql = $conn->prepare("SELECT id, nome, senha FROM cadastro WHERE email = ?");
            $sql->bind_param("s", $email);
            $sql->execute();
            $result = $sql->get_result();

            if ($result && $result->num_rows === 1) {
                $usuario = $result->fetch_assoc();

                if (password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_email'] = $email;

                    if (isset($_POST['lembrar'])) {
                        setcookie('usuario_email', $email, time() + (86400 * 30), "/");
                    } else {
                        setcookie('usuario_email', '', time() - 3600, "/");
                    }

                    header("Location: painel.php");
                    exit;
                } else {
                    echo "Senha incorreta.";
                }
            } else {
                echo "E-mail não encontrado.";
            }

        } catch (mysqli_sql_exception $e) {
            echo "Erro ao processar o login: " . $e->getMessage();
        } finally {
            $conn->close();
        }
    } else {
        echo "Preencha todos os campos.";
    }
}
?>
