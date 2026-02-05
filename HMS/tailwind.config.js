export default {
  content: ["./resources/views/**/*.blade.php", "./resources/js/**/*.js"],
  theme: {
    extend: {
      colors: {
        'hms-accent':  '#DC143C',   // Primary Accent  (Crimson)
        'hms-amber':   '#F59E0B',   // Secondary Accent (Amber Pro)
        'hms-ink':     '#1d1d1f',   // Primary Text (Obsidian)
        'hms-bg':      '#FBFBFD',   // Refined Gray Background
        'hms-surface': '#FFFFFF',   // Surface (White)
        
        // Theme Aliases for consistent naming
        'theme-bg': '#FBFBFD',
        'theme-surface': '#FFFFFF',
        'theme-border': 'rgba(0, 0, 0, 0.06)',
        'theme-text-primary': '#1d1d1f',
        'theme-text-secondary': 'rgba(29, 29, 31, 0.8)',
        'theme-text-muted': 'rgba(29, 29, 31, 0.5)',
        'theme-accent-bg': 'rgba(220, 20, 60, 0.08)',
        
        'charcoal': '#1d1d1f',
        'crimson': '#DC143C',
        'amber': '#F59E0B',
      },
      fontFamily: {
        'display': ['"Be Vietnam Pro"', 'Inter', 'sans-serif'],
        'body': ['"Be Vietnam Pro"', 'Inter', 'sans-serif'],
      },
      backgroundImage: {
        'accent-gradient': 'linear-gradient(135deg, #DC143C 0%, #F59E0B 100%)',
        'amber-gradient': 'linear-gradient(135deg, #F59E0B 0%, #D97706 100%)',
      },
      boxShadow: {
        'btn-primary': '0 4px 14px 0 rgba(220, 20, 60, 0.39)',
        'premium': '0 12px 40px -12px rgba(0, 0, 0, 0.08)',
        'soft': '0 2px 12px -2px rgba(0, 0, 0, 0.04)',
      },
      borderRadius: {
        '2xl+': '1.25rem',
        '3xl': '1.5rem',
      }
    },
  },
  plugins: [],
};
