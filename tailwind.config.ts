import type { Config } from "tailwindcss";

const config: Config = {
  content: ["./src/**/*.{js,ts,jsx,tsx,mdx}"],
  theme: {
    extend: {
      colors: {
        ink: "#29251f",
        paper: "#faf8f3",
        forest: "#315b43",
        leaf: "#e5efdf",
        tomato: "#d9583b",
        sand: "#eee8db",
      },
      boxShadow: { card: "0 8px 26px rgba(41, 37, 31, .07)" },
    },
  },
  plugins: [],
};

export default config;
