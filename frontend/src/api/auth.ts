import type { LoginResponse, RegisterResponse } from "../types/auth";
import { api } from "./client";

export async function loginUser(email: string, password: string) {
  const response = await api.post<LoginResponse>("/api/login", {
    email,
    password,
  });

  return response.data;
}

export async function registerUser(
  name: string,
  email: string,
  password: string,
) {
  const response = await api.post<RegisterResponse>("/api/register", {
    name,
    email,
    password,
  });

  return response.data;
}

export async function refreshAccessToken(refreshToken: string) {
  const response = await api.post<{
    success: boolean;
    message: string;
    token_type: "Bearer";
    expires_in: number;
    access_token: string;
  }>("/api/refresh", {
    refresh_token: refreshToken,
  });

  return response.data;
}

export async function logoutUser(accessToken: string) {
  const response = await api.post(
    "/api/logout",
    {},
    {
      headers: {
        Authorization: `Bearer ${accessToken}`,
      },
    },
  );

  return response.data;
}
