import { api } from "./client";
import type { Task, TaskListResponse, TaskResponse, TaskStatus } from "../types/task";

export async function getTasks(accessToken: string) {
  const response = await api.get<TaskListResponse>("/api/tasks", {
    headers: { Authorization: `Bearer ${accessToken}` },
  });

  return response.data.data;
}

export async function createTask(accessToken: string, payload: { title: string; description?: string; status?: TaskStatus }) {
  const response = await api.post<TaskResponse>("/api/tasks", payload, {
    headers: { Authorization: `Bearer ${accessToken}` },
  });

  return response.data.data;
}

export async function updateTask(accessToken: string, id: number, payload: Partial<Pick<Task, "title" | "description" | "status">>) {
  const response = await api.put<TaskResponse>(`/api/tasks/${id}`, payload, {
    headers: { Authorization: `Bearer ${accessToken}` },
  });

  return response.data.data;
}

export async function deleteTask(accessToken: string, id: number) {
  const response = await api.delete<{ success: boolean; message: string }>(`/api/tasks/${id}`, {
    headers: { Authorization: `Bearer ${accessToken}` },
  });

  return response.data;
}
