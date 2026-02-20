
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token Expired</title>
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
        .text-blue {
            color: #0C52E9 ;
        }
        .seller-page .text-blue {
            color: #D41F79 ;
        }
        .seller-page .text-blue:hover {
            color: #c5126b;
        }
        body.dark{
            background-color: #121212;
            color: #e1e1e1;
        }
        .dark .text-gray-700 {
            color: #fafafa;
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen">
    <div class="max-w-md w-full mb-8 h-8">
        <img id="logo" src="/images/logo.svg" alt="DemoSuite" class="h-8 object-contain">
    </div>
    <div class="w-full max-w-md">
        <h2 class="text-2xl font-semibold text-left text-gray-700">Token Expired or Invalid</h2>
        <p>The password reset token has already been used or is invalid. Please <a class="text-blue" target="_blank" href="{{ route('forgot-password') }}"> request a new password reset link.</a></p>
    </div>
</body>
</html>
