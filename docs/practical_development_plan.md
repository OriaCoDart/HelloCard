# Plan de Développement Pratique - Générateur HelloCard

## Phase 1 : Configuration Base Next.js (2-3 jours)

### **1.1 Initialisation projet Next.js** 
```bash
cd front/
npx create-next-app@latest . --typescript --tailwind --eslint --app
npm install @mui/material @mui/icons-material @emotion/react @emotion/styled
npm install @mui/x-date-pickers @mui/lab
npm install fabric react-color html2canvas jspdf
```

### **1.2 Structure dossiers**
```
front/
├── app/                    # App Router Next.js 13+
│   ├── layout.tsx         # Layout principal
│   ├── page.tsx           # Homepage
│   ├── auth/              # Pages authentification
│   ├── generator/         # Pages générateur
│   └── dashboard/         # Dashboard utilisateur
├── components/            # Composants React
│   ├── ui/               # Composants UI de base
│   ├── generator/        # Composants générateur
│   └── forms/            # Formulaires
├── lib/                  # Utilitaires et configurations
├── hooks/                # Custom hooks
├── types/                # Types TypeScript
└── public/              # Assets statiques
```

### **1.3 Configuration MUI Theme**
```typescript
// lib/theme.ts
import { createTheme } from '@mui/material/styles';

export const theme = createTheme({
  palette: {
    primary: {
      main: '#1976d2',
      light: '#42a5f5',
      dark: '#1565c0',
    },
    secondary: {
      main: '#e91e63',
    },
    background: {
      default: '#fafafa',
      paper: '#ffffff',
    }
  },
  typography: {
    h1: {
      fontSize: '2.5rem',
      fontWeight: 600,
    },
    // Configuration des typos pour le générateur
    cardTitle: {
      fontSize: '1.2rem',
      fontWeight: 500,
      lineHeight: 1.2,
    },
    cardSubtitle: {
      fontSize: '0.9rem',
      fontWeight: 400,
      lineHeight: 1.3,
    }
  },
  components: {
    MuiCard: {
      styleOverrides: {
        root: {
          borderRadius: 12,
          boxShadow: '0 4px 12px rgba(0,0,0,0.1)',
        }
      }
    }
  }
});
```

### **Capture d'écran : 01-01_nextjs-setup_desktop.png**
- Installation terminée avec MUI configuré

## Phase 2 : API PHP Backend (3-4 jours)

### **2.1 Structure API REST**
```php
// api/config/cors.php
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}
```

### **2.2 Endpoints essentiels**
```php
// api/endpoints/templates.php
<?php
require_once '../config/cors.php';
require_once '../models/Template.php';

class TemplateAPI {
    public function getAll() {
        $templates = [
            [
                'id' => 'business-classic',
                'name' => 'Business Classic',
                'orientation' => 'horizontal',
                'preview' => '/templates/business-classic-preview.jpg',
                'config' => [
                    'zones' => [
                        'logo' => ['x' => 10, 'y' => 10, 'width' => 30, 'height' => 30],
                        'name' => ['x' => 50, 'y' => 15, 'width' => 120, 'height' => 20],
                        'title' => ['x' => 50, 'y' => 25, 'width' => 120, 'height' => 15],
                        'contact' => ['x' => 10, 'y' => 40, 'width' => 160, 'height' => 25]
                    ],
                    'colors' => [
                        'primary' => '#1976d2',
                        'secondary' => '#ffffff', 
                        'text' => '#333333'
                    ],
                    'fonts' => ['Roboto', 'Open Sans', 'Montserrat']
                ]
            ],
            // Autres templates...
        ];
        echo json_encode(['templates' => $templates]);
    }
}

$api = new TemplateAPI();
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $api->getAll();
}
?>
```

### **Capture d'écran : 02-01_api-templates-response_postman.png**
- Test API templates dans Postman

## Phase 3 : Composants Générateur (5-7 jours)

