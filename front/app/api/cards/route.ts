/**
 * @file app/api/cards/route.ts
 * @brief Secure proxy for backend card creation endpoint
 * @details Hides backend structure and forwards JWT token securely
 * @author HelloCard Team
 */

import { NextRequest, NextResponse } from "next/server";

const BACKEND_URL = process.env.BACKEND_URL || "https://back.ecographiste.fr";

export async function POST(request: NextRequest) {
  try {
    // Get Authorization header
    const authHeader = request.headers.get("Authorization");

    if (!authHeader) {
      return NextResponse.json(
        { success: false, error: "Non autorisé" },
        { status: 401 }
      );
    }

    const body = await request.json();

    // Forward request to backend with token
    const response = await fetch(`${BACKEND_URL}/api/cards/create.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: authHeader,
      },
      body: JSON.stringify(body),
    });

    const data = await response.json();

    // Return response to client
    return NextResponse.json(data, {
      status: response.status,
    });
  } catch (error) {
    console.error("Card creation proxy error:", error);
    return NextResponse.json(
      { success: false, error: "Erreur serveur" },
      { status: 500 }
    );
  }
}

export async function GET(request: NextRequest) {
  try {
    // Get Authorization header
    const authHeader = request.headers.get("Authorization");

    if (!authHeader) {
      return NextResponse.json(
        { success: false, error: "Non autorisé" },
        { status: 401 }
      );
    }

    // Forward request to backend to get user cards
    const response = await fetch(`${BACKEND_URL}/api/cards/read.php`, {
      method: "GET",
      headers: {
        Authorization: authHeader,
      },
    });

    const data = await response.json();

    // Return response to client
    return NextResponse.json(data, {
      status: response.status,
    });
  } catch (error) {
    console.error("Card fetch proxy error:", error);
    return NextResponse.json(
      { success: false, error: "Erreur serveur" },
      { status: 500 }
    );
  }
}
