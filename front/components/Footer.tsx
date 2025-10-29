"use client";

import { Box, Container, Typography, Link as MuiLink } from "@mui/material";
import Link from "next/link";

export default function Footer() {
  const currentYear = new Date().getFullYear();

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

          {/* Liens légaux */}
          <Box
            sx={{
              display: "flex",
              flexWrap: "wrap",
              gap: { xs: 1, md: 3 },
              justifyContent: "center",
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
          </Box>

          {/* Contact */}
          <Typography variant="body2" color="text.secondary">
            <MuiLink
              href="mailto:contact@hellocard.fr"
              underline="hover"
              color="inherit"
            >
              contact@hellocard.fr
            </MuiLink>
          </Typography>
        </Box>
      </Container>
    </Box>
  );
}
