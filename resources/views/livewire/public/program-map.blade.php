{{-- 
    CIVICMAP - PETA PEMANTAUAN DEMOKRASI
    Laravel Blade + Livewire Volt + Alpine.js + Leaflet
    Basemap: OpenStreetMap (tidak membutuhkan API key)

    Pastikan layout utama sudah memuat Alpine.js dan Livewire.
    Jika layout memakai Content Security Policy (CSP), izinkan:
    - unpkg.com
    - tile.openstreetmap.org
--}}

@php
    use App\Models\ProgramKhusus;

    $locations = ProgramKhusus::query()
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->get()
        ->filter(function ($item) {
            if (!is_numeric($item->latitude) || !is_numeric($item->longitude)) {
                return false;
            }

            $lat = (float) $item->latitude;
            $lng = (float) $item->longitude;

            return $lat >= -90 && $lat <= 90
                && $lng >= -180 && $lng <= 180;
        })
        ->map(function ($item) {
            return [
                'name' => $item->program_name ?: 'Program',
                'lat' => (float) $item->latitude,
                'lng' => (float) $item->longitude,
                'info' => [
                    'coordinator' => $item->coordinator_name ?: 'Belum tersedia',
                    'phone' => $item->coordinator_phone ?: '',
                    'address' => implode(', ', array_filter([
                        $item->village,
                        $item->district,
                        $item->city_regency,
                    ])),
                    'photo' => $item->main_photo
                        ? asset('storage/' . $item->main_photo)
                        : asset('images/banner.png'),
                ],
            ];
        })
        ->values()
        ->all();
@endphp

{{-- Leaflet CSS & JS. @once mencegah pemuatan berulang bila komponen dipakai lebih dari sekali. --}}
@once
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9vm+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
@endonce

