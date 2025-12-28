<?php
session_start();
require_once 'db.php';

// Verificar se o utilizador está logado
if (!isset($_SESSION['id_utilizador'])) {
    header("Location: index.php");
    exit();
}

$mensagem = '';
$tipo_alerta = '';

// Processar envio de ticket
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $assunto = $conn->real_escape_string($_POST['assunto']);
    $mensagem_ticket = $conn->real_escape_string($_POST['mensagem']);
    $id_utilizador = $_SESSION['id_utilizador'];

    // Inserir na tabela suporte_tickets
    $sql = "INSERT INTO suporte_tickets (id_utilizador, assunto, mensagem, data_criacao) VALUES ('$id_utilizador', '$assunto', '$mensagem_ticket', NOW())";

    if ($conn->query($sql) === TRUE) {
        $mensagem = "Ticket criado com sucesso!";
        $tipo_alerta = "success";
    } else {
        $mensagem = "Erro ao criar ticket: " . $conn->error;
        $tipo_alerta = "danger";
    }
}

// Obter tickets do utilizador
$id_user = $_SESSION['id_utilizador'];
$sql_tickets = "SELECT * FROM suporte_tickets WHERE id_utilizador = '$id_user' ORDER BY data_criacao DESC";
$result_tickets = $conn->query($sql_tickets);
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte - STOP&GO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">STOP&GO</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">Olá, <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="section-title">Área de Suporte</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Novo Ticket</div>
                    <div class="card-body">
                        <?php if ($mensagem): ?>
                            <div class="alert alert-<?php echo $tipo_alerta; ?>" role="alert">
                                <?php echo $mensagem; ?>
                            </div>
                        <?php endif; ?>

                        <form action="suporte.php" method="POST">
                            <div class="mb-3">
                                <label for="assunto" class="form-label">Assunto:</label>
                                <input type="text" class="form-control" id="assunto" name="assunto" required
                                    placeholder="Resumo do problema">
                            </div>
                            <div class="mb-3">
                                <label for="mensagem" class="form-label">Descrição:</label>
                                <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required
                                    placeholder="Descreva o problema detalhadamente..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar Ticket</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Os teus Tickets</div>
                    <div class="card-body">
                        <?php if ($result_tickets && $result_tickets->num_rows > 0): ?>
                            <div class="list-group">
                                <?php while ($row = $result_tickets->fetch_assoc()): ?>
                                    <div class="list-group-item bg-transparent text-white border-secondary">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h5 class="mb-1 text-info"><?php echo htmlspecialchars($row['assunto']); ?></h5>
                                            <small
                                                class="text-muted"><?php echo date('d/m/Y H:i', strtotime($row['data_criacao'])); ?></small>
                                        </div>
                                        <p class="mb-1"><?php echo htmlspecialchars($row['mensagem']); ?></p>
                                        <small>Status:
                                            <?php
                                            $status = $row['status'];
                                            $badgeClass = 'bg-secondary';
                                            if ($status == 'aberto')
                                                $badgeClass = 'bg-success';
                                            if ($status == 'em andamento')
                                                $badgeClass = 'bg-warning text-dark';
                                            if ($status == 'fechado')
                                                $badgeClass = 'bg-danger';
                                            ?>
                                            <span
                                                class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                                        </small>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Ainda não tens tickets registados.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>