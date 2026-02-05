/**
 * Tailwind CSS Configuration
 * Centralized theme configuration for the HMS Platform
 */

export const tailwindConfig = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
            colors: {
                'crimson': '#DC142C',
                'amber': '#FFC007',
                'charcoal': '#333333',
                'jack-grey': '#EFEFEF',
            }
        }
    }
};

// Apply Tailwind configuration if using CDN
if (window.tailwind) {
    window.tailwind.config = tailwindConfig;
}
