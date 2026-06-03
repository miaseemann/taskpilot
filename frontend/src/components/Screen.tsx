import { LinearGradient } from "expo-linear-gradient";
import { ReactNode } from "react";
import { StatusBar, StyleSheet, View } from "react-native";
import { SafeAreaView } from "react-native-safe-area-context";

type ScreenProps = {
  children: ReactNode;
  padded?: boolean;
};

export function Screen({ children, padded = false }: ScreenProps) {
  return (
    <View style={styles.root}>
      <StatusBar barStyle="light-content" />

      <LinearGradient
        colors={["#020617", "#0f172a", "#111827"]}
        start={{ x: 0, y: 0 }}
        end={{ x: 1, y: 1 }}
        style={StyleSheet.absoluteFillObject}
      />

      <View style={[styles.orb, styles.orbCyan]} />
      <View style={[styles.orb, styles.orbPink]} />
      <View style={[styles.orb, styles.orbViolet]} />

      <SafeAreaView style={[styles.safe, padded && styles.padded]}>{children}</SafeAreaView>
    </View>
  );
}

const styles = StyleSheet.create({
  root: {
    flex: 1,
    backgroundColor: "#020617",
  },
  safe: {
    flex: 1,
  },
  padded: {
    paddingHorizontal: 24,
  },
  orb: {
    position: "absolute",
    width: 280,
    height: 280,
    borderRadius: 140,
    opacity: 0.22,
  },
  orbCyan: {
    top: -120,
    left: -110,
    backgroundColor: "#22d3ee",
  },
  orbPink: {
    top: 90,
    right: -130,
    backgroundColor: "#d946ef",
  },
  orbViolet: {
    bottom: -90,
    left: 20,
    backgroundColor: "#8b5cf6",
    opacity: 0.14,
  },
});
