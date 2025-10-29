"use client";

import { useState, useEffect } from "react";
import {
  Box,
  Button,
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  Typography,
  Switch,
  FormControlLabel,
  Paper,
  IconButton,
} from "@mui/material";
import CloseIcon from "@mui/icons-material/Close";
import CookieIcon from "@mui/icons-material/Cookie";
import Link from "next/link";

/**
 * Cookie consent preferences interface
 */
interface CookiePreferences {
  essential: boolean;
  functional: boolean;
  marketing: boolean;
}

/**
 * CookieConsent component
 * Displays a GDPR-compliant cookie consent banner
 * @returns {JSX.Element} Cookie consent banner and settings modal
 */
export default function CookieConsent() {
  const [showBanner, setShowBanner] = useState(false);
  const [showSettings, setShowSettings] = useState(false);
  const [preferences, setPreferences] = useState<CookiePreferences>({
    essential: true, // Always true, cannot be disabled
    functional: false,
    marketing: false,
  });

  useEffect(() => {
    // Check if user has already made a choice
    const consent = localStorage.getItem("cookieConsent");
    if (!consent) {
      // Show banner after 1 second
      setTimeout(() => setShowBanner(true), 1000);
    } else {
      // Load saved preferences
      try {
        const savedPrefs = JSON.parse(consent);
        setPreferences(savedPrefs);
      } catch (e) {
        console.error("Error parsing cookie preferences", e);
      }
    }
  }, []);

  /**
   * Save user cookie preferences to localStorage
   * @param {CookiePreferences} prefs - User preferences
   */
  const savePreferences = (prefs: CookiePreferences) => {
    localStorage.setItem("cookieConsent", JSON.stringify(prefs));
    localStorage.setItem("cookieConsentDate", new Date().toISOString());
    setPreferences(prefs);
    setShowBanner(false);
    setShowSettings(false);

    // Load marketing scripts if accepted
    if (prefs.marketing) {
      console.log("Marketing cookies accepted - load tracking scripts");
      // Example: loadGoogleAnalytics();
    }
  };

  /**
   * Accept all cookies (essential + functional + marketing)
   */
  const acceptAll = () => {
    savePreferences({
      essential: true,
      functional: true,
      marketing: true,
    });
  };

  /**
   * Reject non-essential cookies (only essential remain active)
   */
  const rejectAll = () => {
    savePreferences({
      essential: true, // Essential cookies always remain active
      functional: false,
      marketing: false,
    });
  };

  /**
   * Save custom user preferences
   */
  const saveCustom = () => {
    savePreferences(preferences);
  };

  /**
   * Open settings modal
   */
  const openSettings = () => {
    setShowBanner(false);
    setShowSettings(true);
  };

  if (!showBanner && !showSettings) {
    return null;
  }

  return (
    <>
      {/* Main cookie consent banner */}
      {showBanner && (
        <Paper
          elevation={6}
          sx={{
            position: "fixed",
            bottom: 0,
            left: 0,
            right: 0,
            zIndex: 9999,
            p: 3,
            backgroundColor: "background.paper",
            borderTop: "3px solid",
            borderColor: "primary.main",
          }}
        >
          <Box sx={{ maxWidth: 1200, mx: "auto" }}>
            <Box sx={{ display: "flex", alignItems: "flex-start", gap: 2 }}>
              <CookieIcon
                sx={{ fontSize: 40, color: "primary.main", flexShrink: 0 }}
              />

              <Box sx={{ flex: 1 }}>
                <Typography variant="h6" gutterBottom fontWeight="bold">
                  🍪 Ce site utilise des cookies
                </Typography>
                <Typography variant="body2" color="text.secondary" paragraph>
                  Nous utilisons des cookies pour améliorer votre expérience de
                  navigation, analyser le trafic du site et personnaliser le
                  contenu. Certains cookies sont essentiels au fonctionnement du
                  site, tandis que d'autres nécessitent votre consentement.
                </Typography>
                <Typography variant="body2" color="text.secondary">
                  En savoir plus :{" "}
                  <Link href="/politique-cookies" style={{ color: "#1976d2" }}>
                    Politique de cookies
                  </Link>{" "}
                  |{" "}
                  <Link href="/rgpd" style={{ color: "#1976d2" }}>
                    RGPD
                  </Link>
                </Typography>
              </Box>

              <IconButton
                size="small"
                onClick={rejectAll}
                sx={{ flexShrink: 0 }}
              >
                <CloseIcon />
              </IconButton>
            </Box>

            <Box
              sx={{
                display: "flex",
                gap: 2,
                mt: 3,
                flexDirection: { xs: "column", sm: "row" },
                justifyContent: "flex-end",
              }}
            >
              <Button variant="outlined" onClick={rejectAll} size="large">
                Tout refuser
              </Button>
              <Button variant="outlined" onClick={openSettings} size="large">
                Personnaliser
              </Button>
              <Button variant="contained" onClick={acceptAll} size="large">
                Tout accepter
              </Button>
            </Box>
          </Box>
        </Paper>
      )}

      {/* Cookie settings modal */}
      <Dialog
        open={showSettings}
        onClose={() => setShowSettings(false)}
        maxWidth="sm"
        fullWidth
      >
        <DialogTitle>
          <Box
            sx={{
              display: "flex",
              alignItems: "center",
              justifyContent: "space-between",
            }}
          >
            <Typography variant="h6" fontWeight="bold">
              🍪 Paramètres des cookies
            </Typography>
            <IconButton onClick={() => setShowSettings(false)} size="small">
              <CloseIcon />
            </IconButton>
          </Box>
        </DialogTitle>

        <DialogContent dividers>
          {/* Essential cookies */}
          <Box sx={{ mb: 3 }}>
            <FormControlLabel
              control={<Switch checked={true} disabled color="primary" />}
              label={
                <Box>
                  <Typography variant="subtitle1" fontWeight="bold">
                    Cookies strictement nécessaires
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Ces cookies sont indispensables au fonctionnement du site.
                    Ils ne peuvent pas être désactivés. (Session, sécurité,
                    authentification)
                  </Typography>
                </Box>
              }
            />
          </Box>

          {/* Functional cookies */}
          <Box sx={{ mb: 3 }}>
            <FormControlLabel
              control={
                <Switch
                  checked={preferences.functional}
                  onChange={(e) =>
                    setPreferences({
                      ...preferences,
                      functional: e.target.checked,
                    })
                  }
                  color="primary"
                />
              }
              label={
                <Box>
                  <Typography variant="subtitle1" fontWeight="bold">
                    Cookies de préférences
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Mémorisent vos choix (thème, langue) pour améliorer votre
                    expérience.
                  </Typography>
                </Box>
              }
            />
          </Box>

          {/* Marketing cookies */}
          <Box sx={{ mb: 2 }}>
            <FormControlLabel
              control={
                <Switch
                  checked={preferences.marketing}
                  onChange={(e) =>
                    setPreferences({
                      ...preferences,
                      marketing: e.target.checked,
                    })
                  }
                  color="primary"
                />
              }
              label={
                <Box>
                  <Typography variant="subtitle1" fontWeight="bold">
                    Cookies marketing et analytiques
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Permettent de mesurer l'audience, analyser les performances
                    et personnaliser les publicités. (Google Analytics, Facebook
                    Pixel, etc.)
                  </Typography>
                </Box>
              }
            />
          </Box>

          <Typography
            variant="caption"
            color="text.secondary"
            display="block"
            sx={{ mt: 2 }}
          >
            💡 Vous pouvez modifier ces paramètres à tout moment depuis le lien
            "Gérer les cookies" en bas de page.
          </Typography>
        </DialogContent>

        <DialogActions sx={{ p: 2 }}>
          <Button onClick={() => setShowSettings(false)} color="inherit">
            Annuler
          </Button>
          <Button onClick={saveCustom} variant="contained">
            Enregistrer mes choix
          </Button>
        </DialogActions>
      </Dialog>
    </>
  );
}
