<?php
class Ram extends Componente{
    public string $tipoRam;
    public string $tamaño;

    public function __construct(string $nombre, float $precio, string $tipoRam, string $tamaño)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->tipoRam = $tipoRam;
        $this->tamaño = $tamaño;
    }

    function __toString(): string{
        return "hola";
    }
}