### **3.1 Sélecteur de Templates**
```typescript
// components/generator/TemplateSelector.tsx
'use client';

import { useState } from 'react';
import { 
  Grid, 
  Card, 
  CardMedia, 
  CardContent, 
  Typography, 
  Chip,
  Box,
  Button
} from '@mui/material';

interface Template {
  id: string;
  name: string;
  orientation: 'horizontal' | 'vertical';
  preview: string;
  config: TemplateConfig;
}

export default function TemplateSelector({ onSelect }: { onSelect: (template: Template) => void }) {
  const [selectedTemplate, setSelectedTemplate] = useState<Template | null>(null);
  const [templates, setTemplates] = useState<Template[]>([]);

  useEffect(() => {
    fetch('http://localhost:8000/api/templates.php')
      .then(res => res.json())
      .then(data => setTemplates(data.templates));
  }, []);

  const handleSelect = (template: Template) => {
    setSelectedTemplate(template);
  };

  const handleContinue = () => {
    if (selectedTemplate) {
      onSelect(selectedTemplate);
    }
  };

  return (
    <Box sx={{ p: 3 }}>
      <Typography variant="h4" gutterBottom>
        Choisissez votre template
      </Typography>
      
      <Grid container spacing={3}>
        {templates.map(template => (
          <Grid item xs={12} sm={6} md={4} key={template.id}>
            <Card 
              onClick={() => handleSelect(template)}
              sx={{ 
                cursor: 'pointer',
                border: selectedTemplate?.id === template.id ? 3 : 0,
                borderColor: 'primary.main',
                transition: 'all 0.2s ease-in-out',
                '&:hover': {
                  transform: 'translateY(-4px)',
                  boxShadow: 4
                }
              }}
            >
              <CardMedia
                component="div"
                height="200"
                sx={{
                  background: `url(${template.preview}) center/cover`,
                  backgroundColor: '#f5f5f5'
                }}
              />
              <CardContent>
                <Typography variant="h6" gutterBottom>
                  {template.name}
                </Typography>
                <Chip 
                  label={template.orientation} 
                  color={template.orientation === 'horizontal' ? 'primary' : 'secondary'}
                  size="small"
                />
              </CardContent>
            </Card>
          </Grid>
        ))}
      </Grid>

      {selectedTemplate && (
        <Box sx={{ mt: 4, textAlign: 'center' }}>
          <Button 
            variant="contained" 
            size="large"
            onClick={handleContinue}
          >
            Personnaliser cette carte
          </Button>
        </Box>
      )}
    </Box>
  );
}
```

### **Capture d'écran : 03-01_template-selection_desktop.png**
- Interface de sélection des templates

### **3.2 Canvas de Prévisualisation**
```typescript
// components/generator/PreviewCanvas.tsx
'use client';

import { useEffect, useRef, useState } from 'react';
import { fabric } from 'fabric';
import { Box, Paper, ToggleButtonGroup, ToggleButton } from '@mui/material';

interface PreviewCanvasProps {
  template: Template;
  cardData: CardData;
  onUpdate: (data: CardData) => void;
}

export default function PreviewCanvas({ template, cardData, onUpdate }: PreviewCanvasProps) {
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const [fabricCanvas, setFabricCanvas] = useState<fabric.Canvas | null>(null);
  const [viewMode, setViewMode] = useState<'edit' | 'preview'>('edit');

  useEffect(() => {
    if (canvasRef.current) {
      const canvas = new fabric.Canvas(canvasRef.current, {
        width: 400,
        height: 250,
        backgroundColor: cardData.backgroundColor || '#ffffff'
      });

      // Initialiser les zones du template
      initializeTemplate(canvas, template);
      
      setFabricCanvas(canvas);

      return () => canvas.dispose();
    }
  }, [template]);

  const initializeTemplate = (canvas: fabric.Canvas, template: Template) => {
    // Zone nom
    const nameText = new fabric.Text(cardData.name || 'Votre Nom', {
      left: template.config.zones.name.x,
      top: template.config.zones.name.y,
      fontFamily: cardData.font || template.config.fonts[0],
      fontSize: 18,
      fill: cardData.textColor || template.config.colors.text,
    });

    // Zone titre
    const titleText = new fabric.Text(cardData.title || 'Votre Titre', {
      left: template.config.zones.title.x,
      top: template.config.zones.title.y,
      fontFamily: cardData.font || template.config.fonts[0],
      fontSize: 14,
      fill: cardData.textColor || template.config.colors.text,
    });

    canvas.add(nameText, titleText);

    // Zone logo si présent
    if (cardData.logoUrl) {
      fabric.Image.fromURL(cardData.logoUrl, (img) => {
        img.set({
          left: template.config.zones.logo.x,
          top: template.config.zones.logo.y,
          scaleX: 0.5,
          scaleY: 0.5,
        });
        canvas.add(img);
      });
    }
  };

  const exportCanvas = () => {
    if (fabricCanvas) {
      const dataURL = fabricCanvas.toDataURL({
        format: 'png',
        quality: 1,
        multiplier: 3 // Haute résolution pour impression
      });
      return dataURL;
    }
  };

  return (
    <Paper elevation={3} sx={{ p: 2 }}>
      <Box sx={{ mb: 2 }}>
        <ToggleButtonGroup
          value={viewMode}
          exclusive
          onChange={(_, value) => setViewMode(value)}
        >
          <ToggleButton value="edit">Mode Édition</ToggleButton>
          <ToggleButton value="preview">Aperçu Final</ToggleButton>
        </ToggleButtonGroup>
      </Box>

      <Box 
        sx={{ 
          border: '1px solid #ddd',
          borderRadius: 1,
          overflow: 'hidden',
          display: 'flex',
          justifyContent: 'center',
          backgroundColor: '#f9f9f9',
          p: 2
        }}
      >
        <canvas 
          ref={canvasRef}
          style={{
            border: '1px solid #ccc',
            borderRadius: '4px',
            boxShadow: '0 2px 8px rgba(0,0,0,0.1)'
          }}
        />
      </Box>
    </Paper>
  );
}
```

