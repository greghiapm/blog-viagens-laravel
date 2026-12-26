import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

export function montar(el) {
    const ponto = [Number(el.dataset.lat), Number(el.dataset.lng)];
    const mapa = L.map(el, { scrollWheelZoom: false }).setView(ponto, 8);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(mapa);

    L.circleMarker(ponto, { radius: 11, color: '#14304F', weight: 4, fillColor: '#FFC629', fillOpacity: 1 }).addTo(mapa);
}
