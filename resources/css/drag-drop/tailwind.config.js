/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        '../../views/filament/components/drag-drop.blade.php',
        '../../../src/Filament/Components/DragDrop/**/*.php',
    ],
    theme: {
        extend: {},
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
