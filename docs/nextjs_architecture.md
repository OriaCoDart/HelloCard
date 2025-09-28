# Architecture HelloCard - Next.js + PHP API

## Vue d'ensemble

```
hellocard/
├── front/                          # Application Next.js (Port 3000)
│   ├── pages/                     # Pages Next.js (routing automatique)
│   │   ├── api/                   # API routes Next.js (optionnel)
│   │   ├── auth/                  # Pages authentification
│   │   ├── cards/                 # Gestion cartes
│   │   ├── generator/             # Générateur de cartes
│   │   └── orders/                # Commandes
│   ├── components/                # Composants React réutilisables
│   │   ├── ui/                    # Composants UI de base
│   │   ├── forms/                 # Formulaires
│   │   ├── cards/                 # Composants cartes
│   │   └── generator/             # Composants générateur
│   ├── styles/                    # Styles globaux et thèmes
│   ├── utils/                     # Utilitaires et helpers
│   ├── hooks/                     # Custom React hooks
│   └── public/                    # Assets statiques
├── api/                           # API PHP (Port 8000)
│   ├── endpoints/                 # Points d'API REST
│   │   ├── auth.php              # Authentification
│   │   ├── cards.php             # CRUD cartes
│   │   ├── orders.php            # Gestion commandes
│   │   ├── templates.php         # Templates disponibles
│   │   └── upload.php            # Upload fichiers
│   ├── models/                    # Modèles PHP (inchangés)
│   ├── services/                  # Services métier
│   └── config/                    # Configuration
└── back/                          # Interface admin PHP (inchangée)
```

## Flux de données

### Frontend → API
```
Next.js App → API REST (PHP) → Database → Response JSON → React State
```

### Exemple d'appel API
```javascript
// /front/utils/api.js
const api = {
  cards: {
    getAll: () => fetch('/api/cards.php'),
    create: (data) => fetch('/api/cards.php', {
      method: 'POST',
      body: JSON.stringify(data)
    }),
    update: (id, data) => fetch(`/api/cards.php?id=${id}`, {
      method: 'PUT',
      body: JSON.stringify(data)
    })
  }
}
```

## Avantages de cette architecture

### **Séparation des préoccupations**
- **Frontend** : UX/UI, interactivité, prévisualisation
- **Backend** : Logique métier, sécurité, base de données
- **Admin** : Interface de gestion séparée

### **Évolutivité**
- Frontend et backend peuvent évoluer indépendamment
- Possibilité d'ajouter une app mobile (même API)
- Déploiement séparé possible

### **Performance**
- Rendu hybride Next.js (SSR + client)
- Cache API intelligent
- Optimisations automatiques des assets

### **Développement**
- Hot reload Next.js pour le frontend
- Équipes frontend/backend indépendantes
- Tests séparés par couche