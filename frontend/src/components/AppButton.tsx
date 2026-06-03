import { ActivityIndicator, StyleSheet, Text, TouchableOpacity } from "react-native";

type AppButtonProps = {
  title: string;
  onPress: () => void;
  loading?: boolean;
  variant?: "primary" | "secondary" | "danger";
};

export function AppButton({ title, onPress, loading = false, variant = "primary" }: AppButtonProps) {
  return (
    <TouchableOpacity
      activeOpacity={0.86}
      onPress={onPress}
      disabled={loading}
      style={[styles.button, styles[variant], loading && styles.disabled]}
    >
      {loading ? (
        <ActivityIndicator color={variant === "primary" ? "#020617" : "#fff"} />
      ) : (
        <Text style={[styles.text, variant === "primary" ? styles.textDark : styles.textLight]}>
          {title}
        </Text>
      )}
    </TouchableOpacity>
  );
}

const styles = StyleSheet.create({
  button: {
    borderRadius: 18,
    paddingVertical: 16,
    paddingHorizontal: 20,
    alignItems: "center",
    justifyContent: "center",
    shadowColor: "#22d3ee",
    shadowOpacity: 0.18,
    shadowRadius: 18,
    shadowOffset: { width: 0, height: 12 },
    elevation: 6,
  },
  primary: {
    backgroundColor: "#22d3ee",
  },
  secondary: {
    backgroundColor: "rgba(255,255,255,0.07)",
    borderWidth: 1,
    borderColor: "rgba(255,255,255,0.14)",
    shadowOpacity: 0,
  },
  danger: {
    backgroundColor: "#f43f5e",
    shadowColor: "#f43f5e",
  },
  disabled: {
    opacity: 0.7,
  },
  text: {
    fontSize: 16,
    fontWeight: "900",
  },
  textDark: {
    color: "#020617",
  },
  textLight: {
    color: "#fff",
  },
});
