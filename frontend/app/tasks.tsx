import { router } from "expo-router";
import { useEffect, useMemo, useState } from "react";
import {
  ActivityIndicator,
  Alert,
  Modal,
  RefreshControl,
  ScrollView,
  StyleSheet,
  Switch,
  Text,
  TouchableOpacity,
  View,
} from "react-native";

import { AppButton } from "../src/components/AppButton";
import { AppInput } from "../src/components/AppInput";
import { GlassCard } from "../src/components/GlassCard";
import { Screen } from "../src/components/Screen";
import { StatusBadge } from "../src/components/StatusBadge";
import { createTask, deleteTask, getTasks, updateTask } from "../src/api/tasks";
import { useAuth } from "../src/context/AuthContext";
import type { Task } from "../src/types/task";

export default function TasksScreen() {
  const { accessToken } = useAuth();
  const [tasks, setTasks] = useState<Task[]>([]);
  const [isLoading, setIsLoading] = useState(true);
  const [isRefreshing, setIsRefreshing] = useState(false);
  const [modalVisible, setModalVisible] = useState(false);
  const [selectedTask, setSelectedTask] = useState<Task | null>(null);
  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");
  const [isDone, setIsDone] = useState(false);
  const [isSaving, setIsSaving] = useState(false);

  const stats = useMemo(() => {
    const done = tasks.filter((task) => task.status === "done").length;
    return { total: tasks.length, open: tasks.length - done, done };
  }, [tasks]);

  async function loadTasks(showLoader = true) {
    if (!accessToken) return;

    try {
      if (showLoader) setIsLoading(true);
      const data = await getTasks(accessToken);
      setTasks(data);
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Aufgaben konnten nicht geladen werden.";
      Alert.alert("Fehler", message);
    } finally {
      setIsLoading(false);
      setIsRefreshing(false);
    }
  }

  useEffect(() => {
    loadTasks();
  }, [accessToken]);

  function openCreateModal() {
    setSelectedTask(null);
    setTitle("");
    setDescription("");
    setIsDone(false);
    setModalVisible(true);
  }

  function openEditModal(task: Task) {
    setSelectedTask(task);
    setTitle(task.title);
    setDescription(task.description ?? "");
    setIsDone(task.status === "done");
    setModalVisible(true);
  }

  async function handleSave() {
    if (!accessToken) return;

    if (!title.trim()) {
      Alert.alert("Fehler", "Bitte gib einen Titel ein.");
      return;
    }

    try {
      setIsSaving(true);
      const payload = {
        title: title.trim(),
        description: description.trim(),
        status: isDone ? "done" as const : "open" as const,
      };

      if (selectedTask) {
        const updated = await updateTask(accessToken, selectedTask.id, payload);
        setTasks((items) => items.map((item) => item.id === updated.id ? updated : item));
      } else {
        const created = await createTask(accessToken, payload);
        setTasks((items) => [created, ...items]);
      }

      setModalVisible(false);
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Aufgabe konnte nicht gespeichert werden.";
      Alert.alert("Fehler", message);
    } finally {
      setIsSaving(false);
    }
  }

  async function handleToggle(task: Task) {
    if (!accessToken) return;

    try {
      const updated = await updateTask(accessToken, task.id, {
        status: task.status === "done" ? "open" : "done",
      });
      setTasks((items) => items.map((item) => item.id === updated.id ? updated : item));
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Status konnte nicht geändert werden.";
      Alert.alert("Fehler", message);
    }
  }

  function confirmDelete(task: Task) {
    Alert.alert("Aufgabe löschen?", `\"${task.title}\" wirklich löschen?`, [
      { text: "Abbrechen", style: "cancel" },
      {
        text: "Löschen",
        style: "destructive",
        onPress: () => handleDelete(task),
      },
    ]);
  }

  async function handleDelete(task: Task) {
    if (!accessToken) return;

    try {
      await deleteTask(accessToken, task.id);
      setTasks((items) => items.filter((item) => item.id !== task.id));
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Aufgabe konnte nicht gelöscht werden.";
      Alert.alert("Fehler", message);
    }
  }

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={
          <RefreshControl
            tintColor="#22d3ee"
            refreshing={isRefreshing}
            onRefresh={() => {
              setIsRefreshing(true);
              loadTasks(false);
            }}
          />
        }
      >
        <View style={styles.headerRow}>
          <TouchableOpacity style={styles.backButton} onPress={() => router.back()}>
            <Text style={styles.backText}>←</Text>
          </TouchableOpacity>
          <StatusBadge label="CRUD Live" tone="cyan" />
        </View>

        <Text style={styles.title}>Deine Tasks</Text>
        <Text style={styles.subtitle}>Live verbunden mit deiner CodeIgniter JSON API.</Text>

        <View style={styles.statsRow}>
          <Stat label="Total" value={stats.total} />
          <Stat label="Offen" value={stats.open} />
          <Stat label="Done" value={stats.done} />
        </View>

        <AppButton title="+ Neue Aufgabe" onPress={openCreateModal} />

        {isLoading ? (
          <View style={styles.loaderBox}>
            <ActivityIndicator color="#22d3ee" />
            <Text style={styles.loaderText}>Lade Aufgaben...</Text>
          </View>
        ) : tasks.length === 0 ? (
          <GlassCard style={styles.emptyCard}>
            <Text style={styles.emptyTitle}>Noch keine Tasks</Text>
            <Text style={styles.emptyText}>Erstelle deine erste Aufgabe und teste POST direkt live.</Text>
          </GlassCard>
        ) : (
          <View style={styles.list}>
            {tasks.map((task) => (
              <TaskCard
                key={task.id}
                task={task}
                onEdit={() => openEditModal(task)}
                onToggle={() => handleToggle(task)}
                onDelete={() => confirmDelete(task)}
              />
            ))}
          </View>
        )}
      </ScrollView>

      <Modal visible={modalVisible} animationType="slide" transparent>
        <View style={styles.modalBackdrop}>
          <View style={styles.modalCard}>
            <Text style={styles.modalTitle}>{selectedTask ? "Aufgabe bearbeiten" : "Neue Aufgabe"}</Text>
            <View style={styles.modalForm}>
              <AppInput label="Titel" placeholder="z. B. Dashboard polieren" value={title} onChangeText={setTitle} />
              <AppInput
                label="Beschreibung"
                placeholder="Was soll erledigt werden?"
                value={description}
                onChangeText={setDescription}
                multiline
                style={styles.textArea}
              />
              <View style={styles.switchRow}>
                <View>
                  <Text style={styles.switchTitle}>Status erledigt</Text>
                  <Text style={styles.switchText}>Setzt die Aufgabe auf done.</Text>
                </View>
                <Switch value={isDone} onValueChange={setIsDone} />
              </View>
              <AppButton title={selectedTask ? "Speichern" : "Erstellen"} onPress={handleSave} loading={isSaving} />
              <AppButton title="Abbrechen" variant="secondary" onPress={() => setModalVisible(false)} />
            </View>
          </View>
        </View>
      </Modal>
    </Screen>
  );
}

