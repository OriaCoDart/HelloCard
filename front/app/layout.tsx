import type { Metadata } from "next";
import { AppRouterCacheProvider } from "@mui/material-nextjs/v14-appRouter";
import { AppThemeProvider } from "./theme-provider";
import { Box } from "@mui/material";
import Header from "../components/Header";
import Footer from "../components/Footer";
import CookieConsent from "../components/CookieConsent";

export const metadata: Metadata = {
  title: "HelloCard - Générateur de cartes de visite professionnelles",
  description:
    "Créez vos cartes de visite professionnelles en quelques clics. Concevez, personnalisez et téléchargez vos cartes de visite gratuitement avec HelloCard.",
  keywords:
    "carte de visite, business card, générateur de carte, carte professionnelle, création carte visite, carte de visite gratuite, cartes personnalisées",
  authors: [{ name: "Oriane Barreau" }],
  creator: "Oriane Barreau",
  publisher: "HelloCard",
  robots: "index, follow",
  openGraph: {
    type: "website",
    locale: "fr_FR",
    url: "https://hellocard.ecographiste.fr",
    title: "HelloCard - Générateur de cartes de visite professionnelles",
    description:
      "Créez vos cartes de visite professionnelles en quelques clics",
    siteName: "HelloCard",
  },
  twitter: {
    card: "summary_large_image",
    title: "HelloCard - Générateur de cartes de visite",
    description:
      "Créez vos cartes de visite professionnelles en quelques clics",
  },
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="fr">
      {/* 
      <head>
        <meta charSet="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="icon" href="/favicon.ico" />
      </head>
        */}
      <body>
        <AppRouterCacheProvider>
          <AppThemeProvider>
            <Box
              sx={{
                display: "flex",
                flexDirection: "column",
                minHeight: "100vh",
              }}
            >
              <Header />
              <Box
                component="main"
                id="main-content"
                role="main"
                sx={{
                  flex: 1,
                  display: "flex",
                  flexDirection: "column",
                }}
              >
                {children}
              </Box>
              <Footer />
            </Box>
            <CookieConsent />
          </AppThemeProvider>
        </AppRouterCacheProvider>
      </body>
    </html>
  );
}
