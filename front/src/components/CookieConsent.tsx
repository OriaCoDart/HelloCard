"use client";

import { useState, useEffect } from "react";
import {
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  Button,
  Typography,
  Box,
  Checkbox,
  FormControlLabel,
} from "@mui/material";

export default function CookieConsent() {
  const [open, setOpen] = useState(false);
  const [essentialAccepted, setEssentialAccepted] = useState(true);
  const [marketingAccepted, setMarketingAccepted] = useState(false);

  useEffect(() => {
    // Vérifier si l'utilisateur a déjà donné son consentement
    const consent = localStorage.getItem("cookieConsent");
    if (!consent) {
      setOpen(true);
    }
  }, []);

  const handleAcceptAll = () => {
    const consentData = {
      essential: true,
      marketing: true,
      timestamp: new Date().toISOString(),
      expiresAt: new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toISOString(), // 1 an
    };
    localStorage.setItem("cookieConsent", JSON.stringify(consentData));
    setOpen(false);
  };

  const handleAcceptSelection = () => {
    const consentData = {
      essential: essentialAccepted,
      marketing: marketingAccepted,
      timestamp: new Date().toISOString(),
      expiresAt: new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toISOString(),
    };
    localStorage.setItem("cookieConsent", JSON.stringify(consentData));
    setOpen(false);
  };

  const handleRefuse = () => {
    const consentData = {
      essential: true, // Les cookies essentiels sont obligatoires
      marketing: false,
      timestamp: new Date().toISOString(),
      expiresAt: new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toISOString(),
    };
    localStorage.setItem("cookieConsent", JSON.stringify(consentData));
    setOpen(false);
  };

  return (
    <Dialog
      open={open}
      maxWidth="md"
      PaperProps={{
        sx: {
          borderRadius: 2,
          p: 2,
        },
      }}
    >
      <DialogTitle sx={{ pb: 1 }}>
        <Typography variant="h5" component="div" fontWeight="bold">
          🍪 Gestion des cookies
        </Typography>
      </DialogTitle>

      <DialogContent>
        <Typography variant="body1" paragraph>
          Nous utilisons des cookies pour améliorer votre expérience sur
          HelloCard.
        </Typography>

        <Box sx={{ my: 2 }}>
          <FormControlLabel
            control={
              <Checkbox checked={essentialAccepted} disabled color="primary" />
            }
            label={
              <Box>
                <Typography variant="subtitle1" fontWeight="bold">
                  Cookies essentiels (obligatoires)
                </Typography>
                <Typography variant="body2" color="text.secondary">
                  Nécessaires au fonctionnement du site (authentification,
                  session, sécurité). Conservation : durée de la session.
                </Typography>
              </Box>
            }
          />

          <FormControlLabel
            control={
              <Checkbox
                checked={marketingAccepted}
                onChange={(e) => setMarketingAccepted(e.target.checked)}
                color="primary"
              />
            }
            label={
              <Box>
                <Typography variant="subtitle1" fontWeight="bold">
                  Cookies marketing (optionnels)
                </Typography>
                <Typography variant="body2" color="text.secondary">
                  Permettent de vous proposer des offres personnalisées et de
                  mesurer l'efficacité de nos campagnes. Conservation : 13 mois
                  maximum.
                </Typography>
              </Box>
            }
          />
        </Box>

        <Typography variant="body2" color="text.secondary" sx={{ mt: 2 }}>
          Nous respectons votre choix. Cependant, notre service nécessite les
          cookies essentiels pour fonctionner correctement (authentification,
          panier, préférences).
        </Typography>

        <Typography variant="body2" color="text.secondary" sx={{ mt: 1 }}>
          En utilisant nos services, vous acceptez notre{" "}
          <a href="/politique-cookies" style={{ color: "#1976d2" }}>
            politique de cookies
          </a>{" "}
          et nos{" "}
          <a href="/mentions-legales" style={{ color: "#1976d2" }}>
            mentions légales
          </a>
          .
        </Typography>
      </DialogContent>

      <DialogActions sx={{ px: 3, pb: 2, gap: 1, flexWrap: "wrap" }}>
        <Button onClick={handleRefuse} variant="outlined" color="inherit">
          Refuser (sauf essentiels)
        </Button>
        <Button
          onClick={handleAcceptSelection}
          variant="outlined"
          color="primary"
        >
          Accepter la sélection
        </Button>
        <Button onClick={handleAcceptAll} variant="contained" color="primary">
          Tout accepter
        </Button>
      </DialogActions>
    </Dialog>
  );
}
