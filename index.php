<?php
require_once __DIR__ . '/dao/prontuarioDAO.php';
require_once __DIR__ . '/model/ProntuarioMedico.php';

$dao = new ProntuarioMedicoDAO();
$prontuarios = $dao->readAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prontuários Para Atletas Kamogawa</title>
    <link rel="stylesheet" href="style/style_index.css">
  <link rel="icon" type="image/jpeg" href="Imagens/icone.jpg">
</head>
<body>
   
    <header class="navbar">
        <div class="logo">
            <span>KAMOGAWA </span>BOXING GYM
        </div>
        <nav>
            <a href="create.php" class="btn-nav">Novo Cadastro</a>
            <a href="home.php" class="btn-nav">Página Inicial</a>
        </nav>
    </header>

    <main class="container">
        <div class="header-actions">
            <h2>Lista de <span class="text-highlight">Prontuários</span></h2>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th> 
                        <th>Atleta</th>
                        <th>Último Combate</th>
                        <th>Lesões</th>
                        <th>Repouso</th>
                        <th>Pressão</th>
                        <th>Liberado</th>
                        <th>Peso</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach(($prontuarios ?? []) as $prontuario): ?>
                    <tr>
                        <td><?= $prontuario->getId() ?></td>
                        <td><strong><?= htmlspecialchars($prontuario->getNomeAtleta()) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($prontuario->getDataUltimoCombate())) ?></td>
                        <td><?= htmlspecialchars($prontuario->getLesoesDetectadas() ?: 'Nenhuma') ?></td>
                        
                        <td>
                            <?php 
                            $repouso = htmlspecialchars($prontuario->getDiasRepouso());
                            echo is_numeric($repouso) ? $repouso . " dias" : $repouso;
                            ?>
                        </td>
                        
                        <td><?= htmlspecialchars($prontuario->getPressaoArterial()) ?></td>
                        <td><?= htmlspecialchars($prontuario->getLiberadoTreino() == 1 ? 'Sim' :  'Não') ?></td>
                        <td><?= htmlspecialchars($prontuario->getPesoAtleta()) ?> kg</td>
                        <td><?= htmlspecialchars($prontuario->getCategoriaLuta()) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $prontuario->getId() ?>" class="btn-edit">Editar</a>
                            <a href="delete.php?id=<?= $prontuario->getId() ?>" class="btn-delete" onclick="return confirm('Excluir definitivo?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($prontuarios)): ?>
                    <tr>
                        <td colspan="10" class="nenhum-prontuario">Nenhum prontuário encontrado.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div class="image-gallery">
        <div class="gallery-img img-esquerda"></div>
        <div class="gallery-img img-direita"></div>
    </div>

    <footer>
        <p>&copy; Francisco Bernardo e Maria Eduarda 2 Informática 2026 - EEEP JOAQUIM A ALBANO. <br>Endereço: R. Júlio Siqueira, 390 - Dionísio Torres, Fortaleza - CE, 60120-320<br>Telefone: (85) 3101-2072</p>
    </footer>

</body>
</html>