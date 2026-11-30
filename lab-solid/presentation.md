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

## LE principes SOLID SRP
## Projet : Gestion de Bibliothèque

**Présenté par :** Khadija Gerrouj  
**Encadrant :** Essarraj Fouad

---

<!-- _class: title -->

# PLAN

### 01. PROBLÉMATIQUE ET BESOIN DU PROJET

### 02. DÉFINITION DES PRINCIPES SOLID

### 03. LE  PRINCIPE SOLID SRP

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

| Lettre | Nom complet | Principe | Idée simple |
|:---:|---|:---:|---|
| S | **Single Responsibility Principle** | SRP | Une classe = une tâche |
| O | **Open/Closed Principle** | OCP | Ajouter sans modifier |
| L | **Liskov Substitution Principle** | LSP | Remplacer sans problème |
| I | **Interface Segregation Principle** | ISP | Petites interfaces |
| D | **Dependency Inversion Principle** | DIP | Utiliser des interfaces |

<!-- ### Présentation orale

1. SOLID contient cinq lettres.
2. Chaque lettre représente un principe.
3. Chaque principe aide à améliorer notre code. -->

---

<!-- _class: title -->

# 03. LE PRINCIPE SRP :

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


<!-- _class: title -->

# MERCI POUR VOTRE ATTENTION !

