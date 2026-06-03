export type TaskStatus = "open" | "done";

export type Task = {
  id: number;
  title: string;
  description: string;
  status: TaskStatus;
  created_at?: string | null;
  updated_at?: string | null;
};

export type TaskListResponse = {
  success: boolean;
  data: Task[];
};

export type TaskResponse = {
  success: boolean;
  message?: string;
  data: Task;
};
