<?php

return [
    'company' => [
        'name' => 'PT Semanggi Lentera Indonesia',
        'short_name' => 'SELI',
        'email' => 'selicorp@selicorp.com',
        'phone_display' => '1234567890',
        'phone' => '1234567890',
        'address' => 'Jln. Ngadinegaran MJ III No. 144, Mantrijeron, Kota Yogyakarta, DI Yogyakarta 55143',
        'description' => 'PT Semanggi Lentera Indonesia adalah partner transformasi digital terpercaya yang menghadirkan solusi IT inovatif, dari pengembangan website hingga sistem enterprise kompleks.',
        'whatsapp_message' => 'Halo SELI, saya ingin berkonsultasi mengenai proyek digital.',
    ],
    'navigation' => [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Tentang Kami', 'route' => 'about'],
        ['label' => 'Layanan', 'route' => 'services'],
        ['label' => 'Referensi', 'route' => 'projects'],
        ['label' => 'Blog', 'route' => 'blogs'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ],
    'service_menu' => [
        'Web Programming' => [
            ['label' => 'Company Profile & UMKM', 'slug' => 'company-profile'],
            ['label' => 'Landing Page', 'slug' => 'landing-page'],
            ['label' => 'Custom Development', 'slug' => 'custom-development'],
            ['label' => 'Redesain Website', 'slug' => 'redesain-website'],
            ['label' => 'Perbaikan Website', 'slug' => 'perbaikan-website'],
        ],
        'Software Dev' => [
            ['label' => 'Aplikasi Mobile', 'slug' => 'software-development'],
            ['label' => 'Sistem Enterprise (ERP)', 'slug' => 'software-development'],
            ['label' => 'E-Commerce & Marketplace', 'slug' => 'software-development'],
            ['label' => 'Edutech & LMS', 'slug' => 'software-development'],
            ['label' => 'Integrasi API', 'slug' => 'software-development'],
        ],
    ],
    'home' => [
        'hero' => [
            'badge' => 'Software House Indonesia',
            'title' => 'Jasa Pembuatan Website Profesional di Indonesia',
            'description' => 'PT Semanggi Lentera Indonesia adalah software house yang menyediakan jasa pembuatan website profesional, aplikasi custom, dan sistem informasi untuk bisnis Anda.',
            'stats' => [
                ['value' => '50+', 'label' => 'Proyek Selesai'],
                ['value' => '3+', 'label' => 'Tahun Pengalaman'],
                ['value' => '100%', 'label' => 'Klien Puas'],
            ],
            'chips' => ['Software Dev', 'Web Programming', 'Solusi Digital Terbaik'],
        ],
        'services' => [
            'eyebrow' => 'Solusi Digital Terbaik',
            'title' => 'Layanan Software House untuk Bisnis Anda',
            'description' => 'Kami membantu bisnis berkembang melalui layanan pembuatan website company profile, aplikasi berbasis web, dan sistem custom sesuai kebutuhan.',
        ],
        'advantages' => [
            'eyebrow' => 'Jasa Website SEO Friendly',
            'title' => 'Keunggulan Web Developer Kami',
            'items' => [
                ['title' => 'Pengerjaan Cepat', 'description' => 'Proyek diselesaikan tepat waktu tanpa mengorbankan kualitas hasil akhir.', 'icon' => 'bolt'],
                ['title' => 'Kode Berkualitas', 'description' => 'Standar tinggi dalam setiap baris kode untuk performa, keamanan, dan skalabilitas.', 'icon' => 'code'],
                ['title' => 'Support 24/7', 'description' => 'Tim kami siap membantu kapan saja setelah sistem diluncurkan.', 'icon' => 'headset'],
                ['title' => 'Harga Transparan', 'description' => 'Tidak ada biaya tersembunyi. Semua disampaikan jelas dari awal proyek.', 'icon' => 'receipt'],
            ],
        ],
        'process' => [
            'eyebrow' => 'Alur Kerja',
            'title' => 'Cara Kami Bekerja',
            'items' => [
                ['title' => 'Konsultasi', 'description' => 'Ceritakan kebutuhan Anda. Kami dengarkan dan analisa dengan seksama.'],
                ['title' => 'Penawaran', 'description' => 'Proposal dan estimasi biaya yang transparan dan kompetitif.'],
                ['title' => 'Pengerjaan', 'description' => 'Tim profesional kami mengerjakan proyek dengan standar kualitas tinggi.'],
                ['title' => 'Peluncuran', 'description' => 'Testing, penyerahan, dan dukungan purna jual yang berkelanjutan.'],
            ],
        ],
        'faq' => [
            'eyebrow' => 'FAQ & Harga Pembuatan Website',
            'title' => 'Pertanyaan Seputar Pembuatan Website',
            'description' => 'Temukan jawaban atas pertanyaan yang sering diajukan seputar layanan jasa pembuatan website dan aplikasi kami.',
            'items' => [
                ['question' => 'Berapa lama proses pembuatan aplikasi?', 'answer' => 'Tergantung kompleksitasnya. Website umumnya 2-4 minggu, sedangkan sistem enterprise bisa 1-3 bulan.'],
                ['question' => 'Apakah ada biaya tambahan setelah selesai?', 'answer' => 'Biaya utama adalah pembuatan. Untuk hosting dan domain ada biaya perpanjangan tahunan, serta maintenance jika diperlukan.'],
                ['question' => 'Apakah sistem bisa di-custom sepenuhnya?', 'answer' => 'Tentu! Kami spesialis custom software. Sistem kami buat 100% mengikuti alur kerja bisnis Anda dari awal.'],
                ['question' => 'Teknologi apa yang kalian gunakan?', 'answer' => 'Kami menggunakan teknologi modern: Laravel, React, Vue.js, Flutter, dan berbagai stack lain sesuai kebutuhan proyek.'],
            ],
        ],
    ],
    'services' => [
        'software-development' => [
            'title' => 'Software Development', 'category' => 'Software Dev',
            'summary' => 'Sistem aplikasi kustom yang dirancang khusus untuk mengotomatisasi dan meningkatkan efisiensi proses bisnis Anda.',
            'description' => 'Kami merancang perangkat lunak yang menyatu dengan alur kerja bisnis, mudah dikembangkan, dan aman digunakan dalam jangka panjang.',
            'features' => ['Aplikasi Mobile', 'Sistem Enterprise (ERP)', 'E-Commerce & Marketplace', 'Edutech & LMS', 'Integrasi API'],
        ],
        'web-programming' => [
            'title' => 'Web Programming', 'category' => 'Web Programming',
            'summary' => 'Website responsif, cepat, dan modern untuk memperkuat identitas digital dan kredibilitas perusahaan Anda.',
            'description' => 'Kami membangun pengalaman web yang kuat secara visual, sehat secara teknis, dan siap mendukung tujuan komunikasi maupun operasional bisnis.',
            'features' => ['Company Profile & UMKM', 'Landing Page', 'Custom Development', 'Redesain Website', 'Perbaikan Website'],
        ],
        'company-profile' => [
            'title' => 'Company Profile & UMKM', 'category' => 'Web Programming',
            'summary' => 'Website profesional untuk memperkuat kredibilitas, memperjelas layanan, dan membuka peluang bisnis baru.',
            'description' => 'Bangun kesan pertama yang kuat melalui website cepat, responsif, mudah dikelola, dan siap ditemukan mesin pencari.',
            'features' => ['Desain sesuai identitas brand', 'SEO teknis dasar', 'CMS mudah digunakan', 'Responsif di semua perangkat'],
        ],
        'landing-page' => [
            'title' => 'Landing Page', 'category' => 'Web Programming',
            'summary' => 'Halaman kampanye fokus konversi untuk produk, promosi, peluncuran, dan pengumpulan prospek.',
            'description' => 'Setiap bagian dirancang untuk membawa pengunjung dari perhatian menuju tindakan dengan pesan yang tajam dan performa cepat.',
            'features' => ['Struktur berbasis konversi', 'Integrasi formulir dan analitik', 'Optimasi performa', 'A/B testing ready'],
        ],
        'custom-development' => [
            'title' => 'Custom Development', 'category' => 'Web Programming',
            'summary' => 'Aplikasi web khusus yang mengikuti proses, aturan, dan kebutuhan unik organisasi Anda.',
            'description' => 'Dari portal internal hingga platform transaksi, kami menerjemahkan kebutuhan kompleks menjadi sistem yang sederhana digunakan.',
            'features' => ['Analisis kebutuhan mendalam', 'Arsitektur modular', 'Hak akses terstruktur', 'Integrasi sistem pihak ketiga'],
        ],
        'redesain-website' => [
            'title' => 'Redesain Website', 'category' => 'Web Programming',
            'summary' => 'Penyegaran visual dan pengalaman pengguna tanpa kehilangan nilai yang sudah dibangun.',
            'description' => 'Kami mengevaluasi struktur, konten, performa, dan tampilan untuk menghadirkan website yang lebih relevan dan efektif.',
            'features' => ['Audit UX dan konten', 'Arah visual baru', 'Migrasi konten aman', 'Optimasi Core Web Vitals'],
        ],
        'perbaikan-website' => [
            'title' => 'Perbaikan Website', 'category' => 'Web Programming',
            'summary' => 'Penanganan bug, masalah performa, keamanan, dan kompatibilitas pada website aktif.',
            'description' => 'Tim kami menelusuri akar masalah, membuat prioritas perbaikan, dan menjaga risiko downtime tetap minimum.',
            'features' => ['Troubleshooting terukur', 'Perbaikan bug kritis', 'Hardening keamanan', 'Peningkatan kecepatan'],
        ],
    ],
    'products' => [
        ['name' => 'SeliDesk', 'type' => 'Business Suite', 'description' => 'Pusat operasional untuk mengelola pelanggan, pekerjaan, dan laporan bisnis dalam satu ruang kerja.'],
        ['name' => 'SeliLearn', 'type' => 'Learning Platform', 'description' => 'Platform pembelajaran fleksibel untuk institusi, pelatihan internal, dan komunitas.'],
        ['name' => 'SeliCommerce', 'type' => 'Commerce Engine', 'description' => 'Fondasi e-commerce modular dengan katalog, transaksi, promosi, dan integrasi logistik.'],
    ],
    'projects' => [
        ['slug' => 'portal-layanan-publik', 'title' => 'Portal Layanan Publik', 'category' => 'Website', 'year' => '2026', 'description' => 'Portal informasi dan layanan digital dengan navigasi yang inklusif dan performa tinggi.'],
        ['slug' => 'sistem-operasional-retail', 'title' => 'Sistem Operasional Retail', 'category' => 'Enterprise', 'year' => '2025', 'description' => 'Sistem terpadu untuk inventori, penjualan, dan pelaporan lintas cabang.'],
        ['slug' => 'platform-belajar-nusantara', 'title' => 'Platform Belajar Nusantara', 'category' => 'Edutech', 'year' => '2025', 'description' => 'Ruang belajar digital yang menghubungkan pengajar, siswa, materi, dan evaluasi.'],
        ['slug' => 'aplikasi-layanan-lapangan', 'title' => 'Aplikasi Layanan Lapangan', 'category' => 'Mobile', 'year' => '2024', 'description' => 'Aplikasi mobile untuk penjadwalan, dokumentasi, dan pemantauan tim lapangan.'],
        ['slug' => 'company-profile-manufaktur', 'title' => 'Company Profile Manufaktur', 'category' => 'Website', 'year' => '2024', 'description' => 'Website korporat multibahasa dengan katalog kapabilitas dan studi kasus.'],
        ['slug' => 'marketplace-produk-lokal', 'title' => 'Marketplace Produk Lokal', 'category' => 'E-Commerce', 'year' => '2023', 'description' => 'Marketplace yang membantu produsen lokal menjangkau pembeli di berbagai wilayah.'],
    ],
    'blogs' => [
        ['slug' => 'memilih-software-house', 'title' => 'Cara Memilih Software House untuk Proyek Bisnis', 'category' => 'Bisnis Digital', 'date' => '12 November 2026', 'excerpt' => 'Panduan menilai proses, kemampuan teknis, komunikasi, dan dukungan jangka panjang sebelum memilih partner.', 'content' => ['Software house yang tepat tidak hanya mampu menulis kode. Partner terbaik membantu memperjelas masalah bisnis, menguji asumsi, dan merancang solusi yang realistis.', 'Mulailah dengan meninjau proses discovery, cara tim menyampaikan estimasi, serta kualitas dokumentasinya. Portofolio penting, tetapi transparansi kerja dan pola komunikasi jauh lebih menentukan keberhasilan proyek.', 'Pastikan ruang lingkup, tahapan persetujuan, dukungan setelah peluncuran, dan kepemilikan aset digital tertulis dengan jelas sejak awal.']],
        ['slug' => 'website-cepat-meningkatkan-konversi', 'title' => 'Mengapa Website Cepat Meningkatkan Konversi', 'category' => 'Web Development', 'date' => '4 November 2026', 'excerpt' => 'Kecepatan bukan hanya persoalan teknis—ia menentukan pengalaman, kepercayaan, dan keputusan pengguna.', 'content' => ['Pengguna membentuk kesan dalam hitungan detik. Ketika halaman lambat, pesan terbaik sekalipun kehilangan kesempatan untuk dilihat.', 'Optimasi dimulai dari prioritas konten, ukuran aset, strategi font, dan pengurangan JavaScript yang tidak perlu. Pengukuran Core Web Vitals membantu tim fokus pada pengalaman nyata pengguna.', 'Website cepat juga lebih mudah dirayapi mesin pencari dan memberi fondasi yang sehat untuk kampanye digital.']],
        ['slug' => 'kapan-bisnis-membutuhkan-erp', 'title' => 'Kapan Bisnis Mulai Membutuhkan ERP?', 'category' => 'Software', 'date' => '28 Oktober 2026', 'excerpt' => 'Kenali tanda ketika spreadsheet dan aplikasi terpisah mulai menghambat pertumbuhan operasional.', 'content' => ['ERP menjadi relevan ketika data yang sama harus dicatat berulang kali, laporan sulit disatukan, dan keputusan terlambat karena informasi tersebar.', 'Implementasi tidak harus sekaligus. Pendekatan modular memungkinkan bisnis memulai dari proses paling kritis lalu berkembang secara bertahap.', 'Kunci keberhasilan ERP adalah pemetaan proses dan keterlibatan pengguna, bukan sekadar banyaknya fitur.']],
        ['slug' => 'keamanan-aplikasi-web', 'title' => 'Fondasi Keamanan untuk Aplikasi Web Modern', 'category' => 'Teknologi', 'date' => '18 Oktober 2026', 'excerpt' => 'Praktik dasar yang membantu melindungi data, akun, dan layanan digital sejak tahap desain.', 'content' => ['Keamanan perlu dibangun sejak awal, bukan ditambahkan menjelang peluncuran. Validasi input, pembatasan hak akses, dan pencatatan aktivitas adalah fondasi penting.', 'Pembaruan dependency, backup teruji, serta pemantauan error perlu menjadi proses rutin. Setiap sistem juga membutuhkan prosedur respons insiden yang jelas.', 'Audit berkala membantu tim menemukan risiko baru saat aplikasi dan kebutuhan bisnis berkembang.']],
        ['slug' => 'redesain-website-tanpa-kehilangan-seo', 'title' => 'Redesain Website Tanpa Kehilangan SEO', 'category' => 'SEO', 'date' => '7 Oktober 2026', 'excerpt' => 'Langkah menjaga struktur URL, metadata, dan otoritas halaman selama proses pembaruan website.', 'content' => ['Redesain yang baik mempertahankan aset organik yang sudah terbentuk. Inventaris URL dan performa halaman harus dibuat sebelum struktur baru diputuskan.', 'Redirect permanen, metadata, internal link, sitemap, dan pengukuran setelah peluncuran perlu masuk ke rencana migrasi.', 'Dengan proses yang disiplin, redesain justru dapat memperkuat performa organik melalui pengalaman dan kualitas teknis yang lebih baik.']],
        ['slug' => 'api-menghubungkan-sistem-bisnis', 'title' => 'API: Menghubungkan Sistem Bisnis dengan Aman', 'category' => 'Integrasi', 'date' => '29 September 2026', 'excerpt' => 'Memahami peran API dalam mengurangi pekerjaan manual dan menyatukan aliran data.', 'content' => ['API memungkinkan dua sistem bertukar data secara terstruktur. Integrasi yang tepat mengurangi input berulang dan mempercepat proses lintas divisi.', 'Desain API perlu mempertimbangkan autentikasi, batas akses, konsistensi format, dan penanganan kegagalan.', 'Dokumentasi serta monitoring membuat integrasi lebih mudah dirawat ketika kebutuhan berkembang.']],
        ['slug' => 'roadmap-transformasi-digital', 'title' => 'Menyusun Roadmap Transformasi Digital', 'category' => 'Strategi', 'date' => '15 September 2026', 'excerpt' => 'Cara memprioritaskan inisiatif digital berdasarkan dampak, risiko, dan kesiapan organisasi.', 'content' => ['Transformasi digital bukan daftar pembelian aplikasi. Roadmap perlu berangkat dari tujuan bisnis dan hambatan paling nyata bagi pelanggan maupun tim.', 'Prioritaskan inisiatif yang memberi dampak terukur dengan kompleksitas terkendali. Setiap tahap perlu memiliki indikator keberhasilan yang disepakati.', 'Evaluasi rutin menjaga roadmap tetap relevan ketika pasar, proses, dan teknologi berubah.']],
    ],
];
