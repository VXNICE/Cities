<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Japan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                <img src="assets/images/tokyo.jpg" alt="Tokyo, Japan" class="w-full h-64 md:h-full object-cover">
            </div>
            <div class="md:w-1/2 p-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">Japan</h1>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">Japan is an island country in East Asia, known for its rich culture, technology, and beautiful landscapes. From the bustling streets of Tokyo to the serene temples of Kyoto, Japan offers a unique blend of tradition and modernity.</p>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Population: ~126 million</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Capital: Tokyo</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Language: Japanese</span>
                    </div>
                </div>
                <button onclick="window.location.href='index.php'" class="mt-8 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">Back to Home</button>
            </div>
        </div>
    </div>
</body>
</html>
