"use client";

import { Box, Container, Typography, Button, Paper } from "@mui/material";
import Link from "next/link";
import { Construction } from "@mui/icons-material";

export default function DashboardPage() {
  return (
    <Container maxWidth="md">
      <Box
        sx={{
          py: 8,
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          justifyContent: "center",
          minHeight: "60vh",
        }}
      >
        <Paper
          elevation={2}
          sx={{
            p: 6,
            textAlign: "center",
            borderRadius: 3,
            backgroundColor: "#f9fafb",
          }}
        >
          <Box
            sx={{
              fontSize: "64px",
              mb: 3,
              color: "#6366f1",
            }}
          >
            🚧
          </Box>

          <Typography
            variant="h1"
            component="h1"
            sx={{
              fontSize: { xs: "28px", md: "36px" },
              fontWeight: 700,
              color: "#1f2937",
              mb: 2,
            }}
          >
            Espace "Mes cartes" en cours de développement
          </Typography>

          <Typography
            variant="body1"
            sx={{
              fontSize: "16px",
              color: "#6b7280",
              mb: 4,
              maxWidth: "500px",
              mx: "auto",
              lineHeight: 1.6,
            }}
          >
            Cette fonctionnalité permettra de consulter l'historique de toutes
            vos cartes créées, de les modifier, dupliquer ou supprimer.
          </Typography>

          <Box
            sx={{
              display: "flex",
              gap: 2,
              justifyContent: "center",
              flexWrap: "wrap",
            }}
          >
            <Button
              component={Link}
              href="/generator"
              variant="contained"
              size="large"
              sx={{
                backgroundColor: "#6366f1",
                px: 4,
                py: 1.5,
                fontSize: "16px",
                textTransform: "none",
                "&:hover": {
                  backgroundColor: "#4f46e5",
                },
              }}
            >
              Créer une nouvelle carte
            </Button>

            <Button
              component={Link}
              href="/"
              variant="outlined"
              size="large"
              sx={{
                color: "#6366f1",
                borderColor: "#6366f1",
                px: 4,
                py: 1.5,
                fontSize: "16px",
                textTransform: "none",
                "&:hover": {
                  borderColor: "#4f46e5",
                  backgroundColor: "rgba(99, 102, 241, 0.04)",
                },
              }}
            >
              Retour à l'accueil
            </Button>
          </Box>

          <Box
            sx={{
              mt: 4,
              pt: 4,
              borderTop: "1px solid #e5e7eb",
            }}
          >
            <Typography
              variant="body2"
              sx={{
                fontSize: "14px",
                color: "#9ca3af",
                fontStyle: "italic",
              }}
            >
              Fonctionnalité planifiée pour la version 2.0 du projet
            </Typography>
          </Box>
        </Paper>
      </Box>
    </Container>
  );
}
