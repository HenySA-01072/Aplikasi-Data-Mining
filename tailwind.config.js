export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
           backdropBlur: {
                 xl: '20px',
            },
            backgroundImage: {
                'login-gradient': 'linear-gradient(135deg, #8B1538 0%, #5a0f28 100%)',
                'btn-gradient': 'linear-gradient(135deg, #D91E63 0%, #C2185B 100%)',
                'btn-gradient-hover': 'linear-gradient(135deg, #E91E63 0%, #D91E63 100%)',
            },
            boxShadow: {
                'login': '0 20px 60px rgba(0,0,0,0.3)',
                'btn': '0 8px 20px rgba(217, 30, 99, 0.4)',
                'btn-hover': '0 12px 28px rgba(217, 30, 99, 0.5)',
            },
            animation: {
                'slide-in': 'slideIn 0.6s ease-out both',
                'slide-in-delay': 'slideIn 0.6s ease-out 0.1s both',
            },
            keyframes: {
                slideIn: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                }
            }
        },
    },
    plugins: [],
}