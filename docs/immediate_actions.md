# Actions Immédiates - HelloCard Generator

## Checklist de Démarrage (à faire maintenant)

### **1. Préparation Base de Données**
```sql
-- Extension de votre table business_card existante
ALTER TABLE business_card ADD COLUMN template_id VARCHAR(50) DEFAULT 'classic';
ALTER TABLE business_card ADD COLUMN custom_data TEXT; -- Stockage JSON des données utilisateur

-- Vérification des colonnes existantes
DESCRIBE business_card;
-- Assurer que ces colonnes existent : id_card, card_name, font, text_color, background_color, image, status, id_user
```

### **2. Initialisation Next.js (30 minutes)**
```bash
cd front/

# Si le dossier front existe déjà avec des fichiers
rm -rf node_modules package*.json .next

# Initialisation propre
npx create-next-app@latest . --typescript --app --eslint
npm install @mui/material @mui/icons-material @emotion/react @emotion/styled
npm install @mui/x-date-pickers axios react-hook-form
```

### **3. Structure Dossiers (10 minutes)**
```bash
mkdir -p app/{generator,cards,orders}
mkdir -p components/{ui,templates,forms}
mkdir -p lib
mkdir -p types
mkdir -p hooks
```

### **4. Configuration de Base (20 minutes)**
Créer les fichiers essentiels :

**`lib/theme.ts`** (copier le code du plan)
**`types/index.ts`** (copier les interfaces TypeScript)
**`lib/templates.ts`** (copier les templates et palettes)

### **5. Premier Test (Jour 1)**
1. Créer `app/page.tsx` avec un simple "Hello HelloCard"
2. Démarrer le serveur : `npm run dev`
3. Vérifier que MUI fonctionne
4. **Capture : 01-01_nextjs-mui-setup_desktop.png**

## Structure de Fichiers Finale

```
front/
├── app/
│   ├── layout.tsx              # Layout MUI
│   ├── page.tsx               # Homepage
│   ├── generator/
│   │   └── page.tsx           # Formulaire création carte
│   ├── cards/
│   │   └── [id]/
│   │       └── preview/
│   │           └── page.tsx   # Preview carte
│   └── orders/
│       └── new/
│           └── page.tsx       # Nouvelle commande
├── components/
│   ├── templates/
│   │   ├── ClassicTemplate.tsx
│   │   ├── ModernTemplate.tsx
│   │   └── MinimalTemplate.tsx
│   ├── ui/
│   │   ├── Header.tsx
│   │   └── Footer.tsx
│   └── forms/
│       └── CardForm.tsx
├── lib/
│   ├── theme.ts
│   ├── templates.ts
│   └── api.ts
├── types/
│   └── index.ts
├── hooks/
│   └── useCardGenerator.ts
└── public/
    └── templates/             # Images de preview
```

## API PHP à Étendre

### **Nouveaux endpoints à créer**
```
api/
├── cards/
│   ├── create.php            # Création carte (POST)
│   ├── get.php               # Récupération carte (GET)
│   └── pdf.php               # Génération PDF (GET)
├── templates/
│   └── list.php              # Liste templates (GET)
└── upload/
    └── image.php             # Upload images (POST)
```

### **Modification du modèle BusinessCard existant**
```php
// Dans votre BusinessCard.php existant, ajouter :
public function createWithCustomData($cardData, $customData) {
    $stmt = $this->pdo->prepare("
        INSERT INTO business_card 
        (card_name, font, text_color, background_color, image, status, id_user, template_id, custom_data) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $cardData['card_name'],
        $cardData['font'],
        $cardData['text_color'],
        $cardData['background_color'],
        $cardData['image'],
        'draft',
        $cardData['id_user'],
        $cardData['template_id'],
        json_encode($customData)
    ]);
}
```

## Ordre de Développement Recommandé

### **Jour 1 : Foundation**
- [ ] Setup Next.js + MUI
- [ ] Configuration theme et layout
- [ ] Page d'accueil simple
- [ ] Test que tout fonctionne

### **Jour 2-3 : Templates Statiques**
- [ ] Créer ClassicTemplate.tsx
- [ ] Créer ModernTemplate.tsx  
- [ ] Créer MinimalTemplate.tsx
- [ ] Page de sélection templates

### **Jour 4-5 : Formulaire Générateur**
- [ ] Formulaire complet avec preview
- [ ] Upload d'images
- [ ] Validation côté client
- [ ] Tests responsive

### **Jour 6-7 : API Backend**
- [ ] Endpoint création carte
- [ ] Service upload images
- [ ] Intégration avec votre base existante

### **Jour 8-9 : Preview et Navigation**
- [ ] Page de preview
- [ ] Navigation entre les pages
- [ ] Gestion d'état global

### **Jour 10-11 : PDF et Commandes**
- [ ] Génération PDF
- [ ] Intégration avec système commandes existant
- [ ] Tests complets

### **Jour 12 : Finitions**
- [ ] Tests utilisateur
- [ ] Corrections bugs
- [ ] Documentation captures

## Points de Vigilance

### **Compatibilité avec l'Existant**
- Utiliser la même logique d'authentification que votre admin
- Respecter la structure de session PHP
- Maintenir la cohérence des rôles utilisateurs

### **Sécurité**
- Validation stricte des uploads d'images
- Nettoyage des données avant base
- Vérification des permissions utilisateur

### **Performance**
- Images optimisées automatiquement
- Preview temps réel fluide
- Génération PDF rapide

## Premier Sprint (3 jours)

**Objectif** : Avoir un générateur basique fonctionnel

**Livrables** :
1. Interface de création avec 1 template
2. Preview temps réel
3. Sauvegarde en base
4. **Au minimum 5 captures d'écran documentées**

Commencez par le setup Next.js aujourd'hui et vous devriez avoir un prototype fonctionnel en fin de semaine. L'approche pragmatique garantit des résultats rapides et tangibles.