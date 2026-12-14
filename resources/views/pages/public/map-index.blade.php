@component('public.layouts.appumum')
    @slot('title', 'Peta Sebaran Program')

    {{-- Preconnect tile server agar loading peta lebih cepat --}}
    <link rel="preconnect" href="https://server.arcgisonline.com" crossorigin>
    <link rel="preconnect" href="https://tile.openstreetmap.org" crossorigin>

    <style>
        html,
        body {
            overflow: hidden !important;
            height: 100%;
        }

        .civic-map-section {
            position: fixed;
            top: 80px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 30;
            background: #0f172a;
            overflow: hidden;
            isolation: isolate;
        }

        #map-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            background: #0f172a;
        }

        .civic-map-overlay {
            z-index: 20;
            pointer-events: none;
        }

        .civic-map-card {
            pointer-events: auto;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.16);
        }

        .civic-leaflet-popup .leaflet-popup-content-wrapper {
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.25);
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .civic-leaflet-popup .leaflet-popup-content {
            margin: 0;
            width: min(270px, calc(100vw - 56px)) !important;
        }

        .civic-leaflet-popup .leaflet-popup-close-button {
            top: 8px !important;
            right: 8px !important;
            width: 26px !important;
            height: 26px !important;
            line-height: 24px !important;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.94) !important;
            color: #0f172a !important;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .civic-province-tooltip {
            background: rgba(15, 23, 42, 0.92) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            color: #ffffff !important;
            border-radius: 10px !important;
            padding: 6px 10px !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.28) !important;
        }

        .civic-province-tooltip::before {
            border-top-color: rgba(15, 23, 42, 0.92) !important;
        }

        .civic-map-section .leaflet-control-layers {
            border-radius: 12px !important;
            border: 1px solid rgba(15, 23, 42, 0.08) !important;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14) !important;
            padding: 6px 10px !important;
            font-size: 12px;
            font-weight: 600;
        }

        .civic-map-section .leaflet-control-zoom {
            border: 0 !important;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16) !important;
            border-radius: 12px !important;
            overflow: hidden;
        }

        .civic-map-section .leaflet-control-zoom a {
            background: #ffffff !important;
            color: #0f172a !important;
            width: 34px !important;
            height: 34px !important;
            line-height: 34px !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .civic-map-section .leaflet-control-zoom a:hover {
            background: #800000 !important;
            color: #ffffff !important;
        }

        .civic-list-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .civic-list-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        @media (max-width: 767px) {
            /* Beri ruang agar kontrol peta tidak tertutup floating bottom nav di HP */
            .civic-map-section .leaflet-bottom {
                margin-bottom: 84px !important;
            }

            .civic-map-section .leaflet-control-scale {
                display: none;
            }
        }
    </style>

    <section id="civic-map-section" class="civic-map-section">
        {{-- Canvas Peta Real --}}
        <div id="map-canvas"></div>

        {{-- Floating Panel Kiri Atas --}}
        <div class="civic-map-overlay absolute top-3 left-3 right-3 md:top-4 md:left-4 md:right-auto md:w-[350px] flex flex-col gap-2.5">
            <div class="civic-map-card rounded-2xl p-3.5 sm:p-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span id="map-mode-badge" class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.18em] text-[#800000] truncate">
                                Heatmap Provinsi
                            </span>
                        </div>
                        <h1 id="map-panel-title" class="text-sm sm:text-base font-black tracking-tight text-slate-900 uppercase leading-tight truncate">
                            Peta Sebaran Program
                        </h1>
                        <p id="map-panel-subtitle" class="text-[11px] text-slate-500 font-medium mt-0.5 truncate">
                            Klik provinsi untuk lihat titik program
                        </p>
                    </div>

                    <div class="shrink-0 text-center bg-slate-900 text-white px-2.5 py-1.5 rounded-xl min-w-[54px]">
                        <div id="map-total-count" class="text-xs sm:text-sm font-black leading-none">0</div>
                        <div class="text-[8px] uppercase tracking-wider text-slate-300 mt-0.5">Titik</div>
                    </div>
                </div>

                {{-- Tombol Kembali ke Nasional (muncul saat masuk ke provinsi) --}}
                <button
                    id="map-back-btn"
                    type="button"
                    class="hidden mt-2.5 w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-[#800000] hover:bg-black text-white text-xs font-bold transition-colors"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Heatmap Semua Provinsi</span>
                </button>

                {{-- Pencarian & Tombol Kontrol --}}
                <div class="mt-2.5 pt-2.5 border-t border-slate-200/70 flex items-center gap-1.5 sm:gap-2">
                    <div class="relative flex-1 min-w-0">
                        <input
                            id="map-search-input"
                            type="text"
                            placeholder="Cari provinsi / wilayah / isu..."
                            class="w-full text-xs bg-white border border-slate-200 rounded-xl pl-7 pr-2.5 py-1.5 sm:py-2 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-[#800000] focus:ring-1 focus:ring-[#800000]"
                        />
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <button
                        id="map-reset-btn"
                        type="button"
                        title="Reset ke Peta Indonesia"
                        class="px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl bg-slate-100 hover:bg-[#800000] text-slate-700 hover:text-white text-[11px] font-bold transition-colors shrink-0"
                    >
                        Reset
                    </button>

                    <button
                        id="map-toggle-list-btn"
                        type="button"
                        title="Daftar Provinsi / Lokasi"
                        class="px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition-colors shrink-0"
                    >
                        Daftar
                    </button>
                </div>

                {{-- Daftar Provinsi / Lokasi (Collapsible) --}}
                <div id="map-location-list" class="hidden mt-2.5 pt-2.5 border-t border-slate-200/70 max-h-48 sm:max-h-60 overflow-y-auto civic-list-scroll space-y-1">
                    {{-- Diisi via JS --}}
                </div>
            </div>

            {{-- Legenda Heatmap (hanya tampil di level nasional) --}}
            <div id="map-legend-card" class="civic-map-card rounded-xl px-3.5 py-2.5 flex items-center justify-between gap-3">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Kepadatan</span>
                <div class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-600">
                    <span>0</span>
                    <span class="w-3.5 h-2.5 rounded-sm border border-slate-300 bg-white/40 inline-block"></span>
                    <span class="w-3.5 h-2.5 rounded-sm bg-[#fca5a5] inline-block"></span>
                    <span class="w-3.5 h-2.5 rounded-sm bg-[#ef4444] inline-block"></span>
                    <span class="w-3.5 h-2.5 rounded-sm bg-[#b91c1c] inline-block"></span>
                    <span class="w-3.5 h-2.5 rounded-sm bg-[#800000] inline-block"></span>
                    <span>Padat</span>
                </div>
            </div>

            {{-- Notice ringan jika ada kendala --}}
            <div id="map-status-banner" class="hidden civic-map-card rounded-xl px-3.5 py-2 text-[11px] font-semibold text-amber-800 bg-amber-50/95 border-amber-200"></div>
        </div>
    </section>

    <script>
        (function () {
            let initialized = false;

            function startMap() {
                if (initialized) return;
                if (typeof window.L === 'undefined') return;
                initialized = true;

                const sectionEl = document.getElementById('civic-map-section');
                const mapElement = document.getElementById('map-canvas');
                const statusBanner = document.getElementById('map-status-banner');
                const totalCountEl = document.getElementById('map-total-count');
                const modeBadgeEl = document.getElementById('map-mode-badge');
                const panelTitleEl = document.getElementById('map-panel-title');
                const panelSubtitleEl = document.getElementById('map-panel-subtitle');
                const backBtn = document.getElementById('map-back-btn');
                const legendCard = document.getElementById('map-legend-card');
                const searchInput = document.getElementById('map-search-input');
                const resetBtn = document.getElementById('map-reset-btn');
                const toggleListBtn = document.getElementById('map-toggle-list-btn');
                const locationListEl = document.getElementById('map-location-list');

                const defaultCenter = [-2.5489, 118.0149];
                const defaultZoom = 5;
                const fallbackImg = @json(asset('images/banner.png'));
                const geoJsonUrl = @json(asset('data/indonesia-provinces.geojson'));

                function showNotice(msg) {
                    if (!statusBanner) return;
                    statusBanner.textContent = msg;
                    statusBanner.classList.remove('hidden');
                }

                function hideNotice() {
                    if (!statusBanner) return;
                    statusBanner.classList.add('hidden');
                }

                function escapeHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                // 1. Inisialisasi Peta Satelit Real (Canvas Renderer)
                const map = L.map(mapElement, {
                    center: defaultCenter,
                    zoom: defaultZoom,
                    minZoom: 3,
                    maxZoom: 19,
                    preferCanvas: true,
                    zoomControl: false,
                    attributionControl: true,
                    fadeAnimation: false
                });

                const tileOptions = {
                    maxZoom: 19,
                    updateWhenIdle: true,
                    updateWhenZooming: false,
                    keepBuffer: 2
                };

                const satelliteImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    ...tileOptions,
                    attribution: 'Tiles &copy; Esri'
                });

                const satelliteLabels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                    ...tileOptions,
                    pane: 'overlayPane'
                });

                const satelliteLayer = L.layerGroup([satelliteImagery, satelliteLabels]);

                const osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    ...tileOptions,
                    attribution: '&copy; OpenStreetMap'
                });

                satelliteLayer.addTo(map);

                let errorCount = 0;
                let switchedFallback = false;
                satelliteImagery.on('tileerror', function () {
                    errorCount++;
                    if (!switchedFallback && errorCount >= 4) {
                        switchedFallback = true;
                        map.removeLayer(satelliteLayer);
                        osmLayer.addTo(map);
                    }
                });

                satelliteImagery.on('load', hideNotice);
                osmLayer.on('load', hideNotice);

                L.control.layers(
                    {
                        'Satelit': satelliteLayer,
                        'OpenStreetMap': osmLayer
                    },
                    null,
                    { position: 'bottomright', collapsed: true }
                ).addTo(map);

                L.control.zoom({ position: 'bottomright' }).addTo(map);
                L.control.scale({ position: 'bottomleft', metric: true, imperial: false }).addTo(map);

                // 2. Normalisasi Nama Provinsi & Point-in-Polygon Helper
                const provinceAliasMap = {
                    'DI ACEH': 'DI. ACEH',
                    'ACEH': 'DI. ACEH',
                    'NANGGROE ACEH DARUSSALAM': 'DI. ACEH',
                    'BANTEN': 'PROBANTEN',
                    'PROBANTEN': 'PROBANTEN',
                    'NUSA TENGGARA BARAT': 'NUSATENGGARA BARAT',
                    'NTB': 'NUSATENGGARA BARAT',
                    'NTT': 'NUSA TENGGARA TIMUR',
                    'YOGYAKARTA': 'DAERAH ISTIMEWA YOGYAKARTA',
                    'DI YOGYAKARTA': 'DAERAH ISTIMEWA YOGYAKARTA',
                    'DIY': 'DAERAH ISTIMEWA YOGYAKARTA',
                    'JAKARTA': 'DKI JAKARTA',
                    'DKI JAKARTA': 'DKI JAKARTA',
                    'KEPULAUAN BANGKA BELITUNG': 'BANGKA BELITUNG',
                    'BANGKA BELITUNG': 'BANGKA BELITUNG',
                    'PAPUA BARAT': 'IRIAN JAYA BARAT',
                    'PAPUA BARAT DAYA': 'IRIAN JAYA BARAT',
                    'PAPUA TENGAH': 'IRIAN JAYA TENGAH',
                    'PAPUA PEGUNUNGAN': 'IRIAN JAYA TENGAH',
                    'PAPUA SELATAN': 'IRIAN JAYA TIMUR',
                    'PAPUA': 'IRIAN JAYA TIMUR',
                    'KEPULAUAN RIAU': 'RIAU',
                    'KALIMANTAN UTARA': 'KALIMANTAN TIMUR',
                    'SULAWESI BARAT': 'SULAWESI SELATAN'
                };

                const prettyProvinceNames = {
                    'DI. ACEH': 'Aceh',
                    'PROBANTEN': 'Banten',
                    'NUSATENGGARA BARAT': 'Nusa Tenggara Barat',
                    'DAERAH ISTIMEWA YOGYAKARTA': 'DI Yogyakarta',
                    'DKI JAKARTA': 'DKI Jakarta',
                    'BANGKA BELITUNG': 'Kep. Bangka Belitung',
                    'IRIAN JAYA BARAT': 'Papua Barat',
                    'IRIAN JAYA TENGAH': 'Papua Tengah',
                    'IRIAN JAYA TIMUR': 'Papua'
                };

                function normalizeProvinceKey(raw) {
                    if (!raw) return '';
                    let s = String(raw).trim().toUpperCase()
                        .replace(/^PROVINSI\s+/i, '')
                        .replace(/\./g, '')
                        .replace(/\s+/g, ' ');
                    if (provinceAliasMap[s]) return provinceAliasMap[s];
                    // Cek versi dengan titik untuk DI. ACEH
                    if (s === 'DI ACEH') return 'DI. ACEH';
                    return s;
                }

                function formatProvinceLabel(geoKey) {
                    if (prettyProvinceNames[geoKey]) return prettyProvinceNames[geoKey];
                    return String(geoKey)
                        .toLowerCase()
                        .replace(/\b\w/g, c => c.toUpperCase());
                }

                function pointInRing(lng, lat, ring) {
                    let inside = false;
                    for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
                        const xi = ring[i][0], yi = ring[i][1];
                        const xj = ring[j][0], yj = ring[j][1];
                        const intersect = ((yi > lat) !== (yj > lat))
                            && (lng < (xj - xi) * (lat - yi) / ((yj - yi) || 1e-12) + xi);
                        if (intersect) inside = !inside;
                    }
                    return inside;
                }

                function pointInFeature(lng, lat, feature) {
                    const geom = feature.geometry;
                    if (!geom) return false;
                    if (geom.type === 'Polygon') {
                        return pointInRing(lng, lat, geom.coordinates[0]);
                    }
                    if (geom.type === 'MultiPolygon') {
                        return geom.coordinates.some(poly => pointInRing(lng, lat, poly[0]));
                    }
                    return false;
                }

                // 3. Siapkan Data Program
                const rawPrograms = @json($programs ?? []);
                const validPrograms = [];

                rawPrograms.forEach((p) => {
                    const lat = parseFloat(p.latitude);
                    const lng = parseFloat(p.longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    if (lat < -90 || lat > 90 || lng < -180 || lng > 180) return;
                    if (lat === 0 && lng === 0) return;

                    const title = p.issue_title || p.program_name || 'Titik Pantau Program';
                    const locationParts = [p.village, p.district, p.city_regency, p.province].filter(Boolean);
                    const locationText = locationParts.length > 0 ? locationParts.join(', ') : (p.address || 'Indonesia');

                    validPrograms.push({
                        raw: p,
                        id: p.id,
                        title,
                        locationText,
                        lat,
                        lng,
                        provinceKey: null,
                        searchIndex: `${title} ${locationText} ${p.program_name || ''} ${p.coordinator_name || ''}`.toLowerCase()
                    });
                });

                if (totalCountEl) {
                    totalCountEl.textContent = String(validPrograms.length);
                }

                function buildPopupHtml(entry) {
                    const p = entry.raw;
                    const imgUrl = p.issue_image
                        ? `/storage/${p.issue_image}`
                        : (p.main_photo ? `/storage/${p.main_photo}` : fallbackImg);

                    return `
                        <div style="font-family: system-ui, -apple-system, sans-serif; background: #ffffff;">
                            <div style="position: relative; width: 100%; height: 125px; background: #f1f5f9; overflow: hidden;">
                                <img
                                    src="${escapeHtml(imgUrl)}"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null; this.src='${escapeHtml(fallbackImg)}';"
                                    alt="${escapeHtml(entry.title)}"
                                    style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                />
                                <span style="position: absolute; bottom: 8px; left: 10px; background: rgba(15,23,42,0.78); color: #fff; font-size: 9px; font-weight: 800; padding: 3px 8px; border-radius: 9999px; letter-spacing: 0.08em; text-transform: uppercase;">
                                    ${escapeHtml(p.city_regency || p.province || 'Lokasi Program')}
                                </span>
                            </div>
                            <div style="padding: 12px 14px;">
                                <h3 style="margin: 0 0 5px; font-size: 13px; font-weight: 800; color: #0f172a; line-height: 1.35; text-transform: uppercase;">
                                    ${escapeHtml(entry.title)}
                                </h3>
                                <p style="margin: 0 0 10px; font-size: 11px; color: #64748b; line-height: 1.4;">
                                    ${escapeHtml(entry.locationText)}
                                </p>
                                <div style="display: flex; gap: 8px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                                    <a
                                        href="/program-profiles/${encodeURIComponent(entry.id)}"
                                        style="flex: 1; background: #800000; color: #ffffff; text-align: center; padding: 8px 10px; border-radius: 10px; text-decoration: none; font-size: 11px; font-weight: 800; letter-spacing: 0.05em;"
                                    >
                                        DETAIL
                                    </a>
                                    <a
                                        href="https://www.google.com/maps?q=${entry.lat},${entry.lng}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        style="background: #f1f5f9; color: #334155; text-align: center; padding: 8px 12px; border-radius: 10px; text-decoration: none; font-size: 11px; font-weight: 700;"
                                    >
                                        MAPS
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                }

                // State Drill-Down
                let geoLayer = null;
                let activeProvinceKey = null;
                const provinceMap = new Map(); // key -> { key, label, layer, entries: [], feature }
                const activeMarkersLayer = L.featureGroup().addTo(map);
                let maxProvinceCount = 1;

                function getHeatmapColor(count) {
                    if (count <= 0) return '#ffffff';
                    const ratio = count / maxProvinceCount;
                    if (ratio > 0.75) return '#800000';
                    if (ratio > 0.50) return '#b91c1c';
                    if (ratio > 0.25) return '#ef4444';
                    return '#fca5a5';
                }

                function getHeatmapOpacity(count) {
                    if (count <= 0) return 0.06;
                    const ratio = count / maxProvinceCount;
                    if (ratio > 0.75) return 0.82;
                    if (ratio > 0.50) return 0.72;
                    if (ratio > 0.25) return 0.62;
                    return 0.52;
                }

                function styleProvinceFeature(feature) {
                    const key = feature.properties.__geoKey;
                    const info = provinceMap.get(key);
                    const count = info ? info.entries.length : 0;

                    if (activeProvinceKey) {
                        if (key === activeProvinceKey) {
                            return {
                                color: '#fbbf24',
                                weight: 2.5,
                                opacity: 1,
                                fillColor: '#800000',
                                fillOpacity: 0.08
                            };
                        }
                        return {
                            color: 'rgba(255,255,255,0.22)',
                            weight: 0.8,
                            opacity: 0.4,
                            fillColor: '#0f172a',
                            fillOpacity: 0.35
                        };
                    }

                    return {
                        color: count > 0 ? '#ffffff' : 'rgba(255,255,255,0.35)',
                        weight: count > 0 ? 1.5 : 0.9,
                        opacity: 0.9,
                        fillColor: getHeatmapColor(count),
                        fillOpacity: getHeatmapOpacity(count)
                    };
                }

                function renderMarkersForProvince(key) {
                    activeMarkersLayer.clearLayers();
                    const info = provinceMap.get(key);
                    if (!info) return;

                    info.entries.forEach((entry) => {
                        const marker = L.circleMarker([entry.lat, entry.lng], {
                            radius: 8,
                            color: '#ffffff',
                            weight: 2.5,
                            fillColor: '#800000',
                            fillOpacity: 0.96
                        });

                        marker.on('mouseover', function () {
                            this.setStyle({ radius: 11, fillColor: '#a30000' });
                        });
                        marker.on('mouseout', function () {
                            this.setStyle({ radius: 8, fillColor: '#800000' });
                        });

                        marker.bindPopup(() => buildPopupHtml(entry), {
                            className: 'civic-leaflet-popup',
                            maxWidth: 280
                        });

                        entry.markerInstance = marker;
                        activeMarkersLayer.addLayer(marker);
                    });
                }

                function enterProvince(key, targetEntry = null) {
                    const info = provinceMap.get(key);
                    if (!info) return;

                    activeProvinceKey = key;
                    map.closePopup();

                    if (geoLayer) {
                        geoLayer.setStyle(styleProvinceFeature);
                    }

                    renderMarkersForProvince(key);

                    // Update UI panel
                    if (modeBadgeEl) modeBadgeEl.textContent = 'Detail Provinsi';
                    if (panelTitleEl) panelTitleEl.textContent = info.label;
                    if (panelSubtitleEl) {
                        panelSubtitleEl.textContent = info.entries.length > 0
                            ? `${info.entries.length} titik program ditemukan`
                            : 'Belum ada titik program di provinsi ini';
                    }
                    if (totalCountEl) totalCountEl.textContent = String(info.entries.length);
                    if (backBtn) backBtn.classList.remove('hidden');
                    if (legendCard) legendCard.classList.add('hidden');

                    if (targetEntry && targetEntry.markerInstance) {
                        map.flyTo([targetEntry.lat, targetEntry.lng], 12, { duration: 0.65 });
                        setTimeout(() => targetEntry.markerInstance.openPopup(), 350);
                    } else if (info.layer) {
                        map.fitBounds(info.layer.getBounds(), { padding: [40, 40], maxZoom: 10 });
                    }

                    renderList(searchInput ? searchInput.value : '');
                }

                function exitToNationalHeatmap() {
                    activeProvinceKey = null;
                    map.closePopup();
                    activeMarkersLayer.clearLayers();

                    if (geoLayer) {
                        geoLayer.setStyle(styleProvinceFeature);
                    }

                    if (modeBadgeEl) modeBadgeEl.textContent = 'Heatmap Provinsi';
                    if (panelTitleEl) panelTitleEl.textContent = 'Peta Sebaran Program';
                    if (panelSubtitleEl) panelSubtitleEl.textContent = 'Klik provinsi untuk lihat titik program';
                    if (totalCountEl) totalCountEl.textContent = String(validPrograms.length);
                    if (backBtn) backBtn.classList.add('hidden');
                    if (legendCard) legendCard.classList.remove('hidden');

                    map.setView(defaultCenter, defaultZoom);
                    renderList(searchInput ? searchInput.value : '');
                }

                // 4. Daftar Provinsi / Titik di Panel
                function renderList(query = '') {
                    if (!locationListEl) return;
                    const q = query.trim().toLowerCase();
                    const fragment = document.createDocumentFragment();

                    // Jika sedang di dalam provinsi dan tidak mencari, tampilkan titik-titik di provinsi tsb
                    if (activeProvinceKey && !q) {
                        const info = provinceMap.get(activeProvinceKey);
                        const items = info ? info.entries : [];
                        if (items.length === 0) {
                            locationListEl.innerHTML = '<div class="text-xs text-slate-400 py-3 text-center">Belum ada titik di provinsi ini.</div>';
                            return;
                        }

                        items.slice(0, 60).forEach(entry => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full text-left px-2.5 py-2 rounded-xl hover:bg-red-50/80 transition-colors border border-transparent hover:border-red-100';
                            btn.innerHTML = `
                                <div class="text-xs font-bold text-slate-800 line-clamp-1">${escapeHtml(entry.title)}</div>
                                <div class="text-[10px] text-slate-500 line-clamp-1 mt-0.5">${escapeHtml(entry.locationText)}</div>
                            `;
                            btn.addEventListener('click', () => {
                                map.flyTo([entry.lat, entry.lng], 13, { duration: 0.6 });
                                if (entry.markerInstance) {
                                    setTimeout(() => entry.markerInstance.openPopup(), 250);
                                }
                                if (window.innerWidth < 768) locationListEl.classList.add('hidden');
                            });
                            fragment.appendChild(btn);
                        });
                    } else if (q) {
                        // Pencarian gabungan: Provinsi & Titik Program
                        const matchedProvinces = Array.from(provinceMap.values())
                            .filter(p => p.label.toLowerCase().includes(q))
                            .sort((a, b) => b.entries.length - a.entries.length);

                        const matchedEntries = validPrograms
                            .filter(e => e.searchIndex.includes(q))
                            .slice(0, 40);

                        if (matchedProvinces.length === 0 && matchedEntries.length === 0) {
                            locationListEl.innerHTML = '<div class="text-xs text-slate-400 py-3 text-center">Tidak ada hasil yang cocok.</div>';
                            return;
                        }

                        matchedProvinces.forEach(prov => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full flex items-center justify-between px-2.5 py-2 rounded-xl bg-slate-50 hover:bg-red-50 transition-colors text-left';
                            btn.innerHTML = `
                                <span class="text-xs font-extrabold text-slate-800">${escapeHtml(prov.label)}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full ${prov.entries.length > 0 ? 'bg-[#800000] text-white' : 'bg-slate-200 text-slate-600'}">${prov.entries.length}</span>
                            `;
                            btn.addEventListener('click', () => {
                                enterProvince(prov.key);
                                if (window.innerWidth < 768) locationListEl.classList.add('hidden');
                            });
                            fragment.appendChild(btn);
                        });

                        matchedEntries.forEach(entry => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full text-left px-2.5 py-2 rounded-xl hover:bg-red-50/80 transition-colors border border-transparent hover:border-red-100';
                            btn.innerHTML = `
                                <div class="text-xs font-bold text-slate-800 line-clamp-1">${escapeHtml(entry.title)}</div>
                                <div class="text-[10px] text-slate-500 line-clamp-1 mt-0.5">${escapeHtml(entry.locationText)}</div>
                            `;
                            btn.addEventListener('click', () => {
                                if (entry.provinceKey && provinceMap.has(entry.provinceKey)) {
                                    enterProvince(entry.provinceKey, entry);
                                } else {
                                    map.flyTo([entry.lat, entry.lng], 13, { duration: 0.6 });
                                }
                                if (window.innerWidth < 768) locationListEl.classList.add('hidden');
                            });
                            fragment.appendChild(btn);
                        });
                    } else {
                        // Level Nasional: urutkan provinsi dari jumlah titik terbanyak
                        const sortedProvinces = Array.from(provinceMap.values())
                            .sort((a, b) => b.entries.length - a.entries.length || a.label.localeCompare(b.label));

                        sortedProvinces.forEach(prov => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full flex items-center justify-between px-2.5 py-2 rounded-xl hover:bg-red-50/80 transition-colors text-left';
                            btn.innerHTML = `
                                <span class="text-xs font-bold text-slate-800">${escapeHtml(prov.label)}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full ${prov.entries.length > 0 ? 'bg-[#800000] text-white' : 'bg-slate-100 text-slate-500'}">${prov.entries.length} titik</span>
                            `;
                            btn.addEventListener('click', () => {
                                enterProvince(prov.key);
                                if (window.innerWidth < 768) locationListEl.classList.add('hidden');
                            });
                            fragment.appendChild(btn);
                        });
                    }

                    locationListEl.innerHTML = '';
                    locationListEl.appendChild(fragment);
                }

                // 5. Muat GeoJSON Provinsi Indonesia (Lokal, super cepat)
                fetch(geoJsonUrl)
                    .then(res => {
                        if (!res.ok) throw new Error('Gagal memuat data batas provinsi.');
                        return res.json();
                    })
                    .then(geojson => {
                        const features = Array.isArray(geojson.features) ? geojson.features : [];

                        features.forEach(feature => {
                            const rawProp = feature.properties?.Propinsi || feature.properties?.PROVINSI || '';
                            const geoKey = String(rawProp).trim().toUpperCase();
                            feature.properties.__geoKey = geoKey;

                            if (!provinceMap.has(geoKey)) {
                                provinceMap.set(geoKey, {
                                    key: geoKey,
                                    label: formatProvinceLabel(geoKey),
                                    layer: null,
                                    entries: [],
                                    feature
                                });
                            }
                        });

                        // Petakan setiap titik program ke provinsi (via nama, lalu fallback Point-in-Polygon)
                        validPrograms.forEach(entry => {
                            const normalized = normalizeProvinceKey(entry.raw.province);
                            let matchedKey = provinceMap.has(normalized) ? normalized : null;

                            if (!matchedKey) {
                                for (const f of features) {
                                    if (pointInFeature(entry.lng, entry.lat, f)) {
                                        matchedKey = f.properties.__geoKey;
                                        break;
                                    }
                                }
                            }

                            if (matchedKey && provinceMap.has(matchedKey)) {
                                entry.provinceKey = matchedKey;
                                provinceMap.get(matchedKey).entries.push(entry);
                            }
                        });

                        maxProvinceCount = Math.max(
                            1,
                            ...Array.from(provinceMap.values()).map(p => p.entries.length)
                        );

                        geoLayer = L.geoJSON(geojson, {
                            style: styleProvinceFeature,
                            onEachFeature: function (feature, layer) {
                                const key = feature.properties.__geoKey;
                                const info = provinceMap.get(key);
                                if (info) info.layer = layer;

                                const count = info ? info.entries.length : 0;
                                const label = info ? info.label : key;

                                layer.bindTooltip(
                                    `<div>${escapeHtml(label)}</div><div style="font-size:10px;opacity:0.85;">${count} Titik Program</div>`,
                                    {
                                        sticky: true,
                                        direction: 'top',
                                        className: 'civic-province-tooltip'
                                    }
                                );

                                layer.on('mouseover', function () {
                                    if (activeProvinceKey === key) return;
                                    this.setStyle({
                                        weight: 2.2,
                                        color: '#fbbf24',
                                        fillOpacity: activeProvinceKey ? 0.25 : Math.min(0.9, getHeatmapOpacity(count) + 0.15)
                                    });
                                });

                                layer.on('mouseout', function () {
                                    if (geoLayer) geoLayer.resetStyle(this);
                                });

                                layer.on('click', function () {
                                    enterProvince(key);
                                });
                            }
                        }).addTo(map);

                        renderList();
                    })
                    .catch(err => {
                        console.error(err);
                        showNotice('Batas provinsi gagal dimuat. Menampilkan seluruh titik langsung.');
                        // Fallback: tampilkan semua titik jika GeoJSON gagal
                        validPrograms.forEach(entry => {
                            const marker = L.circleMarker([entry.lat, entry.lng], {
                                radius: 8,
                                color: '#ffffff',
                                weight: 2.5,
                                fillColor: '#800000',
                                fillOpacity: 0.95
                            }).bindPopup(() => buildPopupHtml(entry), {
                                className: 'civic-leaflet-popup',
                                maxWidth: 280
                            });
                            activeMarkersLayer.addLayer(marker);
                        });
                    });

                // 6. Event Controls
                if (backBtn) {
                    backBtn.addEventListener('click', exitToNationalHeatmap);
                }

                if (resetBtn) {
                    resetBtn.addEventListener('click', function () {
                        if (searchInput) searchInput.value = '';
                        exitToNationalHeatmap();
                    });
                }

                if (toggleListBtn && locationListEl) {
                    toggleListBtn.addEventListener('click', function () {
                        locationListEl.classList.toggle('hidden');
                    });
                }

                let searchTimer = null;
                if (searchInput) {
                    searchInput.addEventListener('input', function (e) {
                        const q = e.target.value;
                        clearTimeout(searchTimer);
                        searchTimer = setTimeout(() => {
                            if (locationListEl && q.trim().length > 0) {
                                locationListEl.classList.remove('hidden');
                            }
                            renderList(q);
                        }, 120);
                    });
                }

                // Sinkronisasi ukuran peta saat resize / rotasi
                let resizeRaf = null;
                const scheduleInvalidate = () => {
                    if (resizeRaf) cancelAnimationFrame(resizeRaf);
                    resizeRaf = requestAnimationFrame(() => map.invalidateSize({ animate: false }));
                };

                if (typeof ResizeObserver !== 'undefined' && sectionEl) {
                    new ResizeObserver(scheduleInvalidate).observe(sectionEl);
                } else {
                    window.addEventListener('resize', scheduleInvalidate);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', startMap);
            } else {
                startMap();
            }
            window.addEventListener('load', startMap);
        })();
    </script>
@endcomponent
