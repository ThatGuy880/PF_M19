<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Procurar utilizador pelo email
    $sql = "SELECT id_utilizador, nome, password FROM utilizadores WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        // Verificar a password usando password_verify (compara com o hash)
        // A função password_verify verifica se a password introduzida corresponde ao hash guardado na BD
        if (password_verify($password, $row['password'])) {
            // Password correta, iniciar sessão
            // As variáveis de sessão ($_SESSION) permitem guardar dados do utilizador entre páginas
            $_SESSION['id_utilizador'] = $row['id_utilizador'];
            $_SESSION['nome'] = $row['nome'];
            $_SESSION['email'] = $email;
            
            // Redirecionar para a página principal ou área de suporte
            header("Location: index.php");
            exit();
        } else {
            // Password incorreta
            echo "<script>alert('Password incorreta.'); window.location.href='index.php';</script>";
        }
    } else {
        // Utilizador não encontrado
        echo "<script>alert('Utilizador não encontrado.'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
