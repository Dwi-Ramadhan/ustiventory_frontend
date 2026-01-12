<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Peminjaman Barang</title>
    <link rel="icon" type="image/png" href="assets/logo192.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans bg-gray-50 text-gray-900;
            }
        }

        /* Realtime Notification */
        .realtime-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: none;
            animation: slideInRight 0.3s ease;
        }
    </style>
</head>

<body class="p-4 md:p-8">
    <!-- Realtime Notification -->
    <div id="realtimeNotification" class="realtime-notification alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-sync-alt me-2"></i>
        <span id="notificationText">Data berhasil diperbarui</span>
        <button type="button" class="btn-close" onclick="hideNotification()"></button>
    </div>

    <div class="max-w-5xl mx-auto">

        <div class="flex items-start gap-4 mb-8">
            <a href="index.php">
                <button class="mt-1 p-2 rounded-full hover:bg-white hover:shadow-md transition-all text-gray-700 border border-transparent hover:border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>
            </a>

            <div>
                <h1 class="text-3xl font-bold mb-1">Barang yang akan Dipinjam</h1>
                <p class="text-gray-600">Periksa kembali daftar barang sebelum melanjutkan ke form pengajuan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div id="cart-content" class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <p class="">Keranjang Masih Kosong</p>
            </div>

            <div class="md:col-span-1 h-fit bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold mb-6">Ringkasan Pinjaman</h2>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-gray-600 text-lg">Total Barang</span>
                    <span id="cart-total" class="text-xl font-bold">4</span>
                </div>


                <button onclick="onSubmit()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl flex items-center justify-center gap-2 transition-colors">
                    Lanjutkan
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <script>
        const CART_KEY = 'usti_cart';

        function getCart() {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        }

        function saveCart(cart) {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
            updateView();
        }

        function addQty(index) {
            let cart = getCart();
            if (cart[index].qty + 1 > Number(document.getElementById(`jumlah-${index}`).innerText)) {
                return;
            }

            cart[index].qty += 1;
            saveCart(cart);
        }

        function substractQty(index) {
            let cart = getCart();
            if (cart[index].qty - 1 < 1) {
                return;
            }
            cart[index].qty -= 1;
            saveCart(cart);
        }

        function removeItem(index) {
            let cart = getCart();
            cart.splice(index, 1);
            saveCart(cart);
        }

        async function updateView() {
            const cart = getCart();

            const total = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('cart-total').textContent = total;

            const container = document.getElementById("cart-content");

            if (cart.length === 0) {
                container.innerHTML = '<p class="p-4 text-center text-gray-500">Keranjang Masih Kosong</p>';
                return;
            }

            container.innerHTML = '<p class="p-4 text-center text-gray-500">Memuat data...</p>';

            const htmlPromises = cart.map(async (item, index) => {
                try {
                    const response = await fetch(`https://ustiventory.dwirr.com/api/barang/${item.kode}`);
                    if (!response.ok) throw new Error("Gagal mengambil data");

                    const item_data = await response.json();

                    return `
                            <div class="flex items-center p-4 border-b border-gray-100">
                                <div class="w-16 h-16 shrink-0 bg-gray-200 rounded-xl overflow-hidden mr-4">
                                     <img src="${item_data.gambar}" alt="${item_data.nama}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-lg">${item_data.nama}</h3>
                                    <p class="text-gray-500 text-sm">Tersedia: <span id="jumlah-${index}">${item_data.jumlah}</span> unit</p>
                                </div>
                                <div class="flex items-center gap-3 mx-4">
                                    <button onclick="substractQty(${index})" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                        </svg>
                                    </button>
                                    <span class="font-semibold w-4 text-center">${item.qty}</span>
                                    <button onclick="addQty(${index})" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                </div>
                                <button onclick="removeItem(${index})" class="text-red-500 hover:text-red-700 transition-colors p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>`;
                } catch (err) {
                    return `<div class="p-4 text-red-500">Gagal memuat item: ${item.kode}</div>`;
                }
            });

            const htmlResults = await Promise.all(htmlPromises);
            container.innerHTML = htmlResults.join('');
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('realtimeNotification');
            const notificationText = document.getElementById('notificationText');

            notification.className = `realtime-notification alert alert-${type} alert-dismissible fade show`;
            notificationText.textContent = message;
            notification.style.display = 'block';

            // Auto hide after 3 seconds
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        function hideNotification() {
            const notification = document.getElementById('realtimeNotification');
            notification.style.display = 'none';
        }

        function onSubmit() {
            let cart = getCart();
            if (cart.length === 0) {
                showNotification("Belum Ada Barang yang Dipilih");
                return;
            }
            location.href = "form_pengajuan.php";
        }

        document.addEventListener("DOMContentLoaded", () => updateView());
    </script>

</body>

</html>