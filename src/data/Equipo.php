<?php
use Pablo\Pc\DatosComponentes;
class Equipo {
    public string $nombre;
    private ?Placa $placa; 
    private ?Ram $ram;
    private ?Cpu $cpu;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function compatibilidad(){
        return $this->placa->socket == $this->cpu->socket && $this->placa->tipoRam == $this->ram->tipoRam;
    }

    public function precio() {
        return $this->placa->precio + $this->ram->precio + $this->cpu->precio;
    }

    //Getters
    public function getPlaca(){
        return $this->placa;
    }

    public function getRam(){
        return $this->ram;
    }

    public function getCpu(){
        return $this->cpu;
    }

    //Setters
    public function setPlaca(){
        return $this->placa;
    }

    public function setRam(){
        return $this->ram;
    }

    public function setCpu(){
        return $this->cpu;
    }

}