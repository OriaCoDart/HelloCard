"use client";

import { Box, Container, Typography, Button } from "@mui/material";
import Link from "next/link";
import { useEffect, useState } from "react";

export default function Home() {
  const [isAuthenticated, setIsAuthenticated] = useState(false);

  useEffect(() => {
    const token = localStorage.getItem("token");
    setIsAuthenticated(!!token);
  }, []);

  return (
    <>
      {/* Hero Section */}
      <Box
        component="section"
        aria-label="Présentation principale"
        sx={{
          backgroundColor: "#f9fafb",
          py: { xs: 6, md: 10 },
        }}
      >
        <Container maxWidth="lg">
          <Box sx={{ textAlign: "center", maxWidth: "800px", mx: "auto" }}>
            <Typography
              variant="h1"
              component="h1"
              sx={{
                fontSize: { xs: "32px", md: "48px" },
                fontWeight: 700,
                color: "#1f2937",
                mb: 3,
              }}
            >
              Créez vos cartes de visite professionnelles en quelques clics
            </Typography>

            <Typography
              variant="body1"
              sx={{
                fontSize: { xs: "16px", md: "18px" },
                color: "#6b7280",
                mb: 4,
                lineHeight: 1.6,
              }}
            >
              Concevez, personnalisez et téléchargez vos cartes de visite avec
              notre générateur intuitif. Simple, rapide et professionnel.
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
                aria-label="Créer une carte de visite maintenant"
              >
                Créer ma carte →
              </Button>

              {!isAuthenticated ? (
                <Button
                  component={Link}
                  href="/login"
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
                  Se connecter
                </Button>
              ) : (
                <Button
                  component={Link}
                  href="/dashboard"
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
                  Mes cartes
                </Button>
              )}
            </Box>
          </Box>
        </Container>
      </Box>

      {/* Features Section */}
      <Box
        component="section"
        aria-label="Fonctionnalités principales"
        sx={{ py: { xs: 6, md: 10 } }}
      >
        <Container maxWidth="lg">
          <Typography
            variant="h2"
            component="h2"
            sx={{
              fontSize: { xs: "28px", md: "36px" },
              fontWeight: 700,
              color: "#1f2937",
              textAlign: "center",
              mb: 6,
            }}
          >
            Pourquoi choisir HelloCard ?
          </Typography>

          <Box
            sx={{
              display: "grid",
              gridTemplateColumns: { xs: "1fr", md: "repeat(3, 1fr)" },
              gap: 4,
            }}
          >
            {/* Feature 1 */}
            <Box
              sx={{
                textAlign: "center",
                p: 3,
                borderRadius: 2,
                transition: "box-shadow 0.3s",
                "&:hover": {
                  boxShadow: "0 4px 6px rgba(0,0,0,0.1)",
                },
              }}
            >
              <Box
                sx={{
                  fontSize: "48px",
                  mb: 2,
                }}
                role="img"
                aria-label="Icône facilité d'utilisation"
              >
                ✏️
              </Box>
              <Typography
                variant="h3"
                component="h3"
                sx={{
                  fontSize: "20px",
                  fontWeight: 600,
                  color: "#1f2937",
                  mb: 2,
                }}
              >
                Facile à utiliser
              </Typography>
              <Typography
                variant="body2"
                sx={{
                  color: "#6b7280",
                  lineHeight: 1.6,
                }}
              >
                Interface intuitive avec aperçu en temps réel de votre carte
              </Typography>
            </Box>

            {/* Feature 2 */}
            <Box
              sx={{
                textAlign: "center",
                p: 3,
                borderRadius: 2,
                transition: "box-shadow 0.3s",
                "&:hover": {
                  boxShadow: "0 4px 6px rgba(0,0,0,0.1)",
                },
              }}
            >
              <Box
                sx={{
                  fontSize: "48px",
                  mb: 2,
                }}
                role="img"
                aria-label="Icône personnalisation"
              >
                🎨
              </Box>
              <Typography
                variant="h3"
                component="h3"
                sx={{
                  fontSize: "20px",
                  fontWeight: 600,
                  color: "#1f2937",
                  mb: 2,
                }}
              >
                Personnalisable
              </Typography>
              <Typography
                variant="body2"
                sx={{
                  color: "#6b7280",
                  lineHeight: 1.6,
                }}
              >
                Choisissez vos couleurs, polices et dispositions
              </Typography>
            </Box>

            {/* Feature 3 */}
            <Box
              sx={{
                textAlign: "center",
                p: 3,
                borderRadius: 2,
                transition: "box-shadow 0.3s",
                "&:hover": {
                  boxShadow: "0 4px 6px rgba(0,0,0,0.1)",
                },
              }}
            >
              <Box
                sx={{
                  fontSize: "48px",
                  mb: 2,
                }}
                role="img"
                aria-label="Icône téléchargement rapide"
              >
                ⚡
              </Box>
              <Typography
                variant="h3"
                component="h3"
                sx={{
                  fontSize: "20px",
                  fontWeight: 600,
                  color: "#1f2937",
                  mb: 2,
                }}
              >
                Téléchargement rapide
              </Typography>
              <Typography
                variant="body2"
                sx={{
                  color: "#6b7280",
                  lineHeight: 1.6,
                }}
              >
                Exportez vos cartes en PDF haute qualité instantanément
              </Typography>
            </Box>
          </Box>
        </Container>
      </Box>

      {/* Benefits Section - Only show when NOT authenticated */}
      {!isAuthenticated && (
        <Box
          component="section"
          aria-label="Avantages d'un compte utilisateur"
          sx={{
            backgroundColor: "#f9fafb",
            py: { xs: 6, md: 10 },
          }}
        >
          <Container maxWidth="lg">
            <Typography
              variant="h2"
              component="h2"
              sx={{
                fontSize: { xs: "28px", md: "36px" },
                fontWeight: 700,
                color: "#1f2937",
                textAlign: "center",
                mb: 3,
              }}
            >
              Créez un compte pour aller plus loin
            </Typography>
            <Typography
              variant="body1"
              sx={{
                textAlign: "center",
                color: "#6b7280",
                mb: 6,
                maxWidth: "600px",
                mx: "auto",
              }}
            >
              En créant un compte gratuit, débloquez toutes les fonctionnalités
              avancées
            </Typography>

            <Box
              sx={{
                display: "grid",
                gridTemplateColumns: { xs: "1fr", md: "repeat(2, 1fr)" },
                gap: 3,
                maxWidth: "900px",
                mx: "auto",
              }}
            >
              {[
                {
                  icon: "💾",
                  title: "Sauvegardez vos cartes",
                  desc: "Accédez à toutes vos créations depuis votre espace personnel",
                },
                {
                  icon: "📜",
                  title: "Historique complet",
                  desc: "Retrouvez et modifiez vos anciennes cartes en un clic",
                },
                {
                  icon: "✏️",
                  title: "Réédition facile",
                  desc: "Modifiez vos cartes existantes sans repartir de zéro",
                },
                {
                  icon: "🖨️",
                  title: "Commandez des impressions",
                  desc: "Recevez vos cartes imprimées professionnellement",
                },
                {
                  icon: "📋",
                  title: "Dupliquez vos cartes",
                  desc: "Créez des variantes rapidement à partir de vos modèles",
                },
                {
                  icon: "📧",
                  title: "Factures automatiques",
                  desc: "Recevez et archivez vos factures par email",
                },
              ].map((benefit, index) => (
                <Box
                  key={index}
                  sx={{
                    display: "flex",
                    gap: 2,
                    p: 3,
                    backgroundColor: "white",
                    borderRadius: 2,
                    boxShadow: "0 1px 3px rgba(0,0,0,0.1)",
                  }}
                >
                  <Box
                    sx={{ fontSize: "32px", flexShrink: 0 }}
                    role="img"
                    aria-label={`Icône ${benefit.title}`}
                  >
                    {benefit.icon}
                  </Box>
                  <Box>
                    <Typography
                      variant="h3"
                      component="h3"
                      sx={{
                        fontSize: "16px",
                        fontWeight: 600,
                        color: "#1f2937",
                        mb: 0.5,
                      }}
                    >
                      {benefit.title}
                    </Typography>
                    <Typography
                      variant="body2"
                      sx={{
                        color: "#6b7280",
                        fontSize: "14px",
                        lineHeight: 1.5,
                      }}
                    >
                      {benefit.desc}
                    </Typography>
                  </Box>
                </Box>
              ))}
            </Box>
          </Container>
        </Box>
      )}

      {/* CTA Section - Only show when NOT authenticated */}
      {!isAuthenticated && (
        <Box
          component="section"
          aria-label="Appel à l'action"
          sx={{
            background: "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
            py: { xs: 6, md: 8 },
          }}
        >
          <Container maxWidth="md">
            <Box sx={{ textAlign: "center" }}>
              <Typography
                variant="h2"
                component="h2"
                sx={{
                  fontSize: { xs: "24px", md: "32px" },
                  fontWeight: 700,
                  color: "white",
                  mb: 2,
                }}
              >
                Prêt à créer votre carte ?
              </Typography>
              <Typography
                variant="body1"
                sx={{
                  color: "rgba(255,255,255,0.9)",
                  mb: 3,
                  fontSize: "16px",
                }}
              >
                Commencez maintenant, c'est gratuit !
              </Typography>
              <Button
                component={Link}
                href="/register"
                variant="contained"
                size="large"
                sx={{
                  backgroundColor: "white",
                  color: "#6366f1",
                  px: 4,
                  py: 1.5,
                  fontSize: "16px",
                  fontWeight: 600,
                  textTransform: "none",
                  "&:hover": {
                    backgroundColor: "#f9fafb",
                  },
                }}
              >
                Créer un compte
              </Button>
            </Box>
          </Container>
        </Box>
      )}
    </>
  );
}
