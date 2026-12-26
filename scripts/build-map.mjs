// Gera resources/data/brasil.json a partir de um GeoJSON dos estados.
// Uso: node scripts/build-map.mjs estados.geojson
import { readFileSync, writeFileSync } from 'node:fs';

const WEST = -74.2, NORTH = 5.6, SCALE = 20, TOLERANCE = 1.1;
const project = ([lng, lat]) => [(lng - WEST) * SCALE, (NORTH - lat) * SCALE];

function simplify(points, tol) {
    if (points.length < 3) return points;
    const [a, b] = [points[0], points.at(-1)];
    let max = 0, at = 0;
    for (let i = 1; i < points.length - 1; i++) {
        const [dx, dy] = [b[0] - a[0], b[1] - a[1]];
        const len = Math.hypot(dx, dy);
        const p = points[i];
        const d = len ? Math.abs(dy * p[0] - dx * p[1] + b[0] * a[1] - b[1] * a[0]) / len : Math.hypot(p[0] - a[0], p[1] - a[1]);
        if (d > max) [max, at] = [d, i];
    }
    if (max <= tol) return [a, b];
    return [...simplify(points.slice(0, at + 1), tol).slice(0, -1), ...simplify(points.slice(at), tol)];
}

const area = (r) => Math.abs(r.reduce((s, p, i) => { const q = r[(i + 1) % r.length]; return s + p[0] * q[1] - q[0] * p[1]; }, 0) / 2);
const geo = JSON.parse(readFileSync(process.argv[2], 'utf8'));
const states = geo.features.map(({ properties, geometry }) => {
    const polys = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.coordinates;
    const d = polys.map((p) => p[0].map(project)).filter((r) => area(r) > 6 && r[0][0] < 800)
        .map((r) => 'M' + simplify(r, TOLERANCE).map((p) => p.map((n) => n.toFixed(1)).join(' ')).join('L') + 'Z').join('');
    return { uf: properties.sigla, name: properties.name, d };
});
writeFileSync('resources/data/brasil.json', JSON.stringify(states));
