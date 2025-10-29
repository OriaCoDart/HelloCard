"use client";

import { useState, useRef } from "react";
import {
  Container,
  Paper,
  TextField,
  Button,
  Grid,
  Typography,
  Box,
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  FormControlLabel,
  Checkbox,
  Alert,
  CircularProgress,
  ToggleButton,
  ToggleButtonGroup,
} from "@mui/material";
import CloudUploadIcon from "@mui/icons-material/CloudUpload";
import CreditCardIcon from "@mui/icons-material/CreditCard";
import ViewAgendaIcon from "@mui/icons-material/ViewAgenda";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

/**
 * Business card form data interface
 */
interface CardFormData {
  name: string;
  title: string;
  email: string;
  phone: string;
  website: string;
  theme: number;
  logo: string;
  layout: "horizontal" | "vertical";
}

/**
 * Generator page component
 * Allows users to create and download business cards
 * @returns {JSX.Element} Generator page
 */
export default function GeneratorPage() {
  const [formData, setFormData] = useState<CardFormData>({
    name: "",
    title: "",
    email: "",
    phone: "",
    website: "",
    theme: 1,
    logo: "",
    layout: "horizontal",
  });

  const [openLeadDialog, setOpenLeadDialog] = useState(false);
  const [marketingConsent, setMarketingConsent] = useState(false);
  const [saveSuccess, setSaveSuccess] = useState(false);
  const [isGeneratingPDF, setIsGeneratingPDF] = useState(false);

  // Reference to card preview for PDF generation
  const cardPreviewRef = useRef<HTMLDivElement>(null);
  const fileInputRef = useRef<HTMLInputElement>(null);

  // Available color themes
  const themes = [
    { id: 1, name: "THÈME 1", color: "#1976d2" },
    { id: 2, name: "THÈME 2", color: "#d32f2f" },
    { id: 3, name: "THÈME 3", color: "#000" },
    { id: 4, name: "THÈME 4", color: "#2e7d32" },
  ];

  const selectedTheme =
    themes.find((t) => t.id === formData.theme) || themes[0];

  /**
   * Handle form field changes
   * @param {string} field - Field name
   */
  const handleChange =
    (field: keyof CardFormData) => (e: React.ChangeEvent<HTMLInputElement>) => {
      setFormData({ ...formData, [field]: e.target.value });
    };

  /**
   * Handle theme selection
   * @param {number} themeId - Selected theme ID
   */
  const handleThemeChange = (themeId: number) => {
    setFormData({ ...formData, theme: themeId });
  };

  /**
   * Handle layout change (horizontal/vertical)
   */
  const handleLayoutChange = (
    event: React.MouseEvent<HTMLElement>,
    newLayout: "horizontal" | "vertical" | null
  ) => {
    if (newLayout !== null) {
      setFormData({ ...formData, layout: newLayout });
    }
  };

  /**
   * Handle logo upload
   */
  const handleLogoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;

    // Check file type
    if (!file.type.startsWith("image/")) {
      alert("Veuillez sélectionner une image (PNG, JPG, etc.)");
      return;
    }

    // Check file size (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
      alert("L'image est trop volumineuse (max 2MB)");
      return;
    }

    // Convert to base64
    const reader = new FileReader();
    reader.onloadend = () => {
      setFormData({ ...formData, logo: reader.result as string });
    };
    reader.readAsDataURL(file);
  };

  /**
   * Remove uploaded logo
   */
  const handleRemoveLogo = () => {
    setFormData({ ...formData, logo: "" });
    if (fileInputRef.current) {
      fileInputRef.current.value = "";
    }
  };

  /**
   * Validate form and open consent dialog
   */
  const handleSaveClick = () => {
    if (!formData.name || !formData.email) {
      alert("Veuillez remplir au minimum le nom et l'email");
      return;
    }
    setOpenLeadDialog(true);
  };

  /**
   * Generate PDF from card preview
   */
  const generatePDF = async () => {
    if (!cardPreviewRef.current) return;

    setIsGeneratingPDF(true);

    try {
      // Capture card preview as image with high quality
      const canvas = await html2canvas(cardPreviewRef.current, {
        scale: 3,
        backgroundColor: "#ffffff",
        logging: false,
        useCORS: true,
      });

      // Create PDF with correct dimensions (business card format)
      const isHorizontal = formData.layout === "horizontal";

      // Business card dimensions in mm
      const pdfWidth = isHorizontal ? 85 : 55;
      const pdfHeight = isHorizontal ? 55 : 85;

      const pdf = new jsPDF({
        orientation: isHorizontal ? "landscape" : "portrait",
        unit: "mm",
        format: [pdfWidth, pdfHeight],
      });

      // Calculate dimensions to maintain aspect ratio
      const imgData = canvas.toDataURL("image/png", 1.0);

      // Add image to PDF with correct dimensions
      pdf.addImage(
        imgData,
        "PNG",
        0,
        0,
        pdfWidth,
        pdfHeight,
        undefined,
        "FAST"
      );

      // Download PDF
      const fileName = `carte-visite-${formData.name
        .replace(/\s+/g, "-")
        .toLowerCase()}.pdf`;
      pdf.save(fileName);

      console.log("✅ PDF generated successfully:", fileName);
    } catch (error) {
      console.error("❌ Error generating PDF:", error);
      alert("Erreur lors de la génération du PDF. Veuillez réessayer.");
    } finally {
      setIsGeneratingPDF(false);
    }
  };

  /**
   * Handle download with marketing consent
   * Save lead data and generate PDF
   */
  const handleDownloadWithConsent = async () => {
    if (!marketingConsent) {
      alert(
        "Veuillez accepter de recevoir nos offres pour télécharger votre carte"
      );
      return;
    }

    // Save lead data to localStorage
    const leadData = {
      ...formData,
      logo: formData.logo ? "logo_uploaded" : "no_logo",
      marketingConsent: true,
      timestamp: new Date().toISOString(),
      source: "generator_without_account",
    };

    const existingLeads = JSON.parse(
      localStorage.getItem("hellocard_leads") || "[]"
    );
    existingLeads.push(leadData);
    localStorage.setItem("hellocard_leads", JSON.stringify(existingLeads));

    setSaveSuccess(true);

    // Generate and download PDF
    await generatePDF();

    // Close dialog after success
    setTimeout(() => {
      setOpenLeadDialog(false);
      setSaveSuccess(false);
      setMarketingConsent(false);
    }, 1500);
  };

  return (
    <Container maxWidth="lg" sx={{ py: 4 }}>
      <Typography variant="h3" component="h1" align="center" gutterBottom>
        Générateur de Carte de Visite
      </Typography>

      <Grid container spacing={4}>
        {/* Form Section */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Vos informations
            </Typography>

            <TextField
              fullWidth
              label="Nom complet"
              value={formData.name}
              onChange={handleChange("name")}
              margin="normal"
              required
              placeholder="Ex: Jean Dupont"
            />

            <TextField
              fullWidth
              label="Titre/Fonction"
              value={formData.title}
              onChange={handleChange("title")}
              margin="normal"
              placeholder="Ex: Développeur Web"
            />

            <TextField
              fullWidth
              label="Email"
              type="email"
              value={formData.email}
              onChange={handleChange("email")}
              margin="normal"
              required
              placeholder="Ex: contact@exemple.fr"
            />

            <TextField
              fullWidth
              label="Téléphone"
              value={formData.phone}
              onChange={handleChange("phone")}
              margin="normal"
              placeholder="Ex: +33 6 12 34 56 78"
            />

            <TextField
              fullWidth
              label="Site web"
              value={formData.website}
              onChange={handleChange("website")}
              margin="normal"
              placeholder="Ex: www.monsite.fr"
            />

            {/* Logo Upload */}
            <Box sx={{ mt: 3 }}>
              <Typography variant="h6" gutterBottom>
                Logo (optionnel)
              </Typography>

              {!formData.logo ? (
                <Button
                  variant="outlined"
                  component="label"
                  fullWidth
                  startIcon={<CloudUploadIcon />}
                  sx={{ py: 2 }}
                >
                  Télécharger un logo
                  <input
                    ref={fileInputRef}
                    type="file"
                    hidden
                    accept="image/*"
                    onChange={handleLogoUpload}
                  />
                </Button>
              ) : (
                <Box sx={{ display: "flex", alignItems: "center", gap: 2 }}>
                  <Box
                    component="img"
                    src={formData.logo}
                    alt="Logo preview"
                    sx={{
                      width: 60,
                      height: 60,
                      objectFit: "contain",
                      border: "1px solid #ddd",
                      borderRadius: 1,
                      p: 1,
                    }}
                  />
                  <Button
                    variant="outlined"
                    color="error"
                    size="small"
                    onClick={handleRemoveLogo}
                  >
                    Supprimer
                  </Button>
                </Box>
              )}
              <Typography
                variant="caption"
                color="text.secondary"
                display="block"
                sx={{ mt: 1 }}
              >
                Format: PNG, JPG (max 2MB)
              </Typography>
            </Box>

            {/* Layout Selection */}
            <Box sx={{ mt: 3 }}>
              <Typography variant="h6" gutterBottom>
                Format de carte
              </Typography>
              <ToggleButtonGroup
                value={formData.layout}
                exclusive
                onChange={handleLayoutChange}
                fullWidth
              >
                <ToggleButton value="horizontal">
                  <CreditCardIcon sx={{ mr: 1 }} />
                  Horizontal
                </ToggleButton>
                <ToggleButton value="vertical">
                  <ViewAgendaIcon sx={{ mr: 1 }} />
                  Vertical
                </ToggleButton>
              </ToggleButtonGroup>
            </Box>

            {/* Theme Selection */}
            <Typography variant="h6" sx={{ mt: 3, mb: 2 }}>
              Couleur du texte
            </Typography>

            <Box sx={{ display: "flex", gap: 2, flexWrap: "wrap" }}>
              {themes.map((theme) => (
                <Button
                  key={theme.id}
                  variant={
                    formData.theme === theme.id ? "contained" : "outlined"
                  }
                  onClick={() => handleThemeChange(theme.id)}
                  sx={{
                    bgcolor:
                      formData.theme === theme.id ? theme.color : "transparent",
                    color: formData.theme === theme.id ? "#fff" : theme.color,
                    borderColor: theme.color,
                    "&:hover": {
                      bgcolor: theme.color,
                      color: "#fff",
                    },
                  }}
                >
                  {theme.name}
                </Button>
              ))}
            </Box>

            <Button
              fullWidth
              variant="contained"
              size="large"
              onClick={handleSaveClick}
              sx={{ mt: 3 }}
              disabled={!formData.name || !formData.email}
            >
              TÉLÉCHARGER MA CARTE
            </Button>
          </Paper>
        </Grid>

        {/* Preview Section */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Aperçu temps réel
            </Typography>

            <Box
              sx={{
                display: "flex",
                justifyContent: "center",
                alignItems: "center",
              }}
            >
              <Box
                ref={cardPreviewRef}
                sx={{
                  bgcolor: "#ffffff",
                  border: "2px solid #e0e0e0",
                  borderRadius: 2,
                  p: 3,
                  width: formData.layout === "horizontal" ? 340 : 220,
                  height: formData.layout === "horizontal" ? 220 : 340,
                  display: "flex",
                  flexDirection:
                    formData.layout === "horizontal" ? "row" : "column",
                  justifyContent: "center",
                  alignItems:
                    formData.layout === "horizontal" ? "flex-start" : "center",
                  position: "relative",
                  overflow: "hidden",
                  gap: 2,
                  boxShadow: "0 4px 6px rgba(0,0,0,0.1)",
                }}
              >
                {/* Logo (if uploaded) */}
                {formData.logo && (
                  <Box
                    component="img"
                    src={formData.logo}
                    alt="Logo"
                    sx={{
                      width: formData.layout === "horizontal" ? 70 : 80,
                      height: formData.layout === "horizontal" ? 70 : 80,
                      objectFit: "contain",
                      flexShrink: 0,
                    }}
                  />
                )}

                {/* Card content */}
                <Box
                  sx={{
                    flex: 1,
                    textAlign:
                      formData.layout === "vertical" ? "center" : "left",
                    display: "flex",
                    flexDirection: "column",
                    justifyContent: "center",
                  }}
                >
                  <Typography
                    variant={formData.layout === "horizontal" ? "h5" : "h6"}
                    fontWeight="bold"
                    sx={{ color: selectedTheme.color }}
                  >
                    {formData.name || "Votre Nom"}
                  </Typography>
                  <Typography
                    variant="body1"
                    sx={{
                      mt: 0.5,
                      color: selectedTheme.color,
                      fontWeight: 500,
                    }}
                  >
                    {formData.title || "Votre Fonction"}
                  </Typography>

                  <Box sx={{ mt: 2 }}>
                    <Typography variant="body2" sx={{ mb: 0.3, color: "#333" }}>
                      📧 {formData.email || "email@exemple.fr"}
                    </Typography>
                    <Typography variant="body2" sx={{ mb: 0.3, color: "#333" }}>
                      📱 {formData.phone || "+33 6 12 34 56 78"}
                    </Typography>
                    {formData.website && (
                      <Typography variant="body2" sx={{ color: "#333" }}>
                        🌐 {formData.website}
                      </Typography>
                    )}
                  </Box>
                </Box>

                {/* HelloCard branding */}
                <Box
                  sx={{
                    position: "absolute",
                    bottom: 8,
                    right: 10,
                    opacity: 0.5,
                  }}
                >
                  <Typography
                    variant="caption"
                    sx={{ color: selectedTheme.color, fontWeight: "bold" }}
                  >
                    🎴 HelloCard
                  </Typography>
                </Box>
              </Box>
            </Box>

            <Typography
              variant="caption"
              color="text.secondary"
              display="block"
              sx={{ mt: 2, textAlign: "center" }}
            >
              💡 Format:{" "}
              {formData.layout === "horizontal"
                ? "Horizontal (85x55mm)"
                : "Vertical (55x85mm)"}
            </Typography>
          </Paper>
        </Grid>
      </Grid>

      {/* Consent Dialog */}
      <Dialog open={openLeadDialog} maxWidth="sm" fullWidth>
        <DialogTitle>📥 Télécharger votre carte de visite</DialogTitle>
        <DialogContent>
          {saveSuccess ? (
            <Alert severity="success" sx={{ mb: 2 }}>
              ✅ Votre carte a été générée avec succès !
            </Alert>
          ) : (
            <>
              <Typography variant="body1" paragraph>
                Pour télécharger votre carte de visite en PDF, nous avons besoin
                de votre consentement.
              </Typography>

              <Typography variant="body2" color="text.secondary" paragraph>
                Nous utilisons vos données uniquement pour améliorer nos
                services et vous proposer des offres personnalisées. Vous pouvez
                retirer votre consentement à tout moment.
              </Typography>

              <FormControlLabel
                control={
                  <Checkbox
                    checked={marketingConsent}
                    onChange={(e) => setMarketingConsent(e.target.checked)}
                    color="primary"
                  />
                }
                label={
                  <Typography variant="body2">
                    J'accepte de recevoir des communications marketing de la
                    part de HelloCard en échange du téléchargement gratuit de ma
                    carte de visite. *
                  </Typography>
                }
              />

              <Typography
                variant="caption"
                color="text.secondary"
                display="block"
                sx={{ mt: 2 }}
              >
                * Conservation des données : 3 ans maximum conformément au RGPD.
                Vous disposez d'un droit d'accès, de rectification et de
                suppression de vos données.
              </Typography>
            </>
          )}
        </DialogContent>
        <DialogActions sx={{ px: 3, pb: 2 }}>
          <Button
            onClick={() => setOpenLeadDialog(false)}
            color="inherit"
            disabled={isGeneratingPDF}
          >
            Annuler
          </Button>
          <Button
            onClick={handleDownloadWithConsent}
            variant="contained"
            disabled={!marketingConsent || saveSuccess || isGeneratingPDF}
            color="primary"
            startIcon={isGeneratingPDF && <CircularProgress size={20} />}
          >
            {isGeneratingPDF
              ? "Génération..."
              : saveSuccess
              ? "Téléchargé !"
              : "Télécharger le PDF"}
          </Button>
        </DialogActions>
      </Dialog>
    </Container>
  );
}
