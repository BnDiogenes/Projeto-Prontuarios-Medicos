<?php

class ProntuarioMedico
{
    private $id;
    private $nomeAtleta;
    private $dataUltimoCombate;
    private $lesoesDetectadas;
    private $diasRepouso;
    private $pressaoArterial;
    private $liberadoTreino;
    private $pesoAtleta;
    private $categoriaLuta;

    public function __construct(
        $id = null, 
        $nomeAtleta = null, 
        $dataUltimoCombate = null, 
        $lesoesDetectadas = null, 
        $diasRepouso = null, 
        $pressaoArterial = null, 
        $liberadoTreino = null, 
        $pesoAtleta = null, 
        $categoriaLuta = null
    ) {
        $this->id = $id;
        $this->nomeAtleta = $nomeAtleta;
        $this->dataUltimoCombate = $dataUltimoCombate;
        $this->lesoesDetectadas = $lesoesDetectadas;
        $this->diasRepouso = $diasRepouso;
        $this->pressaoArterial = $pressaoArterial;
        $this->liberadoTreino = $liberadoTreino;
        $this->pesoAtleta = $pesoAtleta;
        $this->categoriaLuta = $categoriaLuta;
    }

    // ==================== GETTERS ====================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomeAtleta(): ?string
    { 
        return $this->nomeAtleta;
    }

    public function getDataUltimoCombate(): ?string
    {
        return $this->dataUltimoCombate;
    }

    public function getLesoesDetectadas(): ?string
    {
        return $this->lesoesDetectadas;
    }

    public function getDiasRepouso(): ?string
    {
        return $this->diasRepouso;
    }

    public function getPressaoArterial(): ?string
    {
        return $this->pressaoArterial;
    }

    public function getLiberadoTreino(): ?string
    {
        return $this->liberadoTreino;
    }

    public function getPesoAtleta(): ?string
    {
        return $this->pesoAtleta;
    }

    public function getCategoriaLuta(): ?string
    {
        return $this->categoriaLuta;
    }

    // ==================== SETTERS ====================

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setNomeAtleta(?string $nomeAtleta): void
    {
        $this->nomeAtleta = $nomeAtleta;
    }

    public function setDataUltimoCombate(?string $dataUltimoCombate): void
    {
        $this->dataUltimoCombate = $dataUltimoCombate;
    }

    public function setLesoesDetectadas(?string $lesoesDetectadas): void
    {
        $this->lesoesDetectadas = $lesoesDetectadas;
    }

    public function setDiasRepouso(?string $diasRepouso): void
    {
        $this->diasRepouso = $diasRepouso;
    }

    public function setPressaoArterial(?string $pressaoArterial): void
    {
        $this->pressaoArterial = $pressaoArterial;
    }

    public function setLiberadoTreino(?string $liberadoTreino): void
    {
        $this->liberadoTreino = $liberadoTreino;
    }

    public function setPesoAtleta(?string $pesoAtleta): void
    {
        $this->pesoAtleta = $pesoAtleta;
    }

    public function setCategoriaLuta(?string $categoriaLuta): void
    {
        $this->categoriaLuta = $categoriaLuta;
    }
}