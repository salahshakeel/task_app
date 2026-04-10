@props([
    'title' => 'Manage compliance tasks with confidence',
    'description' => 'A simple system for managing operational tasks. Assign responsibilities, monitor progress, and ensure compliance across your organisation.',
    'showButtons' => true
])

<div class="row align-items-center g-5">
    
    <!-- Left Content -->
    <div class="col-lg-6 d-flex flex-column justify-content-center">
        <h1 class="fw-bold display-5">{{ $title }}</h1>
        
        <p class="mt-3 text-secondary lead" style="max-width: 500px;">
            {{ $description }}
        </p>

        @if($showButtons)
        <div class="mt-4 d-flex flex-wrap gap-2">
            <x-link 
                href="{{ route('login') }}" 
                class="btn btn-primary px-4 py-2" 
                label="Start now"
            />
             <x-link 
                href="{{ route('register') }}" 
                class="btn btn-outline-secondary px-4 py-2" 
                label="Create account"
            />
           
        </div>
        @endif
    </div>

    <!-- Right Content -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                {{ $slot }}
            </div>
        </div>
    </div>

</div>