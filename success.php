<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil   </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="assets/logo192.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .animate-check {
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full text-center">
        <div class="bg-white p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100 relative overflow-hidden">
            
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-green-50 rounded-full blur-3xl"></div>

            <div class="mb-8 flex justify-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-green-100 rounded-full scale-150 opacity-20 animate-ping"></div>
                    <div class="bg-green-500 w-24 h-24 rounded-full flex items-center justify-center relative shadow-lg shadow-green-200">
                        <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path class="animate-check" stroke-dasharray="50" stroke-dashoffset="50" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-slate-900 mb-4">Pengajuan Diterima!</h1>
            <p class="text-slate-500 leading-relaxed mb-8">
                Silahkan <span class="font-semibold text-blue-600">cek email anda</span> untuk informasi lebih lanjut mengenai status peminjaman.
            </p>

            <div class="space-y-3">
                <a href="index.php" class="group flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-blue-100 hover:shadow-blue-200 hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <p class="mt-8 text-xs text-slate-400">
                Ada kendala? <a href="mailto://2210031802115@sar.ac.id" class="text-blue-500 underline underline-offset-4">Hubungi Admin USTI</a>
            </p>
        </div>

        <div class="mt-8 flex justify-center gap-2 opacity-50">
            <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
            <div class="w-2 h-2 bg-blue-300 rounded-full"></div>
            <div class="w-2 h-2 bg-blue-200 rounded-full"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", ()=>{
            localStorage.removeItem("usti_cart");
        });
    </script>
</body>
</html>