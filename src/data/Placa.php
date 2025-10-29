<?php
class Placa extends Componente{
    public string $socket;
    public string $tipoRam;

    public function __construct(string $nombre, float $precio, string $socket, string $tipoRam)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->socket = $socket;
        $this->tipoRam = $tipoRam;
    }

    function __toString(): string{
        return "hola";
    }
}