<?php
session_start();
require_once 'db.php';

$message = '';
$messageType = ''; // 'success' or 'danger'

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);

    // Verificar se o email existe na base de dados
    $sql = "SELECT id_utilizador FROM utilizadores WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Email existe - Simular envio
        $message = "Se o email existir, receberás instruções para redefinir a palavra-passe.";
        $messageType = "success";
    } else {
        // Email não existe
        $message = "Não encontramos nenhuma conta com esse email.";
        $messageType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Palavra-passe - STOP&GO</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <!-- Navbar (Simplificada para esta página) -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">STOP&GO</a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">Voltar ao Início</a>
            </div>
        </div>
    </nav>

    <!-- Conteúdo Principal -->
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-header text-center py-3">
                        <h4 class="mb-0">Recuperar Palavra-passe</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <p class="text-muted mb-4 text-center">Introduz o teu email para receberes as instruções de
                            recuperação.</p>

                        <form action="recuperar.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                    placeholder="exemplo@email.com">
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Recuperar palavra-passe</button>
                                <a href="index.php" class="btn btn-outline-light text-dark border-0 mt-2">Cancelar /
                                    Voltar ao Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 STOP&GO - Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>