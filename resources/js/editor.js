import 'trix/dist/trix.css';
import Trix from 'trix';

Object.assign(Trix.config.lang, {
    bold: 'Negrito', italic: 'Itálico', strike: 'Riscado', link: 'Link', heading1: 'Subtítulo', quote: 'Citação',
    code: 'Código', bullets: 'Lista', numbers: 'Lista numerada', outdent: 'Diminuir recuo', indent: 'Aumentar recuo',
    undo: 'Desfazer', redo: 'Refazer', url: 'Endereço', urlPlaceholder: 'Cole o endereço', unlink: 'Tirar link',
});

// Fotos entram pela galeria do post, que redimensiona; o editor não recebe arquivos.
document.addEventListener('trix-file-accept', (e) => e.preventDefault());
