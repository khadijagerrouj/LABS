<?php

namespace LabSolid\OCP;

abstract class Livre
{
    public function __construct(private string $titre) {}

    public function getTitre(): string
    {
        return $this->titre;
    }

    abstract public function getFormat(): string;
}

class LivrePapier extends Livre
{
    public function getFormat(): string
    {
        return "Livre papier";
    }
}

class LivreNumerique extends Livre
{
    public function getFormat(): string
    {
        return "Livre numérique";
    }
}

function afficherLivre(Livre $livre): void
{
    echo $livre->getTitre() . " — " . $livre->getFormat() . PHP_EOL;
}

$livres = [
    new LivrePapier("Le Petit Prince"),
    new LivreNumerique("Harry Potter"),
];

foreach ($livres as $livre) {
    afficherLivre($livre);
}
