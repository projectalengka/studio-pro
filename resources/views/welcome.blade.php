<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Alengka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #111; color: #fff; }
        .card-hover:hover { transform: translateY(-5px); }
        .glass-nav { background: rgba(28, 28, 30, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid #2c2c2e; }
    </style>
</head>
<body class="antialiased">

    <nav class="fixed w-full z-50 glass-nav top-0">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="text-2xl font-extrabold tracking-tight">STUDIO PRO<span class="text-blue-500">.</span></div>
            <div>
                <a href="/admin" class="text-sm font-semibold text-gray-400 hover:text-white transition">Login Admin →</a>
            </div>
        </div>
    </nav>

    <header class="pt-40 pb-20 px-6 text-center max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
            We Craft <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">Digital Art</span> & <br> Future Experiences.
        </h1>
        <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto">
            Studio desain profesional yang berfokus pada kualitas, estetika, dan fungsionalitas. Berikut adalah karya terbaik kami.
        </p>
    </header>

    <section class="max-w-7xl mx-auto px-6 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach($projects as $project)
            <div class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-xl bg-[#1c1c1e] border border-[#2c2c2e] card-hover transition duration-300">
                    <div class="aspect-video overflow-hidden bg-gray-800">
                        @if($project->brief_file)
                            <img src="{{ asset('storage/' . $project->brief_file) }}" class="object-cover w-full h-full group-hover:scale-105 transition duration-500" alt="{{ $project->title }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600">No Image</div>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-bold text-blue-400 uppercase tracking-wider">{{ $project->category }}</span>
                            <span class="text-xs text-gray-500">{{ $project->created_at->format('M Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-1 group-hover:text-blue-400 transition">{{ $project->title }}</h3>
                        <p class="text-sm text-gray-400">Client: {{ $project->client_name }}</p>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        @if($projects->isEmpty())
            <div class="text-center py-20 border border-dashed border-gray-700 rounded-xl">
                <p class="text-gray-500">Belum ada project yang dipublish ke portfolio.</p>
                <p class="text-sm text-gray-600 mt-2">Masuk ke Admin -> Edit Project -> Centang 'Tampilkan di Portfolio'</p>
            </div>
        @endif

    </section>

    <footer class="border-t border-[#2c2c2e] py-10 text-center text-gray-600 text-sm">
        &copy; {{ date('Y') }} Alengka Project. All rights reserved.
    </footer>

</body>
</html>