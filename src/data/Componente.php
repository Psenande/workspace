<?php

abstract class Componente {
    public string $nombre;
    public float $precio;

    abstract function __toString(): string;
}