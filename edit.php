<?php
require_once __DIR__ . '/dao/prontuarioDAO.php';
require_once __DIR__ . '/model/ProntuarioMedico.php';

$msg = '';
$dao = new ProntuarioMedicoDAO();
$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);

if (!$id || !($prontuario = $dao->readById($id))) {
    header("Location: index.php"); exit();
}

// Carrega dados iniciais do banco
$nome_atleta = $prontuario->getNomeAtleta();
$data_ultimo_combate = $prontuario->getDataUltimoCombate();
$dias_repouso = $prontuario->getDiasRepouso();
$liberado_treino = ($prontuario->getLiberadoTreino() == 1) ? 'Sim' : 'Não';
$pressao_arterial = $prontuario->getPressaoArterial();
$lesoes_detectadas = $prontuario->getLesoesDetectadas();
$peso_atleta = $prontuario->getPesoAtleta();
$categoria_luta = $prontuario->getCategoriaLuta();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach(['nome_atleta','data_ultimo_combate','dias_repouso','liberado_treino','pressao_arterial','lesoes_detectadas','categoria_luta'] as $f) {
        $$f = trim($_POST[$f] ?? '');
    }
    $peso_atleta = str_replace(',', '.', $_POST['peso_atleta'] ?? '0');
    $peso = floatval($peso_atleta);

    // Tabela de limites de peso por categoria
    $limites = [
        'Peso Mosca' => [0, 50.8],      'Peso Galo' => [50.8, 53.5],   'Peso Pena' => [53.5, 57.2],
        'Peso Leve' => [57.2, 61.2],     'Peso Meio-Médio' => [61.2, 66.7], 'Peso Médio' => [66.7, 72.6],
        'Peso Meio-Pesado' => [72.6, 90],'Peso Pesado' => [91, 200]
    ];

    if (empty($pressao_arterial) || empty($lesoes_detectadas) || $peso <= 0 || empty($categoria_luta) || empty($data_ultimo_combate) || empty($nome_atleta)) {
        $msg = "❌ Erro: Todos os campos são obrigatórios!";
    } elseif (!preg_match("/^[A-Za-zÀ-ú\s]+$/", $nome_atleta)) {
        $msg = "❌ Erro: O nome deve conter apenas letras!";
    } elseif (!preg_match("/^[0-9]+\/[0-9]+$/", $pressao_arterial)) {
        $msg = "❌ Erro: A pressão deve seguir o padrão (Ex: 12/8)!";
    } elseif (date('Y', strtotime($data_ultimo_combate)) > 2026) {
        $msg = "❌ Erro: A data não pode ultrapassar o ano de 2026!";
    } elseif (!isset($limites[$categoria_luta]) || $peso <= $limites[$categoria_luta][0] || $peso > $limites[$categoria_luta][1]) {
        $msg = "⚠️ Erro: O peso de {$peso}kg não bate com a categoria {$categoria_luta}!";
    } else {
        try {
            $pModificado = new ProntuarioMedico();
            $pModificado->setId($id);
            $pModificado->setNomeAtleta($nome_atleta);
            $pModificado->setDataUltimoCombate($data_ultimo_combate);
            $pModificado->setDiasRepouso($dias_repouso);
            $pModificado->setLiberadoTreino(($liberado_treino === 'Sim') ? 1 : 0);
            $pModificado->setPressaoArterial($pressao_arterial);
            $pModificado->setLesoesDetectadas($lesoes_detectadas);
            $pModificado->setPesoAtleta($peso);
            $pModificado->setCategoriaLuta($categoria_luta);
            
            if ($dao->update($pModificado)) { header("Location: index.php?msg=sucesso"); exit(); }
            $msg = "❌ Nenhuma alteração foi detectada ou o banco recusou.";
        } catch (Exception $e) {
            die("<div style='background:#b20710; color:#fff; padding:20px;'><h3>🚨 Erro:</h3><p>{$e->getMessage()}</p></div>");
        }
    }
}
$cats = ['Peso Mosca','Peso Galo','Peso Pena','Peso Leve','Peso Meio-Médio','Peso Médio','Peso Meio-Pesado','Peso Pesado'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Prontuário</title><link rel="stylesheet" href="style/style_create.css"><link rel="icon" type="image/jpeg" href="Imagens/icone.jpg">
</head>
<body>
    <div class="form-box">
        <h2>Editar Prontuário</h2>
        <?php if($msg): ?> <div class="msg"><?= htmlspecialchars($msg) ?></div> <?php endif; ?>
        <form action="edit.php?id=<?= $id ?>" method="POST">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="group"><label>Nome do Atleta</label><input type="text" name="nome_atleta" value="<?= htmlspecialchars($nome_atleta) ?>" pattern="^[A-Za-zÀ-ú\s]+$" required></div>
            <div class="group"><label>Data do Último Combate</label><input type="date" name="data_ultimo_combate" max="2026-12-31" value="<?= htmlspecialchars($data_ultimo_combate) ?>" required></div>
            <div class="group"><label>Dias de Repouso</label><input type="text" name="dias_repouso" value="<?= htmlspecialchars($dias_repouso) ?>" required></div>
            <div class="group"><label>Liberado Para Treino?</label>
                <select name="liberado_treino" required>
                    <option value="Sim" <?= $liberado_treino === 'Sim' ? 'selected' : '' ?>>Sim</option>
                    <option value="Não" <?= $liberado_treino === 'Não' ? 'selected' : '' ?>>Não</option>
                </select>
            </div>
            <div class="group"><label>Pressão Arterial</label><input type="text" name="pressao_arterial" value="<?= htmlspecialchars($pressao_arterial) ?>" pattern="^[0-9]+\/[0-9]+$" required></div>
            <div class="group"><label>Lesões Detectadas</label><input type="text" name="lesoes_detectadas" value="<?= htmlspecialchars($lesoes_detectadas) ?>" required></div>
            <div class="group"><label>Peso (kg)</label><input type="number" step="0.1" name="peso_atleta" value="<?= htmlspecialchars($peso_atleta) ?>" required></div>
            <div class="group"><label>Categoria</label>
                <select name="categoria_luta" required>
                    <?php foreach($cats as $c): ?>
                        <option value="<?= $c ?>" <?= $categoria_luta === $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn">Atualizar Prontuário</button>
        </form>
        <div class="nav-links"><a href="index.php">🏠 Voltar</a></div>
    </div>
</body>
</html>