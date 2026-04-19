@extends('errors::minimal')

@section('title', __('Page Expired'))
@section('code', '419')
@section('message')
    {{ __('Page Expired') }}
    <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('The page has expired due to inactivity or an invalid CSRF token.') }}
        {{ __('Please refresh, clear your browser cookies, or sign in again.') }}
    </p>

    <div class="mt-6">
        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded hover:bg-blue-700">
            {{ __('Back to Login') }}
        </a>
    </div>
@endsection
