import { StyleSheet, Text, View } from "react-native";

export function StatusBadge({ label, tone = "cyan" }: { label: string; tone?: "cyan" | "green" | "pink" | "amber" }) {
  return (
    <View style={[styles.badge, styles[tone]]}>
      <Text style={styles.text}>{label}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  badge: {
    alignSelf: "flex-start",
    borderRadius: 999,
    paddingHorizontal: 12,
    paddingVertical: 7,
  },
  cyan: { backgroundColor: "rgba(34,211,238,0.18)" },
  green: { backgroundColor: "rgba(52,211,153,0.18)" },
  pink: { backgroundColor: "rgba(217,70,239,0.18)" },
  amber: { backgroundColor: "rgba(251,191,36,0.18)" },
  text: {
    color: "#e0f2fe",
    fontSize: 12,
    fontWeight: "900",
    letterSpacing: 0.8,
    textTransform: "uppercase",
  },
});
