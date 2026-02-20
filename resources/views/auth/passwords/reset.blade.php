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
            background-color: #ffffff;
            font-family: "Britti-Sans-Regular", sans-serif;
        }
        .form-input {
            @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-300 focus:ring-0;
        }
        .checkbox-input {
            @apply h-5 w-5 border-gray-300 rounded;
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
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen">
    <div class="max-w-md w-full mb-8 h-8">
        <img id="logo" src="/images/logo.svg" alt="DemoSuite" class="h-8 object-contain">
    </div>
    <div class="w-full max-w-md">
        <div class="bg-white shadow-lg rounded-lg px-8 py-6">
            <div class="flex gap-2 items-center mb-6 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor" fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0a4.5 4.5 0 0 1-9 0M3.751 20.105a8.25 8.25 0 0 1 16.498 0a.75.75 0 0 1-.437.695A18.7 18.7 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695" clip-rule="evenodd"/>
                </svg>
                <h2 class="text-2xl font-semibold text-left text-gray-700">
                    New password settings
                </h2>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="email" value="{{ request('email') }}">
                <input type="hidden" name="token" value="{{ request('token') }}">

                <div class="mb-4">
                    <label for="password" class="mb-2  block text-sm font-medium text-gray-700">Add new password</label>
                    <input type="password" id="password" name="password" class="border rounded-lg form-input fieldsLaravel" placeholder="******" required>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="mb-2  block text-sm font-medium text-gray-700">Repeat new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="border rounded-lg form-input fieldsLaravel" placeholder="******" required>
                </div>
                @if ($errors->any())
                    <span class="mt-2 py-2 sans-font block w-full text-xs text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </span>
                @endif
                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm text-white bg-blue">
                        Sign In
                    </button>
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
