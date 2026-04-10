@extends('components.layouts.guest-layout')

@section('content')

<x-auth-card 
    title="Sign in to your account"
    subtitle="Enter your details below to continue"
>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-input 
            label="Email address" 
            name="email" 
            type="email" 
            required 
        />

        <x-input 
            label="Password" 
            name="password" 
            type="password" 
            required 
        />

        <x-checkbox 
            name="remember" 
            label="Remember me"
        />

        <x-primary-button>
            Sign in
        </x-primary-button>
    </form>

    <div class="text-center mt-4">
        <small class="text-secondary">
            Don’t have an account?
            <x-link 
                href="{{ route('register') }}" 
                label="Sign up"
                class="text-primary"
            />
        </small>
    </div>

</x-auth-card>

@endsection