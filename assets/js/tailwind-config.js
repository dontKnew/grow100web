tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
            colors: {
                brand: {
                    yellow: '#FACC15',
                    yellowHover: '#EAB308',
                    yellowLight: '#FEF9C3',
                    charcoal: '#1F2937',
                    deepDark: '#111827',
                    slateDark: '#374151',
                    whatsapp: '#25D366',
                    whatsappDark: '#1EBE5D',
                },
            },
            boxShadow: {
                soft: '0 10px 40px -10px rgba(31, 41, 55, 0.08)',
                'yellow-glow': '0 10px 30px -5px rgba(250, 204, 21, 0.45)',
                'whatsapp-glow': '0 10px 25px -5px rgba(37, 211, 102, 0.45)',
            },
        },
    },
};
