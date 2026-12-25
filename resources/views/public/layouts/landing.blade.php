<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MotoFix Pro - Bengkel Motor Premium dengan Suku Cadang Original di Jepara">
    <title>@yield('page_title', 'MotoFix Pro - Premium Workshop')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            content: [],
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        html {
            scroll-behavior: smooth;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Optional: Improve image rendering */
        img {
            image-rendering: -webkit-optimize-contrast;
        }

        /* PERUBAHAN UTAMA: Memaksa semua paragraf teks panjang di halaman depan menjadi rata kanan-kiri */
        body p {
            text-align: justify !important;
            text-justify: inter-word !important;
        }
    </style>

    @stack('styles')
</head>
<body class="antialiased bg-slate-50 font-sans">
    @yield('content')
    
    @stack('scripts')
</body>
</html>