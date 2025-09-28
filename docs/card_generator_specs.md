# Générateur de Cartes de Visite - Spécifications Techniques

## Composants React du Générateur

### **Structure des composants**

```
/front/components/generator/
├── CardGenerator.jsx           # Composant principal
├── TemplateSelector.jsx        # Sélection template de base
├── PreviewCanvas.jsx          # Aperçu temps réel
├── CustomizationPanel.jsx     # Panneau de personnalisation
├── Typography/
│   ├── FontSelector.jsx       # Sélecteur de police
│   └── TextEditor.jsx         # Éditeur de texte
├── Design/
│   ├── ColorPicker.jsx        # Sélecteur de couleurs
│   ├── BackgroundEditor.jsx   # Éditeur d'arrière-plan
│   └── DimensionSelector.jsx  # Choix format (vertical/horizontal)
├── Media/
│   ├── LogoUploader.jsx       # Upload et positionnement logo
│   └── ImageEditor.jsx        # Éditeur d'images
└── Export/
    ├── PreviewModal.jsx       # Aperçu final
    └── OrderButton.jsx        # Bouton commande
```

## Templates de Base

### **Template 1 : Business Classic**
```javascript
const businessClassic = {
  id: 'business-classic',
  name: 'Business Classic',
  orientation: 'horizontal', // 85x55mm
  zones: {
    logo: { x: 10, y: 10, width: 30, height: 30 },
    name: { x: 50, y: 15, width: 120, height: 20 },
    title: { x: 50, y: 25, width: 120, height: 15 },
    contact: { x: 10, y: 40, width: 160, height: 25 }
  },
  colors: {
    primary: '#1976d2',
    secondary: '#ffffff',
    text: '#333333'
  },
  fonts: ['Roboto', 'Open Sans', 'Montserrat']
}
```

### **Template 2 : Creative Modern**
```javascript
const creativeModern = {
  id: 'creative-modern',
  name: 'Creative Modern',
  orientation: 'vertical', // 55x85mm
  zones: {
    logo: { x: 15, y: 10, width: 25, height: 25 },
    name: { x: 10, y: 45, width: 35, height: 15 },
    contact: { x: 10, y: 65, width: 35, height: 20 }
  },
  colors: {
    primary: '#e91e63',
    secondary: '#f5f5f5',
    text: '#212121'
  },
  fonts: ['Poppins', 'Nunito', 'Inter']
}
```

### **Template 3 : Minimal Pro**
```javascript
const minimalPro = {
  id: 'minimal-pro',
  name: 'Minimal Pro',
  orientation: 'horizontal',
  zones: {
    name: { x: 20, y: 20, width: 100, height: 15 },
    divider: { x: 20, y: 30, width: 50, height: 2 },
    contact: { x: 20, y: 40, width: 100, height: 20 }
  },
  colors: {
    primary: '#000000',
    secondary: '#ffffff',
    accent: '#ff5722'
  },
  fonts: ['Inter', 'Source Sans Pro', 'Lato']
}
```

## Fonctionnalités de Personnalisation

### **1. Typographies Tendances 2025**
- **Roboto/Inter** : Corporate moderne
- **Poppins/Nunito** : Créatif et friendly
- **Montserrat/Source Sans** : Élégant et lisible

### **2. Gestion des Médias**
- **Formats acceptés** : PNG, JPG, SVG (logo), PDF (import)
- **Tailles optimales** : 
  - Logo : 300x300px max
  - Image fond : 1020x640px (300dpi)
- **Compression automatique** : WebP + fallback
- **Positionnement** : Drag & drop avec guides magnétiques

### **3. Dimensions et Formats**
- **Standard** : 85x55mm (horizontal)
- **Vertical** : 55x85mm (portrait)
- **Carré** : 70x70mm (moderne)
- **Pliable** : 170x55mm (dépliable)

### **4. Système de Couleurs**
- **Palette de base** : 12 couleurs tendances
- **Sélecteur avancé** : HSL picker avec accessibilité
- **Harmonies** : Complémentaires, analogues, triadiques
- **Contraste** : Vérification WCAG AA automatique

## Interface Utilisateur (MUI)

### **Layout Principal**
```jsx
<Grid container spacing={2}>
  {/* Panneau de personnalisation */}
  <Grid item xs={12} md={4}>
    <CustomizationPanel />
  </Grid>
  
  {/* Aperçu temps réel */}
  <Grid item xs={12} md={8}>
    <PreviewCanvas />
  </Grid>
</Grid>
```

### **Composants MUI Utilisés**
- **Tabs** : Navigation entre sections (Design, Texte, Média)
- **Accordion** : Groupes d'options repliables
- **Slider** : Ajustements fins (taille, espacement, opacité)
- **ColorPicker** : Sélection couleurs avec preview
- **FileUpload** : Zone drag & drop stylisée
- **Typography** : Aperçu des polices en temps réel

## Workflow Utilisateur

