<?php
require_once __DIR__ . '/dao/prontuarioDAO.php';
$id = $_GET['id'] ?? 0;
$dao = new ProntuarioMedicoDAO();
$msg = ($id > 0 && $dao->delete($id)) ? "Prontuário removido com sucesso." : "Falha ao processar a exclusão.";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Excluir Prontuário</title>
    <link rel="stylesheet" href="style/style_delete.css">
    <link rel="icon" type="image/png" href="Imagens/icone.jpg">
</head>
<body>
    <div class="feedback-box">
        <h2>⚠️ Registro Atualizado</h2>
        <p><?= htmlspecialchars($msg) ?></p>
        <a href="index.php" class="btn btn-home">🏠 Voltar ao sistema</a>
    </div>
</body>
</html>