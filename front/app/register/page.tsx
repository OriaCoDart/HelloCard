/**
 * @file register/page.tsx
 * @brief User registration page with real-time password validation feedback
 * @details Provides form validation, password strength indicators, and French UI for end users
 * @author HelloCard Team
 * @version 1.3 - Fixed API data format
 */

"use client";
import { useState } from "react";
import { useRouter } from "next/navigation";
import {
  Container,
  Paper,
  TextField,
  Button,
  Typography,
  Alert,
  Box,
  List,
  ListItem,
  ListItemIcon,
  ListItemText,
  Checkbox,
  FormControlLabel,
} from "@mui/material";
import CheckCircleIcon from "@mui/icons-material/CheckCircle";
import CancelIcon from "@mui/icons-material/Cancel";

/**
 * @brief Registration page component
 * @details Handles user registration with client-side validation and real-time feedback
 * @returns {JSX.Element} The registration page
 */
export default function RegisterPage() {
  const router = useRouter();
  const [formData, setFormData] = useState({
    firstName: "",
    lastName: "",
    email: "",
    password: "",
    confirmPassword: "",
    gdprConsent: false,
  });
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  /** @brief Password validation criteria object */
  const passwordCriteria = {
    length: formData.password.length >= 6,
    match:
      formData.password === formData.confirmPassword &&
      formData.confirmPassword !== "",
    notEmpty: formData.password.length > 0,
  };

  /**
   * @brief Handles input field changes
   * @param {React.ChangeEvent<HTMLInputElement>} e - The change event
   */
  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const { name, value, type, checked } = e.target;
    setFormData({
      ...formData,
      [name]: type === "checkbox" ? checked : value,
    });
    // Clear error when user types
    if (error) setError("");
  };

  /**
   * @brief Handles registration form submission
   * @param {React.FormEvent} e - The form submit event
   * @details Validates form data, sends registration request to API, and redirects on success
   */
  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");

    // Client-side validation
    if (formData.password !== formData.confirmPassword) {
      setError("Les mots de passe ne correspondent pas");
      return;
    }

    if (formData.password.length < 6) {
      setError("Le mot de passe doit contenir au moins 6 caractères");
      return;
    }

    if (!formData.gdprConsent) {
      setError("Vous devez accepter la politique de confidentialité");
      return;
    }

    setLoading(true);

    try {
      const response = await fetch(
        "https://hellocard.ecographiste.fr/api/register",
        {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            first_name: formData.firstName,
            last_name: formData.lastName,
            email: formData.email,
            password: formData.password,
            gdpr_consent: formData.gdprConsent,
          }),
        }
      );

      const data = await response.json();

      if (data.success) {
        // Redirect to login page with success message
        router.push("/login?registered=true");
      } else {
        // Display server error message
        setError(data.error || data.message || "Erreur lors de l'inscription");
      }
    } catch (err) {
      setError("Impossible de se connecter au serveur. Veuillez réessayer.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <Container maxWidth="sm" sx={{ mt: 8 }}>
      <Paper sx={{ p: 4 }}>
        <Typography variant="h4" gutterBottom align="center">
          Inscription
        </Typography>

        {error && (
          <Alert severity="error" sx={{ mb: 2 }}>
            {error}
          </Alert>
        )}

        <form onSubmit={handleRegister}>
          <TextField
            fullWidth
            label="Prénom *"
            name="firstName"
            value={formData.firstName}
            onChange={handleChange}
            required
            sx={{ mb: 2 }}
            helperText="Votre prénom"
          />

          <TextField
            fullWidth
            label="Nom *"
            name="lastName"
            value={formData.lastName}
            onChange={handleChange}
            required
            sx={{ mb: 2 }}
            helperText="Votre nom de famille"
          />

          <TextField
            fullWidth
            label="Adresse email *"
            name="email"
            type="email"
            value={formData.email}
            onChange={handleChange}
            required
            sx={{ mb: 2 }}
            helperText="Nous ne partagerons jamais votre email"
          />

          <TextField
            fullWidth
            label="Mot de passe *"
            name="password"
            type="password"
            value={formData.password}
            onChange={handleChange}
            required
            sx={{ mb: 2 }}
          />

          <TextField
            fullWidth
            label="Confirmer le mot de passe *"
            name="confirmPassword"
            type="password"
            value={formData.confirmPassword}
            onChange={handleChange}
            required
            sx={{ mb: 2 }}
          />

          {/* Password validation feedback display */}
          {formData.password && (
            <Box sx={{ mb: 3, p: 2, bgcolor: "#f5f5f5", borderRadius: 1 }}>
              <Typography
                variant="subtitle2"
                gutterBottom
                sx={{ fontWeight: 600 }}
              >
                Exigences du mot de passe :
              </Typography>
              <List dense>
                <ListItem sx={{ py: 0.5 }}>
                  <ListItemIcon sx={{ minWidth: 35 }}>
                    {passwordCriteria.length ? (
                      <CheckCircleIcon color="success" fontSize="small" />
                    ) : (
                      <CancelIcon color="error" fontSize="small" />
                    )}
                  </ListItemIcon>
                  <ListItemText
                    primary="Au moins 6 caractères"
                    sx={{
                      "& .MuiListItemText-primary": {
                        color: passwordCriteria.length
                          ? "success.main"
                          : "error.main",
                        fontSize: "0.9rem",
                      },
                    }}
                  />
                </ListItem>

                {formData.confirmPassword && (
                  <ListItem sx={{ py: 0.5 }}>
                    <ListItemIcon sx={{ minWidth: 35 }}>
                      {passwordCriteria.match ? (
                        <CheckCircleIcon color="success" fontSize="small" />
                      ) : (
                        <CancelIcon color="error" fontSize="small" />
                      )}
                    </ListItemIcon>
                    <ListItemText
                      primary="Les deux mots de passe sont identiques"
                      sx={{
                        "& .MuiListItemText-primary": {
                          color: passwordCriteria.match
                            ? "success.main"
                            : "error.main",
                          fontSize: "0.9rem",
                        },
                      }}
                    />
                  </ListItem>
                )}
              </List>
            </Box>
          )}

          <FormControlLabel
            control={
              <Checkbox
                name="gdprConsent"
                checked={formData.gdprConsent}
                onChange={handleChange}
                required
              />
            }
            label={
              <Typography variant="body2">
                J'accepte la{" "}
                <a href="/politique-confidentialite" target="_blank">
                  politique de confidentialité
                </a>{" "}
                et le traitement de mes données (RGPD) *
              </Typography>
            }
            sx={{ mb: 2 }}
          />

          <Button
            fullWidth
            type="submit"
            variant="contained"
            size="large"
            disabled={
              loading ||
              !passwordCriteria.length ||
              (!!formData.confirmPassword && !passwordCriteria.match) ||
              !formData.gdprConsent
            }
          >
            {loading ? "Inscription en cours..." : "Créer mon compte"}
          </Button>
        </form>

        <Box sx={{ mt: 2, textAlign: "center" }}>
          <Button href="/login" color="primary">
            Vous avez déjà un compte ? Connectez-vous
          </Button>
        </Box>

        <Box sx={{ mt: 2, textAlign: "center" }}>
          <Button href="/" color="secondary" size="small">
            ← Retour à l'accueil
          </Button>
        </Box>
      </Paper>
    </Container>
  );
}
