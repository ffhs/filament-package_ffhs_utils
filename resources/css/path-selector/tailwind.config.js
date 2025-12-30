/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        '../../views/filament/components/path-selector.blade.php',
        '../../../src/Filament/Components/PathSelector.php',
    ],
    theme: {
        extend: {},
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
