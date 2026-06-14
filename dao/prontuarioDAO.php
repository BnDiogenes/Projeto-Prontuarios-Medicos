<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../model/ProntuarioMedico.php';

class ProntuarioMedicoDAO {
    private $pdo;
    
    public function __construct() {
       $this->pdo = Database::getInstance()->getConnection();
    }

    public function create(ProntuarioMedico $prontuario) {
        $sql = "INSERT INTO prontuarios_medicos (
                    nome_atleta, 
                    data_ultimo_combate, 
                    lesoes_detectadas, 
                    dias_repouso, 
                    pressao_arterial, 
                    liberado_treino, 
                    peso_atleta, 
                    categoria_luta
                ) VALUES (
                    :nome_atleta, 
                    :data_ultimo_combate, 
                    :lesoes_detectadas, 
                    :dias_repouso, 
                    :pressao_arterial, 
                    :liberado_treino, 
                    :peso_atleta, 
                    :categoria_luta
                )";
                
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':nome_atleta', $prontuario->getNomeAtleta());
        $stmt->bindValue(':data_ultimo_combate', $prontuario->getDataUltimoCombate());
        $stmt->bindValue(':lesoes_detectadas', $prontuario->getLesoesDetectadas());
        $stmt->bindValue(':dias_repouso', $prontuario->getDiasRepouso());
        $stmt->bindValue(':pressao_arterial', $prontuario->getPressaoArterial());
        $stmt->bindValue(':liberado_treino', $prontuario->getLiberadoTreino());
        $stmt->bindValue(':peso_atleta', $prontuario->getPesoAtleta());
        $stmt->bindValue(':categoria_luta', $prontuario->getCategoriaLuta());
        
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function readAll() {
        $sql = "SELECT * FROM prontuarios_medicos ORDER BY id";
        $stmt = $this->pdo->query($sql);

        $lista = [];
        if ($stmt) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Passando os parâmetros na ordem exata do construtor da Model
                $lista[] = new ProntuarioMedico(
                    $row['id'],
                    $row['nome_atleta'],
                    $row['data_ultimo_combate'],
                    $row['lesoes_detectadas'],
                    $row['dias_repouso'],
                    $row['pressao_arterial'],
                    $row['liberado_treino'],
                    $row['peso_atleta'],
                    $row['categoria_luta']
                );
            }
        }
        return $lista;
    }

    public function readById($id) {
        $sql = "SELECT * FROM prontuarios_medicos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        if ($stmt && $row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new ProntuarioMedico(
                $row['id'],
                $row['nome_atleta'],
                $row['data_ultimo_combate'],
                $row['lesoes_detectadas'],
                $row['dias_repouso'],
                $row['pressao_arterial'],
                $row['liberado_treino'],
                $row['peso_atleta'],
                $row['categoria_luta']
            );
        }
        return null;
    }

    public function update(ProntuarioMedico $prontuario) {
        $sql = "UPDATE prontuarios_medicos SET 
                    nome_atleta = :nome_atleta, 
                    data_ultimo_combate = :data_ultimo_combate, 
                    lesoes_detectadas = :lesoes_detectadas, 
                    dias_repouso = :dias_repouso, 
                    pressao_arterial = :pressao_arterial, 
                    liberado_treino = :liberado_treino, 
                    peso_atleta = :peso_atleta, 
                    categoria_luta = :categoria_luta 
                WHERE id = :id";
                
        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':id', $prontuario->getId());
        $stmt->bindValue(':nome_atleta', $prontuario->getNomeAtleta());
        $stmt->bindValue(':data_ultimo_combate', $prontuario->getDataUltimoCombate());
        $stmt->bindValue(':lesoes_detectadas', $prontuario->getLesoesDetectadas());
        $stmt->bindValue(':dias_repouso', $prontuario->getDiasRepouso());
        $stmt->bindValue(':pressao_arterial', $prontuario->getPressaoArterial());
        $stmt->bindValue(':liberado_treino', $prontuario->getLiberadoTreino());
        $stmt->bindValue(':peso_atleta', $prontuario->getPesoAtleta());
        $stmt->bindValue(':categoria_luta', $prontuario->getCategoriaLuta());
        
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM prontuarios_medicos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        
        return $stmt->execute();
    }
}