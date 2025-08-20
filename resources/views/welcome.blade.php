<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MyBlog</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Use the Inter font family */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Main Content Area -->
    <div class="min-h-screen flex flex-col items-center justify-center">

        <!-- Welcome Box -->
        <div class="w-full max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 md:p-12 text-center">

            <!-- App Name/Logo -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900">
                Welcome to MyBlog
            </h1>

            <!-- Subheading -->
            <p class="mt-4 text-lg text-gray-600">
                A place to share your thoughts, ideas, and stories with the world.
                Join our community or log in to continue your journey.
            </p>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                <!-- Login Button -->
                <a href="/login" class="w-full sm:w-auto bg-indigo-600 text-white font-semibold py-3 px-8 rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
                    Log In
                </a>

                <!-- Register Button -->
                <a href="/register" class="w-full sm:w-auto bg-white text-indigo-600 font-semibold py-3 px-8 rounded-lg border border-indigo-200 hover:bg-indigo-50 hover:border-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
                    Register
                </a>
            </div>

        </div>

        <!-- Footer -->
        <footer class="mt-8 text-center text-gray-500 text-sm">
            <p>&copy; 2024 MyBlog. All Rights Reserved.</p>
        </footer>

    </div>

</body>
</html>
