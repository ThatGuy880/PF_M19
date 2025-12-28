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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sobre">O Projeto</a></li>
                    <li class="nav-item"><a class="nav-link" href="#objetivos">Objetivos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#beneficios">Impacto</a></li>
                    <li class="nav-item"><a class="nav-link" href="desenvolvimento.php">Desenvolvimento</a></li>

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
        <h1 class="display-4 fw-bold text-info">Aplicação Comunitária de Apoio a Camionistas</h1>
        <p class="lead">Prova de Aptidão Profissional – Técnico de Gestão e Programação de Sistemas Informáticos</p>
        <p>Alunos: Rodrigo Gil e Simão Casado</p>
    </header>

    <!-- Conteúdo Principal -->
    <main class="container">

        <!-- Sobre o Projeto -->
        <section id="sobre" class="py-4">
            <h2 class="section-title">Sobre o Projeto</h2>
            <div class="card">
                <div class="card-body">
                    <p>O projeto STOP&GO consiste no desenvolvimento de uma aplicação móvel comunitária destinada a
                        apoiar camionistas durante as suas viagens. A aplicação permite localizar parques de
                        estacionamento, áreas de repouso e estações de serviço consideradas seguras, disponibilizando
                        informação atualizada sobre condições de descanso, higiene, restauração e outros serviços
                        essenciais. Através da colaboração dos utilizadores, a plataforma promove a partilha e validação
                        de dados, contribuindo para viagens mais seguras, confortáveis e eficientes.</p>
                </div>
            </div>
        </section>

        <!-- Objetivos -->
        <section id="objetivos" class="py-4">
            <h2 class="section-title">Objetivos do Projeto</h2>
            <div class="card">
                <div class="card-body">
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent text-white border-secondary">Criar uma aplicação móvel
                            para localização de postos seguros</li>
                        <li class="list-group-item bg-transparent text-white border-secondary">Permitir a partilha de
                            informação sobre serviços disponíveis</li>
                        <li class="list-group-item bg-transparent text-white border-secondary">Incentivar a validação
                            comunitária dos locais</li>
                        <li class="list-group-item bg-transparent text-white border-secondary">Melhorar a segurança,
                            conforto e eficiência das viagens</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Impacto e Benefícios -->
        <section id="beneficios" class="py-4">
            <h2 class="section-title">Impacto e Benefícios</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">Segurança</div>
                        <div class="card-body">
                            <p>Localização de parques vigiados e recomendados.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">Comunidade</div>
                        <div class="card-body">
                            <p>Avaliações e experiências partilhadas por camionistas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header">Conforto</div>
                        <div class="card-body">
                            <p>Informação sobre duches, restauração e zonas de descanso.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Botão de Navegação -->
        <div class="text-center py-5">
            <a href="desenvolvimento.php" class="btn btn-primary btn-lg">Ver Desenvolvimento do Projeto</a>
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