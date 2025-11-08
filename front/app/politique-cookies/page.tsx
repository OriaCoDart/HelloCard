"use client";

import { Container, Typography, Box, Paper } from "@mui/material";
import { useEffect, useState } from "react";

export default function PolitiqueCookiesPage() {
  const [currentDate, setCurrentDate] = useState("");

  useEffect(() => {
    const date = new Date().toLocaleDateString("fr-FR", {
      day: "numeric",
      month: "long",
      year: "numeric",
    });
    setCurrentDate(date);
  }, []);

  return (
    <Container maxWidth="md" sx={{ py: 6 }}>
      <Typography variant="h2" component="h1" gutterBottom fontWeight="bold">
        Politique de Gestion des Cookies
      </Typography>

      <Typography variant="body1" paragraph color="text.secondary">
        Document consulté le : {currentDate || "Chargement..."}
      </Typography>

      <Paper sx={{ p: 4, mt: 4, bgcolor: "info.lighter" }}>
        <Typography variant="body1" paragraph>
          Cette page vous explique ce que sont les cookies, comment nous les
          utilisons sur HelloCard, et comment vous pouvez gérer vos préférences.
        </Typography>
      </Paper>

      {/* Qu'est-ce qu'un cookie */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🍪 Qu'est-ce qu'un cookie ?
        </Typography>

        <Typography variant="body1" paragraph>
          Un cookie est un petit fichier texte stocké sur votre appareil
          (ordinateur, smartphone, tablette) lors de votre visite sur un site
          web. Il permet au site de mémoriser des informations sur votre visite,
          comme vos préférences de langue, vos identifiants de connexion, ou le
          contenu de votre panier.
        </Typography>

        <Typography variant="body2" color="text.secondary" paragraph>
          Les cookies ne peuvent pas exécuter de programmes, ne contiennent pas
          de virus, et ne peuvent pas accéder aux autres fichiers de votre
          appareil.
        </Typography>
      </Paper>

      {/* Types de cookies */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📋 Types de cookies utilisés sur HelloCard
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          1️⃣ Cookies strictement nécessaires (obligatoires)
        </Typography>
        <Typography variant="body1" paragraph>
          Ces cookies sont indispensables au fonctionnement du site. Ils ne
          peuvent pas être désactivés car ils permettent :
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>L'authentification et la gestion de votre session</li>
            <li>La sécurité de votre navigation (protection CSRF)</li>
            <li>Le maintien de vos préférences pendant la session</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Durée de conservation :</strong> Session (supprimés à la
          fermeture du navigateur)
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Base légale :</strong> Intérêt légitime (Article 82 loi
          Informatique et Libertés)
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          2️⃣ Cookies de préférences (optionnels)
        </Typography>
        <Typography variant="body1" paragraph>
          Ces cookies permettent de mémoriser vos choix pour améliorer votre
          expérience :
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Thème de couleur préféré pour vos cartes</li>
            <li>Langue d'affichage du site</li>
            <li>Préférences d'affichage (mode sombre/clair)</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Durée de conservation :</strong> 6 mois maximum
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          3️⃣ Cookies marketing et analytiques (nécessitent votre consentement)
        </Typography>
        <Typography variant="body1" paragraph>
          Ces cookies nous aident à comprendre comment vous utilisez notre site
          et à vous proposer des offres personnalisées :
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Mesure d'audience (pages visitées, durée de visite)</li>
            <li>Analyse des parcours utilisateurs</li>
            <li>Publicité ciblée (si consentement explicite)</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Durée de conservation :</strong> 13 mois maximum (conformément
          à la CNIL)
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Base légale :</strong> Consentement explicite (case cochée
          dans la bannière cookies)
        </Typography>
      </Paper>

      {/* Gestion des cookies */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚙️ Comment gérer vos cookies ?
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          Sur HelloCard
        </Typography>
        <Typography variant="body1" paragraph>
          Lors de votre première visite, une bannière vous demande votre
          consentement pour les cookies non essentiels. Vous pouvez :
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Tout accepter :</strong> Cookies essentiels + préférences
              + marketing
            </li>
            <li>
              <strong>Tout refuser :</strong> Uniquement les cookies essentiels
            </li>
            <li>
              <strong>Personnaliser :</strong> Choisir les catégories que vous
              acceptez
            </li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          Vous pouvez modifier vos préférences à tout moment en cliquant sur le
          lien "Gérer les cookies" en bas de chaque page.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          Dans votre navigateur
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez également configurer votre navigateur pour bloquer ou
          supprimer les cookies :
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Google Chrome :</strong> Paramètres → Confidentialité et
              sécurité → Cookies
            </li>
            <li>
              <strong>Firefox :</strong> Paramètres → Vie privée et sécurité →
              Cookies
            </li>
            <li>
              <strong>Safari :</strong> Préférences → Confidentialité → Gérer
              les cookies
            </li>
            <li>
              <strong>Edge :</strong> Paramètres → Confidentialité → Cookies
            </li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          ⚠️ <strong>Attention :</strong> Bloquer tous les cookies peut empêcher
          le bon fonctionnement de certains services (connexion, panier,
          préférences).
        </Typography>
      </Paper>

      {/* Cookies tiers */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          👥 Cookies tiers
        </Typography>

        <Typography variant="body1" paragraph>
          Certains cookies peuvent être déposés par des services tiers que nous
          utilisons :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Brevo (emailing) :</strong> Suivi des emails ouverts (si
              consentement marketing)
            </li>
            <li>
              <strong>Stripe (paiement) :</strong> Sécurisation des transactions
            </li>
          </ul>
        </Typography>

        <Typography variant="body2" color="text.secondary" paragraph>
          Ces services tiers sont conformes au RGPD et ont leurs propres
          politiques de cookies que vous pouvez consulter sur leurs sites
          respectifs.
        </Typography>
      </Paper>

      {/* Durée de vie */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⏱️ Durée de conservation des cookies
        </Typography>

        <Box
          component="table"
          sx={{
            width: "100%",
            mt: 2,
            "& td, & th": { p: 1.5, borderBottom: "1px solid #ddd" },
          }}
        >
          <thead>
            <tr>
              <th>
                <strong>Type de cookie</strong>
              </th>
              <th>
                <strong>Durée maximale</strong>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Cookies de session</td>
              <td>Fermeture du navigateur</td>
            </tr>
            <tr>
              <td>Cookies d'authentification</td>
              <td>30 jours</td>
            </tr>
            <tr>
              <td>Cookies de préférences</td>
              <td>6 mois</td>
            </tr>
            <tr>
              <td>Cookies marketing</td>
              <td>13 mois</td>
            </tr>
          </tbody>
        </Box>
      </Paper>

      {/* Plus d'informations */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📚 Pour en savoir plus
        </Typography>

        <Typography variant="body1" paragraph>
          Pour plus d'informations sur les cookies et la protection de vos
          données :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>CNIL :</strong>{" "}
              <a
                href="https://www.cnil.fr/fr/cookies-et-autres-traceurs"
                target="_blank"
                rel="noopener noreferrer"
              >
                Guide sur les cookies
              </a>
            </li>
            <li>
              <strong>Notre politique RGPD :</strong>{" "}
              <a href="/rgpd">Consultez nos engagements</a>
            </li>
            <li>
              <strong>Contact :</strong>{" "}
              <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
            </li>
          </ul>
        </Typography>
      </Paper>

      <Box sx={{ mt: 4, p: 3, bgcolor: "success.light", borderRadius: 2 }}>
        <Typography variant="body2" sx={{ color: "success.contrastText" }}>
          💡 <strong>Bon à savoir :</strong> Le retrait de votre consentement
          pour les cookies marketing n'affecte pas la légalité du traitement
          effectué avant ce retrait.
        </Typography>
      </Box>
    </Container>
  );
}
