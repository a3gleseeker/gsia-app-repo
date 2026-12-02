@php $consentChoice = request()->cookie('gsia_consent'); @endphp

@unless (in_array($consentChoice, ['accepted', 'declined'], true))
    <div class="modal fade" id="consentModal" tabindex="-1"
         aria-labelledby="consentTitle" aria-describedby="consentBody"
         data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow">
                <form method="POST" action="/consent">
                    @csrf

                    <div class="modal-header border-0 pb-0">
                        <h2 class="modal-title h5" id="consentTitle">
                            <i class="bi bi-shield-check me-2" aria-hidden="true"></i>Your privacy matters
                        </h2>
                    </div>

                    <div class="modal-body" id="consentBody">
                        <p>To improve our services and know more about our website visitors, we collect the following.</p>
                        <ul class="mb-3">
                            <li>Your IP address and approximate location (country, region and city)</li>
                            <li>Your device type, operating system and browser</li>
                            <li>Which property you viewed</li>
                        </ul>
                        <p class="mb-2">We also save a random ID in a cookie on your device so the same visit isn't counted twice.</p>
                        <p class="small text-secondary mb-0">
                            You can use the whole site whichever you choose, and you can change your mind at any time.
                            Read our <a href="{{ route ('privacy') }}">Privacy Policy</a>.
                        </p>
                    </div>

                    <div class="modal-footer border-0 pt-0 flex-column-reverse flex-sm-row gap-2">
                        <button type="submit" name="choice" value="declined"
                                class="btn btn-outline-secondary flex-fill" style="min-height: 48px;">
                            Decline
                        </button>
                        <button type="submit" name="choice" value="accepted"
                                class="btn btn-primary flex-fill" style="min-height: 48px;">
                            Accept
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            var el = document.getElementById('consentModal');
            if (el && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });
    </script>
@endunless