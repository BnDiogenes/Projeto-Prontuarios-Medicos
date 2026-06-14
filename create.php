<?php
require_once __DIR__ . '/dao/prontuarioDAO.php';
require_once __DIR__ . '/model/ProntuarioMedico.php';
$msg = '';

$nome_atleta = '';
$data_ultimo_combate = '';
$dias_repouso = '';
$liberado_treino = 'Não';
$pressao_arterial = '';
$lesoes_detectadas = '';
$peso_atleta = '';
$categoria_luta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_atleta = trim($_POST['nome_atleta'] ?? '');
    $data_ultimo_combate = $_POST['data_ultimo_combate'] ?? '';
    $dias_repouso = trim($_POST['dias_repouso'] ?? '');
    $liberado_treino = $_POST['liberado_treino'] ?? 'Não';
    $pressao = trim($_POST['pressao_arterial'] ?? '');
    $pressao_arterial = $pressao;
    $lesao = trim($_POST['lesoes_detectadas'] ?? '');
    $lesoes_detectadas = $lesao;
    $categoria = trim($_POST['categoria_luta'] ?? '');
    $categoria_luta = $categoria;
    
    $pesoRaw = $_POST['peso_atleta'] ?? '0';
    $peso_atleta = $pesoRaw;
    
    $pesoRaw = str_replace(',', '.', $pesoRaw); 
    $peso = floatval($pesoRaw);

    $anoCombate = !empty($data_ultimo_combate) ? date('Y', strtotime($data_ultimo_combate)) : 0;

    $nomeValido = preg_match("/^[A-Za-zÀ-ú\s]+$/", $nome_atleta);
    $pressaoValida = preg_match("/^[0-9]+\/[0-9]+$/", $pressao);

    if (empty($pressao) || empty($lesao) || $peso <= 0 || empty($categoria) || empty($data_ultimo_combate) || empty($nome_atleta)) {
        $msg = "❌ Erro: Todos os campos são obrigatórios!";
    } elseif (!$nomeValido) {
        $msg = "❌ Erro: O nome do atleta deve conter apenas letras e espaços!";
    } elseif (!$pressaoValida) {
        $msg = "❌ Erro: A pressão arterial deve seguir o padrão de números com barra (Ex: 12/8)!";
    } elseif ($anoCombate > 2026) {
        $msg = "❌ Erro: A data do último combate não pode ultrapassar o ano de 2026!";
    } else {
        $pesoValido = false;
        
        if ($categoria === 'Peso Mosca' && $peso <= 50.8) { $pesoValido = true; }
        elseif ($categoria === 'Peso Galo' && $peso > 50.8 && $peso <= 53.5) { $pesoValido = true; }
        elseif ($categoria === 'Peso Pena' && $peso > 53.5 && $peso <= 57.2) { $pesoValido = true; }
        elseif ($categoria === 'Peso Leve' && $peso > 57.2 && $peso <= 61.2) { $pesoValido = true; }
        elseif ($categoria === 'Peso Meio-Médio' && $peso > 61.2 && $peso <= 66.7) { $pesoValido = true; }
        elseif ($categoria === 'Peso Médio' && $peso > 66.7 && $peso <= 72.6) { $pesoValido = true; }
        elseif ($categoria === 'Peso Meio-Pesado' && $peso > 72.6 && $peso <= 90) { $pesoValido = true; }
        elseif ($categoria === 'Peso Pesado' && $peso > 91 && $peso <= 200) { $pesoValido = true; }

        if (!$pesoValido) {
            $msg = "⚠️ Erro: O peso de {$peso}kg não bate com a categoria {$categoria}!";
        } else {
            try {
                $prontuario = new ProntuarioMedico();
                $prontuario->setNomeAtleta($nome_atleta);
                $prontuario->setDataUltimoCombate($data_ultimo_combate);
                $prontuario->setDiasRepouso($dias_repouso);
                
                // AJUSTE: Converte "Sim" para 1 e "Não" para 0 antes de enviar ao banco
                $statusLiberado = ($liberado_treino === 'Sim') ? 1 : 0;
                $prontuario->setLiberadoTreino($statusLiberado);
                
                $prontuario->setPressaoArterial($pressao_arterial);
                $prontuario->setLesoesDetectadas($lesoes_detectadas);
                $prontuario->setPesoAtleta($peso);
                $prontuario->setCategoriaLuta($categoria_luta);

                $dao = new ProntuarioMedicoDAO();
                
                if ($dao->create($prontuario)) {
                    $msg = "✅ Prontuário salvo com sucesso!";
                    $nome_atleta = $data_ultimo_combate = $dias_repouso = $pressao_arterial = $lesoes_detectadas = $peso_atleta = $categoria_luta = '';
                    $liberado_treino = 'Não';
                } else {
                    $msg = "❌ O banco de dados recusou o salvamento. Verifique os campos.";
                }
            } catch (Exception $e) {
                $msg = "❌ Erro inesperado: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Prontuário</title>
    <link rel="stylesheet" href="style/style_create.css">
    <link rel="icon" type="image/jpeg" href="Imagens/icone.jpg">
</head>
<body>

    <div class="form-box">
        <h2>Novo Prontuário</h2>
        
        <?php if($msg): ?> <div class="msg"><?= htmlspecialchars($msg) ?></div> <?php endif; ?>

        <form action="create.php" method="POST">
            <div class="group">
                <label>Nome do Atleta</label>
                <input type="text" name="nome_atleta" value="<?= htmlspecialchars($nome_atleta) ?>" pattern="^[A-Za-zÀ-ú\s]+$" title="O nome deve conter apenas letras e espaços." required>
            </div>
            
            <div class="group">
                <label>Data do Último Combate</label>
                <input type="date" name="data_ultimo_combate" max="2026-12-31" value="<?= htmlspecialchars($data_ultimo_combate) ?>" required>
            </div>

            <div class="group">
                <label>Dias de Repouso</label>
                <input type="text" name="dias_repouso" placeholder="Ex: 3" value="<?= htmlspecialchars($dias_repouso) ?>" required>
            </div>
            
            <div class="group">
                <label>Liberado Para Treino?</label>
                <select name="liberado_treino" required>
                    <option value="Sim" <?= $liberado_treino === 'Sim' ? 'selected' : '' ?>>Sim</option>
                    <option value="Não" <?= $liberado_treino === 'Não' ? 'selected' : '' ?>>Não</option>
                </select>
            </div>
            
            <div class="group">
                <label>Pressão Arterial</label>
                <input type="text" name="pressao_arterial" placeholder="Ex: 12/8" value="<?= htmlspecialchars($pressao_arterial) ?>" pattern="^[0-9]+\/[0-9]+$" title="Digite a pressão usando apenas números e barra. Exemplo: 12/8" required>
            </div>
            
            <div class="group">
                <label>Lesões Detectadas</label>
                <input type="text" name="lesoes_detectadas" placeholder="Ex: Nenhuma" value="<?= htmlspecialchars($lesoes_detectadas) ?>" required>
            </div>
            
            <div class="group">
                <label>Peso (kg)</label>
                <input type="number" step="0.1" name="peso_atleta" placeholder="Ex: 55.4" value="<?= htmlspecialchars($peso_atleta) ?>" required>
            </div>

            <div class="group">
                <label>Categoria</label>
                <select name="categoria_luta" required>
                    <option value="">Selecione...</option>
                    <option value="Peso Mosca" <?= $categoria_luta === 'Peso Mosca' ? 'selected' : '' ?>>Peso Mosca (Até 50.8 kg)</option>
                    <option value="Peso Galo" <?= $categoria_luta === 'Peso Galo' ? 'selected' : '' ?>>Peso Galo (50.9 kg a 53.5 kg)</option>
                    <option value="Peso Pena" <?= $categoria_luta === 'Peso Pena' ? 'selected' : '' ?>>Peso Pena (53.6 kg a 57.2 kg)</option>
                    <option value="Peso Leve" <?= $categoria_luta === 'Peso Leve' ? 'selected' : '' ?>>Peso Leve (57.3 kg a 61.2 kg)</option>
                    <option value="Peso Meio-Médio" <?= $categoria_luta === 'Peso Meio-Médio' ? 'selected' : '' ?>>Peso Meio-Médio (61.3 kg a 66.7 kg)</option>
                    <option value="Peso Médio" <?= $categoria_luta === 'Peso Médio' ? 'selected' : '' ?>>Peso Médio (66.8 kg a 72.6 kg)</option>
                    <option value="Peso Meio-Pesado" <?= $categoria_luta === 'Peso Meio-Pesado' ? 'selected' : '' ?>>Peso Meio-Pesado (72.8 kg a 90 kg)</option>
                    <option value="Peso Pesado" <?= $categoria_luta === 'Peso Pesado' ? 'selected' : '' ?>>Peso Pesado (91kg +)</option>
                </select>
            </div>

            <button type="submit" class="btn">Salvar</button>
        </form>

        <div class="nav-links">
            <a href="index.php">🏠 Voltar ao Sistema</a>
        </div>
    </div>

</body>
</html>