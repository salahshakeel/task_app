@extends('components.layouts.guest-layout')

@section('content')

    <x-hero>
        <x-slot>
            <h5 class="fw-semibold mb-3">Overview</h5>

            <p class="text-secondary mb-3">
                Designed for site managers and operational teams to track tasks
                and ensure standards are met efficiently.
            </p>

            <ul class="ps-3 text-secondary">
                <li class="mb-2">Assign tasks to team members</li>
                <li class="mb-2">Track deadlines and overdue work</li>
                <li class="mb-2">Record non-compliance issues</li>
                <li class="mb-2">Capture corrective actions</li>
            </ul>
        </x-slot>
    </x-hero>

    <section class="mt-5">
        <h4 class="fw-semibold mb-4">Key capabilities</h4>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <x-feature-card 
                    title="Create tasks" 
                    description="Define tasks with clear descriptions and deadlines." 
                />
            </div>

            <div class="col-sm-6 col-lg-3">
                <x-feature-card 
                    title="Assign responsibility" 
                    description="Allocate tasks to the appropriate team members." 
                />
            </div>

            <div class="col-sm-6 col-lg-3">
                <x-feature-card 
                    title="Track progress" 
                    description="Monitor task status and completion in real time." 
                />
            </div>

            <div class="col-sm-6 col-lg-3">
                <x-feature-card 
                    title="Ensure compliance" 
                    description="Record issues and corrective actions when needed." 
                />
            </div>
        </div>
    </section>

@endsection