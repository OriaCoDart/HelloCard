"use client";

import { Container, Typography, Box, Paper } from "@mui/material";
import { useEffect, useState } from "react";

export default function MentionsLegalesPage() {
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
        Mentions Légales
      </Typography>

      <Typography variant="body1" paragraph color="text.secondary">
        Document consulté le : {currentDate || "Chargement..."}
      </Typography>

      <Paper sx={{ p: 4, mt: 4, bgcolor: "info.lighter" }}>
        <Typography variant="body1" paragraph>
          Conformément aux dispositions de la loi n° 2004-575 du 21 juin 2004
          pour la confiance dans l'économie numérique, il est précisé aux
          utilisateurs du site HelloCard l'identité des différents intervenants
          dans le cadre de sa réalisation et de son suivi.
        </Typography>
      </Paper>

      {/* Éditeur du site */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📝 Éditrice du site
        </Typography>

        <Typography variant="body1" paragraph>
          <strong>HelloCard</strong>
          <br />
          Représentée par : <strong>Oriane Barreau</strong>
          <br />
          <br />
          Siège social : France
          <br />
          Email : <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
          <br />
          Site web :{" "}
          <a href="https://hellocard.ecographiste.fr">
            hellocard.ecographiste.fr
          </a>
        </Typography>
      </Paper>

      {/* Directeur de publication */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          👤 Directrice de la publication
        </Typography>

        <Typography variant="body1" paragraph>
          <strong>Oriane Barreau</strong>
          <br />
          Email : <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
        </Typography>
      </Paper>

      {/* Hébergement */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🖥️ Hébergement
        </Typography>

        <Typography variant="body1" paragraph>
          Le site HelloCard est hébergé par :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1" paragraph>
            <strong>o2switch</strong>
            <br />
            SAS au capital de 100 000 €<br />
            RCS Clermont-Ferrand : 510 909 807
            <br />
            Siège social : 222-224 Boulevard Gustave Flaubert, 63000
            Clermont-Ferrand, France
            <br />
            Téléphone : 04 44 44 60 40
            <br />
            Site web :{" "}
            <a
              href="https://www.o2switch.fr"
              target="_blank"
              rel="noopener noreferrer"
            >
              www.o2switch.fr
            </a>
          </Typography>
        </Box>
      </Paper>

      {/* Développement */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          💻 Conception et développement
        </Typography>

        <Typography variant="body1" paragraph>
          Le site HelloCard a été conçu et développé par :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1" paragraph>
            <strong>Oriane Barreau</strong>
            <br />
            Développeuse Web et Web Mobile
            <br />
            Dans le cadre de la certification professionnelle DWWM (Développeur
            Web et Web Mobile)
            <br />
            Organisme de formation : AFPA
            <br />
            Email :{" "}
            <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
          </Typography>
        </Box>
      </Paper>

      {/* Propriété intellectuelle */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ©️ Propriété intellectuelle
        </Typography>

        <Typography variant="body1" paragraph>
          L'ensemble du contenu présent sur le site HelloCard (textes, images,
          graphismes, logos, icônes, sons, logiciels, etc.) est la propriété
          exclusive de HelloCard ou de ses partenaires, sauf mentions
          particulières.
        </Typography>

        <Typography variant="body1" paragraph>
          Toute reproduction, représentation, modification, publication,
          adaptation de tout ou partie des éléments du site, quel que soit le
          moyen ou le procédé utilisé, est interdite, sauf autorisation écrite
          préalable de HelloCard.
        </Typography>

        <Typography variant="body1" paragraph>
          Toute exploitation non autorisée du site ou de l'un quelconque des
          éléments qu'il contient sera considérée comme constitutive d'une
          contrefaçon et poursuivie conformément aux dispositions des articles
          L.335-2 et suivants du Code de Propriété Intellectuelle.
        </Typography>

        <Typography variant="h6" gutterBottom fontWeight="bold" sx={{ mt: 2 }}>
          Technologies et frameworks utilisés
        </Typography>
        <Typography variant="body1" component="div">
          <ul>
            <li>
              <strong>Next.js</strong> - Framework React (MIT License)
            </li>
            <li>
              <strong>Material-UI</strong> - Bibliothèque de composants (MIT
              License)
            </li>
            <li>
              <strong>PHP</strong> - Langage serveur
            </li>
            <li>
              <strong>MySQL</strong> - Base de données
            </li>
          </ul>
        </Typography>
      </Paper>

      {/* Responsabilité */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚠️ Limitation de responsabilité
        </Typography>

        <Typography variant="body1" paragraph>
          HelloCard s'efforce d'assurer au mieux de ses possibilités
          l'exactitude et la mise à jour des informations diffusées sur ce site,
          dont elle se réserve le droit de corriger, à tout moment et sans
          préavis, le contenu.
        </Typography>

        <Typography variant="body1" paragraph>
          Toutefois, HelloCard ne peut garantir l'exactitude, la précision ou
          l'exhaustivité des informations mises à disposition sur ce site.
        </Typography>

        <Typography variant="body1" paragraph>
          HelloCard ne pourra être tenue responsable des dommages directs ou
          indirects causés au matériel de l'utilisateur lors de l'accès au site,
          et résultant soit de l'utilisation d'un matériel ne répondant pas aux
          spécifications indiquées, soit de l'apparition d'un bug ou d'une
          incompatibilité.
        </Typography>
      </Paper>

      {/* Liens hypertextes */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🔗 Liens hypertextes
        </Typography>

        <Typography variant="body1" paragraph>
          Le site HelloCard peut contenir des liens hypertextes vers d'autres
          sites présents sur le réseau Internet. Les liens vers ces autres
          ressources vous font quitter le site HelloCard.
        </Typography>

        <Typography variant="body1" paragraph>
          Il est possible de créer un lien vers la page de présentation de ce
          site sans autorisation expresse de HelloCard. Aucune autorisation ou
          demande d'information préalable ne peut être exigée par l'éditeur à
          l'égard d'un site qui souhaite établir un lien vers le site de
          l'éditeur.
        </Typography>

        <Typography variant="body1" paragraph>
          Il convient toutefois d'afficher ce site dans une nouvelle fenêtre du
          navigateur. Cependant, HelloCard se réserve le droit de demander la
          suppression d'un lien qu'elle estime non conforme à l'objet du site
          HelloCard.
        </Typography>
      </Paper>

      {/* Protection des données */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          🔐 Protection des données personnelles
        </Typography>

        <Typography variant="body1" paragraph>
          Pour en savoir plus sur la gestion de vos données personnelles et vos
          droits, consultez notre <a href="/rgpd">Politique RGPD</a> et notre{" "}
          <a href="/politique-confidentialite">Politique de Confidentialité</a>.
        </Typography>
      </Paper>

      {/* Droit applicable */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          ⚖️ Droit applicable et juridiction compétente
        </Typography>

        <Typography variant="body1" paragraph>
          Les présentes mentions légales sont régies par le droit français.
        </Typography>

        <Typography variant="body1" paragraph>
          En cas de litige et à défaut d'accord amiable, le litige sera porté
          devant les tribunaux français conformément aux règles de compétence en
          vigueur.
        </Typography>
      </Paper>

      {/* Contact */}
      <Paper sx={{ p: 4, mt: 4 }}>
        <Typography variant="h4" gutterBottom fontWeight="bold">
          📧 Nous contacter
        </Typography>

        <Typography variant="body1" paragraph>
          Pour toute question concernant ces mentions légales ou le site
          HelloCard :
        </Typography>

        <Box sx={{ pl: 2 }}>
          <Typography variant="body1">
            Email :{" "}
            <a href="mailto:contact@hellocard.ecographiste.fr">contact@hellocard.ecographiste.fr</a>
            <br />
            Site web :{" "}
            <a href="https://hellocard.ecographiste.fr">
              hellocard.ecographiste.fr
            </a>
          </Typography>
        </Box>
      </Paper>

      <Box sx={{ mt: 4, p: 3, bgcolor: "warning.light", borderRadius: 2 }}>
        <Typography variant="body2">
          ⚠️ <strong>Note importante :</strong> Ces mentions légales peuvent
          être modifiées à tout moment. Nous vous invitons à les consulter
          régulièrement.
        </Typography>
      </Box>
    </Container>
  );
}
