"use client";

import {
  Box,
  Container,
  Typography,
  Link as MuiLink,
  Button,
} from "@mui/material";
import Link from "next/link";
import SettingsIcon from "@mui/icons-material/Settings";

/**
 * Footer component with legal links and cookie management
 * @returns {JSX.Element} Footer component
 */
export default function Footer() {
  const currentYear = new Date().getFullYear();

  /**
   * Open cookie settings by clearing consent and reloading page
   */
  const handleManageCookies = () => {
    localStorage.removeItem("cookieConsent");
    localStorage.removeItem("cookieConsentDate");
    window.location.reload();
  };

  return (
    <Box
      component="footer"
      sx={{
        py: 3,
        px: 2,
        mt: "auto",
        backgroundColor: (theme) =>
          theme.palette.mode === "light"
            ? theme.palette.grey[200]
            : theme.palette.grey[800],
      }}
    >
      <Container maxWidth="lg">
        <Box
          sx={{
            display: "flex",
            flexDirection: { xs: "column", md: "row" },
            justifyContent: "space-between",
            alignItems: "center",
            gap: 2,
          }}
        >
          {/* Copyright */}
          <Typography variant="body2" color="text.secondary">
            © {currentYear} HelloCard - Tous droits réservés
          </Typography>

          {/* Legal links */}
          <Box
            sx={{
              display: "flex",
              flexWrap: "wrap",
              gap: { xs: 1, md: 3 },
              justifyContent: "center",
              alignItems: "center",
            }}
          >
            <Link href="/mentions-legales" passHref legacyBehavior>
              <MuiLink
                underline="hover"
                color="text.secondary"
                sx={{ fontSize: "0.875rem" }}
              >
                Mentions légales
              </MuiLink>
            </Link>

            <Link href="/rgpd" passHref legacyBehavior>
              <MuiLink
                underline="hover"
                color="text.secondary"
                sx={{ fontSize: "0.875rem" }}
              >
                RGPD
              </MuiLink>
            </Link>

            <Link href="/politique-cookies" passHref legacyBehavior>
              <MuiLink
                underline="hover"
                color="text.secondary"
                sx={{ fontSize: "0.875rem" }}
              >
                Cookies
              </MuiLink>
            </Link>

            <Link href="/politique-confidentialite" passHref legacyBehavior>
              <MuiLink
                underline="hover"
                color="text.secondary"
                sx={{ fontSize: "0.875rem" }}
              >
                Confidentialité
              </MuiLink>
            </Link>

            {/* Cookie settings button */}
            <Button
              size="small"
              startIcon={<SettingsIcon />}
              onClick={handleManageCookies}
              sx={{
                fontSize: "0.875rem",
                textTransform: "none",
                color: "text.secondary",
                "&:hover": {
                  backgroundColor: "action.hover",
                },
              }}
            >
              Gérer les cookies
            </Button>
          </Box>

          {/* Contact */}
          <Typography variant="body2" color="text.secondary">
            <MuiLink
              href="mailto:contact@hellocard.ecographiste.fr"
              underline="hover"
              color="inherit"
            >
              contact@hellocard.ecographiste.fr
            </MuiLink>
          </Typography>
        </Box>
      </Container>
    </Box>
  );
}
