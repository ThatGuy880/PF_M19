<?php
session_start();
require_once 'db.php';

$mensagem = '';
$tipo_alerta = '';

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obter e limpar os dados do formulário
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $telefone = $conn->real_escape_string($_POST['telefone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validação básica
    if ($password !== $confirm_password) {
        $mensagem = "As passwords não coincidem.";
        $tipo_alerta = "danger";
    } else {
        // Verificar se o email já existe
        $check_email = "SELECT id_utilizador FROM utilizadores WHERE email = '$email'";
        $result = $conn->query($check_email);

        if ($result->num_rows > 0) {
            $mensagem = "Este email já está registado.";
            $tipo_alerta = "warning";
        } else {
            // Criar hash seguro da password
            // A função password_hash cria um hash seguro usando o algoritmo bcrypt (por defeito)
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Inserir novo utilizador na base de dados
            // Prepara a query SQL para inserir os dados na tabela 'utilizadores'
            $sql = "INSERT INTO utilizadores (nome, email, telefone, password) VALUES ('$nome', '$email', '$telefone', '$password_hash')";

            // Executa a query e verifica se foi bem sucedida
            if ($conn->query($sql) === TRUE) {
                $mensagem = "Registo efetuado com sucesso! Pode agora fazer login.";
                $tipo_alerta = "success";
                // Opcional: Redirecionar para index.php após alguns segundos
                header("refresh:3;url=index.php");
            } else {
                $mensagem = "Erro ao registar: " . $conn->error;
                $tipo_alerta = "danger";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registo - STOP&GO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">STOP&GO</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Criar Conta</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($mensagem): ?>
                            <div class="alert alert-<?php echo $tipo_alerta; ?>" role="alert">
                                <?php echo $mensagem; ?>
                            </div>
                        <?php endif; ?>

                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control" id="telefone" name="telefone">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmar Password</label>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Registar</button>
                                <a href="index.php" class="btn btn-outline-light">Voltar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>