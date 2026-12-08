<?php
// 1. Configurações de conexão (padrão do XAMPP)
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'cartao_digital';

// 2. Conectar ao banco
$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// 3. Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cargo = $_POST['cargo'];
    $linkedin = $_POST['linkedin'];
    $github = $_POST['github'];
    $whatsapp = $_POST['whatsapp'];

    // 4. Preparar e executar a inserção segura
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, cargo, linkedin, github, whatsapp) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $cargo, $linkedin, $github, $whatsapp);

    if ($stmt->execute()) {
        // Pega o ID do cartão recém-criado
        $ultimo_id = $stmt->insert_id;
        echo "<h3>Cartão salvo com sucesso!</h3>";
        echo "<a href='cartao.php?id=$ultimo_id'>Visualizar meu Cartão</a>";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

