 <!-- APRES SRP -->
 <?php
class Livre
{
    public function __construct(
        private string $titre,
        private string $auteur
    ) {}

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }
}
class LivreRepository
{
    private array $livres = [];

    public function ajouter(Livre $livre): void
    {
        $this->livres[] = $livre;
    }

    public function obtenirTous(): array
    {
        return $this->livres;
    }
}
class LivreController
{
    public function __construct(
        private LivreRepository $repository
    ) {}

    public function afficherListe(): void
    {
        foreach ($this->repository->obtenirTous() as $livre) {
            echo $livre->getTitre() . " — " .
                 $livre->getAuteur() . PHP_EOL;
        }
    }
}

// Utilisation
$repository = new LivreRepository();

$repository->ajouter(new Livre("Le Petit Prince", "Antoine de Saint-Exupéry"));
$repository->ajouter(new Livre("Le Seigneur des Anneaux", "J. R. R. Tolkien"));

$controller = new LivreController($repository);
$controller->afficherListe();