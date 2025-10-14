<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cities Homepage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #75307cff 0%, #a53443ff 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-5xl font-bold text-white text-center mb-12 drop-shadow-lg">Explore Amazing Cities</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
           
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-300">
                <img src="assets/images/london.jpg" alt="London, UK" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">London</h2>
                    <p class="text-gray-600 mb-4">The capital of the United Kingdom, famous for its history, culture, and iconic landmarks like Big Ben and the London Eye.</p>
                    <a href="london.php" class="inline-block bg-gradient-to-r from-pink-600 to-red-600 hover:from-pink-700 hover:to-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl">Explore London</a>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-300">
                <img src="assets/images/paris.jpg" alt="Paris, France" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Paris</h2>
                    <p class="text-gray-600 mb-4">The capital of France, renowned for its art, fashion, gastronomy, and landmarks like the Eiffel Tower and Louvre Museum.</p>
                    <a href="paris.php" class="inline-block bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl">Explore Paris</a>
                </div>
            </div>
           
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden transform hover:scale-105 transition-all duration-300">
                <img src="assets/images/tokyo.jpg" alt="Tokyo, Japan" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Tokyo</h2>
                    <p class="text-gray-600 mb-4">The bustling capital of Japan, known for its technology, culture, and unique blend of tradition and modernity.</p>
                    <a href="tokyo.php" class="inline-block bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl">Explore Tokyo</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
