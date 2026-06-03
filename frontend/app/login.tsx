import { Link, router } from "expo-router";
import { useState } from "react";
import { Alert, KeyboardAvoidingView, Platform, ScrollView, StyleSheet, Text, View } from "react-native";

import { AppButton } from "../src/components/AppButton";
import { AppInput } from "../src/components/AppInput";
import { GlassCard } from "../src/components/GlassCard";
import { Screen } from "../src/components/Screen";
import { StatusBadge } from "../src/components/StatusBadge";
import { useAuth } from "../src/context/AuthContext";

export default function LoginScreen() {
  const { login } = useAuth();

  const [email, setEmail] = useState("mia@test.de");
  const [password, setPassword] = useState("12345678");
  const [isSubmitting, setIsSubmitting] = useState(false);

  async function handleLogin() {
    try {
      setIsSubmitting(true);
      await login(email, password);
      router.replace("/dashboard");
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Login fehlgeschlagen.";
      Alert.alert("Fehler", message);
    } finally {
      setIsSubmitting(false);
    }
  }

  return (
    <Screen>
      <KeyboardAvoidingView
        style={styles.keyboard}
        behavior={Platform.OS === "ios" ? "padding" : undefined}
      >
        <ScrollView contentContainerStyle={styles.scroll} showsVerticalScrollIndicator={false}>
          <View style={styles.hero}>
            <StatusBadge label="Live API verbunden" tone="cyan" />
            <Text style={styles.logo}>TaskPilot</Text>
            <Text style={styles.title}>Build. Ship.{"\n"}Track.</Text>
            <Text style={styles.subtitle}>
              Dein mobiles Dashboard für API-Tasks, Login-Flows und echte CRUD-Power.
            </Text>
          </View>

          <GlassCard>
            <Text style={styles.cardTitle}>Willkommen zurück 👋</Text>
            <Text style={styles.cardText}>Melde dich mit deiner TaskPilot API an.</Text>

            <View style={styles.form}>
              <AppInput
                label="E-Mail"
                placeholder="mia@test.de"
                value={email}
                autoCapitalize="none"
                keyboardType="email-address"
                onChangeText={setEmail}
              />
              <AppInput
                label="Passwort"
                placeholder="Passwort"
                value={password}
                secureTextEntry
                onChangeText={setPassword}
              />
              <AppButton title="Einloggen" onPress={handleLogin} loading={isSubmitting} />
            </View>

            <View style={styles.linkRow}>
              <Text style={styles.muted}>Noch keinen Account?</Text>
              <Link href="/register" style={styles.link}>Registrieren</Link>
            </View>
          </GlassCard>

          <Text style={styles.footer}>API: taskpilot.mia.bio · Secure Token Auth</Text>
        </ScrollView>
      </KeyboardAvoidingView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  keyboard: { flex: 1 },
  scroll: {
    flexGrow: 1,
    justifyContent: "center",
    paddingHorizontal: 24,
    paddingVertical: 42,
  },
  hero: { marginBottom: 34 },
  logo: {
    marginTop: 18,
    color: "#67e8f9",
    fontSize: 14,
    fontWeight: "900",
    letterSpacing: 4,
    textTransform: "uppercase",
  },
  title: {
    marginTop: 12,
    color: "#fff",
    fontSize: 54,
    lineHeight: 58,
    fontWeight: "900",
    letterSpacing: -2,
  },
  subtitle: {
    marginTop: 18,
    color: "#94a3b8",
    fontSize: 16,
    lineHeight: 26,
  },
  cardTitle: { color: "#fff", fontSize: 25, fontWeight: "900" },
  cardText: { marginTop: 8, color: "#94a3b8", fontSize: 15, lineHeight: 23 },
  form: { marginTop: 24, gap: 16 },
  linkRow: { marginTop: 24, flexDirection: "row", justifyContent: "center", gap: 6 },
  muted: { color: "#94a3b8", fontSize: 14 },
  link: { color: "#67e8f9", fontSize: 14, fontWeight: "900" },
  footer: { marginTop: 28, textAlign: "center", color: "#64748b", fontSize: 12 },
});
