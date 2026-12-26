import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Botão claro/escuro. A escolha inicial é aplicada no <head>, antes de a página aparecer.
Alpine.data('tema', () => ({
    escuro: document.documentElement.classList.contains('dark'),
    trocar() {
        this.escuro = !this.escuro;
        document.documentElement.classList.toggle('dark', this.escuro);
        localStorage.setItem('tema', this.escuro ? 'escuro' : 'claro');
    },
}));

Alpine.data('compartilhar', (titulo, url) => ({
    nativo: Boolean(navigator.share),
    copiado: false,
    abrir() { navigator.share({ title: titulo, url }).catch(() => {}); },
    async copiar() {
        await navigator.clipboard.writeText(url);
        this.copiado = true;
        setTimeout(() => (this.copiado = false), 2500);
    },
}));

Alpine.data('galeria', (fotos) => ({
    fotos,
    atual: 0,
    ver(i) { this.atual = i; this.$refs.janela.showModal(); },
    mover(passo) { this.atual = (this.atual + passo + this.fotos.length) % this.fotos.length; },
}));

// O mapa das ruas só é baixado nas páginas que têm um lugar.
const mapa = document.querySelector('[data-mapa]');
if (mapa) import('./mapa').then(({ montar }) => montar(mapa));

if (document.querySelector('trix-editor')) import('./editor');

Alpine.start();
