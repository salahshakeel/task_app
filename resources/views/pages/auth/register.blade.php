@extends('components.layouts.guest-layout')

@section('content')

<x-auth-card 
    title="Create your account"
    subtitle="Enter your details below to get started"
>

    <x-flash-message :type="session('type')" :message="session('message')" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-input 
            label="Name" 
            name="name" 
            type="text" 
             
        />

        <x-input 
            label="Email address" 
            name="email" 
            type="email" 
             
        />

        <x-input 
            label="Password" 
            name="password" 
            type="password" 
             
        />

        <x-input 
            label="Confirm Password" 
            name="password_confirmation" 
            type="password" 
             
        />

        <x-primary-button type="submit">
            Create account
        </x-primary-button>
    </form>

    <p class="text-center mt-3">
        Already have an account? <x-link 
            href="{{ route('login') }}" 
            label="Sign in"
            class="text-primary"
        />
    </p>
</x-auth-card>

@endsection