/**
 * Admin → Live Fleet map (resources/views/admin/fleet/index.blade.php).
 *
 * Every online driver is drawn as a car that glides smoothly between
 * positions and turns to face where it is heading.
 *
 *  - Live GPS: drivers with the driver panel open send their position every
 *    few seconds; the map polls /admin/fleet/positions every 5 s and animates
 *    the car from its last spot to the new one.
 *  - Demo movement: a driver with no fresh GPS fix is moved along a real road
 *    route instead (current trip: pickup ↔ drop-off; free: a loop near their
 *    last position / the office) and is clearly marked "Simulated". The admin
 *    can switch this off; the choice is remembered in this browser.
 */

const POLL_MS = 5000;
const LIVE_GLIDE_MS = 4500;
const SIM_LEG_MS = 150000; // one direction of a simulated route
const DEMO_KEY = 'fleet-demo-movement';

// Top-down car pointing north, centred on (0, 0) — rotated with `heading`.
const CAR_PATH = 'M0,-13 C4.2,-13 6.5,-10.2 6.5,-6.5 L6.5,9 C6.5,11.4 4.8,13 2.6,13 L-2.6,13 C-4.8,13 -6.5,11.4 -6.5,9 L-6.5,-6.5 C-6.5,-10.2 -4.2,-13 0,-13 Z M-4.6,-5.2 L4.6,-5.2 L3.6,-1.2 L-3.6,-1.2 Z';

const COLORS = {
    available: '#22c55e',
    busy: '#f59e0b',
    office: '#c9a24b',
};

function haversine(a, b) {
    const R = 6371000;
    const toRad = (d) => (d * Math.PI) / 180;
    const dLat = toRad(b.lat - a.lat);
    const dLng = toRad(b.lng - a.lng);
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(a.lat)) * Math.cos(toRad(b.lat)) * Math.sin(dLng / 2) ** 2;

    return 2 * R * Math.asin(Math.sqrt(h));
}

function bearing(a, b) {
    const toRad = (d) => (d * Math.PI) / 180;
    const y = Math.sin(toRad(b.lng - a.lng)) * Math.cos(toRad(b.lat));
    const x = Math.cos(toRad(a.lat)) * Math.sin(toRad(b.lat))
        - Math.sin(toRad(a.lat)) * Math.cos(toRad(b.lat)) * Math.cos(toRad(b.lng - a.lng));

    return ((Math.atan2(y, x) * 180) / Math.PI + 360) % 360;
}

function lerp(a, b, t) {
    return { lat: a.lat + (b.lat - a.lat) * t, lng: a.lng + (b.lng - a.lng) * t };
}

function ease(t) {
    return t < 0.5 ? 2 * t * t : 1 - (-2 * t + 2) ** 2 / 2;
}

/** Small deterministic pseudo-random generator so each driver loops the same way. */
function seeded(seed) {
    let s = seed % 2147483647;
    if (s <= 0) s += 2147483646;

    return () => (s = (s * 16807) % 2147483647) / 2147483647;
}

function preparePath(points) {
    const cumulative = [0];
    for (let i = 1; i < points.length; i++) {
        cumulative.push(cumulative[i - 1] + haversine(points[i - 1], points[i]));
    }

    return { points, cumulative, total: cumulative[cumulative.length - 1] || 1 };
}

function pointAt(path, fraction) {
    const target = Math.max(0, Math.min(1, fraction)) * path.total;
    const { points, cumulative } = path;
    let i = 1;
    while (i < cumulative.length - 1 && cumulative[i] < target) i++;
    const segment = cumulative[i] - cumulative[i - 1] || 1;

    return lerp(points[i - 1], points[i], (target - cumulative[i - 1]) / segment);
}

export class LiveFleetMap {
    constructor(el, options) {
        this.el = el;
        this.positionsUrl = options.positionsUrl;
        this.labels = options.labels || {};
        this.onUpdate = options.onUpdate || (() => {});
        this.categoryFilter = '';
        this.vehicles = new Map();
        this.office = options.office || null;
        this.fitted = false;
        this.info = null;
        this.directions = null;

        try {
            this.demo = localStorage.getItem(DEMO_KEY) !== '0';
        } catch (e) {
            this.demo = true;
        }

        const start = () => this.init();
        if (window.__dispatchMapsReady && window.google) {
            start();
        } else {
            (window.__dispatchMapsPending = window.__dispatchMapsPending || []).push(start);
        }
    }

