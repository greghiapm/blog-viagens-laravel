import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const token = (name) => `rgb(var(--${name}) / <alpha-value>)`;

/** As cores vêm de variáveis em resources/css/app.css; o modo escuro só troca os valores. */
/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                fundo: token('fundo'),
                superficie: token('superficie'),
                texto: token('texto'),
                suave: token('suave'),
                linha: token('linha'),
                agua: token('agua'),
                terra: token('terra'),
                link: token('link'),
                erro: token('erro'),
                placa: '#0A6647',
                faixa: '#FFC629',
                tinta: '#14304F',
            },
            fontFamily: {
                sans: ['"Overpass Variable"', ...defaultTheme.fontFamily.sans],
                serif: ['"Literata Variable"', ...defaultTheme.fontFamily.serif],
            },
        },
    },
    plugins: [forms],
};
