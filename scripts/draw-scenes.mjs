// Desenha as ilustrações dos posts de exemplo em database/seeders/images.
// Uso: node scripts/draw-scenes.mjs (precisa do pacote playwright)
import { createRequire } from 'node:module';
import { mkdirSync } from 'node:fs';
const { chromium } = createRequire(import.meta.url)('playwright');

const W = 1600, H = 1200;
const rng = (seed) => () => ((seed = (seed * 16807) % 2147483647) / 2147483647);
const poly = (pts, fill, extra = '') => `<path d="M${pts.map((p) => p.map((n) => n.toFixed(1)).join(' ')).join('L')}Z" fill="${fill}" ${extra}/>`;
const rect = (x, y, w, h, fill, extra = '') => `<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="${fill}" ${extra}/>`;
const circle = (x, y, r, fill, extra = '') => `<circle cx="${x}" cy="${y}" r="${r}" fill="${fill}" ${extra}/>`;

// Horas do dia: céu (de cima para baixo) e sol
const HOURS = {
    dia: { sky: ['#4FB3DC', '#7CC8E4', '#A9DCEC', '#D3EEF3'], sun: '#FFF6D6' },
    tarde: { sky: ['#2F7FA8', '#79B7C4', '#F3C98B', '#F9A65A'], sun: '#FFE9A8' },
    poente: { sky: ['#3B3F78', '#8A4E86', '#E0705F', '#FBB15C'], sun: '#FFDF7E' },
    manha: { sky: ['#8CCBDD', '#B9DFE2', '#F6E3C1', '#FBD3B0'], sun: '#FFFFFF' },
    noite: { sky: ['#0E2147', '#17335F', '#25507D', '#3F7596'], sun: '#F4F0DA' },
};
function sky(hour, sx, sy, horizon = 760, r = 90) {
    const { sky: c, sun } = HOURS[hour], b = horizon / 4;
    const wave = (y, i) => `M0 ${y}C${W * .25} ${y - 40 + i * 12} ${W * .6} ${y + 46} ${W} ${y - 14}V${H}H0Z`;
    return rect(0, 0, W, H, c[0]) + c.slice(1).map((f, i) => `<path d="${wave(b * (i + 1), i)}" fill="${f}"/>`).join('') + circle(sx, sy, r * 1.7, sun, 'opacity=".25"') + circle(sx, sy, r, sun);
}
const hills = (r, y, amp, fill, step = 200) => {
    let d = `M0 ${y}`; let x = 0;
    while (x < W) { const n = x + step * (.7 + r() * .7); const py = y + (r() - .5) * amp; d += `S${(x + n) / 2} ${py - amp * r() * .5} ${n} ${py}`; x = n; }
    return `<path d="${d}V${H}H0Z" fill="${fill}"/>`;
};
function mesa(r, x, w, top, base, fill, shade) {
    const s = w * .16;
    const pts = [[x - s, base], [x + s * .1, top + (base - top) * .42], [x + s * .3, top + 14], [x + s * .5, top], [x + w * .5, top + 8 * r()], [x + w - s * .5, top], [x + w - s * .2, top + 22], [x + w, top + (base - top) * .4], [x + w + s * 1.4, base]];
    let o = poly(pts, fill) + poly([[x + w * .62, top + 4], [x + w - s * .5, top], [x + w - s * .2, top + 22], [x + w, top + (base - top) * .4], [x + w + s * 1.4, base], [x + w * .74, base]], shade);
    for (let i = 0; i < 5; i++) { const px = x + w * (.12 + i * .11); o += poly([[px, top + 26], [px + 9, top + 26], [px + 16 + r() * 14, top + (base - top) * (.35 + r() * .2)]], shade, 'opacity=".55"'); }
    return o;
}
const palm = (x, y, h, c, trunk = '#4A3B2F') => {
    let o = `<path d="M${x} ${y}q${h * .05} ${-h * .5} 0 ${-h}" stroke="${trunk}" stroke-width="${h * .045}" fill="none"/>`;
    for (let a = -190; a <= 10; a += 25) { const t = a * Math.PI / 180, L = h * .38; const ex = x + Math.cos(t) * L, ey = y - h + Math.sin(t) * L + L * .32; o += `<path d="M${x} ${y - h}Q${x + Math.cos(t) * L * .7} ${y - h + Math.sin(t) * L * .9 - 6} ${ex} ${ey}Q${x + Math.cos(t) * L * .5} ${y - h + Math.sin(t) * L * .5 + 10} ${x} ${y - h}" fill="${c}"/>`; }
    return o;
};
const cactus = (x, y, h, c) => `<g stroke="${c}" stroke-width="${h * .15}" stroke-linecap="round" fill="none"><path d="M${x} ${y}V${y - h}"/><path d="M${x} ${y - h * .35}h${h * .28}v${-h * .32}"/><path d="M${x} ${y - h * .5}h${-h * .26}v${-h * .25}"/></g>`;
const araucaria = (x, y, h, c) => { let o = rect(x - h * .025, y - h, h * .05, h, '#3F342C'); for (const [t, w] of [[.62, .3], [.76, .38], [.9, .44]]) o += `<path d="M${x - h * w} ${y - h * t - h * .1}Q${x} ${y - h * t + h * .1} ${x + h * w} ${y - h * t - h * .1}Q${x} ${y - h * t - h * .06} ${x - h * w} ${y - h * t - h * .1}" fill="${c}"/>`; return o; };
const canoe = (x, y, s, c = '#B3392F') => `<path d="M${x} ${y}q${s * .5} ${s * .26} ${s} 0l${-s * .1} ${s * .17}q${-s * .4} ${s * .08} ${-s * .8} 0Z" fill="${c}"/><path d="M${x + s * .06} ${y + s * .05}q${s * .44} ${s * .2} ${s * .88} 0" stroke="#FFE9B8" stroke-width="${s * .025}" fill="none"/>`;
const ripples = (r, y0, y1, c, n = 26) => Array.from({ length: n }, () => { const y = y0 + r() * (y1 - y0), w = 40 + r() * 190 * (y - y0 + 60) / (y1 - y0); return `<path d="M${r() * W} ${y}h${w}" stroke="${c}" stroke-width="${3 + 5 * (y - y0) / (y1 - y0)}" stroke-linecap="round" opacity=".55"/>`; }).join('');
const tufts = (r, y0, y1, c, n = 60) => Array.from({ length: n }, () => { const x = r() * W, y = y0 + r() * (y1 - y0), s = 14 + 34 * (y - y0) / (y1 - y0 + 1); return `<path d="M${x} ${y}l${-s * .5} ${-s}M${x} ${y}v${-s * 1.2}M${x} ${y}l${s * .5} ${-s}" stroke="${c}" stroke-width="${s * .13}" stroke-linecap="round"/>`; }).join('');
function house(x, y, w, h, wall, trim, door = trim) {
    let o = poly([[x - 12, y - h], [x + w * .1, y - h - h * .24], [x + w * .9, y - h - h * .24], [x + w + 12, y - h]], '#A9482F') + rect(x, y - h, w, h, wall) + rect(x, y - h, w, h * .05, trim) + rect(x, y - h * .07, w, h * .07, trim, 'opacity=".7"');
    const n = Math.max(2, Math.round(w / 85)), g = w / n;
    for (const floor of h > w * 1 ? [.62, .12] : [.3]) for (let i = 0; i < n; i++) {
        const isDoor = floor < .5 && i % 2 === 0, ww = g * .44, wh = isDoor ? h * (floor === .12 ? .32 : .52) : h * .24, wx = x + g * i + g * .28, wy = isDoor ? y - wh : y - h * floor - wh;
        o += rect(wx - 6, wy - 6, ww + 12, wh + (isDoor ? 6 : 12), trim, `rx="${ww * .3}"`) + rect(wx, wy, ww, wh, isDoor ? door : '#23405A', `rx="${ww * .25}"`) + (isDoor ? rect(wx + ww / 2 - 2, wy, 4, wh, '#00000033') : rect(wx, wy + wh / 2 - 2, ww, 4, trim) + rect(wx + ww / 2 - 2, wy, 4, wh, trim));
    }
    return o;
}
const church = (x, y, s, wall = '#FBF6E9', trim = '#D9A441') => {
    const tower = (tx) => rect(tx, y - s * 1.3, s * .3, s * 1.3, wall) + `<path d="M${tx - s * .03} ${y - s * 1.3}q${s * .18} ${-s * .42} ${s * .36} 0Z" fill="${trim}"/>` + rect(tx + s * .1, y - s * 1.16, s * .1, s * .2, '#23405A', `rx="${s * .05}"`) + rect(tx, y - s * .9, s * .3, s * .03, trim) + rect(tx + s * .14, y - s * 1.62, s * .02, s * .16, trim);
    return rect(x + s * .25, y - s * .95, s * .7, s * .95, wall) + `<path d="M${x + s * .28} ${y - s * .94}q${s * .1} ${-s * .06} ${s * .14} ${-s * .2}q${s * .18} ${-s * .2} ${s * .36} 0q${s * .04} ${s * .14} ${s * .14} ${s * .2}Z" fill="${wall}" stroke="${trim}" stroke-width="${s * .025}"/>` + tower(x) + tower(x + s * .9) + rect(x + s * .5, y - s * .44, s * .2, s * .44, '#2E6B52', `rx="${s * .06}"`) + circle(x + s * .6, y - s * .68, s * .075, '#23405A', `stroke="${trim}" stroke-width="${s * .02}"`) + rect(x + s * .25, y - s * .52, s * .7, s * .025, trim);
};
const waterfall = (x, y0, y1, w) => poly([[x, y0], [x + w, y0], [x + w * 1.5, y1], [x - w * .5, y1]], '#EAF7F9') + [.2, .5, .8].map((t) => `<path d="M${x + w * t} ${y0}L${x + w * (t * 2 - .5)} ${y1}" stroke="#A9D5DF" stroke-width="${w * .08}"/>`).join('') + `<ellipse cx="${x + w * .5}" cy="${y1}" rx="${w * 1.5}" ry="${w * .3}" fill="#fff" opacity=".8"/>`;

