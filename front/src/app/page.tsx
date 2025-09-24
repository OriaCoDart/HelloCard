"use client";

import * as React from "react";
import { Button, Container, Typography } from "@mui/material";

export default function Home() {
  return (
    <Container maxWidth="sm" style={{ textAlign: "center", marginTop: "50px" }}>
      <Typography variant="h3" gutterBottom>
        HelloCard 🚀
      </Typography>

      <Typography variant="body1" gutterBottom>
        Projet DWWM – Générateur de cartes de visite
      </Typography>

      <Button variant="contained" color="primary">
        Tester un bouton MUI
      </Button>
    </Container>
  );
}
