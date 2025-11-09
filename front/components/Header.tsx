/**
 * @file Header.tsx
 * @brief Main header component with navigation and accessibility features
 * @author Oriane Barreau
 * @date 2025-11-09
 *
 * @details
 * Accessible header component following RGAA guidelines:
 * - Semantic HTML5 nav element
 * - ARIA labels for screen readers
 * - Keyboard navigation support
 * - Skip to main content link
 * - High contrast text (WCAG AA compliant)
 * - Integrates with existing MUI theme
 */

"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import {
  Box,
  Container,
  AppBar,
  Toolbar,
  Button,
  useMediaQuery,
  useTheme,
  IconButton,
  Drawer,
  List,
  ListItem,
  ListItemButton,
  ListItemText,
} from "@mui/material";
import MenuIcon from "@mui/icons-material/Menu";
import CloseIcon from "@mui/icons-material/Close";
import { useState } from "react";

export default function Header() {
  const pathname = usePathname();
  const theme = useTheme();
  const isMobile = useMediaQuery(theme.breakpoints.down("md"));
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const navigationItems = [
    { href: "/", label: "Accueil" },
    { href: "/generator", label: "Créer une carte" },
    { href: "/login", label: "Se connecter" },
  ];

  return (
    <AppBar
      position="static"
      component="header"
      sx={{
        backgroundColor: theme.palette.primary.main,
        boxShadow: "0 2px 4px rgba(0,0,0,0.1)",
      }}
      role="banner"
    >
      {/* Skip to main content link (accessibility) */}
      <Box
        component="a"
        href="#main-content"
        sx={{
          position: "absolute",
          left: "-9999px",
          zIndex: 999,
          padding: "1rem",
          backgroundColor: "white",
          color: theme.palette.primary.main,
          textDecoration: "none",
          fontWeight: 600,
          "&:focus": {
            left: "0",
            top: "0",
          },
        }}
      >
        Aller au contenu principal
      </Box>

      <Container maxWidth="lg">
        <Toolbar
          sx={{
            justifyContent: "space-between",
            py: { xs: 1, md: 1.5 },
            minHeight: { xs: "56px", md: "64px" },
          }}
        >
          {/* Logo - H1 only on homepage, div on other pages */}
          <Box
            component={pathname === "/" ? "h1" : "div"}
            sx={{
              margin: 0,
              padding: 0,
              fontSize: "inherit",
              fontWeight: "inherit",
            }}
          >
            <Link
              href="/"
              style={{
                textDecoration: "none",
                display: "flex",
                alignItems: "center",
                gap: "8px",
              }}
              aria-label="Retour à l'accueil de HelloCard"
            >
              <Box
                component="span"
                sx={{
                  fontSize: { xs: "24px", md: "28px" },
                  lineHeight: 1,
                }}
                role="img"
                aria-label="Icône carte de visite"
              >
                🎴
              </Box>

              <Box
                component="span"
                sx={{
                  color: "white",
                  fontSize: { xs: "20px", md: "24px" },
                  fontWeight: 700,
                  letterSpacing: "-0.5px",
                  "&:hover": {
                    opacity: 0.9,
                  },
                }}
              >
                HelloCard
              </Box>
            </Link>
          </Box>

          {/* Desktop Navigation */}
          {!isMobile && (
            <Box
              component="nav"
              sx={{ display: "flex", gap: 2 }}
              role="navigation"
              aria-label="Navigation principale"
            >
              {navigationItems.map((item) => (
                <Button
                  key={item.href}
                  component={Link}
                  href={item.href}
                  sx={{
                    color: "white",
                    fontSize: "14px",
                    fontWeight: 500,
                    textTransform: "none",
                    px: 2,
                    "&:hover": {
                      backgroundColor: "rgba(255,255,255,0.1)",
                    },
                    ...(pathname === item.href && {
                      backgroundColor: "rgba(255,255,255,0.2)",
                      fontWeight: 700,
                    }),
                  }}
                  aria-current={pathname === item.href ? "page" : undefined}
                >
                  {item.label}
                </Button>
              ))}
            </Box>
          )}

          {/* Mobile Menu Button */}
          {isMobile && (
            <IconButton
              onClick={() => setMobileMenuOpen(true)}
              sx={{ color: "white" }}
              aria-label="Ouvrir le menu de navigation"
              aria-expanded={mobileMenuOpen}
              aria-controls="mobile-menu"
            >
              <MenuIcon />
            </IconButton>
          )}
        </Toolbar>
      </Container>

      {/* Mobile Drawer */}
      <Drawer
        id="mobile-menu"
        anchor="right"
        open={mobileMenuOpen}
        onClose={() => setMobileMenuOpen(false)}
        aria-label="Menu de navigation mobile"
      >
        <Box sx={{ width: 280 }}>
          {/* Close button */}
          <Box sx={{ display: "flex", justifyContent: "flex-end", p: 2 }}>
            <IconButton
              onClick={() => setMobileMenuOpen(false)}
              aria-label="Fermer le menu"
            >
              <CloseIcon />
            </IconButton>
          </Box>

          {/* Navigation items */}
          <List component="nav">
            {navigationItems.map((item) => (
              <ListItem key={item.href} disablePadding>
                <ListItemButton
                  component={Link}
                  href={item.href}
                  onClick={() => setMobileMenuOpen(false)}
                  selected={pathname === item.href}
                  aria-current={pathname === item.href ? "page" : undefined}
                >
                  <ListItemText
                    primary={item.label}
                    primaryTypographyProps={{
                      fontWeight: pathname === item.href ? 700 : 400,
                    }}
                  />
                </ListItemButton>
              </ListItem>
            ))}
          </List>
        </Box>
      </Drawer>
    </AppBar>
  );
}