function Stat({ label, value }: { label: string; value: number }) {
  return (
    <GlassCard style={styles.statCard}>
      <Text style={styles.statLabel}>{label}</Text>
      <Text style={styles.statValue}>{value}</Text>
    </GlassCard>
  );
}

function TaskCard({ task, onEdit, onToggle, onDelete }: { task: Task; onEdit: () => void; onToggle: () => void; onDelete: () => void }) {
  const done = task.status === "done";

  return (
    <GlassCard style={styles.taskCard}>
      <View style={styles.taskTopRow}>
        <StatusBadge label={done ? "Done" : "Open"} tone={done ? "green" : "amber"} />
        <Text style={styles.taskId}>#{task.id}</Text>
      </View>
      <Text style={[styles.taskTitle, done && styles.doneTitle]}>{task.title}</Text>
      {!!task.description && <Text style={styles.taskDescription}>{task.description}</Text>}
      <View style={styles.taskActions}>
        <TouchableOpacity style={styles.actionButton} onPress={onToggle}>
          <Text style={styles.actionText}>{done ? "Wieder öffnen" : "Erledigt"}</Text>
        </TouchableOpacity>
        <TouchableOpacity style={styles.actionButton} onPress={onEdit}>
          <Text style={styles.actionText}>Bearbeiten</Text>
        </TouchableOpacity>
        <TouchableOpacity style={[styles.actionButton, styles.deleteButton]} onPress={onDelete}>
          <Text style={styles.deleteText}>Löschen</Text>
        </TouchableOpacity>
      </View>
    </GlassCard>
  );
}

