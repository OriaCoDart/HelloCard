/**
 * @file ClassicTemplate.tsx
 * @brief Classic business card template component
 * @author HelloCard Team
 * @version 1.0
 * @since 2025-09-29
 */

import React from "react";

/**
 * @interface CardData
 * @brief Interface defining the structure of card data
 */
export interface CardData {
  name: string /**< Full name of the person */;
  title: string /**< Job title or position */;
  email: string /**< Email address */;
  phone: string /**< Phone number */;
  image?: string /**< Optional logo or personal image URL */;
}

/**
 * @interface Colors
 * @brief Interface defining color palette structure
 */
export interface Colors {
  primary: string /**< Primary accent color */;
  text: string /**< Main text color */;
  background: string /**< Card background color */;
}

/**
 * @interface Props
 * @brief Component props interface
 */
interface Props {
  data: CardData /**< Card content data */;
  colors: Colors /**< Color palette to apply */;
}

/**
 * @brief Classic business card template component with professional layout
 * @param {Props} props - Component props containing card data and colors
 * @returns {JSX.Element} Rendered business card component
 *
 * @details
 * This component displays a business card with:
 * - Standard dimensions (85mm x 55mm scaled for display)
 * - Optional logo/image in top-right corner
 * - Name, title, and contact information
 * - Customizable color scheme
 */
export const ClassicTemplate: React.FC<Props> = ({ data, colors }) => (
  <div
    style={{
      width: "340px", // Standard business card width (85mm * 4 for display)
      height: "220px", // Standard business card height (55mm * 4 for display)
      backgroundColor: colors.background,
      position: "relative",
      fontFamily: "Roboto, Arial, sans-serif",
      border: "1px solid #ddd",
      borderRadius: "8px",
      overflow: "hidden",
      boxShadow: "0 4px 12px rgba(0,0,0,0.1)",
    }}
  >
    {/* Logo/Image section - positioned top right */}
    {data.image && (
      <div
        style={{
          position: "absolute",
          top: "20px",
          right: "20px",
          width: "60px",
          height: "60px",
        }}
      >
        <img
          src={data.image}
          alt="Business logo or personal image"
          style={{
            width: "100%",
            height: "100%",
            objectFit: "cover",
            borderRadius: "4px",
          }}
        />
      </div>
    )}

    {/* Main text content area - positioned top left */}
    <div
      style={{
        position: "absolute",
        top: "20px",
        left: "20px",
        width: data.image ? "240px" : "300px", // Adjust width based on image presence
      }}
    >
      {/* Primary name display */}
      <h1
        style={{
          fontSize: "18px",
          color: colors.text,
          margin: "0 0 8px 0",
          fontWeight: 600,
        }}
      >
        {data.name || "Your Name"}
      </h1>

      {/* Job title or position */}
      <p
        style={{
          fontSize: "14px",
          color: colors.primary,
          margin: "0 0 16px 0",
          fontWeight: 500,
        }}
      >
        {data.title || "Your Title"}
      </p>

      {/* Contact information block */}
      <div style={{ fontSize: "12px", color: colors.text, lineHeight: 1.4 }}>
        <p style={{ margin: "4px 0" }}>{data.email || "email@example.com"}</p>
        <p style={{ margin: "4px 0" }}>{data.phone || "+33 1 23 45 67 89"}</p>
      </div>
    </div>
  </div>
);