### **Étape 1 : Sélection Template**
```javascript
// Page: /generator/templates
const TemplateSelector = () => {
  const [selectedTemplate, setSelectedTemplate] = useState(null);
  
  return (
    <Grid container spacing={3}>
      {templates.map(template => (
        <Grid item xs={12} sm={6} md={4} key={template.id}>
          <Card 
            onClick={() => setSelectedTemplate(template)}
            sx={{ cursor: 'pointer', border: selected ? 2 : 0 }}
          >
            <CardMedia
              component="div"
              height="200"
              image={template.preview}
            />
            <CardContent>
              <Typography variant="h6">{template.name}</Typography>
              <Chip label={template.orientation} />
            </CardContent>
          </Card>
        </Grid>
      ))}
    </Grid>
  );
};
```

### **Étape 2 : Personnalisation**
```javascript
// Page: /generator/customize/[templateId]
const CardCustomizer = () => {
  const [cardData, setCardData] = useCardState();
  
  return (
    <Box sx={{ display: 'flex', height: '100vh' }}>
      {/* Panneau de gauche */}
      <Paper sx={{ width: 400, overflow: 'auto' }}>
        <Tabs value={activeTab} onChange={setActiveTab}>
          <Tab label="Contenu" />
          <Tab label="Design" />
          <Tab label="Médias" />
        </Tabs>
        
        {activeTab === 0 && <ContentPanel />}
        {activeTab === 1 && <DesignPanel />}
        {activeTab === 2 && <MediaPanel />}
      </Paper>
      
      {/* Aperçu principal */}
      <Box sx={{ flex: 1, p: 2 }}>
        <CardPreview data={cardData} />
      </Box>
    </Box>
  );
};
```

### **Étape 3 : Aperçu et Commande**
```javascript
// Composant final avec export
const FinalPreview = () => {
  const downloadPDF = () => {
    // Génération PDF côté client (jsPDF)
    // Ou appel API pour génération serveur
  };
  
  const proceedToOrder = () => {
    router.push('/orders/new');
  };
  
  return (
    <Stack spacing={2}>
      <Paper elevation={3}>
        <CardPreview 
          data={cardData} 
          showRulers={true}
          showBleed={true}
        />
      </Paper>
      
      <ButtonGroup variant="contained" fullWidth>
        <Button onClick={downloadPDF} startIcon={<DownloadIcon />}>
          Télécharger PDF
        </Button>
        <Button onClick={proceedToOrder} startIcon={<ShoppingCartIcon />}>
          Commander
        </Button>
      </ButtonGroup>
    </Stack>
  );
};
```

## Captures d'écran - Nomenclature

### **Convention de nommage**
```
screenshots/
├── 01_homepage/
│   ├── 01-01_hero-section_desktop.png
│   ├── 01-02_features-grid_tablet.png
│   └── 01-03_cta-section_mobile.png
├── 02_auth/
│   ├── 02-01_login-form_desktop.png
│   ├── 02-02_register-form_desktop.png
│   └── 02-03_password-reset_mobile.png
├── 03_generator/
│   ├── 03-01_template-selection_desktop.png
│   ├── 03-02_customization-panel_desktop.png
│   ├── 03-03_typography-selector_desktop.png
│   ├── 03-04_color-picker_desktop.png
│   ├── 03-05_logo-upload_desktop.png
│   ├── 03-06_real-time-preview_desktop.png
│   ├── 03-07_dimension-selector_tablet.png
│   └── 03-08_final-preview_desktop.png
├── 04_orders/
│   ├── 04-01_order-form_desktop.png
│   ├── 04-02_payment-process_desktop.png
│   └── 04-03_order-confirmation_mobile.png
└── 05_dashboard/
    ├── 05-01_user-dashboard_desktop.png
    ├── 05-02_cards-library_tablet.png
    └── 05-03_order-history_mobile.png
```

### **Moments clés à capturer**
1. **Template vierge** → Sélection initiale
2. **Chaque étape de personnalisation** → Progression visible
3. **États intermédiaires** → Validation UX
4. **Responsive** → Tous les breakpoints
5. **États d'erreur** → Gestion des cas limites
6. **Animations** → GIF pour les interactions fluides

## API Endpoints nécessaires

### **Templates**
```php
// GET /api/templates.php
// Retourne la liste des templates disponibles
{
  "templates": [
    {
      "id": "business-classic",
      "name": "Business Classic",
      "preview": "/templates/previews/business-classic.jpg",
      "config": { /* configuration template */ }
    }
  ]
}
```

### **Cartes utilisateur**
```php
// POST /api/cards.php
// Sauvegarde une carte personnalisée
{
  "template_id": "business-classic",
  "customization": {
    "colors": { "primary": "#1976d2" },
    "fonts": { "name": "Roboto" },
    "content": {
      "name": "Jean Dupont",
      "title": "Développeur Web",
      "email": "jean@example.com"
    },
    "media": {
      "logo": "/uploads/logos/user123_logo.png"
    }
  }
}
```

### **Export et Génération**
```php
// POST /api/export.php
// Génère le PDF final pour impression
{
  "card_id": 123,
  "format": "print", // ou "digital"
  "resolution": 300, // DPI
  "bleed": true      // Fond perdu impression
}
```

Cette architecture permet de créer un générateur de cartes moderne, intuitif et professionnel qui répond aux besoins spécifiques mentionnés.