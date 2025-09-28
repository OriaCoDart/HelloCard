import React from "react";

// Interface defining the structure of card data
export interface CardData {
  name: string;
  title: string;
  email: string;
  phone: string;
  image?: string;
}

// Interface defining color palette structure
export interface Colors {
  primary: string;
  text: string;
  background: string;
}

interface Props {
  data: CardData;
  colors: Colors;
}

// Classic business card template component with professional layout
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
