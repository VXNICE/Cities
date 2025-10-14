<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About London</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img src="assets/images/london.jpg" alt="London, UK" class="w-full h-64 md:h-full object-cover">
            </div>
            <div class="md:w-1/2 p-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">London</h1>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">London is the capital of the United Kingdom, famous for its history, culture, and iconic landmarks like Big Ben and the London Eye. As a global city, it offers world-class museums, theaters, and a vibrant multicultural scene.</p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Population: ~9 million</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Country: United Kingdom</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Language: English</span>
                    </div>
                </div>
                <button onclick="window.location.href='index.php'" class="mt-8 bg-gradient-to-r from-pink-600 to-red-600 hover:from-pink-700 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">Back to Home</button>
            </div>
        </div>
    </div>
</body>
</html>
