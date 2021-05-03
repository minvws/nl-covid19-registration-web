module.exports = {
    future: {
        purgeLayersByDefault: true,
    },

    purge: [
        "./vendor/laravel/jetstream/**/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/css/**/*.css",
    ],

    theme: {
        colors: {
            "ro-logoblauw": "#154273",
            "ro-paars": "#42145f",
            "ro-paars-tint1": "#c6b8cf",
            "ro-paars-tint2": "#e3dce7",
            "ro-violet": "#a90061",
            "ro-violet-tint1": "#e5b2cf",
            "ro-violet-tint2": "#f2d9e7",
            "ro-robijnrood": "#ca005d ",
            "ro-robijnrood-tint1": "#efb2ce",
            "ro-robijnrood-tint2": "#f7d9e7",
            "ro-roze": "#f092cd ",
            "ro-roze-tint1": "#fadef0",
            "ro-roze-tint2": "#fdeff8",
            "ro-rood": "#d52b1e",
            "ro-rood-tint1": "#f2bfbb",
            "ro-rood-tint2": "#f9dfdd",
            "ro-oranje": "#e17000",
            "ro-oranje-tint1": "#f6d4b2",
            "ro-oranje-tint2": "#fbead9",
            "ro-donkergeel": "#ffb612",
            "ro-donkergeel-tint1": "#ffe9b7 ",
            "ro-donkergeel-tint2": "#fff4dc",
            "ro-geel": "#f9e11e",
            "ro-geel-tint1": "#fdf6bb",
            "ro-geel-tint2": "#fefbdd",
            "ro-donkerbruin": "#673327",
            "ro-donkerbruin-tint1": "#d1c1be",
            "ro-donkerbruin-tint2": "#e8e1df",
            "ro-bruin": "#94710a",
            "ro-bruin-tint1": "#dfd4b5",
            "ro-bruin-tint2": "#efeada",
            "ro-donkergroen": "#275937",
            "ro-donkergroen-tint1": "#becdc3",
            "ro-donkergroen-tint2": "#dfe6e1",
            "ro-groen": "#39870c",
            "ro-groen-tint1": "#c3dbb6 ",
            "ro-groen-tint2": "#e1eddb",
            "ro-mosgroen": "#777c00",
            "ro-mosgroen-tint1": "#d6d7b2",
            "ro-mosgroen-tint2": "#ebebd9",
            "ro-mintgroen": "#76d2b6",
            "ro-mintgroen-tint1": "#d6f1e9",
            "ro-mintgroen-tint2": "#ebf8f4",
            "ro-donkerblauw": "#01689b",
            "ro-donkerblauw-tint1": "#cce0f1",
            "ro-donkerblauw-tint2": "#e5f0f9",
            "ro-hemelblauw": "#007bc7",
            "ro-hemelblauw-tint1": "#b2d7ee",
            "ro-hemelblauw-tint2": "#d9ebf7",
            "ro-lichtblauw": "#8fcae7",
            "ro-lichtblauw-tint1": "#ddeff8",
            "ro-grijs-1": "#f3f3f3",
            "ro-grijs-2": "#e6e6e6",
            "ro-grijs-3": "#cccccc",
            "ro-grijs-4": "#b4b4b4",
            "ro-grijs-5": "#999999",
            "ro-grijs-6": "#696969",
            "ro-grijs-7": "#535353",
            wit: "#fff",
            zwart: "#000",
            transparent: "transparent",
        },

        fontFamily: {
            sans: [
                "RO Sans",
                "system-ui",
                "Calibri", // win
                "Noto Sans", // linux
                "Helvetica", // old macs
                "Arial", // potatoes
                "sans-serif",
            ],
            serif: ["RO Serif", "Cambria", "Times New Roman", "serif"],
            mono: ["Consolas", "Liberation Mono", "Menlo", "monospace"],
            icon: ["RO Icons"],
        },

        extend: {
            opacity: {
                20: "0.2",
            },
            listStyleType: {
                square: "square",
            },
            screens: {
                print: { raw: "print" },
            },
        },
    },

    variants: {
        opacity: ["responsive", "hover", "focus", "disabled"],
    },

    plugins: [require("@tailwindcss/ui")],
};
