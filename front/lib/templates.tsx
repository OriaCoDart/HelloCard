export interface CardData {
  name: string;
  title: string;
  email: string;
  phone: string;
  image?: string;
}

export interface Colors {
  primary: string;
  text: string;
  background: string;
}

export const COLOR_PALETTES: Colors[] = [
  { primary: "#1976d2", text: "#333333", background: "#ffffff" },
  { primary: "#e91e63", text: "#2c2c2c", background: "#f8f9fa" },
  { primary: "#000000", text: "#333333", background: "#ffffff" },
  { primary: "#4caf50", text: "#2e2e2e", background: "#fafafa" },
];
