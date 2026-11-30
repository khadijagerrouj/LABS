# Pratique SRP — Gestion de bibliothèque

## Objectif

Appliquer le **Single Responsibility Principle** : une classe doit avoir une seule responsabilité.

Dans cet exemple autonome, nous séparons :

- `Livre` : représente les données d'un livre.
- `LivreRepository` : stocke et fournit les livres.
- `LivreController` : présente la liste des livres.

## Fichiers concernés

- `exemple.php`

## Exemple

### 1. Modèle `Livre`

La classe `Livre` conserve uniquement le titre et l'auteur. Elle fournit des accesseurs pour les lire.

### 2. Dépôt `LivreRepository`

Le tableau privé `$livres` représente une petite source de données en mémoire. La méthode `ajouter()` ajoute un livre et `obtenirTous()` retourne la liste.

### 3. Contrôleur `LivreController`

Le contrôleur reçoit le dépôt et affiche chaque titre avec son auteur. Il ne gère pas directement le tableau des livres.

## Exécution

Depuis le dossier `lab-solid/pratique`, exécute :

```bash
php SRP/exemple.php
```

## Résultat attendu

```text
Le Petit Prince — Antoine de Saint-Exupéry
Le Seigneur des Anneaux — J. R. R. Tolkien
```

## Lien avec l'application

Dans une application MVC réelle, le modèle serait relié à une base de données, le dépôt contiendrait les requêtes et le contrôleur préparerait les données pour une vue. Ici, la base est simulée avec un tableau afin de montrer clairement la séparation des responsabilités.

## À essayer

Ajoute une méthode pour rechercher un livre par titre. Place cette logique dans `LivreRepository`, pas dans `LivreController`.
