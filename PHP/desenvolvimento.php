<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STOP&GO - Apoio a Camionistas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">STOP&GO</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#sobre">O Projeto</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#objetivos">Objetivos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#beneficios">Impacto</a></li>
                    <li class="nav-item"><a class="nav-link active" href="desenvolvimento.php">Desenvolvimento</a></li>
                    <?php if (isset($_SESSION['id_utilizador'])): ?>
                        <!-- Menu para utilizador logado -->
                        <li class="nav-item"><a class="nav-link" href="suporte.php">Suporte</a></li>
                        <li class="nav-item ms-2">
                            <span class="navbar-text text-white me-2">Olá,
                                <?php echo htmlspecialchars($_SESSION['nome']); ?></span>
                            <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
                        </li>
                    <?php else: ?>
                        <!-- Botões para visitante -->
                        <li class="nav-item ms-2">
                            <!-- 
                                Botão que aciona o Modal de Login do Bootstrap.
                                O atributo data-bs-toggle="modal" indica que este botão abre um modal.
                                O atributo data-bs-target="#loginModal" indica qual o ID do modal a abrir.
                            -->
                            <button class="btn btn-outline-light btn-sm" data-bs-toggle="modal"
                                data-bs-target="#loginModal">Entrar / Iniciar sessão</button>
                        </li>
                        <li class="nav-item ms-2">
                            <a href="register.php" class="btn btn-primary btn-sm">Registar</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="container text-center py-5">
        <h1 class="display-4 fw-bold text-info">Desenvolvimento do Projeto</h1>
        <p class="lead">Detalhes técnicos e processo de criação</p>
    </header>

    <!-- Conteúdo Principal -->
    <main class="container">



        <!-- Fases de Desenvolvimento -->
        <section id="fases" class="py-4">
            <h2 class="section-title">Fases de Desenvolvimento</h2>
            <div class="accordion" id="accordionFases">
                <div class="accordion-item bg-transparent border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-secondary text-white" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseOne">
                            Primeiro Protótipo
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFases">
                        <div class="accordion-body bg-dark text-white">
                            Desenho da interface e estruturação da base de dados. Levantamento de requisitos.
                        </div>
                    </div>
                </div>
                <div class="accordion-item bg-transparent border-0 mt-2">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-secondary text-white" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                            Segundo Protótipo
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFases">
                        <div class="accordion-body bg-dark text-white">
                            Implementação do sistema de login e funcionalidades básicas de mapa.
                        </div>
                    </div>
                </div>
                <div class="accordion-item bg-transparent border-0 mt-2">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-secondary text-white" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseThree">
                            Trabalho Final
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFases">
                        <div class="accordion-body bg-dark text-white">
                            Integração completa, testes de usabilidade e apresentação final da PAP.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recursos e Metodologias -->
        <div class="row py-4">
            <div class="col-md-6" id="recursos">
                <h2 class="section-title">Recursos</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent text-white border-secondary">HTML5, CSS3, JavaScript</li>
                    <li class="list-group-item bg-transparent text-white border-secondary">Bootstrap 5</li>
                    <li class="list-group-item bg-transparent text-white border-secondary">PHP & MySQL</li>
                    <li class="list-group-item bg-transparent text-white border-secondary">Visual Studio Code</li>
                    <li class="list-group-item bg-transparent text-white border-secondary">XAMPP</li>
                </ul>
            </div>
            <div class="col-md-6" id="metodologias">
                <h2 class="section-title">Metodologias</h2>
                <div class="card">
                    <div class="card-body">
                        <p>Utilizámos metodologias ágeis para o desenvolvimento, com reuniões semanais para ponto de
                            situação e testes contínuos de cada módulo desenvolvido.</p>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 STOP&GO - Todos os direitos reservados.</p>
            <p class="small text-muted">Desenvolvido por Rodrigo Gil e Simão Casado</p>
        </div>
    </footer>

    <!-- Modal de Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Iniciar Sessão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                        </div>
                        <div class="text-center mt-2">
                            <a href="recuperar.php" class="small text-info text-decoration-none">Esqueceste-te da
                                palavra-passe?</a>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="small">Ainda não tem conta? <a href="register.php" class="text-info">Registe-se aqui</a>
                    </p>
                </div>
            </div>

            <!-- Bootstrap JS Bundle -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>