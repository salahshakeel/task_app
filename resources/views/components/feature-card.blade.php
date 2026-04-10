@props([
    'title',
    'description'
])

<div class="card h-100 shadow-sm">
    <div class="card-body">
        <h6 class="fw-semibold mb-2">{{ $title }}</h6>
        <p class="text-secondary small mb-0">{{ $description }}</p>
    </div>
</div>