@props([
    'title',
    'subtitle' => null
])

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h4 class="fw-semibold mb-3 text-center">
                    {{ $title }}
                </h4>

                @if($subtitle)
                    <p class="text-secondary text-center mb-4">
                        {{ $subtitle }}
                    </p>
                @endif

                {{ $slot }}

            </div>
        </div>

    </div>
</div>