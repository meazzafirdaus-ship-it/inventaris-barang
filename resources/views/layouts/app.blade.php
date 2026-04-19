<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --primary: #3b82f6;
                --primary-dark: #1e40af;
                --secondary: #8b5cf6;
                --accent: #ec4899;
                --success: #10b981;
                --warning: #f59e0b;
                --danger: #ef4444;
                --light-bg: #f8fafc;
                --card-bg: #ffffff;
                --border: #e2e8f0;
                --text-primary: #1f2937;
                --text-secondary: #6b7280;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background-color: #f3f4f6;
                color: var(--text-primary);
                line-height: 1.6;
            }

            .container-app {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            main {
                flex: 1;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.625rem 1.25rem;
                border-radius: 0.5rem;
                border: none;
                cursor: pointer;
                font-weight: 500;
                transition: all 0.3s ease;
                text-decoration: none;
            }

            .btn-primary {
                background-color: var(--primary);
                color: white;
            }

            .btn-primary:hover {
                background-color: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            }

            .btn-secondary {
                background-color: var(--secondary);
                color: white;
            }

            .btn-secondary:hover {
                background-color: #7c3aed;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
            }

            .card {
                background-color: var(--card-bg);
                border: 1px solid var(--border);
                border-radius: 0.75rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }

            .card:hover {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .page-header {
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                padding: 2rem 0;
                color: white;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .page-header h1 {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .page-header p {
                opacity: 0.9;
                font-size: 1rem;
            }

            .alert {
                padding: 1rem 1.5rem;
                border-radius: 0.5rem;
                margin-bottom: 1.5rem;
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .alert-success {
                background-color: #d1fae5;
                color: #065f46;
                border: 1px solid #6ee7b7;
            }

            .alert-danger {
                background-color: #fee2e2;
                color: #7f1d1d;
                border: 1px solid #fca5a5;
            }

            .alert-warning {
                background-color: #fef3c7;
                color: #92400e;
                border: 1px solid #fcd34d;
            }

            .badge {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
                padding: 0.375rem 0.75rem;
                border-radius: 9999px;
                font-size: 0.875rem;
                font-weight: 500;
            }

            .badge-success {
                background-color: #dcfce7;
                color: #166534;
            }

            .badge-danger {
                background-color: #fee2e2;
                color: #991b1b;
            }

            .badge-warning {
                background-color: #fef08a;
                color: #854d0e;
            }

            .badge-info {
                background-color: #cffafe;
                color: #164e63;
            }
        </style>
    </head>
    <body>
        <div class="container-app">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <div class="page-header">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <!-- Page Content -->
            <main class="py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
