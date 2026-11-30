<!-- AVANT SRP -->
<?php
class LivreAvantSRP
{
    private array $livres = [];

    public function __construct(
        private string $titre,
        private string $auteur
    ) {}

    public function ajouter(LivreAvantSRP $livre): void
    {
        $this->livres[] = $livre;
    }

    public function afficherListe(): void
    {
        foreach ($this->livres as $livre) {
            echo $livre->titre . " - " . $livre->auteur . PHP_EOL;
        }
    }
}