const styles = StyleSheet.create({
  content: { paddingHorizontal: 24, paddingTop: 26, paddingBottom: 42 },
  headerRow: { flexDirection: "row", justifyContent: "space-between", alignItems: "center", marginBottom: 18 },
  backButton: { width: 44, height: 44, borderRadius: 22, backgroundColor: "rgba(255,255,255,0.08)", alignItems: "center", justifyContent: "center" },
  backText: { color: "#fff", fontSize: 28, fontWeight: "900" },
  title: { color: "#fff", fontSize: 48, lineHeight: 52, fontWeight: "900", letterSpacing: -1.5 },
  subtitle: { marginTop: 12, color: "#94a3b8", fontSize: 16, lineHeight: 25 },
  statsRow: { flexDirection: "row", gap: 12, marginTop: 22, marginBottom: 18 },
  statCard: { flex: 1, padding: 16 },
  statLabel: { color: "#94a3b8", fontSize: 12, fontWeight: "900", textTransform: "uppercase" },
  statValue: { marginTop: 6, color: "#67e8f9", fontSize: 30, fontWeight: "900" },
  loaderBox: { alignItems: "center", paddingVertical: 36, gap: 10 },
  loaderText: { color: "#94a3b8", fontWeight: "800" },
  emptyCard: { marginTop: 18 },
  emptyTitle: { color: "#fff", fontSize: 22, fontWeight: "900" },
  emptyText: { marginTop: 8, color: "#94a3b8", lineHeight: 22 },
  list: { marginTop: 18, gap: 14 },
  taskCard: { gap: 12 },
  taskTopRow: { flexDirection: "row", justifyContent: "space-between", alignItems: "center" },
  taskId: { color: "#64748b", fontWeight: "900" },
  taskTitle: { color: "#fff", fontSize: 21, fontWeight: "900", lineHeight: 27 },
  doneTitle: { color: "#cbd5e1", textDecorationLine: "line-through" },
  taskDescription: { color: "#94a3b8", fontSize: 15, lineHeight: 23 },
  taskActions: { flexDirection: "row", flexWrap: "wrap", gap: 8, marginTop: 4 },
  actionButton: { borderRadius: 999, backgroundColor: "rgba(255,255,255,0.08)", paddingHorizontal: 13, paddingVertical: 9 },
  actionText: { color: "#e2e8f0", fontWeight: "900", fontSize: 12 },
  deleteButton: { backgroundColor: "rgba(244,63,94,0.16)" },
  deleteText: { color: "#fb7185", fontWeight: "900", fontSize: 12 },
  modalBackdrop: { flex: 1, justifyContent: "flex-end", backgroundColor: "rgba(2,6,23,0.72)" },
  modalCard: { borderTopLeftRadius: 32, borderTopRightRadius: 32, backgroundColor: "#0f172a", padding: 24, borderWidth: 1, borderColor: "rgba(255,255,255,0.12)" },
  modalTitle: { color: "#fff", fontSize: 28, fontWeight: "900" },
  modalForm: { marginTop: 20, gap: 16 },
  textArea: { minHeight: 96, paddingTop: 14, textAlignVertical: "top" },
  switchRow: { borderRadius: 18, borderWidth: 1, borderColor: "rgba(255,255,255,0.12)", backgroundColor: "rgba(255,255,255,0.06)", padding: 16, flexDirection: "row", justifyContent: "space-between", alignItems: "center" },
  switchTitle: { color: "#fff", fontSize: 16, fontWeight: "900" },
  switchText: { marginTop: 4, color: "#94a3b8", fontSize: 13 },
});
