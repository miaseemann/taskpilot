import { Link, router } from "expo-router";
import { useState } from "react";
import { Alert, KeyboardAvoidingView, Platform, ScrollView, StyleSheet, Text, View } from "react-native";

import { AppButton } from "../src/components/AppButton";
import { AppInput } from "../src/components/AppInput";
import { GlassCard } from "../src/components/GlassCard";
import { Screen } from "../src/components/Screen";
import { StatusBadge } from "../src/components/StatusBadge";
import { useAuth } from "../src/context/AuthContext";

export default function RegisterScreen() {
  const { register } = useAuth();

  const [name, setName] = useState("Mia");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("12345678");
  const [isSubmitting, setIsSubmitting] = useState(false);

  async function handleRegister() {
    try {
      setIsSubmitting(true);
      await register(name, email, password);
      router.replace("/dashboard");
    } catch (error: any) {
      const message = error?.response?.data?.message ?? "Registrierung fehlgeschlagen.";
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
            <StatusBadge label="Neuer Workspace" tone="pink" />
            <Text style={styles.logo}>Create Account</Text>
            <Text style={styles.title}>Starte dein{"\n"}Task-System.</Text>
            <Text style={styles.subtitle}>
              Registrieren, Token holen und direkt ins Dashboard springen.
            </Text>
          </View>

          <GlassCard>
            <Text style={styles.cardTitle}>Account erstellen 🚀</Text>
            <Text style={styles.cardText}>Neue User bekommen automatisch die Rolle user.</Text>

            <View style={styles.form}>
              <AppInput label="Name" placeholder="Mia" value={name} onChangeText={setName} />
              <AppInput
                label="E-Mail"
                placeholder="du@example.com"
                value={email}
                autoCapitalize="none"
                keyboardType="email-address"
                onChangeText={setEmail}
              />
              <AppInput
                label="Passwort"
                placeholder="Mindestens 8 Zeichen"
                value={password}
                secureTextEntry
                onChangeText={setPassword}
              />
              <AppButton title="Registrieren" onPress={handleRegister} loading={isSubmitting} />
            </View>

            <View style={styles.linkRow}>
              <Text style={styles.muted}>Schon registriert?</Text>
              <Link href="/login" style={styles.link}>Einloggen</Link>
            </View>
          </GlassCard>
        </ScrollView>
      </KeyboardAvoidingView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  keyboard: { flex: 1 },
  scroll: { flexGrow: 1, justifyContent: "center", paddingHorizontal: 24, paddingVertical: 42 },
  hero: { marginBottom: 30 },
  logo: { marginTop: 18, color: "#f0abfc", fontSize: 14, fontWeight: "900", letterSpacing: 4, textTransform: "uppercase" },
  title: { marginTop: 12, color: "#fff", fontSize: 50, lineHeight: 55, fontWeight: "900", letterSpacing: -2 },
  subtitle: { marginTop: 18, color: "#94a3b8", fontSize: 16, lineHeight: 26 },
  cardTitle: { color: "#fff", fontSize: 25, fontWeight: "900" },
  cardText: { marginTop: 8, color: "#94a3b8", fontSize: 15, lineHeight: 23 },
  form: { marginTop: 24, gap: 16 },
  linkRow: { marginTop: 24, flexDirection: "row", justifyContent: "center", gap: 6 },
  muted: { color: "#94a3b8", fontSize: 14 },
  link: { color: "#67e8f9", fontSize: 14, fontWeight: "900" },
});
