<?php
require_once("Autor.php");

$autorElenaWhite = new Autor("Elena G. de White", "Americana");
echo $autorElenaWhite->getInfo() . "\n";

// Crear 3 autores más
$autor1 = new Autor("Mario Vargas Llosa", "Peruana");
$autor2 = new Autor("Gabriel García Márquez", "Colombiana");
$autor3 = new Autor("Isabel Allende", "Chilena");

echo $autor1->getInfo() . "\n";
echo $autor2->getInfo() . "\n";
echo $autor3->getInfo() . "\n";