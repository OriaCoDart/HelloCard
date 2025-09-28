"use client";
import { useEffect, useState } from "react";
import {
  Container,
  Typography,
  Button,
  Paper,
  Box,
  CircularProgress,
  Chip,
} from "@mui/material";

export default function Home() {
  const [apiStatus, setApiStatus] = useState("Testing API connection...");
  const [loading, setLoading] = useState(true);
  const [success, setSuccess] = useState(false);

  useEffect(() => {
    fetch("https://hellocard.ecographiste.fr/back/public/api-test.php")
      .then((res) => res.json())
      .then((data) => {
        setApiStatus(
          data.success
            ? `${data.message} (${data.timestamp})`
            : `API Error: ${data.message}`
        );
        setSuccess(data.success);
        setLoading(false);
      })
      .catch((err) => {
        setApiStatus(`Connection Error: ${err.message}`);
        setSuccess(false);
        setLoading(false);
      });
  }, []);

  return (
    <Container maxWidth="md" sx={{ mt: 4 }}>
      <Typography variant="h3" gutterBottom align="center">
        HelloCard 🚀
      </Typography>

      <Typography
        variant="body1"
        gutterBottom
        align="center"
        color="text.secondary"
      >
        Projet DWWM - Générateur de cartes de visite
      </Typography>

      <Paper elevation={3} sx={{ p: 3, mt: 4 }}>
        <Typography variant="h5" gutterBottom>
          Test Architecture Hybride
        </Typography>

        <Box sx={{ mb: 2 }}>
          <Typography variant="body2">
            <strong>Frontend:</strong> Next.js + MUI (localhost:3000)
          </Typography>
          <Typography variant="body2">
            <strong>Backend:</strong> PHP API (hellocard.ecographiste.fr)
          </Typography>
          <Typography variant="body2">
            <strong>Database:</strong> MySQL baor1819_hellocard
          </Typography>
        </Box>

        <Box sx={{ display: "flex", alignItems: "center", gap: 2, mb: 2 }}>
          <Typography variant="body1">
            <strong>Status:</strong>
          </Typography>
          {loading ? (
            <CircularProgress size={20} />
          ) : (
            <Chip
              label={success ? "Connected" : "Error"}
              color={success ? "success" : "error"}
            />
          )}
        </Box>

        <Typography
          variant="body2"
          sx={{
            p: 2,
            backgroundColor: success ? "success.light" : "error.light",
            borderRadius: 1,
            color: success ? "success.contrastText" : "error.contrastText",
          }}
        >
          {apiStatus}
        </Typography>

        {!loading && success && (
          <Box sx={{ mt: 3 }}>
            <Typography variant="h6" gutterBottom>
              Étapes suivantes :
            </Typography>
            <Box component="ol">
              <li>✅ Base de données étendue</li>
              <li>✅ API de test fonctionnelle</li>
              <li>✅ Communication Next.js → PHP validée</li>
              <li>🚧 Développement générateur de cartes</li>
            </Box>
          </Box>
        )}
      </Paper>

      {!loading && success && (
        <Box sx={{ textAlign: "center", mt: 4 }}>
          <Button
            variant="contained"
            size="large"
            href="/generator"
            sx={{ mr: 2 }}
          >
            Créer une carte
          </Button>
          <Button variant="outlined" size="large">
            Voir les templates
          </Button>
        </Box>
      )}
    </Container>
  );
}
