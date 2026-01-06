<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Alpine.js - we used it here for closing the flash message. -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <title>Url Shortener</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-navbar></x-navbar>
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)" class="mb-4 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3 relative" role="alert">
            <span class="font-semibold">Success:</span> {{ session('success') }}
            <button @click="show = false" class="absolute top-2 right-2 text-green-700 cursor-pointer">✖</button>
        </div>
    @endif
    @if (session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)" class="mb-4 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3 relative" role="alert">
            <span class="font-semibold">Error:</span> {{ session('error') }}
            <button @click="show = false" class="absolute top-2 right-2 text-green-700 cursor-pointer">✖</button>
        </div>
    @endif

    <div class="flex mt-10 justify-center">
        <div class="bg-gray-200 p-6 rounded-xl space-y-4 w-full max-w-[25vw] shadow-xl">
            <h1 class="text-xl font-bold">Generate your short URLs</h1>
            <form action="url-shortener" method="post" class="space-y-4">
                @csrf
                <div>
                    <input class="w-full bg-white rounded px-4 py-2 focus:outline-none" type="text" placeholder="Enter your URL" name="original_url">
                    @error('original_url')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <input class="w-full bg-white rounded px-4 py-2 focus:outline-none" type="text" placeholder="Enter your short URL text" name="short_url">
                    @error('short_url')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button class="w-full text-center bg-purple-800 text-white font-bold p-2 rounded-xl cursor-pointer hover:bg-purple-900">Generate</button>
            </form>
            <h2 class="font-bold">Your Link</h2>
            <div>
                @foreach($urls as $url)
                <div>
                    <a href="{{$url->original_url}}" target=_blank>http://127.0.0.1:8000/{{$url->short_url}}</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>