<?php
// Configurações da base de dados
$host = 'localhost';
$user = 'root';
$pass = '12345'; // Senha padrão do XAMPP é vazia
$db   = 'postos_camionistas';

// Criar a conexão com o MySQL
// O objeto $conn será usado em outros ficheiros para fazer queries à base de dados
$conn = new mysqli($host, $user, $pass, $db);

// Verificar se houve erro na conexão
if ($conn->connect_error) {
    // Se houver erro, termina a execução e mostra a mensagem de erro
    die("Falha na conexão: " . $conn->connect_error);
}

// Definir o charset para utf8 para suportar acentos e caracteres especiais
$conn->set_charset("utf8");
?>
