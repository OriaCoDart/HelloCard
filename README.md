# HelloCard 🎴

## 📌 Présentation du projet
HelloCard est une application web développée dans le cadre de mon projet de certification **Développeur Web et Web Mobile (DWWM)**.  
L’objectif est de proposer un **générateur de cartes de visite personnalisées** avec deux modes d’utilisation :  

- **Visiteur** : tester la personnalisation sans sauvegarde.  
- **Utilisateur inscrit** : sauvegarder ses cartes, les télécharger en PDF, simuler une commande et recevoir une facture.  

Le projet respecte la trame imposée par le **Référentiel Emploi DWWM (RE, p.5 et p.7)** et couvre l’ensemble des compétences attendues.

---

## 🎯 Objectifs pédagogiques
- Concevoir et développer une application web complète (front + back).  
- Mettre en place une architecture multicouche claire (Front Next.js / Back PHP MVC).  
- Gérer une base de données relationnelle MySQL (MCD & MLD fournis).  
- Appliquer les bonnes pratiques (sécurité, RGPD, accessibilité, responsivité).  
- Déployer en ligne avec un hébergement professionnel (o2switch).  

---

## 🛠️ Stack technique
### Frontend
- **Next.js (React)**  
- **Material UI (MUI)**  
- Gestion de l’état avec React hooks  
- Connexion à l’API back en REST  

### Backend
- **PHP (MVC maison)**  
- API REST (CRUD utilisateurs, cartes, commandes, factures)  
- Sécurité : sessions, hashage de mot de passe, htaccess  

### Base de données
- **MySQL** (hébergée sur o2switch)  
- Conçue à partir du MCD et MLD validés par le formateur  
- Sauvegarde et restauration automatisées  

---

## 📂 Structure du projet
HelloCard/
├── back/ → Backend PHP MVC
├── front/ → Frontend Next.js + MUI
├── docs/ → Documentation (MCD, UML, dossier pro)
├── README.md → Présentation du projet
└── .gitignore


---

## 🔐 RGPD et sécurité
- Consentement explicite au moment de la création de compte.  
- Droit à l’oubli (suppression définitive du compte et des données).  
- Sauvegarde et archivage des factures selon obligations légales.  

---

## 🚀 Déploiement
- Hébergement : **o2switch**  
- Dépôt GitHub : privé pendant la phase de développement → public à la soutenance.  
- Base de données MySQL dédiée.  
- Front déployé en production sur domaine (ex : `hellocard.fr`).  

---

## 📖 Documentation
Le projet est documenté dans le dossier **docs/** :  
- MCD / MLD (Looping)  
- Diagramme de cas d’utilisation UML  
- Wireframes (Figma)  
- Dossier professionnel (conforme au RE DWWM)  
- Jeu de tests (recettes utilisateurs + admin)  

---

## 👩‍💻 Auteur
Projet réalisé par **Oriane Barreau** dans le cadre de la certification **DWWM**.  
Alternance chez **Cybertek/Grosbill** et formation **AFPA**.  

---

## 🔮 Perspectives
- Intégration d’une API d’impression réelle (Exaprint, Moo).  
- Module statistique avancé pour les utilisateurs.  
- Personnalisation multi-modèles et multi-profils.  
- Export CSV/Excel automatisé des commandes et factures.  

---

