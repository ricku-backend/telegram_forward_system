import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",

    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Light Blue Theme
                "primary-light": {
                    50: "#eff6ff",
                    100: "#dbeafe",
                    200: "#bfdbfe",
                    300: "#93c5fd",
                    400: "#60a5fa",
                    500: "#3b82f6",
                    600: "#2563eb",
                    700: "#1d4ed8",
                    800: "#1e40af",
                    900: "#1e3a8a",
                },
                // Dark Blue Theme
                "primary-dark": {
                    50: "#0c1e3d",
                    100: "#0f2847",
                    200: "#133254",
                    300: "#1a4166",
                    400: "#1e4976",
                    500: "#2563eb",
                    600: "#3b82f6",
                    700: "#60a5fa",
                    800: "#93c5fd",
                    900: "#bfdbfe",
                },
            },
            backdropBlur: {
                xs: "2px",
            },
            animation: {
                gradient: "gradient 8s linear infinite",
                "gradient-slow": "gradient 15s ease infinite",
                float: "float 6s ease-in-out infinite",
            },
            keyframes: {
                gradient: {
                    "0%, 100%": {
                        "background-size": "200% 200%",
                        "background-position": "left center",
                    },
                    "50%": {
                        "background-size": "200% 200%",
                        "background-position": "right center",
                    },
                },
                float: {
                    "0%, 100%": { transform: "translateY(0px)" },
                    "50%": { transform: "translateY(-20px)" },
                },
            },
        },
    },

    plugins: [forms],
};
