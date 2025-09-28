# 🎴 HelloCard

## 📌 Présentation du projet

**HelloCard** est une application web complète développée dans le cadre de la certification **Développeur Web et Web Mobile (DWWM)**.  
Elle permet de générer des **cartes de visite personnalisées** et propose deux modes d’utilisation :

- 🧪 **Visiteur** : tester la personnalisation sans sauvegarde
- 👤 **Utilisateur inscrit** : sauvegarder ses cartes, les télécharger en PDF, simuler une commande et recevoir une facture automatique par email

Ce projet suit la trame imposée par le **Référentiel Emploi DWWM** (pages 5 et 7) et couvre **l’ensemble des 8 compétences (C1 → C8)**.

---

## 🎯 Objectifs pédagogiques

- Concevoir et développer une **application web complète** (frontend + backend)
- Mettre en place une **architecture multicouche claire (MVC)**
- Gérer une **base de données relationnelle MySQL** (MCD & MLD validés)
- Implémenter des fonctionnalités avancées : commandes, facturation, statistiques
- Appliquer les bonnes pratiques de **sécurité**, **accessibilité**, et **RGPD**
- Déployer le projet sur un **hébergement professionnel (o2switch)**

---

## 🛠️ Stack technique

### 🌐 Frontend

- **Next.js (React + TypeScript)**
- **Material UI (MUI)** pour les composants visuels
- **React Hooks** pour la gestion d’état
- Connexion au backend via **API REST**

### 🧱 Backend

- **PHP 8+** avec architecture **MVC maison**
- **Bootstrap 5** pour la mise en page et les vues du back-office
- **API REST** (CRUD utilisateurs, cartes, commandes, factures)
- **PDO + MySQL** pour la persistance des données
- **Sécurité** : sessions sécurisées, hashage bcrypt, `.htaccess` (Rewrite & Protection)
- **Génération PDF** (factures)
- **Doxygen** pour la documentation technique

### 🗄️ Base de données

- **MySQL** hébergée sur **o2switch**
- Conception via **MCD / MLD** (Looping)
- Sauvegarde / restauration automatique
- Données cohérentes entre utilisateurs, cartes et factures

---

## 📂 Structure du projet

HelloCard/
├── back/ → Backend PHP MVC + Bootstrap
│ ├── app/ → Models, Views, Controllers, Services
│ ├── config/ → Connexions & constantes
│ ├── public/ → Point d’entrée web (index.php)
│ └── vendor/ → Dépendances Composer
├── front/ → Frontend Next.js + MUI
├── docs/ → Documentation (MCD, UML, Doxygen, Dossier Pro)
├── README.md → Présentation du projet
└── .gitignore

---

## 🔐 RGPD & sécurité

- Consentement explicite à l’inscription ✅
- **Droit à l’oubli** : suppression définitive du compte et des données ✅
- Sessions sécurisées (`HttpOnly`, `Secure`, durée limitée) ✅
- Hashage des mots de passe avec **bcrypt** ✅
- Archivage des factures pour la conformité légale ✅

---

## 🧾 Commandes & facturation

- Simulation de commande avec tarifs unitaires et dégressifs
- Génération automatique de **factures PDF**
- **Envoi automatique par email** après commande
- Archivage légal des factures dans la base de données

---

## 📊 Statistiques (admin)

- Dashboard complet avec filtres date → date
- Indicateurs :
  - nombre de cartes générées / téléchargées
  - commandes validées
  - taux d’abandon
- Export possible en **CSV / Excel**

---

## 👤 Fonctionnalités utilisateur

| Rôle                    | Fonctionnalités principales                                                                        |
| ----------------------- | -------------------------------------------------------------------------------------------------- |
| **Visiteur**            | Personnalisation libre sans sauvegarde                                                             |
| **Utilisateur inscrit** | Créer / modifier / supprimer ses cartes, les télécharger en PDF, passer commande, recevoir facture |
| **Admin**               | Consulter statistiques globales, gérer utilisateurs, exporter données                              |

---

## 📖 Documentation intégrée

📁 `docs/` contient :

- **MCD / MLD** (Looping)
- **Diagrammes UML** (cas d’utilisation)
- **Wireframes** (Figma PC-first / Mobile-first)
- **Dossier professionnel** conforme au RE DWWM
- **Documentation technique** (auto-générée via Doxygen)
- **Jeux de tests** et recettes fonctionnelles

---

## 🚀 Déploiement

- Hébergement : **o2switch**
- Domaine : `https://hellocard.ecographiste.fr`
- Backend : `/back/public`
- Base de données MySQL dédiée
- Dépôt GitHub : privé pendant le développement, public pour la soutenance
- Scripts de migration BDD inclus

---

## 📚 Compétences DWWM couvertes

| Compétence | Description                                                     |
| ---------- | --------------------------------------------------------------- |
| **C1**     | Maquetter une application (Figma)                               |
| **C2**     | Réaliser une interface statique et adaptable (Next.js + MUI)    |
| **C3**     | Développer une interface dynamique (React Hooks + API REST)     |
| **C4**     | Réaliser une interface de gestion (PHP MVC + Bootstrap)         |
| **C5**     | Créer une base de données (MCD, MLD, SQL MySQL)                 |
| **C6**     | Développer les composants d’accès aux données (CRUD avec PDO)   |
| **C7**     | Développer le back-end (PHP MVC + sécurité)                     |
| **C8**     | Préparer et exécuter les tests (recettes utilisateurs et admin) |

---

## 👩‍💻 Auteur

Projet réalisé par **Oriane Barreau**  
📍 Alternance : **Cybertek / Grosbill**  
🎓 Formation : **AFPA - Titre DWWM**

---

## 🔮 Perspectives d’évolution

- Intégration d’une **API d’impression réelle** (Vistaprint, Exaprint…)
- Nouveaux templates de cartes personnalisables
- Statistiques graphiques (chart.js / Recharts)
- Export automatique des commandes (CSV/Excel)
- Authentification OAuth (Google / LinkedIn)
