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

/**
 * @brief Predefined color palettes for business cards
 * @details Array containing 4 different color themes (Corporate, Creative, Minimal, Nature)
 */
const COLOR_PALETTES: Colors[] = [
  { primary: "#1976d2", text: "#333333", background: "#ffffff" },
  { primary: "#e91e63", text: "#2c2c2c", background: "#f8f9fa" },
  { primary: "#000000", text: "#333333", background: "#ffffff" },
  { primary: "#4caf50", text: "#2e2e2e", background: "#fafafa" },
];

/**
 * @file CardGenerator.tsx
 * @brief Card Generator Page Component
 * @details Allows users to create and customize business cards with real-time preview
 *
 * Features:
 * - Form inputs for card information (name, title, email, phone)
 * - Color palette selection (4 predefined themes)
 * - Live preview of business card
 * - Form validation (requires name and email)
 *
 * @author HelloCard Team
 * @version 1.0
 * @since 2025-09-29
 */
export default function CardGenerator() {
  /**
   * @brief State management for card content data
   * @type {CardData}
   */
  const [cardData, setCardData] = useState<CardData>({
    name: "",
    title: "",
    email: "",
    phone: "",
  });

  /**
   * @brief State management for selected color palette
   * @type {Colors}
   */
  const [selectedPalette, setSelectedPalette] = useState<Colors>(
    COLOR_PALETTES[0]
  );

  /**
   * @brief Handle form input changes and update card data in real-time
   * @param {keyof CardData} field - The field name to update (name, title, email, phone)
   * @param {string} value - The new value for the field
   * @returns {void}
   */
  const handleInputChange = (field: keyof CardData, value: string) => {
    setCardData((prev) => ({ ...prev, [field]: value }));
  };

  /**
   * @brief Handle card save to database via API
   * @returns {Promise<void>}
   */
  const handleSave = async () => {
    try {
      const response = await fetch(
        "https://hellocard.ecographiste.fr/back/public/api/cards/save.php",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            name: cardData.name,
            title: cardData.title,
            email: cardData.email,
            phone: cardData.phone,
            template_id: "classic",
            colors: selectedPalette,
          }),
        }
      );

      const result = await response.json();

      if (result.success) {
        alert("✅ Carte sauvegardée avec succès ! ID: " + result.card_id);
      } else {
        alert("❌ Erreur: " + result.message);
      }
    } catch (error) {
      alert("❌ Erreur de connexion: " + error);
    }
  };

  return (
    <Container maxWidth="lg" sx={{ py: 4 }}>
      {/* Page title */}
      <Typography variant="h4" gutterBottom align="center">
        Générateur de Carte de Visite
      </Typography>

      <Grid container spacing={4}>
        {/* @section Form Section - Left column with input fields */}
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
              placeholder="Ex: Jean Dupont"
            />

            {/* Job title/position input field */}
            <TextField
              fullWidth
              label="Titre/Fonction"
              value={cardData.title}
              onChange={(e) => handleInputChange("title", e.target.value)}
              sx={{ mb: 2 }}
              placeholder="Ex: Développeur Web"
            />

            {/* Email address input field with validation */}
            <TextField
              fullWidth
              label="Email"
              type="email"
              value={cardData.email}
              onChange={(e) => handleInputChange("email", e.target.value)}
              sx={{ mb: 2 }}
              placeholder="Ex: jean@exemple.com"
            />

            {/* Phone number input field (optional) */}
            <TextField
              fullWidth
              label="Téléphone"
              value={cardData.phone}
              onChange={(e) => handleInputChange("phone", e.target.value)}
              sx={{ mb: 3 }}
              placeholder="Ex: +33 6 12 34 56 78"
            />

            {/* @subsection Color Palette Selection */}
            <Typography variant="subtitle1" gutterBottom>
              Palette de couleurs
            </Typography>
            <Grid container spacing={1} sx={{ mb: 3 }}>
              {COLOR_PALETTES.map((palette, index) => (
                <Grid item xs={3} key={index}>
                  {/* Color theme button - active state changes background */}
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
              onClick={handleSave}
            >
              Sauvegarder la carte
            </Button>
          </Paper>
        </Grid>

        {/* @section Preview Section - Right column with live card preview */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Aperçu temps réel
            </Typography>

            {/* Card preview container with centered alignment */}
            <Box sx={{ display: "flex", justifyContent: "center" }}>
              {/*
               * @component ClassicTemplate
               * @brief Renders the business card with current data and selected colors
               * @param {CardData} data - Card information (name, title, email, phone)
               * @param {Colors} colors - Selected color palette
               */}
              <ClassicTemplate data={cardData} colors={selectedPalette} />
            </Box>
          </Paper>
        </Grid>
      </Grid>
    </Container>
  );
}
