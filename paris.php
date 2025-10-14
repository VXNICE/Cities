<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Paris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img src="assets/images/paris.jpg" alt="Paris, France" class="w-full h-64 md:h-full object-cover">
            </div>
            <div class="md:w-1/2 p-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Paris</h1>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">Paris is the capital of France, renowned for its art, fashion, gastronomy, and landmarks like the Eiffel Tower and Louvre Museum. Known as the City of Light, it embodies romance, culture, and architectural beauty.</p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Population: ~2.2 million</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Country: France</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Language: French</span>
                    </div>
                </div>
                <button onclick="window.location.href='index.php'" class="mt-8 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">Back to Home</button>
            </div>
        </div>
    </div>
</body>
</html>
