import preset from "../../../../vendor/filament/filament/tailwind.config.preset";

export default {
    presets: [preset],
    content: [
        "./app/Filament/**/*.php",
        "./resources/views/filament/**/*.blade.php",
        "./vendor/filament/**/*.blade.php",
    ],
    theme: {
        extend: {
            colors: {
                custom: {
                    sidebar: "#1e293b", // slate-800
                    sidebarHover: "#334155", // slate-700
                },
            },
        },
    },
};