<style>
    [x-cloak] { display: none !important; }

    .civic-map-wrapper {
        position: relative;
        width: 100%;
        height: 75vh;
        min-height: 560px;
        overflow: hidden;
        isolation: isolate;
        background: #222;
        border-radius: 18px;
    }

    #civic-map {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        min-height: 560px;
        background: #e5e7eb;
        z-index: 1;
    }

    .civic-map-wrapper .leaflet-container {
        width: 100%;
        height: 100%;
        font-family: Arial, sans-serif;
        background: #e5e7eb;
        z-index: 1;
    }

    .civic-map-wrapper .leaflet-control-zoom {
        border: 0 !important;
        box-shadow: 0 5px 20px rgba(0,0,0,.25) !important;
    }

    .civic-map-wrapper .leaflet-control-zoom a {
        color: #fff !important;
        background: #800000 !important;
        border-color: rgba(255,255,255,.15) !important;
    }

    .civic-map-wrapper .leaflet-control-zoom a:hover {
        background: #a00000 !important;
    }

    .civic-map-wrapper .leaflet-control-attribution {
        font-size: 9px !important;
    }

    .civic-marker {
        background: transparent;
        border: 0;
    }

    .civic-marker-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #800000;
        border: 2px solid #fff;
        box-shadow: 0 0 8px rgba(128,0,0,.8), 0 0 18px rgba(128,0,0,.5);
        transition: transform .2s ease;
    }

    .civic-marker-dot:hover { transform: scale(1.4); }

    .civic-popup .leaflet-popup-content-wrapper {
        border-radius: 16px;
        padding: 4px;
        box-shadow: 0 10px 35px rgba(0,0,0,.2);
    }

    .civic-popup .leaflet-popup-content {
        margin: 10px;
        width: 230px !important;
    }

    .civic-popup-image {
        display: block;
        width: 100%;
        height: 125px;
        object-fit: cover;
        border-radius: 11px;
        background: #eee;
    }

    .civic-popup-title {
        margin: 12px 0 8px;
        color: #800000;
        font-size: 13px;
        font-weight: 900;
        line-height: 1.4;
        text-transform: uppercase;
    }

    .civic-popup-info {
        margin: 5px 0;
        color: #555;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .civic-popup-button {
        display: block;
        margin-top: 12px;
        padding: 11px;
        border-radius: 10px;
        color: #fff !important;
        background: #800000;
        text-align: center;
        text-decoration: none !important;
        font-size: 10px;
        font-weight: 800;
    }

    .civic-popup-button:hover { background: #a00000; }

    .civic-glass {
        color: #fff;
        background: rgba(0,0,0,.82);
        border: 1px solid rgba(255,255,255,.1);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
    }

    .civic-loading {
        position: absolute;
        inset: 0;
        z-index: 1500;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #222;
    }

    .civic-error {
        position: absolute;
        right: 20px;
        bottom: 20px;
        z-index: 1600;
        max-width: min(360px, calc(100% - 40px));
        padding: 12px 16px;
        border-radius: 12px;
        color: #fff;
        background: #7f1d1d;
        font-size: 11px;
        line-height: 1.5;
    }

    @media (max-width: 640px) {
        .civic-map-wrapper {
            height: 72vh;
            min-height: 500px;
            border-radius: 12px;
        }

        .civic-map-title {
            top: 12px !important;
            left: 12px !important;
        }

        .civic-map-title-card {
            max-width: 230px !important;
            padding: 15px !important;
        }

        .civic-map-counter {
            top: 12px !important;
            right: 12px !important;
        }

        .civic-map-counter-card { padding: 10px !important; }
    }
</style>

{{-- Fungsi didefinisikan sebelum elemen Alpine diinisialisasi. --}}
<script>
    window.civicMap = function (locations) {
        return {
            map: null,
            locations: Array.isArray(locations) ? locations : [],
            markers: [],
            tileLayer: null,
            loading: true,
            error: null,

            init() {
                if (this.map) return;

                if (typeof window.L === 'undefined') {
                    this.loading = false;
                    this.error = 'Leaflet gagal dimuat. Periksa koneksi internet atau pemblokiran CDN.';
                    console.error('[CivicMap] Leaflet (L) tidak ditemukan.');
                    return;
                }

                this.$nextTick(() => {
                    try {
                        this.createMap();
                        this.createMarkers();
                        this.refreshMap();
                        this.loading = false;
                    } catch (e) {
                        console.error('[CivicMap] Initialization error:', e);
                        this.loading = false;
                        this.error = e.message || 'Gagal menginisialisasi peta.';
                    }
                });
            },

            createMap() {
                const element = document.getElementById('civic-map');

                if (!element) {
                    throw new Error('Elemen #civic-map tidak ditemukan.');
                }

                // Mencegah error "Map container is already initialized".
                if (element._leaflet_id) {
                    throw new Error('Elemen peta sudah diinisialisasi. Muat ulang halaman.');
                }

                this.map = L.map(element, {
                    zoomControl: false,
                    attributionControl: true,
                    scrollWheelZoom: true,
                    dragging: true,
                    doubleClickZoom: true,
                    touchZoom: true,
                    minZoom: 3,
                    maxZoom: 19,
                }).setView([-2.5489, 118.0149], 5);

                // HANYA OpenStreetMap. Tidak menggunakan CARTO dan tidak membutuhkan API key.
                this.tileLayer = L.tileLayer(
                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        minZoom: 3,
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> contributors',
                        crossOrigin: true,
                        updateWhenIdle: true,
                        keepBuffer: 2,
                    }
                ).addTo(this.map);

                this.tileLayer.on('tileerror', (event) => {
                    console.error('[CivicMap] Tile gagal dimuat:', event);
                    this.error = 'Sebagian tile peta gagal dimuat. Periksa koneksi internet, CSP, atau pemblokiran tile.openstreetmap.org.';
                });

                this.tileLayer.on('load', () => {
                    this.error = null;
                });

                L.control.zoom({ position: 'bottomright' }).addTo(this.map);

                L.control.scale({
                    position: 'bottomright',
                    metric: true,
                    imperial: false,
                }).addTo(this.map);
            },

            createMarkers() {
                this.locations.forEach((loc) => {
                    const lat = Number(loc.lat);
                    const lng = Number(loc.lng);

                    if (
                        !Number.isFinite(lat) ||
                        !Number.isFinite(lng) ||
                        lat < -90 || lat > 90 ||
                        lng < -180 || lng > 180
                    ) {
                        console.warn('[CivicMap] Koordinat tidak valid:', loc);
                        return;
                    }

                    const icon = L.divIcon({
                        className: 'civic-marker',
                        html: '<div class="civic-marker-dot"></div>',
                        iconSize: [16, 16],
                        iconAnchor: [8, 8],
                    });

                    const marker = L.marker([lat, lng], { icon }).addTo(this.map);

                    marker.bindPopup(this.createPopup(loc), {
                        maxWidth: 270,
                        minWidth: 240,
                        className: 'civic-popup',
                    });

                    this.markers.push(marker);
                });
            },

            createPopup(loc) {
                const info = loc.info || {};
                const container = document.createElement('div');

                const image = document.createElement('img');
                image.src = info.photo || '/images/banner.png';
                image.alt = 'Foto program';
                image.className = 'civic-popup-image';
                image.onerror = function () {
                    this.style.display = 'none';
                };
                container.appendChild(image);

                const title = document.createElement('h3');
                title.className = 'civic-popup-title';
                title.textContent = loc.name || 'Program';
                container.appendChild(title);

                const coordinator = document.createElement('p');
                coordinator.className = 'civic-popup-info';
                const coordinatorLabel = document.createElement('b');
                coordinatorLabel.textContent = 'Penanggung Jawab: ';
                coordinator.appendChild(coordinatorLabel);
                coordinator.appendChild(
                    document.createTextNode(info.coordinator || 'Belum tersedia')
                );
                container.appendChild(coordinator);

                const address = document.createElement('p');
                address.className = 'civic-popup-info';
                const addressLabel = document.createElement('b');
                addressLabel.textContent = 'Alamat: ';
                address.appendChild(addressLabel);
                address.appendChild(
                    document.createTextNode(info.address || 'Belum tersedia')
                );
                container.appendChild(address);

                let phone = String(info.phone || '').replace(/\D/g, '');
                if (phone.startsWith('0')) {
                    phone = '62' + phone.substring(1);
                }

                if (phone.length > 0) {
                    const button = document.createElement('a');
                    button.href = 'https://wa.me/' + phone;
                    button.target = '_blank';
                    button.rel = 'noopener noreferrer';
                    button.className = 'civic-popup-button';
                    button.textContent = 'HUBUNGI KORLAP';
                    container.appendChild(button);
                }

                return container;
            },

            refreshMap() {
                this.$nextTick(() => {
                    requestAnimationFrame(() => {
                        if (!this.map) return;

                        this.map.invalidateSize({ animate: false });

                        if (this.markers.length === 1) {
                            this.map.setView(this.markers[0].getLatLng(), 12);
                        } else if (this.markers.length > 1) {
                            const group = L.featureGroup(this.markers);
                            this.map.fitBounds(group.getBounds().pad(0.15), {
                                maxZoom: 12,
                                animate: true,
                            });
                        } else {
                            this.map.setView([-2.5489, 118.0149], 5);
                        }
                    });
                });
            },

            destroy() {
                if (this.map) {
                    this.map.off();
                    this.map.remove();
                    this.map = null;
                    this.tileLayer = null;
                    this.markers = [];
                }
            },
        };
    };