    init() {
        const center = this.office || { lat: 40.758, lng: -73.9855 };

        this.map = new google.maps.Map(this.el, {
            center,
            zoom: 12,
            disableDefaultUI: true,
            zoomControl: true,
            fullscreenControl: true,
            styles: window.__dispatchMapDarkStyle,
        });
        this.info = new google.maps.InfoWindow();
        this.directions = new google.maps.DirectionsService();

        if (this.office) {
            new google.maps.Marker({
                position: this.office,
                map: this.map,
                zIndex: 1,
                title: this.labels.office || 'Head Office',
                icon: { path: google.maps.SymbolPath.CIRCLE, scale: 7, fillColor: COLORS.office, fillOpacity: 1, strokeColor: '#0a0a0a', strokeWeight: 2 },
            });
        }

        this.poll();
        this.timer = setInterval(() => this.poll(), POLL_MS);
        document.addEventListener('visibilitychange', () => {
            if (! document.hidden) this.poll();
        });

        const frame = (now) => {
            this.animate(now);
            requestAnimationFrame(frame);
        };
        requestAnimationFrame(frame);
    }

    setDemo(enabled) {
        this.demo = enabled;
        try {
            localStorage.setItem(DEMO_KEY, enabled ? '1' : '0');
        } catch (e) {
            // Not remembered, still applied.
        }
        this.vehicles.forEach((v) => this.applyMode(v));
        this.emit();
    }

    setCategory(category) {
        this.categoryFilter = category || '';
        this.vehicles.forEach((v) => this.applyVisibility(v));
    }

    fitAll() {
        const bounds = new google.maps.LatLngBounds();
        if (this.office) bounds.extend(this.office);
        this.vehicles.forEach((v) => {
            if (! v.marker.getVisible()) return;
            bounds.extend(v.pos);
            // Include the whole route a car is driving, so it never drives off-screen.
            if (this.isSimulated(v) && v.sim) {
                const pts = v.sim.path.points;
                const step = Math.max(1, Math.floor(pts.length / 20));
                for (let i = 0; i < pts.length; i += step) bounds.extend(pts[i]);
                bounds.extend(pts[pts.length - 1]);
            }
        });
        if (! bounds.isEmpty()) {
            this.map.fitBounds(bounds, 48);
            google.maps.event.addListenerOnce(this.map, 'idle', () => {
                if (this.map.getZoom() > 14) this.map.setZoom(14);
            });
        }
    }

    focus(id) {
        const v = this.vehicles.get(id);
        if (! v) return;
        this.map.panTo(v.pos);
        if (this.map.getZoom() < 14) this.map.setZoom(14);
        this.openInfo(v);
    }

    async poll() {
        let json;
        try {
            const response = await fetch(this.positionsUrl, { headers: { Accept: 'application/json' } });
            if (! response.ok) return;
            json = await response.json();
        } catch (e) {
            return;
        }

        if (json.office) this.office = json.office;
        const seen = new Set();

        json.drivers.forEach((data) => {
            seen.add(data.id);
            let v = this.vehicles.get(data.id);

            if (! v) {
                const start = data.lat !== null && data.lng !== null ? { lat: data.lat, lng: data.lng } : (this.office || this.map.getCenter().toJSON());
                v = {
                    id: data.id,
                    data,
                    pos: start,
                    from: start,
                    to: start,
                    glideStart: 0,
                    heading: 0,
                    sim: null,
                    simKey: null,
                    routeLine: null,
                    marker: new google.maps.Marker({ position: start, map: this.map, zIndex: 10, title: data.name }),
                };
                v.marker.addListener('click', () => this.openInfo(v));
                this.vehicles.set(data.id, v);
            }

            const moved = data.live && v.data.updated_at !== data.updated_at;
            v.data = data;

            if (data.live && moved) {
                v.from = v.pos;
                v.to = { lat: data.lat, lng: data.lng };
                v.glideStart = performance.now();
            }

            this.applyMode(v);
            this.applyVisibility(v);
            this.paint(v);
        });

        this.vehicles.forEach((v, id) => {
            if (! seen.has(id)) {
                v.marker.setMap(null);
                if (v.routeLine) v.routeLine.setMap(null);
                this.vehicles.delete(id);
            }
        });

        if (! this.fitted && this.vehicles.size) {
            this.fitted = true;
            this.fitAll();
            // Routes for simulated cars arrive a moment later — fit again once they're in.
            setTimeout(() => this.fitAll(), 2500);
        }

        this.emit();
    }

    emit() {
        this.onUpdate([...this.vehicles.values()].map((v) => ({ ...v.data, simulated: this.isSimulated(v) })));
    }

    isSimulated(v) {
        return ! v.data.live && this.demo;
    }

