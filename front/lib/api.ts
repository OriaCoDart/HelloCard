/**
 * @file api.ts (UPDATED VERSION)
 * @brief API service using Next.js proxy routes (secure)
 * @author HelloCard Team
 */

// Use Next.js API routes (proxy) - backend URL is hidden
const API_BASE_URL = "/api";

/**
 * API response interface
 */
interface APIResponse<T = any> {
  success: boolean;
  data?: T;
  error?: string;
  message?: string;
}

/**
 * Login response interface
 */
interface LoginResponse {
  success: boolean;
  token: string;
  user: {
    id: number;
    email: string;
    first_name: string;
    last_name: string;
  };
}

/**
 * Card data interface
 */
interface CardData {
  card_name: string;
  card_title?: string;
  card_email?: string;
  card_phone?: string;
  card_website?: string;
  card_company?: string;
  font?: string;
  text_color?: string;
  background_color?: string;
  image?: string;
  logo_path?: string;
  social_icons?: any;
  layout?: "horizontal" | "vertical";
  template_id?: number;
}

/**
 * API Service class
 */
class APIService {
  /**
   * Login user via Next.js proxy
   */
  async login(email: string, password: string): Promise<LoginResponse> {
    const response = await fetch(`${API_BASE_URL}/auth/login`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ email, password }),
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Erreur de connexion");
    }

    return data;
  }

  /**
   * Register new user via Next.js proxy
   */
  async register(userData: {
    firstName: string;
    lastName: string;
    email: string;
    password: string;
    gdprConsent: boolean;
  }): Promise<APIResponse> {
    const response = await fetch(`${API_BASE_URL}/auth/register`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        first_name: userData.firstName,
        last_name: userData.lastName,
        email: userData.email,
        password: userData.password,
        gdpr_consent: userData.gdprConsent,
      }),
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Erreur lors de l'inscription");
    }

    return data;
  }

  /**
   * Create business card via Next.js proxy (authenticated)
   */
  async createCard(cardData: CardData, token: string): Promise<APIResponse> {
    const response = await fetch(`${API_BASE_URL}/cards`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify(cardData),
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Erreur lors de la création de la carte");
    }

    return data;
  }

  /**
   * Get user cards via Next.js proxy (authenticated)
   */
  async getUserCards(token: string): Promise<APIResponse> {
    const response = await fetch(`${API_BASE_URL}/cards`, {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(
        data.error || "Erreur lors de la récupération des cartes"
      );
    }

    return data;
  }
}

export const apiService = new APIService();
export type { CardData, LoginResponse, APIResponse };
