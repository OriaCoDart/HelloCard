/**
 * @file LogoUploader.tsx
 * @brief Logo upload component with HEIC conversion support
 * @author Oriane Barreau
 * @date 2025-11-09
 *
 * @details
 * Component handling logo upload for business card generator.
 * Features:
 * - Supports all image formats (JPG, PNG, WebP, HEIC, HEIF)
 * - Automatic HEIC to JPEG conversion for iPhone photos
 * - Base64 encoding for PDF generation compatibility
 * - File size validation (max 10MB)
 * - Visual feedback (loading, success, error states)
 * - Material-UI design
 */

"use client";

import { useState } from "react";
import {
  Box,
  Button,
  CircularProgress,
  Typography,
  Alert,
  Card,
  CardMedia,
  IconButton,
} from "@mui/material";
import CloudUploadIcon from "@mui/icons-material/CloudUpload";
import DeleteIcon from "@mui/icons-material/Delete";
import CheckCircleIcon from "@mui/icons-material/CheckCircle";

interface LogoUploaderProps {
  /** Callback when logo is successfully loaded (base64 string) */
  onLogoChange: (logo: string) => void;
  /** Initial logo value (optional) */
  initialLogo?: string;
}

export default function LogoUploader({
  onLogoChange,
  initialLogo = "",
}: LogoUploaderProps) {
  const [logo, setLogo] = useState<string>(initialLogo);
  const [logoError, setLogoError] = useState<string>("");
  const [isConverting, setIsConverting] = useState(false);
  const [fileName, setFileName] = useState<string>("");

  /**
   * @brief Handle logo upload with HEIC conversion support
   *
   * @details
   * Process:
   * 1. Validate file type and size
   * 2. Detect HEIC/HEIF format (iPhone photos)
   * 3. Convert HEIC to JPEG if needed using heic2any library
   * 4. Convert to base64 for browser display and PDF generation
   * 5. Notify parent component via callback
   *
   * @param event File input change event
   */
  const handleLogoUpload = async (
    event: React.ChangeEvent<HTMLInputElement>
  ) => {
    const file = event.target.files?.[0];

    if (!file) return;

    // Reset previous state
    setLogoError("");
    setIsConverting(true);
    setFileName(file.name);

    try {
      // 1. Validate file size (max 10MB for HEIC which can be large)
      const maxSize = 10 * 1024 * 1024; // 10MB
      if (file.size > maxSize) {
        setLogoError("L'image ne doit pas dépasser 10 MB");
        setIsConverting(false);
        return;
      }

      let processedFile: File | Blob = file;

      // 2. Detect HEIC format
      const isHeic =
        file.type === "image/heic" ||
        file.type === "image/heif" ||
        file.name.toLowerCase().endsWith(".heic") ||
        file.name.toLowerCase().endsWith(".heif");

      // 3. Convert HEIC to JPEG if needed
      if (isHeic) {
        console.log(
          "📱 Format HEIC détecté (photo iPhone), conversion en JPEG..."
        );

        try {
          // Dynamic import to avoid SSR issues
          const heic2any = (await import("heic2any")).default;

          const convertedBlob = await heic2any({
            blob: file,
            toType: "image/jpeg",
            quality: 0.9, // High quality (0.0 to 1.0)
          });

          // heic2any can return array or single blob
          processedFile = Array.isArray(convertedBlob)
            ? convertedBlob[0]
            : convertedBlob;

          console.log("✅ Conversion HEIC → JPEG réussie");
        } catch (heicError) {
          console.error("❌ Erreur conversion HEIC:", heicError);
          setLogoError(
            "Impossible de convertir cette image iPhone. " +
              "Essayez de prendre la photo en mode JPG dans les réglages."
          );
          setIsConverting(false);
          return;
        }
      }

      // 4. Verify it's an image after conversion
      if (!processedFile.type.startsWith("image/")) {
        setLogoError(
          "Veuillez sélectionner une image valide (JPG, PNG, WebP, HEIC)"
        );
        setIsConverting(false);
        return;
      }

      // 5. Convert to base64 for display and PDF generation
      const reader = new FileReader();

      reader.onload = (e) => {
        const base64String = e.target?.result as string;
        setLogo(base64String);
        onLogoChange(base64String);
        setIsConverting(false);
        console.log("✅ Logo chargé en base64, prêt pour le PDF");
      };

      reader.onerror = () => {
        setLogoError("Erreur lors du chargement de l'image");
        setIsConverting(false);
      };

      reader.readAsDataURL(processedFile);
    } catch (error) {
      console.error("❌ Erreur upload logo:", error);
      setLogoError("Une erreur est survenue lors du chargement de l'image");
      setIsConverting(false);
    }
  };

  /**
   * @brief Remove uploaded logo
   */
  const handleRemoveLogo = () => {
    setLogo("");
    setFileName("");
    setLogoError("");
    onLogoChange("");
  };

  return (
    <Box sx={{ width: "100%" }}>
      {/* Upload button */}
      {!logo && (
        <Button
          variant="contained"
          component="label"
          startIcon={
            isConverting ? (
              <CircularProgress size={20} color="inherit" />
            ) : (
              <CloudUploadIcon />
            )
          }
          disabled={isConverting}
          fullWidth
          sx={{
            py: 1.5,
            textTransform: "none",
            fontSize: "16px",
            backgroundColor: "#6366f1",
            "&:hover": {
              backgroundColor: "#4f46e5",
            },
          }}
        >
          {isConverting ? "Conversion en cours..." : "Uploader un logo"}
          <input
            type="file"
            accept="image/*,.heic,.heif"
            hidden
            onChange={handleLogoUpload}
            disabled={isConverting}
          />
        </Button>
      )}

      {/* Converting state */}
      {isConverting && (
        <Alert
          severity="info"
          icon={<CircularProgress size={20} />}
          sx={{ mt: 2 }}
        >
          <Typography variant="body2">
            Conversion de l'image en cours...
            {fileName && (
              <Typography variant="caption" display="block" sx={{ mt: 0.5 }}>
                Fichier : {fileName}
              </Typography>
            )}
          </Typography>
        </Alert>
      )}

      {/* Error state */}
      {logoError && (
        <Alert severity="error" sx={{ mt: 2 }}>
          {logoError}
        </Alert>
      )}

      {/* Success state with preview */}
      {logo && !isConverting && (
        <Box sx={{ mt: 2 }}>
          <Alert severity="success" icon={<CheckCircleIcon />} sx={{ mb: 2 }}>
            Logo chargé avec succès !
            {fileName && (
              <Typography variant="caption" display="block" sx={{ mt: 0.5 }}>
                Fichier : {fileName}
              </Typography>
            )}
          </Alert>

          {/* Logo preview card */}
          <Card
            sx={{
              position: "relative",
              maxWidth: 300,
              mx: "auto",
              boxShadow: 2,
            }}
          >
            <CardMedia
              component="img"
              image={logo}
              alt="Aperçu du logo"
              sx={{
                width: "100%",
                height: "auto",
                maxHeight: 200,
                objectFit: "contain",
                p: 2,
                backgroundColor: "#f9fafb",
              }}
            />

            {/* Delete button */}
            <IconButton
              onClick={handleRemoveLogo}
              sx={{
                position: "absolute",
                top: 8,
                right: 8,
                backgroundColor: "rgba(255, 255, 255, 0.9)",
                "&:hover": {
                  backgroundColor: "rgba(255, 255, 255, 1)",
                },
              }}
              aria-label="Supprimer le logo"
            >
              <DeleteIcon color="error" />
            </IconButton>
          </Card>

          {/* Change logo button */}
          <Button
            variant="outlined"
            component="label"
            startIcon={<CloudUploadIcon />}
            fullWidth
            sx={{
              mt: 2,
              textTransform: "none",
              borderColor: "#6366f1",
              color: "#6366f1",
              "&:hover": {
                borderColor: "#4f46e5",
                backgroundColor: "rgba(99, 102, 241, 0.04)",
              },
            }}
          >
            Changer le logo
            <input
              type="file"
              accept="image/*,.heic,.heif"
              hidden
              onChange={handleLogoUpload}
            />
          </Button>
        </Box>
      )}

      {/* Info text */}
      <Typography
        variant="caption"
        color="text.secondary"
        sx={{
          display: "block",
          mt: 2,
          textAlign: "center",
        }}
      >
        Formats acceptés : JPG, PNG, WebP, HEIC (photos iPhone)
        <br />
        Taille max : 10 MB
      </Typography>
    </Box>
  );
}
