"use client";

import { Container, Typography, Box, Paper, Divider } from "@mui/material";
import { useEffect, useState } from "react";

export default function RGPDPage() {
  const [currentDate, setCurrentDate] = useState("");

  useEffect(() => {
    // Date de consultation automatique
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
        Règlement Général sur la Protection des Données (RGPD)
      </Typography>

      <Typography variant="body1" paragraph color="text.secondary">
        Document consulté le : {currentDate || "Chargement..."}
      </Typography>

      <Paper sx={{ p: 4, mt: 4, bgcolor: "info.lighter" }}>
        <Typography variant="body1" paragraph>
          <strong>HelloCard</strong> s'engage à protéger vos données
          personnelles conformément au Règlement Général sur la Protection des
          Données (RGPD - UE 2016/679) et à la loi Informatique et Libertés.
        </Typography>
      </Paper>

      {/* Responsable du traitement */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🛡️ Responsable du traitement des données
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1" paragraph>
            <strong>HelloCard</strong>
            <br />
            Représentée par : Oriane Barreau
            <br />
            Email :{" "}
            <a href="mailto:contact@hellocard.ecographiste.fr">
              contact@hellocard.ecographiste.fr
            </a>
            <br />
            Siège social : France
            <br />
            Site web :{" "}
            <a
              href="https://hellocard.ecographiste.fr"
              target="_blank"
              rel="noopener"
            >
              hellocard.ecographiste.fr
            </a>
          </Typography>
        </Box>
      </Paper>

      {/* Données collectées */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📊 Données personnelles collectées
        </Typography>

        <Typography variant="body1" paragraph>
          Selon votre utilisation de HelloCard, nous collectons les données
          suivantes :
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          1️⃣ Visiteurs sans compte (Lead Generation)
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Nom complet</li>
            <li>Adresse email</li>
            <li>Numéro de téléphone (optionnel)</li>
            <li>Fonction/Titre professionnel (optionnel)</li>
            <li>Site web (optionnel)</li>
            <li>Thème de carte choisi</li>
            <li>
              Consentement marketing (case à cocher obligatoire pour
              télécharger)
            </li>
            <li>Date et heure de création</li>
            <li>Adresse IP (logs serveur)</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Base légale :</strong> Consentement explicite (case cochée
          lors du téléchargement PDF)
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Finalité :</strong> Vous envoyer des offres commerciales
          personnalisées et actualités HelloCard
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Conservation :</strong> 3 ans maximum à partir du consentement
        </Typography>

        <Divider sx={{ my: 3 }} />

        <Typography variant="h6" gutterBottom fontWeight="bold">
          2️⃣ Utilisateurs inscrits avec compte
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Identité : nom, prénom, pseudonyme</li>
            <li>Email de connexion</li>
            <li>Mot de passe (hashé avec bcrypt)</li>
            <li>Téléphone (optionnel)</li>
            <li>
              Données des cartes de visite créées (nom, fonction, email,
              téléphone, site web, logo)
            </li>
            <li>Historique des commandes</li>
            <li>Factures générées</li>
            <li>Date d'inscription et dernière connexion</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Base légale :</strong> Exécution du contrat (fourniture du
          service)
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Finalité :</strong> Gestion de votre compte, création et
          sauvegarde de cartes, facturation
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Conservation :</strong> 3 ans à compter de la dernière
          connexion (sauf factures : 10 ans)
        </Typography>

        <Divider sx={{ my: 3 }} />

        <Typography variant="h6" gutterBottom fontWeight="bold">
          3️⃣ Cookies et traceurs
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>Cookies de session (authentification, panier)</li>
            <li>Cookies de préférences (thème, langue)</li>
            <li>Cookies marketing (avec consentement)</li>
          </ul>
        </Typography>
        <Typography variant="body2" color="text.secondary" paragraph>
          Voir notre <a href="/politique-cookies">Politique de Cookies</a> pour
          plus de détails.
        </Typography>
      </Paper>

      {/* Vos droits */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚖️ Vos droits sur vos données personnelles
        </Typography>

        <Typography variant="body1" paragraph>
          Conformément aux articles 15 à 22 du RGPD, vous disposez des droits
          suivants :
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          ✅ Droit d'accès (Art. 15)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez demander une copie de toutes vos données personnelles que
          nous détenons. Réponse sous 1 mois maximum.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          ✏️ Droit de rectification (Art. 16)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez corriger vos données inexactes ou incomplètes à tout
          moment depuis votre espace personnel ou en nous contactant.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          🗑️ Droit à l'effacement / Droit à l'oubli (Art. 17)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez demander la suppression définitive de vos données
          personnelles :
        </Typography>
        <Typography variant="body2" component="div" sx={{ pl: 2 }}>
          <ul>
            <li>Via votre espace personnel : bouton "Supprimer mon compte"</li>
            <li>Par email à : contact@hellocard.ecographiste.fr</li>
            <li>Suppression effective sous 30 jours ouvrés</li>
            <li>
              <strong>Exception :</strong> Les factures sont conservées 10 ans
              (obligation légale)
            </li>
          </ul>
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          🚫 Droit d'opposition (Art. 21)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez vous opposer au traitement de vos données à des fins de
          prospection commerciale à tout moment (lien de désinscription dans
          chaque email).
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          📦 Droit à la portabilité (Art. 20)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez récupérer vos données dans un format structuré (JSON, CSV)
          pour les transmettre à un autre service.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          ⏸️ Droit à la limitation du traitement (Art. 18)
        </Typography>
        <Typography variant="body1" paragraph>
          Vous pouvez demander le gel temporaire du traitement de vos données
          dans certaines situations (contestation, opposition en cours, etc.).
        </Typography>
      </Paper>

      {/* Durées de conservation */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⏱️ Durées de conservation des données
        </Typography>

        <Typography variant="body1" paragraph>
          Conformément au principe de minimisation des données (Art. 5 RGPD),
          vos données sont conservées uniquement le temps nécessaire aux
          finalités pour lesquelles elles ont été collectées :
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
                <strong>Durée de conservation</strong>
              </th>
              <th>
                <strong>Action après expiration</strong>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Comptes utilisateurs inactifs</td>
              <td>3 ans (dernière connexion)</td>
              <td>Anonymisation ou suppression</td>
            </tr>
            <tr>
              <td>Leads marketing (visiteurs)</td>
              <td>3 ans (date de consentement)</td>
              <td>Suppression définitive</td>
            </tr>
            <tr>
              <td>Cartes de visite créées</td>
              <td>Tant que compte actif</td>
              <td>Suppression avec le compte</td>
            </tr>
            <tr>
              <td>Factures</td>
              <td>10 ans</td>
              <td>Obligation légale (Code de commerce)</td>
            </tr>
            <tr>
              <td>Logs serveur</td>
              <td>12 mois</td>
              <td>Suppression automatique</td>
            </tr>
            <tr>
              <td>Cookies de session</td>
              <td>Fermeture navigateur</td>
              <td>Suppression automatique</td>
            </tr>
            <tr>
              <td>Cookies marketing</td>
              <td>13 mois maximum</td>
              <td>Suppression automatique</td>
            </tr>
          </tbody>
        </Box>

        <Typography variant="body2" color="text.secondary" sx={{ mt: 3 }}>
          <strong>💡 Anonymisation automatique :</strong> Au-delà de 3 ans
          d'inactivité, vos données personnelles (nom, email, téléphone) sont
          automatiquement remplacées par "Utilisateur Anonyme" et
          "anonyme@hellocard.fr". Seules les données statistiques anonymisées
          sont conservées (ex: nombre de cartes créées, designs les plus
          populaires).
        </Typography>
      </Paper>

      {/* Sécurité */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🔒 Sécurité de vos données
        </Typography>

        <Typography variant="body1" paragraph>
          Nous prenons la sécurité de vos données personnelles très au sérieux
          et mettons en œuvre toutes les mesures techniques et
          organisationnelles appropriées pour les protéger contre tout accès non
          autorisé, perte, altération ou destruction.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          Nos engagements de sécurité
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Hébergement sécurisé :</strong> Infrastructure
              professionnelle avec certificat SSL/TLS
            </li>
            <li>
              <strong>Accès restreint :</strong> Seul le personnel autorisé peut
              accéder aux données
            </li>
            <li>
              <strong>Sauvegardes régulières :</strong> Pour prévenir toute
              perte de données
            </li>
            <li>
              <strong>Surveillance continue :</strong> Détection et prévention
              des tentatives d'intrusion
            </li>
            <li>
              <strong>Mises à jour de sécurité :</strong> Application régulière
              des correctifs de sécurité
            </li>
          </ul>
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 3 }}>
          Ce que vous pouvez faire
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              Choisissez un <strong>mot de passe fort</strong> (12 caractères
              minimum, majuscules, chiffres, symboles)
            </li>
            <li>
              Ne partagez <strong>jamais votre mot de passe</strong> avec qui
              que ce soit
            </li>
            <li>
              Déconnectez-vous après chaque session sur ordinateur partagé
            </li>
            <li>
              Signalez-nous tout comportement suspect :{" "}
              <a href="mailto:security@hellocard.fr">security@hellocard.fr</a>
            </li>
          </ul>
        </Typography>

        <Typography variant="body2" color="text.secondary" sx={{ mt: 2 }}>
          <strong>⚠️ En cas de violation de données :</strong> Conformément à
          l'article 34 du RGPD, nous vous informerons dans les 72 heures si une
          faille de sécurité est susceptible d'engendrer un risque élevé pour
          vos droits et libertés.
        </Typography>
      </Paper>
      {/* Partage des données */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          👥 Partage de vos données
        </Typography>

        <Typography variant="body1" paragraph>
          Vos données personnelles ne sont{" "}
          <strong>jamais vendues ni louées</strong> à des tiers.
        </Typography>

        <Typography variant="body1" paragraph>
          Elles peuvent être partagées uniquement avec :
        </Typography>

        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Hébergeur :</strong> o2switch (France) - Serveurs situés
              en France
            </li>
            <li>
              <strong>Service d'emailing :</strong> Brevo (France/UE) -
              Uniquement si consentement marketing
            </li>
            <li>
              <strong>Processeur de paiement :</strong> Stripe (si commande) -
              Conforme PCI-DSS
            </li>
            <li>
              <strong>Autorités légales :</strong> Sur réquisition judiciaire
              uniquement
            </li>
          </ul>
        </Typography>

        <Typography
          variant="body2"
          color="text.secondary"
          paragraph
          sx={{ mt: 2 }}
        >
          Tous nos sous-traitants sont conformes au RGPD et situés dans l'Union
          Européenne.
        </Typography>
      </Paper>

      {/* Exercer vos droits */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📧 Comment exercer vos droits ?
        </Typography>

        <Typography variant="body1" paragraph>
          Pour toute demande concernant vos données personnelles :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1" component="div">
            <ul>
              <li>
                <strong>Par email :</strong>{" "}
                <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
              </li>
              <li>
                <strong>Via votre compte :</strong> Paramètres → Confidentialité
                et données
              </li>
              <li>
                <strong>Suppression de compte :</strong> Paramètres → Supprimer
                mon compte
              </li>
            </ul>
          </Typography>
        </Box>

        <Typography
          variant="body2"
          color="text.secondary"
          paragraph
          sx={{ mt: 2 }}
        >
          Nous nous engageons à répondre à votre demande dans un délai maximum
          d'<strong>1 mois</strong>. En cas de demande complexe, ce délai peut
          être prolongé de 2 mois supplémentaires (vous en serez informé).
        </Typography>

        <Typography variant="body2" color="text.secondary" paragraph>
          <strong>Pièce d'identité :</strong> Nous pouvons vous demander une
          copie de votre pièce d'identité pour vérifier votre identité avant de
          donner suite à votre demande.
        </Typography>
      </Paper>

      {/* Réclamation CNIL */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚖️ Droit de réclamation auprès de la CNIL
        </Typography>

        <Typography variant="body1" paragraph>
          Si vous estimez que vos droits ne sont pas respectés, vous pouvez
          introduire une réclamation auprès de la Commission Nationale de
          l'Informatique et des Libertés (CNIL) :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1" paragraph>
            <strong>CNIL</strong>
            <br />
            3 Place de Fontenoy - TSA 80715
            <br />
            75334 PARIS CEDEX 07
            <br />
            Téléphone : 01 53 73 22 22
            <br />
            Site web :{" "}
            <a
              href="https://www.cnil.fr"
              target="_blank"
              rel="noopener noreferrer"
            >
              www.cnil.fr
            </a>
            <br />
            Formulaire en ligne :{" "}
            <a
              href="https://www.cnil.fr/fr/plaintes"
              target="_blank"
              rel="noopener noreferrer"
            >
              cnil.fr/fr/plaintes
            </a>
          </Typography>
        </Box>
      </Paper>

      {/* Mise à jour */}
      <Paper sx={{ p: 4, mt: 4, bgcolor: "grey.100" }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📅 Modifications de cette politique
        </Typography>

        <Typography variant="body1" paragraph>
          Cette politique RGPD peut être mise à jour pour refléter les
          changements dans nos pratiques de traitement des données ou pour se
          conformer à l'évolution de la législation.
        </Typography>

        <Typography variant="body2" color="text.secondary">
          Nous vous encourageons à consulter régulièrement cette page. En cas de
          modification substantielle, nous vous en informerons par email (si
          vous avez un compte) ou via une notification sur le site.
        </Typography>
      </Paper>

      <Box sx={{ mt: 4, p: 3, bgcolor: "success.light", borderRadius: 2 }}>
        <Typography variant="body2" sx={{ color: "success.contrastText" }}>
          💡 <strong>Bon à savoir :</strong> L'exercice de vos droits est
          totalement gratuit. Nous ne facturons aucun frais, sauf en cas de
          demande manifestement infondée ou excessive.
        </Typography>
      </Box>
    </Container>
  );
}
