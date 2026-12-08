<?php
// 1. Conexão com o banco
$conn = new mysqli('localhost', 'root', '', 'cartao_digital');

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// 2. Pega o ID da URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT nome, cargo, linkedin, github, whatsapp FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$dados = $resultado->fetch_assoc();

if (!$dados) {
    die("Cartão não encontrado!");
}

// 3. Define a foto de perfil (usa foto local se existir, ou gera avatar com as iniciais)
if (file_exists('perfil.jpg')) {
    $foto_perfil = 'perfil.jpg';
} else {
    $nome_url = urlencode($dados['nome']);
    $foto_perfil = "https://ui-avatars.com/api/?name={$nome_url}&background=3b82f6&color=fff&size=128&bold=true";

}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartão de <?php echo htmlspecialchars($dados['nome']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container perfil-card">
        <img src="<?php echo htmlspecialchars($foto_perfil); ?>" alt="Foto de Perfil" class="foto-perfil">
        
        <h1><?php echo htmlspecialchars($dados['nome']); ?></h1>
        <p><?php echo htmlspecialchars($dados['cargo']); ?></p>

        <div class="links">
            <?php if (!empty($dados['github'])): ?>
                <a href="<?php echo htmlspecialchars($dados['github']); ?>" target="_blank" class="botao-github">GitHub</a>
            <?php endif; ?>

            <?php if (!empty($dados['linkedin'])): ?>
                <a href="<?php echo htmlspecialchars($dados['linkedin']); ?>" target="_blank" class="botao-linkedin">LinkedIn</a>
            <?php endif; ?>

            <?php if (!empty($dados['whatsapp'])): ?>
                <a href="https://wa.me<?php echo htmlspecialchars($dados['whatsapp']); ?>" target="_blank" class="botao-whatsapp">WhatsApp</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

