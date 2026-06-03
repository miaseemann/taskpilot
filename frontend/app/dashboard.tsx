import { router } from "expo-router";
import { ScrollView, StyleSheet, Text, TouchableOpacity, View } from "react-native";

import { AppButton } from "../src/components/AppButton";
import { GlassCard } from "../src/components/GlassCard";
import { Screen } from "../src/components/Screen";
import { StatusBadge } from "../src/components/StatusBadge";
import { useAuth } from "../src/context/AuthContext";

export default function DashboardScreen() {
  const { user, logout } = useAuth();

  async function handleLogout() {
    await logout();
    router.replace("/login");
  }

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <View style={styles.header}>
          <StatusBadge label="Dashboard" tone="cyan" />
          <Text style={styles.title}>Hallo,{"\n"}{user?.name ?? "Mia"} 👋</Text>
          <Text style={styles.subtitle}>
            Deine TaskPilot API ist verbunden. Auth, Tokens und Session laufen.
          </Text>
        </View>

        <View style={styles.statsRow}>
          <GlassCard style={styles.statCard}>
            <Text style={styles.statLabel}>Status</Text>
            <Text style={[styles.statValue, styles.green]}>Online</Text>
          </GlassCard>
          <GlassCard style={styles.statCard}>
            <Text style={styles.statLabel}>Rolle</Text>
            <Text style={[styles.statValue, styles.cyan]}>{user?.role ?? "user"}</Text>
          </GlassCard>
        </View>

        <GlassCard style={styles.cardGap}>
          <View style={styles.authRow}>
            <View style={styles.authTextBox}>
              <Text style={styles.label}>Eingeloggt als</Text>
              <Text style={styles.email} numberOfLines={1}>{user?.email}</Text>
            </View>
            <StatusBadge label="Auth OK" tone="green" />
          </View>
        </GlassCard>

        <GlassCard style={styles.cardGap}>
          <Text style={styles.cardTitle}>Tasks live verwalten</Text>
          <Text style={styles.cardText}>
            Öffne dein CRUD-Modul, erstelle neue Aufgaben, ändere Status und teste deine Live-API direkt aus der App.
          </Text>
          <TouchableOpacity activeOpacity={0.86} style={styles.openButton} onPress={() => router.push("/tasks" as any)}>
            <Text style={styles.openButtonText}>Aufgaben öffnen →</Text>
          </TouchableOpacity>
        </GlassCard>

        <GlassCard style={styles.cardGap}>
          <Text style={styles.sectionEyebrow}>API FEATURES</Text>
          <View style={styles.features}>
            <Feature text="Login mit Access Token" />
            <Feature text="Refresh Token Flow" />
            <Feature text="Rollen und Rechte" />
            <Feature text="Rate Limiting und Security Logs" />
            <Feature text="JSON Storage ohne Datenbank" />
          </View>
        </GlassCard>

        <AppButton title="Logout" variant="secondary" onPress={handleLogout} />
      </ScrollView>
    </Screen>
  );
}

function Feature({ text }: { text: string }) {
  return (
    <View style={styles.featureRow}>
      <View style={styles.dot} />
      <Text style={styles.featureText}>{text}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  content: { paddingHorizontal: 24, paddingTop: 28, paddingBottom: 42 },
  header: { marginBottom: 24 },
  title: { marginTop: 16, color: "#fff", fontSize: 48, lineHeight: 52, fontWeight: "900", letterSpacing: -1.7 },
  subtitle: { marginTop: 14, color: "#94a3b8", fontSize: 16, lineHeight: 26 },
  statsRow: { flexDirection: "row", gap: 14, marginBottom: 14 },
  statCard: { flex: 1 },
  statLabel: { color: "#94a3b8", fontSize: 14, fontWeight: "700" },
  statValue: { marginTop: 8, fontSize: 26, fontWeight: "900" },
  green: { color: "#86efac" },
  cyan: { color: "#67e8f9" },
  cardGap: { marginBottom: 14 },
  authRow: { flexDirection: "row", alignItems: "center", justifyContent: "space-between", gap: 12 },
  authTextBox: { flex: 1 },
  label: { color: "#94a3b8", fontSize: 13, fontWeight: "800" },
  email: { marginTop: 6, color: "#fff", fontSize: 19, fontWeight: "900" },
  cardTitle: { color: "#fff", fontSize: 24, fontWeight: "900" },
  cardText: { marginTop: 10, color: "#94a3b8", fontSize: 15, lineHeight: 24 },
  openButton: { marginTop: 18, borderRadius: 18, backgroundColor: "rgba(255,255,255,0.09)", paddingVertical: 16, alignItems: "center" },
  openButtonText: { color: "#fff", fontSize: 16, fontWeight: "900" },
  sectionEyebrow: { color: "#f0abfc", fontSize: 13, fontWeight: "900", letterSpacing: 3 },
  features: { marginTop: 18, gap: 12 },
  featureRow: { flexDirection: "row", alignItems: "center", gap: 12 },
  dot: { width: 10, height: 10, borderRadius: 5, backgroundColor: "#22d3ee" },
  featureText: { color: "#cbd5e1", fontSize: 15, fontWeight: "800" },
});