const SCENES = {
    lencois(v, r) {
        const hour = ['dia', 'manha', 'poente', 'tarde'][v], [lit, sh, lag] = v === 2 ? ['#F6C9A0', '#C4826F', '#4E5E97'] : v === 3 ? ['#FFE9C2', '#E0B78B', '#2C8CA3'] : ['#FFFDF4', '#D9DDDA', '#25A6B8'];
        let o = sky(hour, [1230, 340, 820, 1100][v], [230, 260, 470, 380][v], 620);
        // Cada duna tem uma crista: lado do sol claro, lado oposto na sombra.
        const dune = (y, px, amp) => `<path d="M-20 ${y + amp}C${px * .5} ${y + amp * .6} ${px * .8} ${y - amp * .2} ${px} ${y - amp * .5}C${px + (W - px) * .3} ${y} ${px + (W - px) * .6} ${y + amp * .9} ${W + 20} ${y + amp * .6}V${H}H-20Z" fill="${lit}"/><path d="M${px} ${y - amp * .5}C${px + (W - px) * .3} ${y} ${px + (W - px) * .6} ${y + amp * .9} ${W + 20} ${y + amp * .6}V${y + amp * 1.5}C${px + (W - px) * .55} ${y + amp * 1.7} ${px + (W - px) * .2} ${y + amp * 1.2} ${px} ${y - amp * .5}Z" fill="${sh}"/>`;
        const pool = (x, y, w, h) => `<path d="M${x} ${y}C${x + w * .15} ${y - h * .7} ${x + w * .45} ${y - h * .2} ${x + w * .62} ${y - h * .55}S${x + w * 1.02} ${y - h * .3} ${x + w} ${y + h * .05}S${x + w * .7} ${y + h * .3} ${x + w * .5} ${y + h * .42}S${x - w * .04} ${y + h * .5} ${x} ${y}Z" fill="${lag}"/><path d="M${x + w * .2} ${y}h${w * .22}M${x + w * .5} ${y + h * .12}h${w * .3}" stroke="#fff" stroke-width="${h * .05}" stroke-linecap="round" opacity=".55"/>`;
        const f = v % 2 ? (x, w) => W - x - w : (x) => x, crest = (x) => (v % 2 ? W - x : x);
        o += dune(600, crest(380), 70) + dune(660, crest(1080), 90) + pool(f(180, 420), 770, 420, 80) + dune(790, crest(640 + v * 40), 90);
        o += pool(f(820, 640), 930, 640, 130) + pool(f(-120, 560), 1010, 560, 130) + dune(1080, crest(760 - v * 30), 110) + (v === 1 ? pool(140, 1140, 420, 70) : '');
        return o;
    },
    diamantina(v, r) {
        const hour = ['tarde', 'dia', 'manha', 'poente'][v];
        let o = sky(hour, [420, 1300, 300, 1000][v], [330, 220, 280, 430][v], 700);
        const [a, b, c] = v === 3 ? ['#6E4A78', '#553A66', '#3D2C52'] : ['#7FA7A5', '#5B8A84', '#43706B'];
        o += mesa(r, 80 + v * 60, 420, 470, 860, a, b) + mesa(r, 980 - v * 50, 520, 420, 880, a, b) + mesa(r, 520 + v * 40, 340, 540, 880, b, c);
        o += hills(r, 820, 60, v === 3 ? '#3E3558' : '#4F8A5B') + hills(r, 910, 80, v === 3 ? '#2F2A4B' : '#357048');
        if (v === 1) o += mesa(r, 420, 900, 250, 1040, '#B8694B', '#8E4937') + waterfall(850, 262, 1010, 60) + hills(r, 1030, 60, '#2A5F3F');
        o += hills(r, 1040, 90, v === 3 ? '#1F1D3A' : '#22523A') + tufts(r, 1040, 1190, v === 3 ? '#3D3764' : '#3E7C50');
        return o + (v === 2 ? `<path d="M900 1200q-60 -90 40 -130q90 -40 10 -90" stroke="#E9C58C" stroke-width="34" fill="none" stroke-linecap="round"/>` : '');
    },
    jalapao(v, r) {
        const hour = ['poente', 'dia', 'tarde', 'manha'][v];
        let o = sky(hour, [1150, 300, 500, 1200][v], [450, 230, 380, 300][v], 740);
        o += mesa(r, 60, 640, 520, 860, '#A65A43', '#7C3F36') + mesa(r, 1000, 460, 580, 860, '#A65A43', '#7C3F36') + hills(r, 800, 40, '#8C8A43');
        if (v === 1) { o += hills(r, 860, 30, '#3F7A4A') + `<ellipse cx="800" cy="1010" rx="560" ry="150" fill="#F3E3B8"/><ellipse cx="800" cy="1000" rx="480" ry="118" fill="#27B3C4"/><ellipse cx="800" cy="985" rx="250" ry="56" fill="#8FE3E4"/>`; for (const x of [150, 270, 1350, 1480]) o += palm(x, 1010 + r() * 60, 380 + r() * 90, '#2C6B42'); return o; }
        if (v === 2) { o += `<path d="M0 860H${W}V${H}H0Z" fill="#B99A4B"/>` + poly([[770, 850], [830, 850], [1250, H], [350, H]], '#D4713E') + poly([[770, 850], [785, 850], [520, H], [350, H]], '#B5572F'); o += tufts(r, 900, 1190, '#7C7A35', 90); return o + palm(1330, 1000, 420, '#4D7A3B') + palm(180, 960, 330, '#4D7A3B'); }
        o += `<path d="M-10 1010C300 960 520 820 830 800C1100 850 1300 960 ${W + 10} 930V${H}H-10Z" fill="#F0A04B"/><path d="M830 800C1100 850 1300 960 ${W + 10} 930V${H}H1080C1000 1080 780 960 830 800Z" fill="#CB6F38"/>`;
        return o + `<path d="M-10 1130q420 -110 900 70H-10Z" fill="#3F7A4A"/>` + palm(170, 1130, 390, '#2C6B42') + palm(330, 1160, 300, '#357A49') + (v === 3 ? palm(1420, 1180, 430, '#2C6B42') : '');
    },
    ouropreto(v, r) {
        const hour = ['manha', 'dia', 'poente', 'tarde'][v];
        let o = sky(hour, [1300, 280, 1180, 380][v], [240, 200, 360, 300][v], 640) + hills(r, 560, 120, '#7BA08B') + hills(r, 650, 100, '#5D8A70');
        const walls = ['#FBF6E9', '#F7E3B0', '#F2C9B5', '#CFE3E6', '#FBF6E9', '#E9DDF0'], trims = ['#2B6CA3', '#A3392F', '#2E6B52', '#D9A441', '#7A3E62'];
        const row = (y, h, n, off) => { let x = off, s = ''; for (let i = 0; i < n; i++) { const w = h * (.95 + r() * .75); s += house(x, y + Math.sin(i + v) * 16, w, h * (.9 + r() * .25), walls[Math.floor(r() * 6)], trims[Math.floor(r() * 5)]); x += w + 6; } return s; };
        if (v === 1) return o + `<path d="M0 960H${W}V${H}H0Z" fill="#9C9384"/>` + row(980, 270, 3, -40) + church(560, 980, 480) + row(980, 260, 3, 1190) + ripples(r, 1010, 1190, '#7E7568', 40);
        o += church(v === 2 ? 1000 : 640, 640, 190) + row(760, 100, 14, -30) + hills(r, 780, 30, '#4B7A5C') + row(900, 150, 10, -70) + hills(r, 920, 30, '#3F6B4E');
        return o + row(1130, 240, 7, -90) + `<path d="M0 1120Q800 1090 ${W} 1130V${H}H0Z" fill="#8C8476"/>`;
    },
    canion(v, r) {
        const hour = ['dia', 'tarde', 'manha', 'poente'][v];
        let o = sky(hour, [800, 1080, 620, 760][v], [240, 300, 260, 400][v], 640) + hills(r, 640, 50, '#8DB4A4');
        const [g1, k1, k2] = [['#4E8A4E', '#8B8577', '#6B665C'], ['#7A8B3F', '#A07C5C', '#7D5C45'], ['#5E9A6A', '#98A09A', '#77807C'], ['#41533F', '#6E4E55', '#503A48']][v];
        const gap = [250, 420, 330, 200][v], m = 800 + [0, -120, 140, 60][v];
        o += poly([[m - gap * .5, 700], [m + gap * .5, 700], [m + gap * .3, H], [m - gap * .3, H]], '#2E5D49');
        const wall = (dir) => { const e = dir < 0 ? -10 : W + 10, x0 = m + dir * gap * .6; let s = poly([[e, 660], [m + dir * gap * 1.6, 650], [x0 + dir * 60, 690], [x0, 760], [x0 - dir * 30, 960], [m + dir * 40, H], [e, H]], k1); for (let i = 0; i < 9; i++) { const x = x0 + dir * (50 + i * 85); s += poly([[x, 740 - i * 4], [x + dir * 34, 740], [x + dir * (20 - 18 * r()), H], [x - dir * 26, H]], k2, 'opacity=".75"'); } return s + poly([[e, 640], [m + dir * gap * 1.7, 628], [x0 + dir * 40, 672], [x0 - dir * 4, 748], [x0 + dir * 90, 738], [e, 770]], g1); };
        o += wall(-1) + wall(1);
        if (v !== 3) o += waterfall(m + gap * .85, 742, 1130, 34);
        o += `<path d="M${m - 420} 1130q200 -70 420 -10q240 -60 460 30V${H}H${m - 420}Z" fill="#fff" opacity=".6"/>`;
        for (const [x, h] of [[120, 330], [260, 250], [1430, 360], [1300, 240]]) o += araucaria(x, 690, h, '#24523B');
        return o;
    },
    alter(v, r) {
        const hour = ['tarde', 'dia', 'poente', 'manha'][v], water = ['#2F8FA8', '#23A0B5', '#7A4A7C', '#5DB3BE'][v];
        let o = sky(hour, [1150, 380, 800, 1220][v], [360, 210, 520, 260][v], 640) + `<path d="M0 620Q300 560 520 600T1050 590T${W} 610V720H0Z" fill="#2F6B4C"/>` + rect(0, 680, W, 520, water) + ripples(r, 700, 1180, '#ffffff');
        const sand = v === 2 ? '#E8B48C' : '#FBF1D9';
        o += v % 2 ? `<path d="M0 1010Q520 900 ${W} 1040V${H}H0Z" fill="${sand}"/>` : `<path d="M${W} 760Q1000 770 640 850T260 960Q700 1000 900 1080T1100 ${H}H${W}Z" fill="${sand}"/>`;
        o += v % 2 ? canoe(980, 850, 330) + canoe(1250, 780, 190, '#E3A72F') : canoe(170, 1020, 360) + canoe(420, 800, 170, '#2C7C62');
        const hut = (x, y, s) => rect(x - s * .4, y - s * .6, s * .05, s * .6, '#6B4B33') + rect(x + s * .35, y - s * .6, s * .05, s * .6, '#6B4B33') + poly([[x - s * .62, y - s * .5], [x, y - s * 1.05], [x + s * .62, y - s * .5]], '#C7924B') + poly([[x, y - s * 1.05], [x + s * .62, y - s * .5], [x + s * .1, y - s * .5]], '#A37235');
        return o + (v % 2 ? hut(300, 1070, 220) + palm(90, 1090, 480, '#2A6243') : hut(1250, 960, 240) + hut(1000, 930, 150) + palm(1480, 980, 520, '#2A6243'));
    },
    bonito(v, r) {
        if (v === 2) { let o = sky('dia', 1250, 230, 560) + hills(r, 520, 80, '#4F8F58') + hills(r, 640, 90, '#2F6E46') + waterfall(360, 640, 880, 160) + waterfall(760, 650, 890, 220) + waterfall(1200, 645, 880, 130); return o + rect(0, 870, W, 330, '#1FA6B0') + ripples(r, 890, 1180, '#D7F6F2') + `<path d="M0 1080q220 -60 420 120H0Z" fill="#23583A"/>` + palm(130, 1140, 420, '#23583A'); }
        const top = ['#5FD0D3', '#49BFD0', '', '#77D9C9'][v], mid = ['#2AA9B8', '#2292B4', '', '#35B39F'][v], deep = ['#177C93', '#155F8C', '', '#177B74'][v];
        let o = rect(0, 0, W, H, mid) + `<path d="M0 0H${W}V210Q1200 150 800 230T0 190Z" fill="${top}"/><path d="M0 760Q500 700 900 780T${W} 740V${H}H0Z" fill="${deep}"/>`;
        for (let i = 0; i < 6; i++) { const x = 140 + i * 260 + r() * 80; o += poly([[x, 0], [x + 70, 0], [x - 130, 900], [x - 300, 900]], '#fff', 'opacity=".1"'); }
        o += `<path d="M0 1040Q400 960 820 1050T${W} 1010V${H}H0Z" fill="#E9DDB4"/>`;
        for (let i = 0; i < 26; i++) { const x = r() * W, h = 120 + r() * 300, c = ['#1F6E4B', '#2F8F55', '#6DB04E'][i % 3]; o += `<path d="M${x} 1090q${-50 - r() * 30} ${-h * .5} 0 ${-h}q${60} ${h * .5} 22 ${h}Z" fill="${c}"/>`; }
        const fish = (x, y, s, c, d = 1) => `<g transform="translate(${x} ${y}) scale(${s * d} ${s})"><path d="M-60 0Q0 -52 74 0Q0 52 -60 0Z" fill="${c}"/><path d="M-50 0l-46 -34q12 34 0 68Z" fill="#D9582F"/><path d="M-20 -30q20 -34 44 -6Z" fill="#D9582F"/><circle cx="46" cy="-8" r="6" fill="#14304F"/><path d="M-44 0H34" stroke="#fff" stroke-width="5" opacity=".45"/></g>`;
        for (let i = 0; i < 11; i++) o += fish(150 + r() * 1300, 320 + r() * 520, .7 + r() * 1.1, ['#F2C14E', '#DDE7E4', '#F0A04B'][i % 3], v === 1 ? -1 : 1);
        return o;
    },
    capivara(v, r) {
        if (v === 2) { let o = rect(0, 0, W, H, '#D88A58') + `<path d="M0 0H${W}V170Q1100 260 700 190T0 260Z" fill="#B9673F"/><path d="M0 1010Q600 940 ${W} 1030V${H}H0Z" fill="#B9673F"/>`; for (let i = 0; i < 9; i++) o += `<path d="M0 ${300 + i * 80}q500 ${r() * 60 - 30} ${W} ${r() * 40}" stroke="#C97A4B" stroke-width="${8 + r() * 14}" fill="none"/>`; const man = (x, y, s, a) => `<g transform="translate(${x} ${y}) scale(${s})" stroke="#7E1F1B" stroke-width="13" stroke-linecap="round" fill="none"><circle cx="0" cy="-66" r="13" fill="#7E1F1B"/><path d="M0 -46V10M0 10L-26 60M0 10L30 54M0 -30L${-40 * a} -60M0 -30L42 ${-30 * a - 26}"/></g>`; const deer = (x, y, s) => `<g transform="translate(${x} ${y}) scale(${s})" stroke="#7E1F1B" stroke-width="12" stroke-linecap="round" fill="none"><path d="M-70 -20Q0 -60 70 -22Q0 20 -70 -20Z" fill="#8E2A22"/><path d="M-52 -10L-66 60M-34 0L-30 62M40 0L34 62M56 -12L76 58M66 -28L96 -78M96 -78l30 10M92 -80l-12 -40M98 -80l18 -38"/></g>`; for (let i = 0; i < 6; i++) o += man(230 + i * 105, 520 + (i % 2) * 24, 1.1, i % 2 ? 1 : .4); return o + deer(1050, 480, 1.7) + deer(1330, 620, 1.2) + deer(480, 830, 1.5) + man(820, 830, 1.5, 1) + man(980, 850, 1.3, .3) + deer(1230, 860, 1.4); }
        const hour = ['dia', 'tarde', '', 'poente'][v];
        let o = sky(hour, [1280, 420, 0, 800][v], [240, 330, 0, 480][v], 700) + hills(r, 720, 60, '#8E9A5B') + hills(r, 790, 50, '#6F8347');
        const [k, s, l] = v === 3 ? ['#7B3B3F', '#57293A', '#9A4E47'] : ['#C9693F', '#9C4630', '#E08A55'];
        if (v === 1) for (let i = 0; i < 7; i++) { const x = 40 + i * 225, t = 400 + r() * 200; o += `<path d="M${x} 960V${t + 90}Q${x + 100} ${t - 70} ${x + 200} ${t + 90}V960Z" fill="${k}"/><path d="M${x + 110} 960V${t + 10}Q${x + 180} ${t + 20} ${x + 200} ${t + 90}V960Z" fill="${s}"/>` + [.3, .55, .8].map((q) => `<path d="M${x + 6} ${t + (960 - t) * q}q95 24 188 0" stroke="${l}" stroke-width="12" fill="none"/>`).join(''); }
        else o += `<path d="M260 1000L330 560Q360 330 640 300Q1010 240 1230 400Q1330 480 1310 1000H1080Q1100 700 1010 620Q860 520 690 610Q580 690 560 1000Z" fill="${k}"/><path d="M1230 400Q1330 480 1310 1000H1080Q1100 700 1010 620Q1170 560 1230 400Z" fill="${s}"/><path d="M350 520Q640 440 1200 450M330 620Q430 580 560 600" stroke="${l}" stroke-width="16" fill="none" stroke-linecap="round"/>`;
        o += `<path d="M0 980Q500 920 ${W} 990V${H}H0Z" fill="#B9A055"/>` + tufts(r, 1000, 1190, '#7E7F3B', 70);
        return o + cactus(150, 1090, 300, '#2F6B4C') + cactus(1450, 1130, 380, '#2F6B4C') + cactus(1330, 1060, 180, '#3E7C56');
    },
    paraty(v, r) {
        let o = sky('manha', 1200, 230, 560) + hills(r, 420, 160, '#4F8F6A') + hills(r, 540, 110, '#357356');
        const t = ['#2B6CA3', '#D9A441', '#A3392F', '#2E6B52', '#2B6CA3']; let x = -30; t.forEach((c, i) => { const w = 300 + r() * 90; o += house(x, 860, w, i % 2 ? 400 : 270, '#FBF8EF', c); x += w; });
        return o + rect(0, 860, W, 340, '#6FA9B8') + ripples(r, 880, 1180, '#fff', 30) + canoe(300, 1000, 420, '#2B6CA3') + canoe(980, 930, 260, '#D9A441');
    },
};

mkdirSync('database/seeders/images', { recursive: true });
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: W, height: H } });
const shot = async (body, path, w = W, h = H) => {
    await page.setViewportSize({ width: w, height: h });
    await page.setContent(`<body style="margin:0">${body}`);
    await page.screenshot(path.endsWith('.png') ? { path } : { path, type: 'jpeg', quality: 88 });
};
let seed = 11;
for (const [name, draw] of Object.entries(SCENES)) {
    for (let v = 0; v < (name === 'paraty' ? 1 : 4); v++) {
        await shot(`<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}">${draw(v, rng(seed += 7919))}</svg>`, `database/seeders/images/${name}-${v}.jpg`);
    }
}
// Cartão padrão das redes sociais
await shot(`<svg width="1200" height="630" viewBox="0 190 1600 840" preserveAspectRatio="none">${SCENES.diamantina(0, rng(7930 + 7919 * 4))}</svg>`, 'public/social.png', 1200, 630);
await browser.close();
