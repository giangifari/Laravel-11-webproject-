<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frequently Asked Questions</title>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
            background-color: #1a202c; /* Warna latar belakang gelap */
            color: white; /* Warna teks putih */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 4rem 1rem;
            margin: 0;
        }

        .container {
            width: 100%;
            max-width: 48rem; /* Lebar maksimum 768px */
            padding: 2rem;
            background-color: #2d3748; /* Warna latar belakang kontainer */
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .title {
            font-size: 2.25rem; /* Ukuran font 36px */
            font-weight: 700; /* Font tebal */
            line-height: 2.5rem;
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .faq-item {
            border-bottom: 1px solid #4a5568; /* Garis bawah setiap item */
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        
        .faq-item summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            list-style: none; /* Menyembunyikan panah default */
            font-size: 1.125rem;
            font-weight: 600;
            line-height: 1.75rem;
            color: #e2e8f0;
        }

        /* Menyembunyikan marker default di Firefox dan Chrome */
        .faq-item summary::-webkit-details-marker,
        .faq-item summary::marker {
            display: none;
        }

        .faq-item summary::after {
            content: '+'; /* Mengganti panah dengan tanda plus */
            font-size: 1.5rem;
            line-height: 1;
            transition: transform 0.2s; /* Animasi transisi */
        }
        
        .faq-item[open] summary::after {
            content: '−'; /* Mengganti tanda plus dengan minus saat dibuka */
            transform: rotate(0deg);
        }

        .faq-item .answer {
            padding-top: 1rem;
            color: #cbd5e0;
            font-size: 1rem;
            line-height: 1.5rem;
            max-width: 95%;
        }
        .back-to-home {
        color: white;
        }       
    </style>
</head>
<body>
    <div class="container">
        <h2 class="title">Frequently asked questions</h2>
        
        <details class="faq-item">
            <summary>Bagaimana website ini dibuat?</summary>
            <div class="answer">
                Menggunakan framework Laravel, dan di bangun dalam tools Visual Studio Code
            </div>
        </details>
        
        <details class="faq-item">
            <summary>Terdapat berapa server untuk menjalankan website ini?</summary>
            <div class="answer">
                2 Server dengan konfigurasi : server 1 (npm run dev) & server 2 (php artisan serve)
            </div>
        </details>
        
        <details class="faq-item">
            <summary>Bagaimana menggunakan laravel?</summary>
            <div class="answer">
                Menggunakan Laravel Herd, Install all konfigurasi melalui terminal MacOs lalu perintahkan Composer untuk install project laravel anda dengan perintah composer create-project laravel/laravel: ^11.0 (nama subfolder laravel project anda) di dalam cd file/pilihan menu anda dan setelah project terbentuk maka buka project melalui apk vs code 
            </div>
        </details>

        <details class="faq-item">
            <summary>Referensi apa saja yang kamu gunakan untuk membangun website?</summary>
            <div class="answer">
                Dari Youtube Sandhika Galih, web PHP, Web Tailwind, Web Json dll
            </div>
        </details>
        
        <a href="/" class="back-to-home">Kembali ke Halaman Utama</a>
    </div>
</body>
</html>