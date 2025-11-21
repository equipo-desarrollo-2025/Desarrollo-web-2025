/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        // Rutas de Laravel
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./storage/framework/views/*.php",

        // Flowbite
        "./node_modules/flowbite/**/*.js",

        // Alpine.js (si lo usas)
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php"
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    '50': '#f0f9ff',
                    '100': '#e0f2fe',
                    '500': '#3b82f6', // Azul Tailwind por defecto
                    '600': '#2563eb',
                },
        },
    },

    plugins: [
        require('flowbite/plugin'),
        require('@tailwindcss/forms'), // Para estilos de formularios
        require('@tailwindcss/typography'), // Para contenido enriquecido
    ],


  darkMode: 'class', // ✅ Obligatorio para activar manualmente el modo oscuro


    // Importante para compatibilidad con Laravel
    corePlugins: {
        aspectRatio: false, // Desactiva si no usas @tailwindcss/aspect-ratio
    }
    
}
}




