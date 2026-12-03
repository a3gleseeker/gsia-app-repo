<x-layout>
    <x-slot:title>
        {{ $property->name }}
    </x-slot:title>

    <x-slot:head>
        @php
            $ogFirst = $property->images->first();
            $ogImage = $ogFirst ? url($ogFirst->url) : null;
            $ogDesc  = $property->description
                ? \Illuminate\Support\Str::limit(strip_tags($property->description), 180)
                : $property->type . ' in ' . $property->city . ' - PHP ' . number_format($property->price, 0);
        @endphp
        <meta name="description" content="{{ $ogDesc }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="G.S. SIA Realty">
        <meta property="og:title" content="{{ $property->name }} - ₱{{ number_format($property->price, 0) }}">
        <meta property="og:description" content="{{ $ogDesc }}">
        <meta property="og:url" content="{{ route('properties.show', $property) }}">
        @if ($ogImage)
            <meta property="og:image" content="{{ $ogImage }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif
    </x-slot:head>

    @php
        $pricePerSqm = (float) $property->size > 0 ? (float) $property->price / (float) $property->size : null;
        $propertyTypes = ['Residential', 'Commercial', 'Industrial', 'Lot'];
    @endphp

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.1/dist/maplibre-gl.css" rel="stylesheet">
    <link href="{{ asset('css/showprop.css') }}" rel="stylesheet">

    <div class="container py-4 pd">
        {{-- Top bar --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('home') }}" class="pd-back">&larr; Back to listings</a>

            <div class="d-flex align-items-center gap-2 pd-actions">
            @unless ($property->status === 'sold')
                @php
                    $shareUrl  = route('properties.show', $property);
                    $shareText = $property->name . ' - ₱' . number_format($property->price, 0) . ' in ' . $property->city;
                    $su = urlencode($shareUrl);
                    $sb = urlencode($shareText . ' ' . $shareUrl);
                @endphp
                <div class="dropdown pd-share">
                    <button type="button" id="shareToggle" class="btn btn-outline-dark btn-sm px-3"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="true"
                            data-title="{{ $property->name }}" data-text="{{ $shareText }}" data-url="{{ $shareUrl }}">
                        <i class="bi bi-share" aria-hidden="true"></i><span>Share</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-label="Share this property">
                        <li>
                            <a class="dropdown-item" target="_blank" rel="noopener noreferrer"
                               href="https://www.facebook.com/sharer/sharer.php?u={{ $su }}">
                                <i class="bi bi-facebook pd-brand-facebook" aria-hidden="true"></i>Facebook
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" target="_blank" rel="noopener noreferrer"
                               href="https://wa.me/?text={{ $sb }}">
                                <i class="bi bi-whatsapp pd-brand-whatsapp" aria-hidden="true"></i>WhatsApp
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button type="button" class="dropdown-item" id="copyLinkBtn" data-url="{{ $shareUrl }}">
                                <i class="bi bi-link-45deg" aria-hidden="true"></i><span>Copy link</span>
                            </button>
                        </li>
                    </ul>
                </div>
                <span class="visually-hidden" role="status" aria-live="polite" id="shareStatus"></span>
            @endunless

            @can('level-1')
                <div class="navbar-brand">
                    <button type="button" class="btn btn-dark btn-sm px-3"
                        data-bs-toggle="modal" data-bs-target="#editPropertyModal">
                    Edit property
                    </button>
                    <!--
                        <button type="button" class="btn btn-dark btn-sm px-3"
                            data-bs-toggle="modal" data-bs-target="#">
                            Unlist Property
                        </button>
                    -->
                </div>
            @endcan
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4 g-xl-5">
            {{-- Main column --}}
            <div class="col-12 col-lg-8">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <h1 class="pd-title">{{ $property->name }}</h1>
                        <p class="pd-address">{{ $property->city }}, {{ $property->postal }}</p>
                    </div>
                    <span class="pd-status {{ $property->status === 'sold' ? 'is-sold' : 'is-available' }} mt-2">
                        {{ $property->status === 'sold' ? 'Sold' : 'Available' }}
                    </span>
                </div>

                {{-- Gallery --}}
                @if ($property->images->isNotEmpty())
                    <div class="pd-gallery">
                        <div id="propertyCarousel" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner">
                                @foreach ($property->images as $img)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ $img->url }}" alt="{{ $property->name }}, photo {{ $loop->iteration }}"
                                             @unless ($loop->first) loading="lazy" @endunless>
                                    </div>
                                @endforeach
                            </div>

                            @if ($property->images->count() > 1)
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous photo</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#propertyCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next photo</span>
                                </button>
                            @endif
                        </div>

                        <span class="pd-counter" id="galleryCounter">1 / {{ $property->images->count() }}</span>

                        @if ($property->status === 'sold')
                            <div class="pd-sold-veil"><span>Sold</span></div>
                        @endif
                    </div>

                    @if ($property->images->count() > 1)
                        <div class="pd-thumbs" id="galleryThumbs">
                            @foreach ($property->images as $img)
                                <button type="button" class="pd-thumb {{ $loop->first ? 'is-active' : '' }}"
                                        data-bs-target="#propertyCarousel" data-bs-slide-to="{{ $loop->index }}"
                                        aria-label="Show photo {{ $loop->iteration }}">
                                    <img src="{{ $img->url }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="pd-gallery pd-empty">No photos yet</div>
                @endif

                {{-- Key facts --}}
                <dl class="pd-facts">
                    <div class="pd-fact">
                        <dt>Type</dt>
                        <dd>{{ $property->type }}</dd>
                    </div>
                    <div class="pd-fact">
                        <dt>Size</dt>
                        <dd>{{ number_format($property->size, 2) }} sqm</dd>
                    </div>
                    @if ($pricePerSqm)
                        <div class="pd-fact">
                            <dt>Price per sqm</dt>
                            <dd>₱{{ number_format($pricePerSqm, 0) }}</dd>
                        </div>
                    @endif
                    <div class="pd-fact">
                        <dt>City</dt>
                        <dd>{{ $property->city }}</dd>
                    </div>
                </dl>

                {{-- Description --}}
                @if ($property->description)
                    <section class="pd-section">
                        <h2>About this property</h2>
                        <p class="pd-description">{{ $property->description }}</p>
                    </section>
                @endif

                {{-- Location --}}
                @if ($property->latitude && $property->longitude)
                    <section class="pd-section">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <h2 class="mb-0">Location</h2>
                            <div class="btn-group btn-group-sm map-styles" data-map="map" role="group" aria-label="Map style">
                                <button type="button" class="btn btn-outline-secondary" data-style="colorful" aria-pressed="false">Colorful</button>
                                <button type="button" class="btn btn-outline-secondary" data-style="satellite" aria-pressed="false">Satellite</button>
                                <button type="button" class="btn btn-outline-secondary" data-style="standard" aria-pressed="false">Standard</button>
                            </div>
                        </div>
                        <div id="map" class="pd-map"
                             data-lat="{{ $property->latitude }}"
                             data-lng="{{ $property->longitude }}"
                             data-name="{{ $property->name }}"></div>
                        <a class="pd-maplink" target="_blank" rel="noopener"
                           href="https://www.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}">
                            Open in Google Maps
                        </a>
                    </section>
                @endif
            </div>

            <div class="col-12 col-lg-4">
                <aside class="pd-panel">
                    <div class="pd-price">₱{{ number_format($property->price, 2) }}</div>
                    <span>Viewed by {{$view_count}} people</span>
                    @if ($pricePerSqm)
                        <div class="pd-price-sub">About ₱{{ number_format($pricePerSqm, 0) }} per sqm</div>
                    @endif

                    <hr>

                    <p class="pd-meta">
                        Listed {{ $property->created_at->diffForHumans() }}@if ($property->user) by {{ $property->user->name }}@endif
                    </p>

                    @auth
                    @else
                        @unless ($property->status === 'sold')
                            <button type="button" class="btn btn-dark pd-inquire"
                                    data-bs-toggle="modal" data-bs-target="#inquiryModal">
                                Inquire now
                            </button>
                        @endunless
                    @endauth


                </aside>
            </div>
        </div>
    </div>

    {{-- Mobile bar: price + Inquire always in reach on phones --}}
    <div class="pd-mobile-bar d-lg-none">
        <div class="pd-mobile-bar-price">₱{{ number_format($property->price, 2) }}</div>
        @unless ($property->status === 'sold')
            <button type="button" class="btn btn-dark"
                    data-bs-toggle="modal" data-bs-target="#inquiryModal">
                Inquire
            </button>
        @else
            <span class="pd-status is-sold">Sold</span>
        @endunless
    </div>

    @unless ($property->status === 'sold')
        <x-inquiryform :property="$property" />
    @endunless

    @can('level-1')
        {{-- Edit modal --}}
        <div class="modal fade pd-modal" id="editPropertyModal" tabindex="-1"
             aria-labelledby="editPropertyLabel" aria-hidden="true"
             data-reopen="{{ ($errors->any() || session('reopen_modal')) ? '1' : '0' }}">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <form class="modal-content" method="POST"
                      action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title" id="editPropertyLabel">Edit property</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="pd-group">
                            <h6>Details</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" name="name" class="form-control"
                                           value="{{ old('name', $property->name) }}" required>
                                </div>

                                <div class="col-md-8">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" id="city" name="city" class="form-control"
                                           value="{{ old('city', $property->city) }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="postal" class="form-label">Postal code</label>
                                    <input type="text" id="postal" name="postal" class="form-control"
                                           value="{{ old('postal', $property->postal) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="price" class="form-label">Price (₱)</label>
                                    <input type="number" step="0.01" min="0" id="price" name="price" class="form-control"
                                           value="{{ old('price', $property->price) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="size" class="form-label">Size (sqm)</label>
                                    <input type="number" step="0.01" min="0" id="size" name="size" class="form-control"
                                           value="{{ old('size', $property->size) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="type" class="form-label">Type</label>
                                    <select id="type" name="type" class="form-select" required>
                                        @foreach ($propertyTypes as $option)
                                            <option value="{{ $option }}" @selected(old('type', $property->type) === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="edit_status" class="form-label">Status</label>
                                    <select id="edit_status" name="status"
                                            class="form-select @error('status') is-invalid @enderror" required>
                                        @foreach (['active' => 'Active', 'sold' => 'Sold', 'archived' => 'Archived', 'reserved' => 'Reserved'] as $value => $label)
                                            <option value="{{ $value }}"
                                                {{ old('status', $property->status) === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea id="description" name="description" rows="4"
                                              class="form-control">{{ old('description', $property->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pd-group">
                            <h6>Photos</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Current photos</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse ($property->images as $img)
                                            <div class="position-relative">
                                                <img src="{{ $img->url }}" alt="" class="rounded"
                                                     style="width: 110px; height: 80px; object-fit: cover;">
                                                <button type="submit" form="delete-image-{{ $img->id }}"
                                                        class="btn btn-danger btn-sm position-absolute top-0 end-0 py-0 px-1"
                                                        aria-label="Remove photo"
                                                        onclick="return confirm('Remove this photo?')">&times;</button>
                                            </div>
                                        @empty
                                            <span class="text-muted small">No photos yet.</span>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="images" class="form-label">Add photos</label>
                                    <input type="file" id="images" name="images[]" class="form-control"
                                           accept="image/*" multiple>
                                    <div class="form-text">Maximum 1 MB per photo, up to 10 at a time. You can pick more than once.</div>
                                    <div id="selectedImages" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="pd-group">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <h6 class="mb-0">Map location</h6>
                                <div class="btn-group btn-group-sm map-styles" data-map="picker" role="group" aria-label="Map style">
                                    <button type="button" class="btn btn-outline-secondary" data-style="colorful" aria-pressed="false">Colorful</button>
                                    <button type="button" class="btn btn-outline-secondary" data-style="satellite" aria-pressed="false">Satellite</button>
                                    <button type="button" class="btn btn-outline-secondary" data-style="standard" aria-pressed="false">Standard</button>
                                </div>
                            </div>
                            <p class="text-muted small mb-2">Click the map to place the pin.</p>
                            <div id="picker" style="height: 280px;" class="rounded border"></div>
                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $property->latitude) }}">
                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $property->longitude) }}">
                            <button type="button" id="clearPin" class="btn btn-link btn-sm px-0">Remove pin</button>
                        </div>
                    </div>

                    <div class="modal-footer flex-nowrap gap-2">
                        <button type="button" class="btn btn-danger me-auto" id="deleteBtn">
                            Delete<span class="d-none d-sm-inline"> Listing</span>
                        </button>

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">
                            Save<span class="d-none d-sm-inline"> changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Separate forms (outside the edit form, since forms can't be nested) --}}
        <form id="deleteForm" method="POST" action="{{ route('properties.destroy', $property) }}">
            @csrf
            @method('DELETE')
        </form>

        @foreach ($property->images as $img)
            <form id="delete-image-{{ $img->id }}" method="POST"
                  action="{{ route('properties.images.destroy', [$property, $img]) }}">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endcan

    {{-- MapLibre first, then the page script (public/js/showprop.js) --}}
    <script src="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>

    {{-- Map style switch (Colorful / Satellite / Standard), same sources as the post-property page.
         Runs before showprop.js so it can remember the maps that script creates. --}}
    <style>
        @media (pointer: coarse) { .map-styles .btn { min-height: 44px; } }
    </style>
    <script>
        (function () {
            var Original = maplibregl.Map;
            var maps = {};

            var raster = function (tiles, attribution) {
                return {
                    version: 8,
                    sources: { base: { type: 'raster', tiles: [tiles], tileSize: 256, attribution: attribution } },
                    layers: [{ id: 'base', type: 'raster', source: 'base' }]
                };
            };
            var styles = {
                colorful:  'https://tiles.openfreemap.org/styles/bright',
                standard:  raster('https://tile.openstreetmap.org/{z}/{x}/{y}.png', '&copy; OpenStreetMap contributors'),
                satellite: raster('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', 'Imagery &copy; Esri')
            };

            function setActive(group, name) {
                group.querySelectorAll('button[data-style]').forEach(function (b) {
                    var on = b.getAttribute('data-style') === name;
                    b.classList.toggle('active', on);
                    b.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
            }

            // Work out which style a map started with, so the right button looks selected
            function guess(style) {
                if (typeof style === 'string') return style.indexOf('openfreemap') > -1 ? 'colorful' : null;
                var t = style && style.sources && style.sources.base && style.sources.base.tiles;
                var url = (t && t[0]) || '';
                if (url.indexOf('arcgisonline') > -1) return 'satellite';
                if (url.indexOf('openstreetmap') > -1) return 'standard';
                return null;
            }

            class TrackedMap extends Original {
                constructor(options) {
                    super(options);
                    var c = options && options.container;
                    var id = typeof c === 'string' ? c : (c && c.id);
                    if (!id) return;
                    maps[id] = this;
                    var group = document.querySelector('.map-styles[data-map="' + id + '"]');
                    var name = guess(options.style);
                    if (group && name) setActive(group, name);
                }
            }
            maplibregl.Map = TrackedMap;

            var groups = document.querySelectorAll('.map-styles');

            // If the map class could not be wrapped, hide the buttons rather than show dead ones
            if (maplibregl.Map !== TrackedMap) {
                groups.forEach(function (g) { g.hidden = true; });
                return;
            }

            groups.forEach(function (group) {
                group.addEventListener('click', function (e) {
                    var btn = e.target.closest('button[data-style]');
                    var map = maps[group.getAttribute('data-map')];
                    if (!btn || !map) return;
                    map.setStyle(styles[btn.getAttribute('data-style')]);
                    setActive(group, btn.getAttribute('data-style'));
                });
            });
        })();
    </script>
    <script src="{{ asset('js/showprop.js') }}"></script>

    <style>
        .pd-actions {
            --pd-brand-facebook: #1877f2;
            --pd-brand-whatsapp: #1fa855;
        }
        .pd-actions .navbar-brand { margin: 0; padding: 0; }
        .pd-actions > .pd-share > .btn,
        .pd-actions .navbar-brand .btn {
            min-height: 44px;
            display: inline-flex; align-items: center; gap: .5rem;
        }
        .pd-share .dropdown-menu { min-width: 13rem; padding: .5rem; border-radius: .75rem; }
        .pd-share .dropdown-item {
            display: flex; align-items: center; gap: .75rem;
            min-height: 44px; padding: .5rem .75rem; border-radius: .5rem;
        }
        .pd-share .dropdown-item i { font-size: 1.15rem; width: 1.25rem; text-align: center; }
        .pd-share .dropdown-item:hover,
        .pd-share .dropdown-item:focus-visible { background: #fff4e3; color: #3b2410; }
        .pd-brand-facebook { color: var(--pd-brand-facebook); }
        .pd-brand-whatsapp { color: var(--pd-brand-whatsapp); }
    </style>

    <script>
        (function () {
            var toggle   = document.getElementById('shareToggle');
            if (!toggle) return;
            var copyBtn  = document.getElementById('copyLinkBtn');
            var statusEl = document.getElementById('shareStatus');

            var touch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
            if (navigator.share && touch) {
                toggle.removeAttribute('data-bs-toggle');
                toggle.removeAttribute('aria-expanded');
                toggle.removeAttribute('aria-haspopup');
                toggle.addEventListener('click', function () {
                    navigator.share({
                        title: toggle.getAttribute('data-title'),
                        text:  toggle.getAttribute('data-text'),
                        url:   toggle.getAttribute('data-url')
                    }).catch(function () {});
                });
            }

            if (!copyBtn) return;
            copyBtn.addEventListener('click', function () {
                var url   = copyBtn.getAttribute('data-url');
                var label = copyBtn.querySelector('span');
                var icon  = copyBtn.querySelector('i');
                var oldText = label.textContent, oldIcon = icon.className;

                function done(ok) {
                    label.textContent = ok ? 'Link copied' : 'Copy failed';
                    icon.className = ok ? 'bi bi-check2' : 'bi bi-exclamation-circle';
                    statusEl.textContent = ok ? 'Link copied to clipboard' : 'Could not copy the link';
                    setTimeout(function () {
                        if (window.bootstrap) bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
                        label.textContent = oldText; icon.className = oldIcon;
                    }, 1200);
                }
                function fallback() {
                    var t = document.createElement('textarea');
                    t.value = url; t.setAttribute('readonly', '');
                    t.style.position = 'fixed'; t.style.opacity = '0';
                    document.body.appendChild(t); t.select();
                    var ok = false;
                    try { ok = document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(t);
                    done(ok);
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(function () { done(true); }, fallback);
                } else {
                    fallback();
                }
            });
        })();
    </script>
</x-layout>