</script>

<div
    class="civic-map-wrapper"
    x-data="civicMap(@js($locations))"
    x-init="init()"
    x-on:livewire:navigating.window="destroy()"
>
    <div id="civic-map" wire:ignore></div>

    {{-- Header --}}
    <div class="civic-map-title absolute top-6 left-6 z-[1000] pointer-events-none">
        <div class="civic-glass civic-map-title-card max-w-xs rounded-[2rem] px-6 py-6 shadow-2xl">
            <h2 class="text-xl font-black italic uppercase leading-none tracking-tighter text-[#b00000]">
                PETA PEMANTAUAN DEMOKRASI
            </h2>
            <p class="mt-3 text-[8px] font-bold uppercase tracking-[0.3em] opacity-60">
                Live Activity Tracking
            </p>
        </div>
    </div>

    {{-- Counter --}}
    <div class="civic-map-counter absolute top-6 right-6 z-[1000] pointer-events-none">
        <div class="civic-glass civic-map-counter-card rounded-2xl px-5 py-3 shadow-xl">
            <p class="text-[8px] uppercase tracking-[0.2em] opacity-50">
                Total Lokasi Program
            </p>
            <div class="mt-1 flex items-center gap-2">
                <span class="h-2 w-2 animate-pulse rounded-full bg-red-600"></span>
                <span class="text-xl font-black" x-text="locations.length"></span>
                <span class="text-[9px] opacity-60">TITIK PEMANTAUAN</span>
            </div>
        </div>
    </div>

    {{-- Legend --}}
    <div class="absolute bottom-6 left-6 z-[1000] pointer-events-none">
        <div class="civic-glass rounded-xl px-4 py-3">
            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-full border-2 border-white bg-[#800000]"></span>
                <span class="text-[9px] font-bold uppercase tracking-widest opacity-80">
                    Lokasi Program
                </span>
            </div>
        </div>
    </div>

    {{-- Loading --}}
    <div x-show="loading" x-cloak class="civic-loading">
        <div class="text-center">
            <div class="mx-auto h-8 w-8 animate-spin rounded-full border-2 border-white/20 border-t-red-700"></div>
            <p class="mt-4 text-[10px] uppercase tracking-[0.2em] opacity-60">
                Loading CivicMap...
            </p>
        </div>
    </div>

    {{-- Error --}}
    <div
        x-show="error"
        x-cloak
        class="civic-error"
        x-text="error"
    ></div>
</div>
