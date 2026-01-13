<?php
include "config.php";
$ADMIN_HOMEPAGE = "admin/barang/main.php";
$error = "";

session_start();
if(isset($_SESSION[$API_KEY])){
    header("Location: ".$ADMIN_HOMEPAGE);
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $data = [
        "username"=>$username,
        "password"=>$password
    ];
    $json_data = json_encode($data);
    $url = $BASE_API_URL . "auth/login/";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Tangkap respon sebagai string
    curl_setopt($ch, CURLOPT_POST, true);           // Gunakan metode POST
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); // Masukkan payload JSON
    curl_setopt($ch, CURLOPT_HTTPHEADER, [          // Set Header HTTP
        'Content-Type: application/json',
    ]);

    $response = curl_exec($ch);
    $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Ambil status code secara langsung

    // Cek jika ada error pada koneksi cURL (bukan error API)
    if (curl_errno($ch)) {
        $error = "Koneksi ke server gagal: " . curl_error($ch);
    } else {
        if ($status_code == 200) {
            $response_data = json_decode($response, true);
            $_SESSION[$API_KEY] = $response_data["key"];
            header("Location: ".$ADMIN_HOMEPAGE);
            exit;
        } else {
            $error = "Terjadi kesalahan (Status: $status_code) = $response";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/logo192.png">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom Animation for background blobs */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    boxShadow: {
                        'soft-xl': '0 20px 40px -15px rgba(23, 37, 84, 0.1)',
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full flex items-center justify-center p-4 relative overflow-hidden">

    <?php if (!empty($error)): ?>
        <div id="error-dialog" class="fixed top-5 inset-x-0 flex justify-center z-[100] px-4">
            <div class="w-full max-w-md bg-white border-l-4 border-red-500 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-4 flex items-start gap-4 animate-in fade-in slide-in-from-top-4 duration-300">
                <div class="bg-red-50 p-2.5 rounded-xl">
                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>

                <div class="flex-1 pt-0.5">
                    <h3 class="text-sm font-bold text-slate-900">Gagal Masuk</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                </div>

                <button onclick="document.getElementById('error-dialog').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="absolute inset-0 w-full h-full">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-20 w-96 h-96 bg-slate-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative w-full max-w-[440px] bg-white/90 backdrop-blur-sm rounded-[2rem] shadow-soft-xl border border-white/50 p-8 sm:p-10 z-10">
        
        <div class="text-center mb-10">
            <div class="mx-auto w-25 h-25 rounded-[1.5rem] flex items-center justify-center mb-2">
                <img class="h-20" src="/assets/logo-usti.png" alt="Logo USTI">
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-blue-900 tracking-tight">USTIventory</h1>
            <p class="text-slate-500 mt-3 text-sm sm:text-base font-medium leading-relaxed">Selamat Datang!</br>Silakan masuk untuk melanjutkan</p>
        </div>

        <form action="#" method="POST" class="space-y-5">
            
            <div>
                <label for="username" class="block text-sm font-semibold text-slate-700 mb-2 ml-1">Username</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors duration-300">
                            <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" id="username" name="username" required 
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-2 border-slate-100 text-slate-900 text-sm font-medium rounded-2xl placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300" 
                        placeholder="Masukkan username anda">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2 ml-1">Password</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors duration-300">
                            <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                          </svg>                          
                    </div>
                    <input type="password" id="password" name="password" required 
                        class="w-full pl-12 pr-12 py-3.5 bg-slate-50 border-2 border-slate-100 text-slate-900 text-sm font-medium rounded-2xl placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-300" 
                        placeholder="Masukkan password anda">
                    
                    <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer group/eye outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-slate-400 group-hover/eye:text-slate-600 transition-colors">
                            <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                            <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12 3.75s9.189 3.224 10.677 7.697a.75.75 0 010 .506C21.189 16.424 16.972 19.65 12 19.65s-9.189-3.225-10.677-7.697a.75.75 0 010-.506zM12 16.5a4.5 4.5 0 100-9 4.5 4.5 0 000 9z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-base font-bold py-4 px-4 rounded-2xl shadow-lg shadow-blue-600/20 hover:shadow-blue-600/40 hover:-translate-y-[2px] focus:ring-4 focus:ring-blue-500/50 focus:outline-none transition-all duration-300 active:scale-[0.98]">
                    Masuk
                </button>
            </div>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleButton = passwordInput.nextElementSibling;
        const eyeIcon = toggleButton.querySelector('svg');

        toggleButton.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = '<path fill-rule="evenodd" d="M3.28 2.22a.75.75 0 00-1.06 1.06l14.5 14.5a.75.75 0 101.06-1.06l-1.745-1.745a10.029 10.029 0 003.3-4.53.75.75 0 000-.506C17.853 6.28 13.972 3.75 9.5 3.75c-1.25 0-2.452.196-3.584.562L4.34 2.22zM6.698 5.657C7.598 5.257 8.533 5.039 9.5 5.039c3.953 0 7.35 2.309 8.678 5.962a8.274 8.274 0 01-2.099 3.17L6.698 5.657zM8.379 9.34L13.66 14.622a3 3 0 01-3.442-3.442l-1.838-1.84zM1.323 11.447C2.675 6.986 6.48 3.75 11 3.75c.834 0 1.644.11 2.426.318l-1.572 1.572a8.246 8.246 0 00-2.854-.651c-3.953 0-7.35 2.309-8.678 5.962a.75.75 0 000 .506c.955 2.595 2.876 4.7 5.294 5.995l-1.628 1.628a10.05 10.05 0 01-4.311-6.524.75.75 0 010-.506zM12.424 16.69c-1.028.303-2.11.464-3.224.464-4.48 0-8.314-2.53-9.678-5.996a.75.75 0 010-.506 10.012 10.012 0 012.624-3.696L3.95 5.152l12.783 12.783a8.205 8.205 0 01-4.309-1.245z" clip-rule="evenodd" />';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = '<path d="M12 15a3 3 0 100-6 3 3 0 000 6z" /><path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12 3.75s9.189 3.224 10.677 7.697a.75.75 0 010 .506C21.189 16.424 16.972 19.65 12 19.65s-9.189-3.225-10.677-7.697a.75.75 0 010-.506zM12 16.5a4.5 4.5 0 100-9 4.5 4.5 0 000 9z" clip-rule="evenodd" />';
            }
        });
    </script>
</body>
</html>