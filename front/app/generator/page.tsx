"use client";
import { useState } from "react";
import {
  Container,
  Grid,
  Paper,
  Typography,
  TextField,
  Button,
  Box,
} from "@mui/material";
import {
  ClassicTemplate,
  CardData,
  Colors,
} from "../../components/templates/ClassicTemplate";

// Predefined color palettes for business cards
const COLOR_PALETTES: Colors[] = [
  { primary: "#1976d2", text: "#333333", background: "#ffffff" }, // Corporate blue theme
  { primary: "#e91e63", text: "#2c2c2c", background: "#f8f9fa" }, // Creative pink theme
  { primary: "#000000", text: "#333333", background: "#ffffff" }, // Minimal black theme
  { primary: "#4caf50", text: "#2e2e2e", background: "#fafafa" }, // Nature green theme
];

export default function CardGenerator() {
  // State management for card content data
  const [cardData, setCardData] = useState<CardData>({
    name: "",
    title: "",
    email: "",
    phone: "",
  });

  // State management for selected color palette
  const [selectedPalette, setSelectedPalette] = useState<Colors>(
    COLOR_PALETTES[0]
  );

  // Handle form input changes and update card data
  const handleInputChange = (field: keyof CardData, value: string) => {
    setCardData((prev) => ({ ...prev, [field]: value }));
  };

  return (
    <Container maxWidth="lg" sx={{ py: 4 }}>
      <Typography variant="h4" gutterBottom align="center">
        Générateur de Carte de Visite
      </Typography>

      <Grid container spacing={4}>
        {/* Left column: Form inputs for card data */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Vos informations
            </Typography>

            {/* Full name input field */}
            <TextField
              fullWidth
              label="Nom complet"
              value={cardData.name}
              onChange={(e) => handleInputChange("name", e.target.value)}
              sx={{ mb: 2 }}
            />

            {/* Job title input field */}
            <TextField
              fullWidth
              label="Titre/Fonction"
              value={cardData.title}
              onChange={(e) => handleInputChange("title", e.target.value)}
              sx={{ mb: 2 }}
            />

            {/* Email address input field */}
            <TextField
              fullWidth
              label="Email"
              type="email"
              value={cardData.email}
              onChange={(e) => handleInputChange("email", e.target.value)}
              sx={{ mb: 2 }}
            />

            {/* Phone number input field */}
            <TextField
              fullWidth
              label="Téléphone"
              value={cardData.phone}
              onChange={(e) => handleInputChange("phone", e.target.value)}
              sx={{ mb: 3 }}
            />

            {/* Color palette selection section */}
            <Typography variant="subtitle1" gutterBottom>
              Palette de couleurs
            </Typography>
            <Grid container spacing={1} sx={{ mb: 3 }}>
              {COLOR_PALETTES.map((palette, index) => (
                <Grid item xs={3} key={index}>
                  <Button
                    fullWidth
                    variant={
                      selectedPalette === palette ? "contained" : "outlined"
                    }
                    onClick={() => setSelectedPalette(palette)}
                    sx={{
                      minHeight: "40px",
                      backgroundColor:
                        selectedPalette === palette
                          ? palette.primary
                          : "transparent",
                      color:
                        selectedPalette === palette ? "#fff" : palette.primary,
                      "&:hover": {
                        backgroundColor: palette.primary,
                        color: "#fff",
                      },
                    }}
                  >
                    Thème {index + 1}
                  </Button>
                </Grid>
              ))}
            </Grid>

            {/* Save button - disabled until required fields are filled */}
            <Button
              variant="contained"
              fullWidth
              size="large"
              disabled={!cardData.name || !cardData.email}
            >
              Sauvegarder la carte
            </Button>
          </Paper>
        </Grid>

        {/* Right column: Live preview of the business card */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Aperçu temps réel
            </Typography>

            {/* Card preview container with centered alignment */}
            <Box sx={{ display: "flex", justifyContent: "center" }}>
              <ClassicTemplate data={cardData} colors={selectedPalette} />
            </Box>
          </Paper>
        </Grid>
      </Grid>
    </Container>
  );
}
