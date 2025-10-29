<?php
class Cpu extends Componente{
    public string $socket;
    public string $velocidad;

    public function __construct(string $nombre, float $precio, string $socket, string $velocidad)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->socket = $socket;
        $this->velocidad = $velocidad;
    }

    function __toString(): string{
        return "hola";
    }
}