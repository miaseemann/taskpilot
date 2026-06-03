export type User = {
  id: number;
  name: string;
  email: string;
  role: "admin" | "user";
  active: boolean;
  created_at?: string;
  updated_at?: string | null;
};

export type LoginResponse = {
  success: boolean;
  message: string;
  token_type: "Bearer";
  expires_in: number;
  access_token: string;
  refresh_token: string;
  user: User;
};

export type RegisterResponse = {
  success: boolean;
  message: string;
  user: User;
};

export type ApiErrorResponse = {
  success: false;
  message: string;
};
