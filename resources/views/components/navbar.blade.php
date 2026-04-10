@props(['type' => 'guest'])

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        
        <x-link 
            href="{{ route('home') }}" 
            class="navbar-brand fw-bold" 
            label="{{ config('app.name') }}"
        />

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex gap-2">

    @auth
        <x-link 
            href="{{ route('tasks.index') }}" 
            class="btn btn-primary" 
            label="Tasks"
        />

        @can('viewAny', Illuminate\Notifications\DatabaseNotification::class)
            <x-link 
                href="{{ route('notifications.index') }}" 
                class="btn btn-outline-secondary" 
                label="Notifications"
            />
        @endcan

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <x-primary-button variant="btn btn-outline-secondary" type="submit">Logout</x-primary-button>
        </form>
    @else
        <x-link 
            href="{{ route('login') }}" 
            class="btn btn-outline-secondary" 
            label="Sign in"
        />

        <x-link 
            href="{{ route('register') }}" 
            class="btn btn-primary" 
            label="Create account"
        />
    @endauth

</div>
        </div>

    </div>
</nav>