### **Capture d'écran : 03-02_canvas-preview_desktop.png**
- Canvas avec template chargé et zone d'édition

### **3.3 Panneau de Personnalisation**
```typescript
// components/generator/CustomizationPanel.tsx
'use client';

import { useState } from 'react';
import {
  Box,
  Tabs,
  Tab,
  TextField,
  Accordion,
  AccordionSummary,
  AccordionDetails,
  Typography,
  Select,
  MenuItem,
  FormControl,
  InputLabel,
  Slider,
  Button
} from '@mui/material';
import { ExpandMore as ExpandMoreIcon } from '@mui/icons-material';
import { ColorPicker } from './ColorPicker';
import { FontSelector } from './FontSelector';
import { LogoUploader } from './LogoUploader';

interface CustomizationPanelProps {
  cardData: CardData;
  template: Template;
  onUpdate: (data: Partial<CardData>) => void;
}

export default function CustomizationPanel({ cardData, template, onUpdate }: CustomizationPanelProps) {
  const [activeTab, setActiveTab] = useState(0);

  const ContentTab = () => (
    <Box sx={{ p: 2 }}>
      <TextField
        fullWidth
        label="Nom complet"
        value={cardData.name || ''}
        onChange={(e) => onUpdate({ name: e.target.value })}
        sx={{ mb: 2 }}
      />
      
      <TextField
        fullWidth
        label="Titre/Fonction"
        value={cardData.title || ''}
        onChange={(e) => onUpdate({ title: e.target.value })}
        sx={{ mb: 2 }}
      />
      
      <TextField
        fullWidth
        label="Email"
        value={cardData.email || ''}
        onChange={(e) => onUpdate({ email: e.target.value })}
        sx={{ mb: 2 }}
      />
      
      <TextField
        fullWidth
        label="Téléphone"
        value={cardData.phone || ''}
        onChange={(e) => onUpdate({ phone: e.target.value })}
        sx={{ mb: 2 }}
      />
    </Box>
  );

  const DesignTab = () => (
    <Box sx={{ p: 2 }}>
      <Accordion defaultExpanded>
        <AccordionSummary expandIcon={<ExpandMoreIcon />}>
          <Typography>Typographie</Typography>
        </AccordionSummary>
        <AccordionDetails>
          <FontSelector
            fonts={template.config.fonts}
            selected={cardData.font}
            onSelect={(font) => onUpdate({ font })}
          />
          
          <Typography gutterBottom sx={{ mt: 2 }}>Taille du texte</Typography>
          <Slider
            value={cardData.fontSize || 16}
            min={10}
            max={24}
            valueLabelDisplay="auto"
            onChange={(_, value) => onUpdate({ fontSize: value as number })}
          />
        </AccordionDetails>
      </Accordion>

      <Accordion>
        <AccordionSummary expandIcon={<ExpandMoreIcon />}>
          <Typography>Couleurs</Typography>
        </AccordionSummary>
        <AccordionDetails>
          <Typography gutterBottom>Couleur du texte</Typography>
          <ColorPicker
            color={cardData.textColor || '#000000'}
            onChange={(color) => onUpdate({ textColor: color })}
          />
          
          <Typography gutterBottom sx={{ mt: 2 }}>Couleur d'arrière-plan</Typography>
          <ColorPicker
            color={cardData.backgroundColor || '#ffffff'}
            onChange={(color) => onUpdate({ backgroundColor: color })}
          />
        </AccordionDetails>
      </Accordion>

      <Accordion>
        <AccordionSummary expandIcon={<ExpandMoreIcon />}>
          <Typography>Format</Typography>
        </AccordionSummary>
        <AccordionDetails>
          <FormControl fullWidth>
            <InputLabel>Orientation</InputLabel>
            <Select
              value={cardData.orientation || template.orientation}
              onChange={(e) => onUpdate({ orientation: e.target.value as 'horizontal' | 'vertical' })}
            >
              <MenuItem value="horizontal">Horizontale (85×55mm)</MenuItem>
              <MenuItem value="vertical">Verticale (55×85mm)</MenuItem>
            </Select>
          </FormControl>
        </AccordionDetails>
      </Accordion>
    </Box>
  );

  const MediaTab = () => (
    <Box sx={{ p: 2 }}>
      <LogoUploader
        onUpload={(logoUrl) => onUpdate({ logoUrl })}
        currentLogo={cardData.logoUrl}
      />
    </Box>
  );

  return (
    <Box>
      <Tabs value={activeTab} onChange={(_, value) => setActiveTab(value)}>
        <Tab label="Contenu" />
        <Tab label="Design" />
        <Tab label="Médias" />
      </Tabs>

      {activeTab === 0 && <ContentTab />}
      {activeTab === 1 && <DesignTab />}
      {activeTab === 2 && <MediaTab />}
    </Box>
  );
}
```

