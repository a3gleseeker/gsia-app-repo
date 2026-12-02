<x-layout :fluid="true">
    <x-slot:title>
        G.S. SIA Realty | Property Listings
    </x-slot:title>

    <style>
        /* Full banner image, shown uncropped (it already contains the headline and contact bar) */
        .gsia-banner img { display: block; width: 100%; height: auto; }

        /* Search bar: floats over the bottom edge of the banner (tablet and up).
           The overlap is capped so it never covers the contact bar printed in the image. */
        .gsia-hero { position: relative; z-index: 2; padding-top: 1rem; }
        @media (min-width: 576px) {
            .gsia-hero { padding-top: 0; margin-top: calc(-1 * min(1.2vw, 1.5rem)); }
        }
        .gsia-search .form-control,
        .gsia-search .form-select,
        .gsia-search .btn { min-height: 44px; }
        .gsia-search { max-width: 52rem; }
        .gsia-search .form-control,
        .gsia-search .form-select { border: 0; box-shadow: none; }
        #results { scroll-margin-top: 5rem; }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .gsia-results > .col > a { transition: transform .2s ease; }
            .gsia-results > .col > a:hover { transform: translateY(-4px); }
            .gsia-results > .col > a:hover .card { box-shadow: 0 .75rem 1.5rem rgba(120, 60, 0, .18) !important; }
        }

        .gsia-search .filter-row .form-control,
        .gsia-search .filter-row .form-select {
            background-color: #f6f6f4;
            border-radius: .5rem;
        }
    </style>

    {{-- Banner --}}
    <div class="gsia-banner">
        <img src="{{ asset('images/hero.jpg') }}"
             srcset="{{ asset('hero-640.jpg') }} 640w,
                     {{ asset('hero-1024.jpg') }} 1024w,
                     {{ asset('hero.jpg') }} 2048w"
             sizes="100vw"
             width="2048" height="758"
             fetchpriority="high"
             alt="G.S. SIA Realty: Bridging the gap. Call 0943 451 7110 or email gssiarealty@gmail.com">
    </div>

    {{-- Search --}}
    <section class="gsia-hero text-center">
        <div class="container">
            <h1 class="visually-hidden">Find Your Next Property</h1>

            <form method="GET" action="{{ url()->current() }}#results"
                  class="gsia-search mx-auto bg-white rounded-4 shadow border p-2" role="search">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <label for="q" class="visually-hidden">Search properties</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0 text-secondary">
                                <i class="bi bi-search" aria-hidden="true"></i>
                            </span>
                            <input type="search" id="q" name="q" value="{{ $q }}"
                                   class="form-control" placeholder="Search by name, city or postal code"
                                   enterkeyhint="search" autocomplete="off">
                        </div>
                    </div>

                    <div class="col-12 col-md-4 border-md-start">
                        <label for="type" class="visually-hidden">Property type</label>
                        <select id="type" name="type" class="form-select">
                            <option value="">All types</option>
                            @foreach ($types as $t)
                                <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-primary w-100 px-4 rounded-3">
                            Search
                        </button>
                    </div>
                </div>
                
                    {{-- Row 2: location and price range --}}
                    <div class="row g-2 align-items-center mt-1 pt-2 border-top filter-row">
                        <div class="col-12 col-md-4">
                            <label for="city" class="visually-hidden">Location</label>
                            <select id="city" name="city" class="form-select">
                                <option value="">All locations</option>
                                @foreach ($cities as $c)
                                    <option value="{{ $c }}" @selected($city === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="min_price" class="visually-hidden">Minimum price</label>
                            <input type="number" id="min_price" name="min_price" min="0" step="1"
                                value="{{ $min_price }}" class="form-control"
                                placeholder="Min price (₱)" inputmode="numeric">
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="max_price" class="visually-hidden">Maximum price</label>
                            <input type="number" id="max_price" name="max_price" min="0" step="1"
                                value="{{ $max_price }}" class="form-control"
                                placeholder="Max price (₱)" inputmode="numeric">
                        </div>

                        <div class="col-12 col-md-2 text-center text-md-start">
                            @if ($searching)
                                <a href="{{ url()->current() }}" class="btn btn-link text-secondary px-0">Clear Filters</a>
                            @endif
                        </div>
                    </div>
            </form>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm border-0 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($searching)
            {{-- Search results --}}
            <section id="results" aria-live="polite">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                    <h2 class="h4 fw-bold mb-0">
                        {{ $results->total() }} {{ Str::plural('result', $results->total()) }}
                        @if ($q !== '') for “{{ $q }}” @endif
                        @if ($type) <span class="badge text-bg-light border text-secondary fw-normal ms-1">{{ $type }}</span> @endif
                        @if ($city) <span class="badge text-bg-light border text-secondary fw-normal ms-1">{{ $city }}</span> @endif
                        @if (filled($min_price) || filled($max_price))
                            <span class="badge text-bg-light border text-secondary fw-normal ms-1">
                                ₱{{ filled($min_price) ? number_format((float) $min_price) : '0' }}
                                –
                                {{ filled($max_price) ? '₱' . number_format((float) $max_price) : 'any' }}
                            </span>
                        @endif
                    </h2>
                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm align-self-start">
                        <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Clear Filters
                    </a>
                </div>

                @if ($results->isNotEmpty())
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 gsia-results">
                        @foreach ($results as $property)
                            <div class="col">
                                <x-propertylisting :property="$property" />
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-5">
                        {{ $results->links() }}
                    </div>
                @else
                    <div class="text-center bg-body-tertiary border rounded-4 py-5 px-3">
                        <i class="bi bi-search display-4 text-secondary" aria-hidden="true"></i>
                        <h3 class="h5 mt-3">No matching listings</h3>
                        <p class="text-muted">Try a different keyword, or remove the type filter.</p>
                        <a href="{{ url()->current() }}" class="btn btn-primary">Show all listings</a>
                    </div>
                @endif
            </section>
        @else
            {{-- Default browse sections --}}
            <x-property-section
                title="Featured Listings"
                subtitle="Recently added listings"
                :properties="$newProperties" />

            <x-property-section
                title="Might like"
                subtitle="A random pick from our listings"
                icon="shuffle"
                :properties="$randomProperties" />

            @if ($newProperties->isEmpty() && $randomProperties->isEmpty())
                <div class="text-center bg-body-tertiary border rounded-4 py-5 px-3">
                    <i class="bi bi-house-door display-4 text-secondary" aria-hidden="true"></i>
                    <h3 class="h5 mt-3">No Property Found</h3>
                    <p class="text-muted">Try a different keyword, or change your filters.</p>
                </div>
            @endif
        @endif
    </div>
    <x-consent-banner />
</x-layout>