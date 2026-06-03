import axios from "axios";

export const API_URL = "https://taskpilot.mia.bio";

export const api = axios.create({
  baseURL: API_URL,
  headers: {
    Accept: "application/json",
    "Content-Type": "application/json",
  },
});
