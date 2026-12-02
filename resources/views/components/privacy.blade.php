<x-layout>
    <x-slot:title>
        Privacy Policy | G.S. SIA Realty
    </x-slot:title>

    <x-slot:head>
        <meta name="description" content="How G.S. SIA Realty collects and uses visitor information on this website.">
    </x-slot:head>

    @php $choice = request()->cookie('gsia_consent'); @endphp

    <div class="row justify-content-center py-2 py-md-4">
        <div class="col-12 col-lg-9 col-xl-8">
            <h1 class="h2 mb-1">Privacy Policy</h1>
            <p class="text-secondary mb-4">G.S. SIA Realty &middot; Last updated: 12/3/2026</p>

            <h2 class="h5 mt-4">What we collect</h2>
            <p>When you open a property listing <strong>and you have accepted</strong>, we record:</p>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr><th scope="col">Information</th><th scope="col">Why</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>IP address</td><td>To work out your approximate location and to spot unusual traffic</td></tr>
                        <tr><td>Country, region and city (approximate)</td><td>To see where interest in our listings comes from</td></tr>
                        <tr><td>Device type, operating system and browser</td><td>To make sure the site works well on the devices people use</td></tr>
                        <tr><td>The property you viewed, and when</td><td>To show how many people viewed each listing</td></tr>
                        <tr><td>A random visitor ID (cookie)</td><td>So the same visitor isn't counted twice</td></tr>
                        <tr><td>Your account, if you are signed in as staff</td><td>To know which user viewed the listing</td></tr>
                    </tbody>
                </table>
            </div>
            <p>If you send us an inquiry, we also keep the contact details and message you give us, so we can reply.</p>

            <h2 class="h5 mt-4">If you decline</h2>
            <p>We don't record the information above, and we remove the visitor ID cookie. You can still browse every listing and send an inquiry.</p>

            <h2 class="h5 mt-4">Cookies we use</h2>
            <ul>
                <li><strong>gsia_consent</strong>: remembers your choice</li>
                <li><strong>visitor_id</strong>: the random visitor ID, only if you accepted (1 year).</li>
                <li><strong>Session and security cookies</strong>: needed for the site and for staff sign-in to work.</li>
            </ul>

            <h2 class="h5 mt-4">Who can see it</h2>
            <p>Authorized G.S. SIA Realty staff.</p>

            <h2 class="h5 mt-4">Your rights</h2>
            <p>
                Under the Data Privacy Act of 2012 you may ask to see, correct, or delete your personal information,
                object to its use, and withdraw your consent at any time. Contact us at
                <a href="mailto:gssiarealty@gmail.com">gssiarealty@gmail.com</a>.
                You may also complain to the National Privacy Commission.
            </p>

            <!--div class="card border shadow-sm rounded-4 mt-4" id="privacy-choice">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5">Your choice</h2>
                    <p class="mb-3">
                        @if ($choice === 'accepted')
                            You have <strong>accepted</strong> visit tracking.
                        @elseif ($choice === 'declined')
                            You have <strong>declined</strong> visit tracking.
                        @else
                            You haven't chosen yet.
                        @endif
                        You can change this at any time.
                    </p>
                    <form method="POST" action="/consent" class="d-flex flex-column flex-sm-row gap-2">
                        @csrf
                        <button type="submit" name="choice" value="accepted" class="btn btn-primary px-4" style="min-height: 48px;">Accept tracking</button>
                        <button type="submit" name="choice" value="declined" class="btn btn-outline-secondary px-4" style="min-height: 48px;">Decline tracking</button>
                    </form>
                </div>
            </div-->
        </div>
    </div>
</x-layout>