### **Capture d'écran : 03-03_customization-panel_desktop.png**
- Panneau de personnalisation avec onglets

## Phase 4 : Fonctionnalités Avancées (3-4 jours)

### **4.1 Upload et traitement d'images**
```typescript
// components/generator/LogoUploader.tsx
'use client';

import { useState, useCallback } from 'react';
import { useDropzone } from 'react-dropzone';
import { Box, Typography, Button, Alert } from '@mui/material';
import { CloudUpload as CloudUploadIcon } from '@mui/icons-material';

export default function LogoUploader({ onUpload, currentLogo }: LogoUploaderProps) {
  const [uploading, setUploading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const onDrop = useCallback(async (acceptedFiles: File[]) => {
    const file = acceptedFiles[0];
    if (!file) return;

    // Validation
    if (file.size > 2 * 1024 * 1024) { // 2MB max
      setError('Le fichier doit faire moins de 2MB');
      return;
    }

    if (!['image/png', 'image/jpeg', 'image/svg+xml'].includes(file.type)) {
      setError('Format accepté: PNG, JPG, SVG uniquement');
      return;
    }

    setUploading(true);
    setError(null);

    try {
      const formData = new FormData();
      formData.append('logo', file);

      const response = await fetch('http://localhost:8000/api/upload.php', {
        method: 'POST',
        body: formData,
      });

      const result = await response.json();
      
      if (result.success) {
        onUpload(result.url);
      } else {
        setError(result.message || 'Erreur lors de l\'upload');
      }
    } catch (err) {
      setError('Erreur réseau');
    } finally {
      setUploading(false);
    }
  }, [onUpload]);

  const { getRootProps, getInputProps, isDragActive } = useDropzone({
    onDrop,
    accept: {
      'image/*': ['.png', '.jpg', '.jpeg', '.svg']
    },
    maxFiles: 1
  });

  return (
    <Box>
      <Typography variant="h6" gutterBottom>
        Logo de l'entreprise
      </Typography>
      
      <Box
        {...getRootProps()}
        sx={{
          border: '2px dashed',
          borderColor: isDragActive ? 'primary.main' : 'grey.300',
          borderRadius: 2,
          p: 3,
          textAlign: 'center',
          cursor: 'pointer',
          bgcolor: isDragActive ? 'action.hover' : 'background.paper',
          transition: 'all 0.2s ease'
        }}
      >
        <input {...getInputProps()} />
        <CloudUploadIcon sx={{ fontSize: 48, color: 'text.secondary', mb: 1 }} />
        
        {uploading ? (
          <Typography>Upload en cours...</Typography>
        ) : (
          <>
            <Typography variant="body1" gutterBottom>
              {isDragActive ? 'Déposez votre logo ici' : 'Glissez votre logo ou cliquez pour sélectionner'}
            </Typography>
            <Typography variant="body2" color="text.secondary">
              PNG, JPG, SVG • Max 2MB • Recommandé: 300x300px
            </Typography>
          </>
        )}
      </Box>

      {error && (
        <Alert severity="error" sx={{ mt: 2 }}>
          {error}
        </Alert>
      )}

      {currentLogo && (
        <Box sx={{ mt: 2, textAlign: 'center' }}>
          <img 
            src={currentLogo} 
            alt="Logo actuel" 
            style={{ maxWidth: '100px', maxHeight: '100px' }}
          />
          <Typography variant="caption" display="block">
            Logo actuel
          </Typography>
        </Box>
      )}
    </Box>
  );
}
```

