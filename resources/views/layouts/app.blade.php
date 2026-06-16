<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow</title>

    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>
<body class="bg-gray-100 text-gray-900">

    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-screen-xl mx-auto px-4 flex items-center h-14">
            <a href="/" class=
            "flex items-center gap-2">
             <img src="{{asset('images/TF.png')}}"
             class="w-8 h-8">

             
             <span class="font-semibold text-blue-600 text-lg">
            TaskFlow
</span>
            </a>

            <a href="{{ route('dashboard') }}"
               class="ml-6 text-gray-700 hover:text-blue-600">
                Dashboard
            </a>
            <a href="{{ route('tasks.index') }}"
   class="ml-6 text-gray-700 hover:text-blue-600">
    Tugas
</a>


        </div>
    </nav>

    <main class="max-w-screen-xl mx-auto px-4 py-6">
        @yield("content")
    </main>

</body>
</html>