# Pratique OCP — Gestion de bibliothèque

## Objectif

Appliquer le **Open/Closed Principle** : le programme doit être ouvert à l'extension mais fermé à la modification.

Nous ajoutons un livre numérique sans modifier les fonctions qui travaillent avec un livre.

## Fichiers concernés

- `exemple.php`

## Exemple

### 1. Classe abstraite `Livre`

La méthode abstraite `getFormat()` oblige chaque format à fournir son propre résultat.

### 2. Extension des formats

`LivrePapier` retourne « Livre papier ». `LivreNumerique` retourne « Livre numérique ». Ces deux classes étendent `Livre` sans changer son code.

### 3. Fonction commune

`afficherLivre(Livre $livre)` accepte toute classe compatible avec `Livre`. Elle n'a donc pas besoin d'un `if` spécial pour chaque format.

## Exécution

Depuis le dossier `lab-solid/pratique`, exécute :

```bash
php OCP/exemple.php
```

## Résultat attendu

```text
Le Petit Prince — Livre papier
Harry Potter — Livre numérique
```

## Lien avec l'application

Dans la bibliothèque, on peut ensuite ajouter des livres audio, PDF ou une autre origine. Chaque nouvel objet étend `Livre` et reste compatible avec les fonctions existantes.

## À essayer

Crée une classe `LivreAudio` avec une durée. Ajoute-la au tableau `$livres` sans modifier `afficherLivre()`.
