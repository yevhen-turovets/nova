<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to your account - DemoSuite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
        const isSeller = window.location.pathname.includes("seller");

        if (isSeller) {
            document.body.classList.add('seller-page');
        }

        const isDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const logo = document.getElementById('logo');

        if (isDarkMode) {
            logo.src = '/images/logo-dark.svg';
            document.body.classList.add('dark');
        }
    });
    </script>
    <style>
        @font-face {
        font-family: "Britti-Sans-Regular";
        src: url("/fonts/Britti-Sans-Regular.otf") format("opentype");
        }
        body {
            min-width: 375px;
            background-color: #ffffff;
            font-family: "Britti-Sans-Regular", sans-serif;
        }
        .form-input {
            @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-300 focus:ring-0;
        }
        .fieldsLaravel{
            width: 100%;
            padding: 10px 14px;
            box-shadow: 0px 1px 1px rgba(0,0,0,0.12),
            0px 2px 5px rgba(102, 126, 118, 0.08);
        }
        .fieldsLaravel:-webkit-autofill {
            box-shadow: 0 0 0px 1000px white inset !important;
            -webkit-text-fill-color: #383F45 !important;
            transition: background-color 9999s ease-in-out 0s !important;
        }
        .dark .fieldsLaravel:-webkit-autofill {
            box-shadow: 0 0 0px 1000px #383F45 inset !important;
            -webkit-text-fill-color: #9EA5AD !important;
            transition: background-color 9999s ease-in-out 0s !important;
        }
        .email-input-container {
            position: relative;
        }
        .email-input-container::before {
            content: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMHB4IiBoZWlnaHQ9IjIwcHgiIHZpZXdCb3g9IjAgMCAyNCAyNCI+PGcgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjOWVhNWFkIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiIHN0cm9rZS13aWR0aD0iMiI+PHJlY3Qgd2lkdGg9IjIwIiBoZWlnaHQ9IjE2IiB4PSIyIiB5PSI0IiByeD0iMiIvPjxwYXRoIGQ9Im0yMiA3bC04Ljk3IDUuN2ExLjk0IDEuOTQgMCAwIDEtMi4wNiAwTDIgNyIvPjwvZz48L3N2Zz4=");
            position: absolute;
            top: 41px;
            left: 14px;
            width: 20px;
            height: 20px;
        }
        .sans-font {
            font-family: sans-serif;
        }
        .text-blue {
            color: #0C52E9 ;
        }
        .bg-blue {
            background-color: #0C52E9 ;
        }
        .text-blue:hover {
            color: #0a4ad5 ;
        }
        .bg-blue:hover {
            background-color: #0a4ad5 ;
        }

        .seller-page .text-blue {
            color: #D41F79 ;
        }
        .seller-page .bg-blue {
            background-color: #D41F79 ;
        }
        .seller-page .text-blue:hover {
            color: #c5126b;
        }
        .seller-page .bg-blue:hover {
            color: #ffffff;
            background-color: #c5126b;
        }
        .dark .fieldsLaravel {
            background-color: #383F45;
            border-color: #383F45;
        }
        body.dark{
                background-color: #121212;
                color: #e1e1e1;
            }
        .dark .bg-white {
                background-color: #24292E;
            }
        .dark .text-gray-700 {
            color: #fafafa;
        }
        .dark .text-gray-600 {
            color: #9EA5AD;
        }

        @media (max-width: 768px) {
            .main-content, .logo {
                padding-inline: 24px;
            }
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen">
    <div class="max-w-md w-full my-8 h-8 logo">
        <img id="logo" src="/images/logo.svg" alt="DemoSuite" class="h-8 object-contain">
    </div>
    <div class="w-full max-w-md main-content">
        <div class="bg-white shadow-lg rounded-lg px-8 py-6">
            <div class="flex gap-2 items-center mb-6 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0a4.5 4.5 0 0 1-9 0M3.751 20.105a8.25 8.25 0 0 1 16.498 0a.75.75 0 0 1-.437.695A18.7 18.7 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695" clip-rule="evenodd"/>
                </svg>
                <h2 class="text-2xl font-semibold text-left text-gray-700">
                    Password reset
                </h2>
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-6 email-input-container">
                    <label for="email" class="mb-2 sans-font block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" class="pl-[42px] border rounded-lg text-gray-700 form-input fieldsLaravel" placeholder="user@example.com" required>
                    @if (session('status'))
                    <span class="mt-2 sans-font block w-full text-xs text-blue">
                        {{ session('status') }}
                    </span>
                    @elseif ($errors->any())
                        <span class="mt-2 sans-font block w-full text-xs text-red-600">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </span>
                        @else
                        <span class="mt-6 block w-full text-xs text-gray-700">A link will be sent to your email to help you set a new password.</span>
                    @endif
                </div>
                <div class="">
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm text-white bg-blue">
                        Reset password
                    </button>
                    <a href="/login" class="sans-font block mt-3 w-full text-sm text-blue">Return to Log in</a>
                </div>
            </form>

        </div>
        <div class="mt-4 p-6 border border-[#CED2D6] text-sm text-center text-gray-600 bg-white shadow-sm rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            If you have trouble signing in, contact our <a href="https://examplebrand.com" class="text-blue" target="_blank">Support Center</a>.
        </div>
    </div>
</body>
</html>

