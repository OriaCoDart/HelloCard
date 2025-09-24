# HelloCard 🎴

## 📌 Présentation du projet

HelloCard est une application web développée dans le cadre de la certification **Développeur Web et Web Mobile (DWWM)**.  
Elle permet de générer des **cartes de visite personnalisées** et propose deux modes d’utilisation :

- **Visiteur** : tester la personnalisation sans sauvegarde.
- **Utilisateur inscrit** : sauvegarder ses cartes, les télécharger en PDF, simuler une commande et recevoir une facture automatique.

Ce projet respecte la trame imposée par le **Référentiel Emploi DWWM (RE, p.5 et p.7)** et couvre l’ensemble des compétences attendues (C1 → C8).

---

## 🎯 Objectifs pédagogiques

- Concevoir et développer une application web complète (front + back).
- Mettre en place une architecture multicouche claire (**Front Next.js / Back PHP MVC**).
- Gérer une base de données relationnelle **MySQL** (MCD & MLD validés).
- Implémenter des fonctionnalités avancées (commandes, facturation, statistiques).
- Respecter les normes de sécurité, d’accessibilité et de **RGPD**.
- Déployer en ligne avec un hébergement professionnel (**o2switch**).

---

## 🛠️ Stack technique

### Frontend

- **Next.js (React + TypeScript)**
- **Material UI (MUI)** pour les composants visuels
- Gestion d’état avec **React Hooks**
- Connexion à l’API back en **REST**

### Backend

- **PHP MVC maison** (architecture claire : Models, Views, Controllers)
- API REST (CRUD utilisateurs, cartes, commandes, factures)
- Sécurité : sessions, hashage de mot de passe, `.htaccess`

### Base de données

- **MySQL** hébergée sur **o2switch**
- Conçue à partir du **MCD** et **MLD** (Looping)
- Sauvegarde et restauration automatisées

---

## 📂 Structure du projet

HelloCard/
├── back/ → Backend PHP MVC
├── front/ → Frontend Next.js + MUI
├── docs/ → Documentation (MCD, UML, Dossier Pro, Doxygen)
├── README.md → Présentation du projet
└── .gitignore → Fichiers ignorés

markdown
Copier le code

---

## 🔐 RGPD et sécurité

- Consentement explicite à l’inscription.
- **Droit à l’oubli** : suppression définitive du compte et de toutes les données.
- Sessions PHP sécurisées (`HTTPOnly`, `Secure`, expiration).
- Hashage des mots de passe avec **bcrypt**.
- Sauvegarde et archivage des factures **pendant X années** (obligation légale).

---

## 🧾 Commandes & facturation

- Simulation de commande d’impression (tarifs unitaires).
- **Tarifs dégressifs** appliqués automatiquement (ex : -10% si >100 cartes).
- Génération automatique de factures **au format PDF**.
- Envoi de la facture par email après chaque commande.
- Archivage légal des factures dans la base de données.

---

## 📊 Statistiques (Admin)

- Dashboard avec filtres **date → date**.
- Nombre de cartes générées, téléchargées, supprimées.
- Nombre de commandes validées.
- Taux de cartes inachevées (abandonnées avant validation).
- Export CSV/Excel possible pour les rapports.

---

## 👤 Fonctionnalités utilisateur

- **Visiteur** : personnalisation libre (sans sauvegarde).
- **Utilisateur inscrit** :
  - Créer et sauvegarder plusieurs cartes.
  - Télécharger une carte en **PDF**.
  - Modifier ou supprimer ses cartes.
  - Passer commande avec facturation.
  - Consulter l’historique de ses commandes.

---

## 📖 Documentation

Le projet inclut une documentation technique et fonctionnelle dans le dossier `docs/` :

- **MCD / MLD** (Looping)
- **Diagramme de cas d’utilisation UML**
- **Wireframes** (Figma, PC-first + Mobile-first)
- **Dossier professionnel** (conforme au RE DWWM)
- **Documentation technique auto-générée** avec **Doxygen**
- **Jeu de tests** (recettes utilisateurs + admin)

---

## 🚀 Déploiement

- Hébergement : **o2switch**
- Dépôt GitHub : **privé** en développement → **public** à la soutenance.
- Base de données MySQL dédiée.
- Front déployé en production sur domaine (ex : `hellocard.fr`).
- **Scripts de migration BDD** inclus.

---

## 📚 Couverture des compétences DWWM

- **C1** : Maquetter une application (Wireframes Figma).
- **C2** : Réaliser une interface statique et adaptable (Next.js + MUI).
- **C3** : Développer une interface dynamique (React Hooks + API REST).
- **C4** : Réaliser une interface avec CMS / gestion de contenu (simulation côté back PHP MVC).
- **C5** : Créer une base de données (MCD, MLD, SQL MySQL).
- **C6** : Développer les composants d’accès aux données (CRUD avec PDO).
- **C7** : Développer le back-end (PHP MVC + sécurité).
- **C8** : Préparer et exécuter les tests (recettes fonctionnelles et admin).

---

## 👩‍💻 Auteur

Projet réalisé par **Oriane Barreau** dans le cadre de la certification **DWWM**.  
Alternance chez **Cybertek/Grosbill** et formation **AFPA**.

---

## 🔮 Perspectives

- Intégration d’une **API d’impression réelle** (Exaprint, Moo, Vistaprint).
- Module statistique avancé avec visualisations graphiques.
- Personnalisation multi-modèles (templates de cartes variés).
- Export CSV/Excel automatisé des commandes et factures.
- Authentification OAuth (Google, LinkedIn).
