/**
 * @file page.tsx
 * @brief Homepage component with API connection test
 * @author HelloCard Team
 * @version 1.0
 */

"use client";
import { useEffect, useState } from "react";
import { Container, Typography, Button, Paper, Box, Chip } from "@mui/material";

/**
 * @brief Homepage component
 * @details Displays architecture validation with API connection test
 * @returns {JSX.Element} Homepage with API status
 */
export default function Home() {
  /** @brief API connection status message */
  const [apiStatus, setApiStatus] = useState("Testing API connection...");

  /** @brief Loading state for API call */
  const [loading, setLoading] = useState(true);

  /** @brief Success state of API connection */
  const [success, setSuccess] = useState(false);

  /**
   * @brief Test API connection on component mount
   * @details Fetches API test endpoint and updates status
   */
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
      {/* Application title */}
      <Typography variant="h3" gutterBottom align="center">
        HelloCard
      </Typography>

      <Typography
        variant="body1"
        gutterBottom
        align="center"
        color="text.secondary"
      >
        Projet DWWM - Générateur de cartes de visite
      </Typography>

      {/* Architecture test panel */}
      <Paper elevation={3} sx={{ p: 3, mt: 4 }}>
        <Typography variant="h5" gutterBottom>
          Test Architecture Hybride
        </Typography>

        {/* Technical stack information */}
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

        {/* Connection status display */}
        <Box sx={{ display: "flex", alignItems: "center", gap: 2, mb: 2 }}>
          <Typography variant="body1">
            <strong>Status:</strong>
          </Typography>
          {loading ? (
            <Typography>Loading...</Typography>
          ) : (
            <Chip
              label={success ? "Connected" : "Error"}
              color={success ? "success" : "error"}
            />
          )}
        </Box>

        {/* API status message */}
        <Typography
          variant="body2"
          sx={{
            p: 2,
            backgroundColor: success ? "#d4edda" : "#f8d7da",
            borderRadius: 1,
          }}
        >
          {apiStatus}
        </Typography>

        {/* Progress checklist */}
        {!loading && success && (
          <Box sx={{ mt: 3 }}>
            <Typography variant="h6" gutterBottom>
              Étapes suivantes :
            </Typography>
            <ol>
              <li>✅ Base de données étendue</li>
              <li>✅ API de test fonctionnelle</li>
              <li>✅ Communication Next.js → PHP validée</li>
              <li>🚧 Développement générateur de cartes</li>
            </ol>
          </Box>
        )}
      </Paper>

      {/* CTA button to generator */}
      {!loading && success && (
        <Box sx={{ textAlign: "center", mt: 4 }}>
          <Button variant="contained" size="large" href="/generator">
            Créer une carte
          </Button>
        </Box>
      )}
    </Container>
  );
}
