"use client";

import { Container, Typography, Box, Paper } from "@mui/material";
import { useEffect, useState } from "react";

export default function PolitiqueConfidentialitePage() {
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
        Politique de Confidentialité
      </Typography>

      <Typography variant="body1" paragraph color="text.secondary">
        Document consulté le : {currentDate || "Chargement..."}
      </Typography>

      <Paper sx={{ p: 4, mt: 4, bgcolor: "info.lighter" }}>
        <Typography variant="body1" paragraph>
          HelloCard s'engage à protéger votre vie privée et à traiter vos
          données personnelles de manière transparente, sécurisée et conforme au
          RGPD. Cette politique détaille comment nous collectons, utilisons et
          protégeons vos informations.
        </Typography>
      </Paper>

      {/* Engagement */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🤝 Notre engagement
        </Typography>

        <Typography variant="body1" paragraph>
          La protection de votre vie privée est une priorité absolue pour
          HelloCard. Nous nous engageons à :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              Collecter uniquement les données nécessaires au fonctionnement du
              service
            </li>
            <li>
              Ne jamais vendre, louer ou échanger vos données personnelles
            </li>
            <li>
              Sécuriser vos données avec les meilleures pratiques du secteur
            </li>
            <li>
              Respecter vos droits et répondre à vos demandes dans les délais
              légaux
            </li>
            <li>Être transparent sur l'utilisation de vos données</li>
          </ul>
        </Typography>
      </Paper>

      {/* Quelles données */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📊 Quelles données collectons-nous ?
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          Données fournies directement par vous
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Inscription au service :</strong> Nom, prénom, email, mot
              de passe
            </li>
            <li>
              <strong>Création de cartes :</strong> Informations
              professionnelles (nom, fonction, email, téléphone, site web)
            </li>
            <li>
              <strong>Lead generation (visiteurs) :</strong> Email, nom complet,
              téléphone (optionnel), consentement marketing
            </li>
            <li>
              <strong>Commandes :</strong> Informations de facturation,
              historique des achats
            </li>
            <li>
              <strong>Contact :</strong> Messages envoyés via formulaire de
              contact
            </li>
          </ul>
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          Données collectées automatiquement
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Données techniques :</strong> Adresse IP, type de
              navigateur, système d'exploitation
            </li>
            <li>
              <strong>Données de navigation :</strong> Pages visitées, durée de
              session, parcours utilisateur
            </li>
            <li>
              <strong>Cookies :</strong> Cookies de session, préférences (voir{" "}
              <a href="/politique-cookies">Politique de Cookies</a>)
            </li>
          </ul>
        </Typography>
      </Paper>

      {/* Pourquoi */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🎯 Pourquoi collectons-nous ces données ?
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          1. Fourniture du service (base légale : exécution du contrat)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Créer et gérer votre compte utilisateur</li>
            <li>
              Permettre la création et la sauvegarde de vos cartes de visite
            </li>
            <li>Générer et envoyer vos factures</li>
            <li>Assurer le support technique</li>
          </ul>
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          2. Marketing et communication (base légale : consentement)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              Envoyer des offres commerciales personnalisées (uniquement si
              consentement)
            </li>
            <li>Informer des nouveautés et mises à jour du service</li>
            <li>Réaliser des enquêtes de satisfaction</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          Vous pouvez retirer votre consentement à tout moment via le lien de
          désinscription dans chaque email ou depuis votre espace personnel.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          3. Amélioration du service (base légale : intérêt légitime)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Analyser l'utilisation du site pour l'améliorer</li>
            <li>Détecter et corriger les bugs</li>
            <li>Développer de nouvelles fonctionnalités</li>
          </ul>
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          4. Sécurité et prévention (base légale : obligation légale)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Prévenir les fraudes et abus</li>
            <li>Assurer la sécurité de la plateforme</li>
            <li>Respecter nos obligations légales et réglementaires</li>
          </ul>
        </Typography>
      </Paper>

      {/* Partage */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          👥 Avec qui partageons-nous vos données ?
        </Typography>

        <Typography variant="body1" paragraph>
          Vos données personnelles ne sont{" "}
          <strong>jamais vendues à des tiers</strong>. Elles peuvent être
          partagées uniquement dans les cas suivants :
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          Prestataires de services (sous-traitants RGPD)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>o2switch</strong> (France) - Hébergement web et base de
              données
            </li>
            <li>
              <strong>Brevo</strong> (France/UE) - Envoi des emails
              transactionnels et marketing
            </li>
            <li>
              <strong>Stripe</strong> (UE) - Traitement sécurisé des paiements
              (si commande)
            </li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          Tous nos sous-traitants sont conformes au RGPD et situés dans l'Union
          Européenne.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          Autorités légales
        </Typography>
        <Typography variant="body1" paragraph>
          Nous pouvons être amenés à communiquer vos données aux autorités
          compétentes en cas de réquisition judiciaire ou pour nous conformer à
          une obligation légale.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          Aucun transfert hors UE
        </Typography>
        <Typography variant="body1" paragraph>
          Toutes vos données sont stockées et traitées exclusivement en France
          et dans l'Union Européenne. Nous ne transférons aucune donnée vers des
          pays tiers.
        </Typography>
      </Paper>

      {/* Conservation */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⏱️ Combien de temps conservons-nous vos données ?
        </Typography>

        <Typography variant="body1" paragraph>
          Nous appliquons le principe de minimisation : vos données sont
          conservées uniquement le temps nécessaire aux finalités pour
          lesquelles elles ont été collectées.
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
                <strong>Type de données</strong>
              </th>
              <th>
                <strong>Durée</strong>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Compte utilisateur actif</td>
              <td>Tant que le compte est actif</td>
            </tr>
            <tr>
              <td>Compte utilisateur inactif</td>
              <td>3 ans après dernière connexion puis anonymisation</td>
            </tr>
            <tr>
              <td>Leads marketing (visiteurs)</td>
              <td>3 ans après consentement</td>
            </tr>
            <tr>
              <td>Cartes de visite créées</td>
              <td>Supprimées avec le compte</td>
            </tr>
            <tr>
              <td>Factures</td>
              <td>10 ans (obligation légale comptable)</td>
            </tr>
            <tr>
              <td>Logs serveur</td>
              <td>12 mois maximum</td>
            </tr>
          </tbody>
        </Box>

        <Typography variant="body2" color="text.secondary" sx={{ mt: 2 }}>
          Au-delà des durées indiquées, vos données sont soit supprimées
          définitivement, soit anonymisées (rendues impossibles à identifier).
        </Typography>
      </Paper>

      {/* Sécurité */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🔒 Comment protégeons-nous vos données ?
        </Typography>

        <Typography variant="body1" paragraph>
          Nous mettons en œuvre des mesures de sécurité techniques et
          organisationnelles pour protéger vos données contre tout accès non
          autorisé, perte ou divulgation :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Chiffrement :</strong> Connexions HTTPS avec certificat
              SSL/TLS
            </li>
            <li>
              <strong>Mots de passe :</strong> Hachage sécurisé (jamais stockés
              en clair)
            </li>
            <li>
              <strong>Accès restreint :</strong> Authentification requise pour
              accéder aux données sensibles
            </li>
            <li>
              <strong>Sauvegardes :</strong> Sauvegardes régulières et
              sécurisées
            </li>
            <li>
              <strong>Surveillance :</strong> Détection des tentatives
              d'intrusion
            </li>
            <li>
              <strong>Mises à jour :</strong> Correctifs de sécurité appliqués
              régulièrement
            </li>
          </ul>
        </Typography>

        <Typography
          variant="body2"
          color="text.secondary"
          paragraph
          sx={{ mt: 2 }}
        >
          <strong>En cas de violation de données :</strong> Conformément au
          RGPD, nous vous informerons dans les 72 heures si une faille
          représente un risque élevé pour vos droits.
        </Typography>
      </Paper>

      {/* Vos droits */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚖️ Quels sont vos droits ?
        </Typography>

        <Typography variant="body1" paragraph>
          Vous disposez de droits sur vos données personnelles que vous pouvez
          exercer à tout moment :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Droit d'accès :</strong> Obtenir une copie de vos données
            </li>
            <li>
              <strong>Droit de rectification :</strong> Corriger vos données
              inexactes
            </li>
            <li>
              <strong>Droit à l'effacement :</strong> Supprimer définitivement
              vos données
            </li>
            <li>
              <strong>Droit d'opposition :</strong> Refuser le traitement
              marketing
            </li>
            <li>
              <strong>Droit à la portabilité :</strong> Récupérer vos données
              (JSON/CSV)
            </li>
            <li>
              <strong>Droit à la limitation :</strong> Geler temporairement le
              traitement
            </li>
          </ul>
        </Typography>

        <Typography variant="body1" paragraph sx={{ mt: 2 }}>
          <strong>Pour exercer vos droits :</strong>
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              Email :{" "}
              <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
            </li>
            <li>Depuis votre compte : Paramètres → Confidentialité</li>
          </ul>
        </Typography>

        <Typography variant="body2" color="text.secondary" paragraph>
          Délai de réponse : 1 mois maximum (peut être prolongé de 2 mois si
          demande complexe).
        </Typography>

        <Typography variant="body1" paragraph sx={{ mt: 2 }}>
          <strong>Réclamation auprès de la CNIL :</strong>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          Si vous estimez que vos droits ne sont pas respectés, vous pouvez
          déposer une réclamation auprès de la CNIL :{" "}
          <a
            href="https://www.cnil.fr/fr/plaintes"
            target="_blank"
            rel="noopener noreferrer"
          >
            www.cnil.fr/fr/plaintes
          </a>
        </Typography>
      </Paper>

      {/* Mineurs */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          👶 Protection des mineurs
        </Typography>

        <Typography variant="body1" paragraph>
          HelloCard est destiné à un public majeur (18 ans et plus). Nous ne
          collectons pas sciemment de données personnelles auprès de mineurs.
        </Typography>

        <Typography variant="body1" paragraph>
          Si vous êtes parent ou tuteur légal et que vous découvrez que votre
          enfant nous a fourni des données personnelles, contactez-nous
          immédiatement à{" "}
          <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>. Nous
          supprimerons ces données dans les plus brefs délais.
        </Typography>
      </Paper>

      {/* Modifications */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📅 Modifications de cette politique
        </Typography>

        <Typography variant="body1" paragraph>
          Nous pouvons mettre à jour cette politique de confidentialité pour
          refléter les changements dans nos pratiques ou pour nous conformer à
          l'évolution de la législation.
        </Typography>

        <Typography variant="body1" paragraph>
          En cas de modification substantielle, nous vous en informerons par
          email (si vous avez un compte) ou via une notification sur le site.
        </Typography>

        <Typography variant="body2" color="text.secondary">
          Nous vous encourageons à consulter régulièrement cette page pour
          rester informé de la manière dont nous protégeons vos données.
        </Typography>
      </Paper>

      {/* Contact */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📧 Nous contacter
        </Typography>

        <Typography variant="body1" paragraph>
          Pour toute question concernant cette politique de confidentialité ou
          le traitement de vos données personnelles :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1">
            <strong>Responsable du traitement :</strong> Oriane Barreau
            <br />
            <strong>Email :</strong>{" "}
            <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
            <br />
            <strong>Site web :</strong>{" "}
            <a href="https://hellocard.ecographiste.fr">
              hellocard.ecographiste.fr
            </a>
          </Typography>
        </Box>
      </Paper>

      {/* Documents associés */}
      <Paper sx={{ p: 4, mt: 4, bgcolor: "grey.100" }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📚 Documents associés
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <a href="/rgpd">Politique RGPD complète</a>
            </li>
            <li>
              <a href="/politique-cookies">Politique de Gestion des Cookies</a>
            </li>
            <li>
              <a href="/mentions-legales">Mentions Légales</a>
            </li>
          </ul>
        </Typography>
      </Paper>

      <Box sx={{ mt: 4, p: 3, bgcolor: "success.light", borderRadius: 2 }}>
        <Typography variant="body2" sx={{ color: "success.contrastText" }}>
          💡 <strong>Transparence :</strong> Cette politique est rédigée dans un
          langage clair et accessible, conformément aux exigences du RGPD
          (Article 12). Si vous avez besoin de clarifications, n'hésitez pas à
          nous contacter.
        </Typography>
      </Box>
    </Container>
  );
}
