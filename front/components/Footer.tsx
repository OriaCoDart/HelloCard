/**
 * @file Footer.tsx
 * @brief Main footer component with legal links and copyright
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Accessible footer following RGAA guidelines:
 * - Semantic footer element
 * - Legal links (required by French law)
 * - Copyright notice
 * - High contrast (WCAG AA)
 */

import Link from 'next/link';
import { Box, Container, Grid, Typography } from '@mui/material';

export default function Footer() {
  const currentYear = new Date().getFullYear();

  const legalLinks = [
    { href: '/mentions-legales', label: 'Mentions légales' },
    { href: '/politique-confidentialite', label: 'Politique de confidentialité' },
    { href: '/politique-cookies', label: 'Politique des cookies' },
    { href: '/rgpd', label: 'RGPD' },
  ];

  return (
    <Box
      component="footer"
      role="contentinfo"
      sx={{
        backgroundColor: '#1f2937',
        color: 'white',
        py: { xs: 4, md: 6 },
        mt: 'auto',
        borderTop: '1px solid #374151'
      }}
    >
      <Container maxWidth="lg">
        <Grid container spacing={4}>
          {/* About section */}
          <Grid item xs={12} md={6}>
            <Typography 
              variant="h2" 
              component="h2"
              sx={{ 
                fontSize: '18px',
                fontWeight: 700,
                mb: 2,
                color: 'white'
              }}
            >
              HelloCard
            </Typography>
            <Typography 
              variant="body2" 
              sx={{ 
                color: '#d1d5db',
                mb: 2,
                lineHeight: 1.6
              }}
            >
              Créez vos cartes de visite professionnelles en quelques clics.
              Simple, rapide et professionnel.
            </Typography>
            <Typography 
              variant="body2" 
              sx={{ 
                color: '#9ca3af',
                fontSize: '14px'
              }}
            >
              © {currentYear} HelloCard. Tous droits réservés.
            </Typography>
          </Grid>

          {/* Legal links */}
          <Grid item xs={12} md={6}>
            <Typography 
              variant="h3" 
              component="h3"
              sx={{ 
                fontSize: '16px',
                fontWeight: 600,
                mb: 2,
                color: 'white'
              }}
            >
              Informations légales
            </Typography>
            <Box
              component="nav"
              role="navigation"
              aria-label="Navigation légale"
              sx={{
                display: 'flex',
                flexDirection: 'column',
                gap: 1
              }}
            >
              {legalLinks.map((link) => (
                <Link
                  key={link.href}
                  href={link.href}
                  style={{
                    color: '#d1d5db',
                    textDecoration: 'none',
                    fontSize: '14px',
                    transition: 'color 0.2s'
                  }}
                >
                  {link.label}
                </Link>
              ))}
            </Box>
          </Grid>
        </Grid>

        {/* Additional info */}
        <Box 
          sx={{ 
            mt: 4, 
            pt: 4, 
            borderTop: '1px solid #374151',
            textAlign: 'center'
          }}
        >
          <Typography 
            variant="body2" 
            sx={{ 
              color: '#9ca3af',
              fontSize: '13px'
            }}
          >
            Projet réalisé dans le cadre de la certification DWWM
          </Typography>
        </Box>
      </Container>
    </Box>
  );
}
