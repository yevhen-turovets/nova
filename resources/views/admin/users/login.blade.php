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
                document.getElementById('is_seller').value = isSeller ? 1 : 0;
            }

            const isDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const logo = document.getElementById('logo');

            if (isDarkMode) {
                logo.src = '/images/logo-dark.svg';
                document.body.classList.add('dark');
            }

            const rememberMeCheckbox = document.getElementById('remember_me');

            if (localStorage.getItem('remember_me') === 'true') {
                rememberMeCheckbox.checked = true;
            }

            rememberMeCheckbox.addEventListener('change', () => {
                localStorage.setItem('remember_me', rememberMeCheckbox.checked);
            });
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

        .checkbox-input {
            @apply h-5 w-5 border-gray-300 rounded;
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkmark {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #0C52E9;
            align-self: start;
            border-radius: 4px;
            position: relative;
            background-color: white;
            cursor: pointer;
        }

        .dark .checkmark {
            background-color: #24292E;
        }

        .checkbox-input:checked + .checkmark {
            background-color: #0C52E9;
        }

        .checkbox-input:checked + .checkmark::after {
            content: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNiIgaGVpZ2h0PSIxNiIgdmlld0JveD0iMCAwIDIwIDIwIj48ZyBmaWxsPSIjZmZmIj48cGF0aCBkPSJtMTUuMzc0IDUuOTg2bC01IDljLS42NDcgMS4xNjUtMi4zOTYuMTk0LTEuNzQ4LS45NzJsNS05Yy42NDctMS4xNjUgMi4zOTYtLjE5NCAxLjc0OC45NzIiLz48cGF0aCBkPSJtNS4xMjUgOS43Mmw1IDRjMS4wNC44MzItLjIwOSAyLjM5NC0xLjI1IDEuNTZsLTUtNGMtMS4wNC0uODMyLjIwOS0yLjM5NCAxLjI1LTEuNTYiLz48L2c+PC9zdmc+");
            position: absolute;
            bottom: 4px;
            right: 1px;
            width: 12px;
            height: 12px;
            transform: rotate(10deg);
        }

        .seller-page .checkmark {
            border-color: #D41F79;
        }

        .seller-page .checkbox-input:checked + .checkmark {
            background-color: #D41F79;
            border-color: #D41F79;
        }

        .fieldsLaravel {
            width: 100%;
            padding: 10px 14px;
            box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.12),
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

        .dark .fieldsLaravel {
            background-color: #383F45;
            border-color: #383F45;
        }

        .email-input-container {
            position: relative;
        }

        .email-input-container::before {
            content: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMHB4IiBoZWlnaHQ9IjIwcHgiIHZpZXdCb3g9IjAgMCAyNCAyNCI+PGcgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjOWVhNWFkIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiIHN0cm9rZS13aWR0aD0iMiI+PHJlY3Qgd2lkdGg9IjIwIiBoZWlnaHQ9IjE2IiB4PSIyIiB5PSI0IiByeD0iMiIvPjxwYXRoIGQ9Im0yMiA3bC04Ljk3IDUuN2ExLjk0IDEuOTQgMCAwIDEtMi4wNiAwTDIgNyIvPjwvZz48L3N2Zz4=");
            position: absolute;
            bottom: 12px;
            left: 14px;
            width: 20px;
            height: 20px;
        }

        .sans-font {
            font-family: sans-serif;
        }

        .bg-blue {
            background-color: #0C52E9;
        }

        .text-blue {
            color: #0C52E9;
        }

        .text-blue:hover {
            color: #0a4ad5;
        }

        .bg-blue:hover {
            background-color: #0a4ad5;
        }

        .seller-page .text-blue {
            color: #D41F79;
        }

        .seller-page .bg-blue {
            background-color: #D41F79;
        }

        .seller-page .text-blue:hover {
            color: #c5126b;
        }

        .seller-page .bg-blue:hover {
            color: #ffffff;
            background-color: #c5126b;
        }

        body.dark {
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
    <div class="bg-white shadow-lg rounded-lg px-8 py-6 text-gray-700">
        <div class="flex gap-2 items-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" width="24" height="24"
                 viewBox="0 0 24 24">
                <path fill="currentColor" fill-rule="evenodd"
                      d="M7.5 6a4.5 4.5 0 1 1 9 0a4.5 4.5 0 0 1-9 0M3.751 20.105a8.25 8.25 0 0 1 16.498 0a.75.75 0 0 1-.437.695A18.7 18.7 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695"
                      clip-rule="evenodd"/>
            </svg>
            <h2 class="text-2xl font-semibold text-left text-gray-700">
                Sign in to your account
            </h2>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="is_seller_page" id="is_seller" value="0">
            <div class="mb-4 email-input-container">
                <label for="email" class="mb-2 block sans-font text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email"
                       class="pl-[42px] border rounded-lg text-gray-700 form-input fieldsLaravel"
                       placeholder="user@example.com" required>
            </div>
            <div class="mb-4">
                <label for="password" class="mb-2 sans-font block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password"
                       class="border rounded-lg text-gray-700 form-input fieldsLaravel" placeholder="******" required>
                <a href="/forgot-password" class="sans-font block mt-3 w-full text-right text-sm text-blue">Forgot your
                    password?</a>
            </div>
            @error('email')
            <span class="mb-3 text-red-600 block">{{ $message }}</span>
            @enderror

            @error('user_role')
            <div class="mb-3">
                <span class="text-red-600 block">{{ $message }}</span>
                <span> You should login on</span>
                @if(session('is_seller'))
                    <a href="{{route('seller')}}" class="text-blue">Seller login page</a>
                @else
                    <a href="{{route('login')}}" class="text-blue">Admin login page</a>
                @endif
            </div>
            @enderror


            <div class="flex items-center justify-between mb-6">
                <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="remember_me" name="remember_me" class="checkbox-input">
                    <span class="checkmark"></span>
                    <span class="text-sm text-gray-700">Remember Me</span>
                </label>
            </div>
            <div>
                <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm text-white bg-blue hover:bg-blue">
                    Sign In
                </button>
            </div>
        </form>

    </div>
    <div class="mt-4 p-6 border border-[#CED2D6] text-sm text-center text-gray-600 bg-white shadow-sm rounded-xl">

        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        If you have trouble signing in, contact our <a href="https://examplebrand.com" class="text-blue"
                                                       target="_blank">Support Center</a>.
    </div>
</div>
</body>
</html>
