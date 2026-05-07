<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col items-center justify-center p-4">
    <!-- logo -->
    <div class="text-center mb-8">
    <img src="{{ asset('images/logo.png') }}" 
        alt="Laravel Logo" 
        style="width:40px; height:40px;"
        class="mx-auto">
    <h1 class="text-4xl font-bold mt-4">Laravel</h1>
    </div>
    <!-- Your information -->
    <div class="bg-white text-center p-6 rounded-lg shadow-md mb-6 w-full max-w-2xl">
    <h2 class="text-2xl font-semibold mb-4">Your Name: Lika</h2>
    <h2 class="text-2xl font-semibold mb-4">Class: M1</h2>
    </div>
    <!-- Documentation selection -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 w-full max-w-2xl">
    <h2 class="text-2xl font-semibold mb-4">Documentation</h2>
    <p class="text-gray-700">
    Laravel has wonderful documentation covering every
    aspect of the framework. Whether you are a newcomer or have prior
    experience with Laravel, we recommend reading our documentation from
    beginning to end.
    </p>
    </div>
    <!-- Laracasts section -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 w-full max-w-2xl">
    <h2 class="text-2xl font-semibold mb-4">Laracasts</h2>
    <p class="text-gray-700">
    Laracasts offers thousands of video tutorials on
    Laravel, PHP, and JavaScript development. Check them out, see for
    yourself, and massively level up your development skills in the process.
    </p>
    </div>
    <!-- Laravel News section -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 w-full max-w-2xl">
    <h2 class="text-2xl font-semibold mb-4">Laravel News</h2>
    <p class="text-gray-700">
    Stay up to date with the latest Laravel news and updates. We regularly
    share information about new features, releases, and community events.
    </p>
    </div>
    <!-- Vibrant Ecosystem  section -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6 w-full max-w-2xl">
    <h2 class="text-2xl font-semibold mb-4">Vibrant Ecosystem</h2>
    <p class="text-gray-700">Laravel's robust library of first-party tools and
    libraries, such as Forge, Vapor, Nova, Envoyer, and Herd help you take
    your projects to the next level. Pair them with powerful open-source
    libraries like Cashier, Dusk, Echo, Horizon, Sanctum, Telescope, and more.
    </p>
    </div>
</body>
</html>