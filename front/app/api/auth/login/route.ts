/**
 * @file app/api/auth/login/route.ts
 * @brief Secure proxy for backend login endpoint
 * @details Hides backend structure from client-side code
 * @author HelloCard Team
 */

import { NextRequest, NextResponse } from "next/server";

const BACKEND_URL = "https://hellocard.ecographiste.fr";

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();

    // Forward request to backend
    const response = await fetch(`${BACKEND_URL}/api/auth/login_jwt.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(body),
    });

    const data = await response.json();

    // Return response to client
    return NextResponse.json(data, {
      status: response.status,
    });
  } catch (error) {
    console.error("Login proxy error:", error);
    return NextResponse.json(
      { success: false, error: "Erreur serveur" },
      { status: 500 }
    );
  }
}
