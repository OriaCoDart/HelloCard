import type { Metadata } from "next";
import { Inter } from "next/font/google";
import "./globals.css";
import CookieConsent from "@/components/CookieConsent"; // ← AJOUTER

const inter = Inter({
  subsets: ["latin"],
  variable: "--font-inter",
});

export const metadata: Metadata = {
  title: "HelloCard - Générateur de cartes de visite",
  description: "Créez vos cartes de visite professionnelles en ligne",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="fr">
      <body className={inter.className}>
        {children}
        <CookieConsent /> {/* AJOUTER */}
      </body>
    </html>
  );
}
