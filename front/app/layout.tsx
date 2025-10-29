import type { Metadata } from "next";
import { AppRouterCacheProvider } from "@mui/material-nextjs/v14-appRouter";
import { AppThemeProvider } from "./theme-provider";
import Footer from "../components/Footer";
import CookieConsent from "../components/CookieConsent";

export const metadata: Metadata = {
  title: "HelloCard - Générateur de cartes de visite",
  description: "Créez vos cartes de visite professionnelles",
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="fr">
      <body>
        <AppRouterCacheProvider>
          <AppThemeProvider>
            {children}
            <Footer />
            <CookieConsent />
          </AppThemeProvider>
        </AppRouterCacheProvider>
      </body>
    </html>
  );
}
