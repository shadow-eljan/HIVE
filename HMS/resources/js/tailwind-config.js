/**
 * Tailwind CSS Configuration
 * Centralized theme configuration for the HMS Platform
 * Aligned with layouts/app.blade.php (dil2 reference)
 */

export const tailwindConfig = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['DM Sans', 'ui-sans-serif', 'system-ui'],
                display: ['Cormorant Garamond', 'Georgia', 'serif'],
                serif: ['Playfair Display', 'Georgia', 'serif'],
            },
            colors: {
                'crimson': '#DC143C',
                'amber': '#FFC107',
                'amber-dark': '#F59E0B',
                'charcoal': '#1a1a1a',
                'theme-bg': '#FFFEF9',
                'theme-surface': '#FFFFFF',
                'theme-border': '#F5E6C3',
                'theme-text-primary': '#1a1a1a',
                'theme-text-secondary': '#5C4A1F',
                'theme-text-muted': '#8B7355',
                'theme-accent-bg': '#FFF3DC',
                'theme-accent-subtle': '#FFF9E6',
                'theme-accent-text': '#D97706',
            },
            backgroundImage: {
                'header-gradient': 'linear-gradient(135deg, #FFF9E6 0%, #FFF5D6 100%)',
                'accent-gradient': 'linear-gradient(135deg, #FFC107 0%, #FFB300 100%)',
            },
            boxShadow: {
                'btn-primary': '0 2px 8px rgba(255, 193, 7, 0.25)',
                'btn-primary-hover': '0 4px 12px rgba(255, 193, 7, 0.35)',
            },
            zIndex: {
                '9999': '9999',
            }
        }
    }
};

// Apply Tailwind configuration if using CDN
if (window.tailwind) {
    window.tailwind.config = tailwindConfig;
}