    /** Builds (once per trip / driver) the road route a simulated car follows. */
    applyMode(v) {
        if (! this.isSimulated(v)) {
            if (v.routeLine) {
                v.routeLine.setMap(null);
                v.routeLine = null;
            }
            v.sim = null;
            v.simKey = null;
            if (! v.data.live) {
                // Demo movement off: park the car at its last known fix (or the office).
                const parked = v.data.lat !== null ? { lat: v.data.lat, lng: v.data.lng } : (this.office || v.pos);
                v.pos = v.from = v.to = parked;
                v.glideStart = 0;
                v.marker.setPosition(parked);
            }

            return;
        }

        const key = v.data.trip ? `trip-${v.data.trip.number}` : `loop-${v.id}`;
        if (v.simKey === key) return;
        v.simKey = key;

        let origin;
        let destination;

        if (v.data.trip) {
            origin = v.data.trip.pickup;
            destination = v.data.trip.dropoff;
        } else {
            const rand = seeded(v.id * 7919 + 17);
            const base = v.data.lat !== null ? { lat: v.data.lat, lng: v.data.lng } : (this.office || v.pos);
            // Start a little away from the office so cars don't sit on top of each other.
            origin = { lat: base.lat + (rand() - 0.5) * 0.02, lng: base.lng + (rand() - 0.5) * 0.025 };
            const angle = rand() * Math.PI * 2;
            const km = 2 + rand() * 2.5;
            destination = { lat: origin.lat + (Math.cos(angle) * km) / 111, lng: origin.lng + (Math.sin(angle) * km) / 85 };
        }

        const useStraight = () => {
            if (v.simKey !== key) return;
            v.sim = { path: preparePath([origin, destination]), t0: performance.now() - Math.random() * SIM_LEG_MS };
        };

        this.directions.route({ origin, destination, travelMode: google.maps.TravelMode.DRIVING }, (result, status) => {
            if (v.simKey !== key) return;
            if (status !== 'OK' || ! result.routes[0]) {
                useStraight();

                return;
            }

            const points = result.routes[0].overview_path.map((p) => p.toJSON());
            v.sim = { path: preparePath(points), t0: performance.now() - (v.data.trip ? 0 : Math.random() * SIM_LEG_MS) };

            if (v.data.trip) {
                if (v.routeLine) v.routeLine.setMap(null);
                v.routeLine = new google.maps.Polyline({
                    path: points,
                    map: this.map,
                    strokeColor: COLORS.busy,
                    strokeOpacity: 0.45,
                    strokeWeight: 4,
                    zIndex: 2,
                });
                this.applyVisibility(v);
            }
        });
    }

    applyVisibility(v) {
        const visible = ! this.categoryFilter || v.data.category === this.categoryFilter;
        v.marker.setVisible(visible);
        if (v.routeLine) v.routeLine.setVisible(visible);
    }

    animate(now) {
        this.vehicles.forEach((v) => {
            let next = v.pos;

            if (this.isSimulated(v) && v.sim) {
                const elapsed = (now - v.sim.t0) % (SIM_LEG_MS * 2);
                // Out and back along the route, easing at each end like a real stop.
                const leg = elapsed < SIM_LEG_MS ? elapsed / SIM_LEG_MS : 2 - elapsed / SIM_LEG_MS;
                next = pointAt(v.sim.path, ease(leg));
            } else if (v.data.live && v.glideStart) {
                const t = Math.min(1, (now - v.glideStart) / LIVE_GLIDE_MS);
                next = lerp(v.from, v.to, ease(t));
            }

            if (haversine(v.pos, next) > 0.4) {
                v.heading = bearing(v.pos, next);
                v.pos = next;
                v.marker.setPosition(next);
                this.paint(v);
            }
        });
    }

    paint(v) {
        const rotation = Math.round(v.heading / 3) * 3;
        const color = COLORS[v.data.status] || COLORS.available;
        const simulated = this.isSimulated(v);
        const signature = `${rotation}|${color}|${simulated}`;
        if (v.painted === signature) return;
        v.painted = signature;

        v.marker.setIcon({
            path: CAR_PATH,
            scale: 1.3,
            rotation,
            anchor: new google.maps.Point(0, 0),
            fillColor: color,
            fillOpacity: simulated ? 0.85 : 1,
            strokeColor: simulated ? '#f5f5f4' : '#0a0a0a',
            strokeWeight: simulated ? 1.2 : 1.6,
        });
    }

    openInfo(v) {
        const d = v.data;
        const esc = (text) => String(text ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const status = d.status === 'busy' ? this.labels.onTrip : this.labels.available;
        const source = d.live ? this.labels.liveGps : (this.demo ? this.labels.simulated : this.labels.lastKnown);

        const node = document.createElement('div');
        node.className = 'lf-info';
        node.innerHTML = `
            <p class="lf-info__name">${esc(d.name)}</p>
            ${d.vehicle ? `<p class="lf-info__muted">${esc(d.vehicle)}</p>` : ''}
            <p class="lf-info__status lf-info__status--${d.status}">${esc(status)}</p>
            ${d.trip ? `<p class="lf-info__trip">${esc(d.trip.label)}</p>` : ''}
            <p class="lf-info__muted">${esc(source)}</p>`;

        this.info.setContent(node);
        this.info.open({ map: this.map, anchor: v.marker });
    }
}

window.LiveFleetMap = LiveFleetMap;