### **Capture d'écran : 03-04_logo-upload_desktop.png**
- Interface d'upload de logo avec drag & drop

### **4.2 Export et génération PDF**
```typescript
// lib/pdfGenerator.ts
import jsPDF from 'jspdf';

export class CardPDFGenerator {
  static generatePrintReady(cardData: CardData, template: Template): Blob {
    // Format carte de visite standard en mm
    const cardWidth = template.orientation === 'horizontal' ? 85 : 55;
    const cardHeight = template.orientation === 'horizontal' ? 55 : 85;
    
    // Fond perdu (bleed) de 3mm
    const bleedWidth = cardWidth + 6;
    const bleedHeight = cardHeight + 6;

    const pdf = new jsPDF({
      unit: 'mm',
      format: [bleedWidth, bleedHeight],
      orientation: template.orientation === 'horizontal' ? 'landscape' : 'portrait'
    });

    // Arrière-plan
    pdf.setFillColor(cardData.backgroundColor || '#ffffff');
    pdf.rect(0, 0, bleedWidth, bleedHeight, 'F');

    // Zones de sécurité (3mm de marge)
    const safeZone = 3;

    // Texte principal
    pdf.setFont('helvetica', 'bold');
    pdf.setFontSize(12);
    pdf.setTextColor(cardData.textColor || '#000000');
    pdf.text(cardData.name || '', safeZone + 5, safeZone + 10);

    // Titre
    pdf.setFont('helvetica', 'normal');
    pdf.setFontSize(9);
    pdf.text(cardData.title || '', safeZone + 5, safeZone + 16);

    // Contact
    pdf.setFontSize(8);
    pdf.text(cardData.email || '', safeZone + 5, bleedHeight - safeZone - 10);
    pdf.text(cardData.phone || '', safeZone + 5, bleedHeight - safeZone - 6);

    return pdf.output('blob');
  }

  static generatePreview(cardData: CardData, template: Template): string {
    // Version basse résolution pour aperçu web
    const pdf = new jsPDF({
      unit: 'mm',
      format: [85, 55],
      orientation: 'landscape'
    });

    // Génération similaire mais optimisée web
    return pdf.output('datauristring');
  }
}
```

### **Capture d'écran : 03-05_pdf-generation_desktop.png**
- Interface d'export avec options de format

## Planning et Captures d'écran

### **Calendrier de développement**
- **Jour 1-3** : Configuration Next.js + API → `01-01` à `02-01`
- **Jour 4-6** : Templates et sélection → `03-01` à `03-02` 
- **Jour 7-10** : Canvas et personnalisation → `03-03` à `03-04`
- **Jour 11-13** : Upload et export → `03-05` à `03-06`
- **Jour 14-15** : Tests et responsive → `03-07` à `03-08`

### **Points de validation avec captures**
1. **Chaque composant terminé** → Capture fonctionnelle
2. **États intermédiaires** → Validation UX progressive
3. **Cas d'erreur** → Gestion des edge cases
4. **Responsive** → Test sur différentes tailles
5. **Performance** → Temps de chargement et fluidité

Ce plan vous donne une roadmap concrète pour développer un générateur de cartes professionnel avec Next.js et MUI, en documentant visuellement chaque étape.