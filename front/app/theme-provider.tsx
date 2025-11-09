/**
 * @file theme-provider.tsx
 * @brief Client-side theme provider component
 * @author Oriane Barreau
 * @date 2025-11-09
 *
 * @details
 * MUI theme configuration for HelloCard application.
 * Uses indigo/purple color scheme matching the brand identity.
 */

"use client";

import { ThemeProvider, createTheme } from "@mui/material/styles";
import CssBaseline from "@mui/material/CssBaseline";

/**
 * @brief MUI theme configuration
 *
 * @details
 * Primary color: #6366f1 (Indigo 500) - Main brand color
 * Used for: Header, buttons, links, active states
 *
 * Secondary color: #ec4899 (Pink 500) - Accent color
 * Used for: Secondary actions, highlights
 *
 * Typography: Uses system font stack for performance
 */
const theme = createTheme({
  palette: {
    primary: {
      main: "#6366f1", // Indigo 500 - Main brand color
      light: "#818cf8", // Indigo 400
      dark: "#4f46e5", // Indigo 600
      contrastText: "#fff", // White text on primary
    },
    secondary: {
      main: "#ec4899", // Pink 500 - Accent color
      light: "#f472b6", // Pink 400
      dark: "#db2777", // Pink 600
      contrastText: "#fff", // White text on secondary
    },
    background: {
      default: "#ffffff", // White background
      paper: "#f9fafb", // Light gray for cards
    },
    text: {
      primary: "#1f2937", // Gray 800 - Main text
      secondary: "#6b7280", // Gray 500 - Secondary text
    },
  },
  typography: {
    fontFamily: [
      "-apple-system",
      "BlinkMacSystemFont",
      '"Segoe UI"',
      "Roboto",
      '"Helvetica Neue"',
      "Arial",
      "sans-serif",
    ].join(","),
  },
  components: {
    MuiButton: {
      styleOverrides: {
        root: {
          textTransform: "none", // Disable uppercase transformation
          borderRadius: 8, // Rounded corners
        },
      },
    },
    MuiCard: {
      styleOverrides: {
        root: {
          borderRadius: 12, // More rounded corners for cards
        },
      },
    },
  },
});

/**
 * @brief Client-side theme provider wrapper
 *
 * @details
 * Wraps the application with MUI ThemeProvider and CssBaseline.
 * CssBaseline normalizes styles across browsers.
 *
 * @param children React children to wrap
 */
export function AppThemeProvider({ children }: { children: React.ReactNode }) {
  return (
    <ThemeProvider theme={theme}>
      <CssBaseline />
      {children}
    </ThemeProvider>
  );
}
