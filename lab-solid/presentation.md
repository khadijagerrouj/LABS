---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section { box-sizing: border-box; padding: 48px 64px; font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; background: #F8FAFC; color: #0F172A; font-size: 25px; line-height: 1.3; }
  h1 { color: #0F172A; font-size: 1.6em; border-bottom: 4px solid #14B8A6; padding-bottom: 0.2em; }
  h2 { color: #334155; }
  strong { color: #0F766E; }
  section.title { background: #0F172A; color: #F8FAFC; text-align: center; justify-content: center; }
  section.title h1 { color: #F8FAFC; border: 0; }
  section.title h2 { color: #CBD5E1; }
  section.title .logos { position: absolute; top: 28px; left: 64px; right: 64px; display: flex; justify-content: space-between; align-items: center; }
  section.title .logos img { height: 64px; width: auto; object-fit: contain; background: #FFFFFF; padding: 4px 8px; border-radius: 4px; }
  section.light { background: #F1F5F9; }
  section.problem h1 { color: #B45309; border-color: #F59E0B; }
  section.solution h1 { color: #0F766E; border-color: #14B8A6; }
  pre { font-size: 17px; line-height: 1.2; background: #0F172A; color: #F8FAFC; border-radius: 12px; padding: 14px; }
---

<!-- _class: title -->

<div class="logos">
  <img src="images/ofppt.png" alt="Logo OFPPT">
  <img src="images/solicode.png" alt="Logo Solicode">
</div>

# lab-solid

## Les cinq principes SOLID appliqués à une application PHP MVC
## Projet : Gestion de Bibliothèque

**Présenté par :** Khadija Gerrouj  
**Encadrant :** Essarraj Fouad

---

<!-- _class: title -->

# PLAN

### 01. PROBLÉMATIQUE ET BESOIN DU PROJET

### 02. DÉFINITION DES PRINCIPES SOLID

### 03. LES CINQ PRINCIPES SOLID

---

# 01. PROBLÉMATIQUE

Dans notre projet, nous voulons gérer une bibliothèque.

Un mauvais code peut créer plusieurs problèmes :

- Une classe fait plusieurs tâches.
- Le code est difficile à comprendre.
- Ajouter une fonction est difficile.
- Modifier le code peut créer des erreurs.

<!-- ### Présentation orale

1. Notre projet permet de gérer une bibliothèque.
2. Un mauvais code peut créer des problèmes.
3. Nous avons besoin d'un code simple et bien organisé. -->

---

# 01. BESOIN DU PROJET

Pour améliorer notre application, nous avons besoin de :

- Un code simple et clair.
- Des classes bien organisées.
- Des fonctions faciles à ajouter.
- Moins de dépendances entre les classes.
- Un code facile à modifier.

**Solution : utiliser les principes SOLID.**

<!-- ### Présentation orale

1. Nous voulons organiser les classes.
2. Nous voulons ajouter des fonctions facilement.
3. Nous voulons éviter les erreurs. -->

---

<!-- _class: title -->

# 02. DÉFINITION DES PRINCIPES SOLID

---

# 02. QU'EST-CE QUE SOLID ?

SOLID représente cinq principes de programmation orientée objet (POO).

Ces principes nous aident à écrire un bon code.

Ils permettent de :

- Organiser le code.
- Éviter les problèmes.
- Faciliter les modifications.
- Ajouter des fonctions facilement.

<!-- ### Présentation orale

1. SOLID contient cinq principes.
2. Ces principes sont utilisés en programmation orientée objet.
3. Ils permettent d'écrire un code propre et facile à maintenir. -->

---

# 02. LES CINQ PRINCIPES

| Lettre | Principe | Idée simple |
|:---:|---|---|
| S | SRP | Une classe = une tâche |
| O | OCP | Ajouter sans modifier |
| L | LSP | Remplacer sans problème |
| I | ISP | Petites interfaces |
| D | DIP | Utiliser des interfaces |

<!-- ### Présentation orale

1. SOLID contient cinq lettres.
2. Chaque lettre représente un principe.
3. Chaque principe aide à améliorer notre code. -->

---

<!-- _class: title -->

# 03. LES CINQ PRINCIPES SOLID

---

# 03.1 SRP

## Single Responsibility Principle

### Responsabilité unique

**Définition :**

Une classe doit faire une seule tâche.

### Exemple dans notre bibliothèque

- `Livre` : contient les informations du livre.
- `LivreRepository` : gère les données des livres.
- `LivreController` : gère les actions des livres.

**Objectif :** chaque classe a un seul travail.

<!-- ### Présentation orale

1. SRP signifie responsabilité unique.
2. Une classe doit faire une seule tâche.
3. Cela permet d'avoir un code bien organisé. -->

---

# 03.2 OCP

## Open/Closed Principle

### Ouvert / Fermé

**Définition :**

Nous pouvons ajouter une fonction sans modifier le code existant.

### Exemple dans notre bibliothèque

Nous avons des livres papier.

Nous voulons ajouter des livres numériques.

Nous créons une nouvelle classe :

`LivreNumerique`

Sans changer le code des livres papier.

**Objectif :** ajouter des fonctions facilement.

<!-- ### Présentation orale

1. OCP signifie ouvert à l'extension et fermé à la modification.
2. Nous pouvons ajouter une nouvelle fonctionnalité.
3. Sans modifier le code existant. -->

---

# 03.3 LSP

## Liskov Substitution Principle

### Substitution de Liskov

**Définition :**

Une classe enfant peut remplacer sa classe parent sans erreur.



**Objectif :** utiliser l'héritage correctement.

<!-- ### Présentation orale

1. LSP signifie substitution de Liskov.
2. Une classe enfant peut remplacer sa classe parent.
3. Sans créer de problème dans le programme. -->

---

# 03.4 ISP

## Interface Segregation Principle

### Séparation des interfaces

**Définition :**

Une classe utilise seulement les méthodes dont elle a besoin.



**Objectif :** éviter les interfaces avec trop de méthodes.
<!-- 
### Présentation orale

1. ISP signifie ségrégation des interfaces.
2. Une classe utilise seulement les méthodes nécessaires.
3. Cela rend le code plus simple. -->

---

# 03.5 DIP

## Dependency Inversion Principle

### Inversion des dépendances

**Définition :**

Une classe ne doit pas dépendre directement d'une autre classe précise.

Elle doit utiliser une interface.


**Objectif :** réduire les dépendances entre les classes.

<!-- ### Présentation orale

1. DIP signifie inversion des dépendances.
2. Les classes utilisent des interfaces.
3. Cela rend le code plus flexible. -->

---


<!-- _class: title -->

# MERCI POUR VOTRE ATTENTION !

