<?php

namespace Database\Seeders;

use App\Models\LibraryBook;
use App\Models\LibraryCategory;
use App\Models\LibraryGallery;
use App\Models\LibraryNews;
use App\Models\LibrarySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@prudentlibrary.local'],
            [
                'name' => 'Admin Prudent Library',
                'password' => Hash::make('PrudentLib2026!'),
                'is_admin' => true,
            ]
        );

        // Hapus seluruh data DEMO sebelumnya
        LibraryBook::query()->where('is_demo', true)->delete();
        LibraryNews::query()->where('is_demo', true)->delete();
        LibraryGallery::query()->where('is_demo', true)->delete();

        $categoriesData = [
            ['name' => 'Buku Pelajaran', 'slug' => 'buku-pelajaran', 'description' => 'Koleksi utama buku teks mata pelajaran umum dan kejuruan SMK Manajemen Perkantoran PRUDENT SCHOOL.'],
            ['name' => 'Kewirausahaan', 'slug' => 'kewirausahaan', 'description' => 'Prakarya, kewirausahaan, dan pengembangan jiwa usaha mandiri.'],
            ['name' => 'Matematika', 'slug' => 'matematika', 'description' => 'Buku pelajaran matematika terapan untuk SMK/MAK.'],
            ['name' => 'Ekonomi dan Bisnis', 'slug' => 'ekonomi-dan-bisnis', 'description' => 'Pengantar ekonomi, bisnis, dan pengelolaan usaha.'],
            ['name' => 'Multimedia', 'slug' => 'multimedia', 'description' => 'Animasi 2D dan 3D, desain grafis, dan produksi media digital.'],
            ['name' => 'IPAS', 'slug' => 'ipas', 'description' => 'Ilmu Pengetahuan Alam dan Sosial untuk rumpun bisnis dan manajemen.'],
            ['name' => 'Sejarah Indonesia', 'slug' => 'sejarah-indonesia', 'description' => 'Sejarah perjuangan bangsa dan peradaban Indonesia.'],
            ['name' => 'Akuntansi', 'slug' => 'akuntansi', 'description' => 'Dasar-dasar akuntansi dan pengelolaan keuangan lembaga.'],
            ['name' => 'Bahasa Indonesia', 'slug' => 'bahasa-indonesia', 'description' => 'Ekspresi diri, tata bahasa, dan literasi akademik.'],
            ['name' => 'Administrasi Perkantoran', 'slug' => 'administrasi-perkantoran', 'description' => 'Pengantar administrasi perkantoran, korespondensi, dan layanan bisnis.'],
            ['name' => 'Pendidikan Agama', 'slug' => 'pendidikan-agama', 'description' => 'Pembentukan akhlak, etika, dan nilai keagamaan.'],
            ['name' => 'Bahasa Inggris', 'slug' => 'bahasa-inggris', 'description' => 'Komunikasi bahasa Inggris untuk dunia kerja dan bisnis.'],
            ['name' => 'Teknologi Informasi', 'slug' => 'teknologi-informasi', 'description' => 'Jaringan komputer, sistem informasi, dan literasi digital.'],
        ];

        $validSlugs = array_column($categoriesData, 'slug');
        LibraryCategory::query()->whereNotIn('slug', $validSlugs)->delete();

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = LibraryCategory::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 8 Buku Asli dari Foto Sampul yang Diunggah
        $booksData = [
            [
                'category' => 'ekonomi-dan-bisnis',
                'code' => 'PL-EKB-01',
                'title' => 'Pengantar Ekonomi dan Bisnis (SMK/MAK Kelas XI)',
                'author' => 'Dra. Atty Srie S., Teti Heryati, S.Pd.',
                'publisher' => 'HUP',
                'publication_year' => 2014,
                'synopsis' => 'Buku pelajaran Pengantar Ekonomi dan Bisnis untuk siswa SMK/MAK Kelas XI yang membahas prinsip dasar ekonomi, kegiatan usaha, dan pengelolaan bisnis.',
                'cover_image' => 'images/library/book-ekonomi-bisnis.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => true,
            ],
            [
                'category' => 'kewirausahaan',
                'code' => 'PL-KWU-01',
                'title' => 'Prakarya dan Kewirausahaan (Kelas X)',
                'author' => 'Kementerian Pendidikan dan Kebudayaan',
                'publisher' => 'Kemendikbud RI',
                'publication_year' => 2017,
                'synopsis' => 'Buku teks resmi Prakarya dan Kewirausahaan Kelas X yang membekali peserta didik dengan keterampilan merancang, memproduksi, dan memasarkan karya usaha.',
                'cover_image' => 'images/library/book-kewirausahaan.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => true,
            ],
            [
                'category' => 'matematika',
                'code' => 'PL-MTK-01',
                'title' => 'Matematika (SMA/MA/SMK/MAK Kelas XI)',
                'author' => 'Kementerian Pendidikan dan Kebudayaan',
                'publisher' => 'Kemendikbud RI',
                'publication_year' => 2014,
                'synopsis' => 'Buku pelajaran Matematika Kelas XI yang menyajikan konsep aljabar, geometri, dan pemecahan masalah matematis untuk jenjang menengah kejuruan.',
                'cover_image' => 'images/library/book-matematika.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => false,
            ],
            [
                'category' => 'bahasa-indonesia',
                'code' => 'PL-BIN-01',
                'title' => 'Bahasa Indonesia: Ekspresi Diri dan Akademik (Kelas XI)',
                'author' => 'Kementerian Pendidikan dan Kebudayaan',
                'publisher' => 'Kemendikbud RI',
                'publication_year' => 2014,
                'synopsis' => 'Buku pelajaran Bahasa Indonesia Kelas XI yang melatih kemampuan menyusun teks akademik, komunikasi lisan, dan ekspresi diri secara efektif.',
                'cover_image' => 'images/library/book-bahasa-indonesia.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => false,
            ],
            [
                'category' => 'ipas',
                'code' => 'PL-IPA-01',
                'title' => 'Proyek IPAS: Ilmu Pengetahuan Alam dan Sosial (SMK/MAK Kelas X)',
                'author' => 'Dwi Harti, dkk.',
                'publisher' => 'Penerbit Erlangga',
                'publication_year' => 2022,
                'synopsis' => 'Buku Proyek IPAS untuk rumpun Bisnis dan Manajemen, Pariwisata, serta Seni dan Ekonomi Kreatif Kelas X.',
                'cover_image' => 'images/library/book-ipas.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => true,
            ],
            [
                'category' => 'sejarah-indonesia',
                'code' => 'PL-SEJ-01',
                'title' => 'Sejarah Indonesia (SMA/MA/SMK/MAK Kelas X)',
                'author' => 'Kementerian Pendidikan dan Kebudayaan',
                'publisher' => 'Kemendikbud RI',
                'publication_year' => 2017,
                'synopsis' => 'Buku teks Sejarah Indonesia Kelas X yang mengulas perjalanan sejarah Nusantara, masa kerajaan, hingga pembentukan identitas bangsa.',
                'cover_image' => 'images/library/book-sejarah-indonesia.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => false,
            ],
            [
                'category' => 'administrasi-perkantoran',
                'code' => 'PL-ADM-01',
                'title' => 'Pengantar Administrasi Perkantoran (SMK/MAK Kelas XI)',
                'author' => 'Toyib Aryanto, S.Pd., dkk.',
                'publisher' => 'HUP',
                'publication_year' => 2014,
                'synopsis' => 'Buku kompetensi keahlian Bisnis dan Manajemen Kelas XI mengenai tata kelola administrasi perkantoran modern.',
                'cover_image' => 'images/library/book-administrasi-perkantoran.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => true,
            ],
            [
                'category' => 'multimedia',
                'code' => 'PL-MUL-01',
                'title' => 'Animasi 2D dan 3D (Kompetensi Keahlian: Multimedia Kelas XI)',
                'author' => 'Rida Mulyadi',
                'publisher' => 'Yudhistira',
                'publication_year' => 2018,
                'synopsis' => 'Panduan praktik pembuatan animasi 2D dan 3D untuk siswa SMK/MAK Kompetensi Keahlian Multimedia Kelas XI.',
                'cover_image' => 'images/library/book-multimedia.jpg',
                'availability_status' => 'Tersedia',
                'is_recommended' => false,
            ],
        ];

        foreach ($booksData as $book) {
            $categoryId = $categories[$book['category']]->id;
            unset($book['category']);
            $book['category_id'] = $categoryId;
            $book['is_demo'] = false;

            LibraryBook::query()->updateOrCreate(['code' => $book['code']], $book);
        }

        // 3 Foto Asli Perpustakaan (Explore Our Library)
        $galleryData = [
            [
                'title' => 'Ruang Utama Prudent Library',
                'category' => 'Ruang Utama',
                'image' => 'images/library/real-main-room.jpg',
                'caption' => 'Suasana ruang utama Prudent Library SMK Manajemen Perkantoran PRUDENT SCHOOL yang nyaman untuk belajar dan membaca.',
                'is_demo' => false,
            ],
            [
                'title' => 'Rak Koleksi Buku',
                'category' => 'Rak Buku',
                'image' => 'images/library/real-bookshelf.jpg',
                'caption' => 'Rak koleksi buku pelajaran dan referensi kejuruan yang tertata rapi sesuai klasifikasi.',
                'is_demo' => false,
            ],
            [
                'title' => 'Area Membaca Siswa',
                'category' => 'Area Membaca',
                'image' => 'images/library/real-reading-area.jpg',
                'caption' => 'Meja dan area membaca yang digunakan siswa SMK Prudent School untuk belajar dan berdiskusi.',
                'is_demo' => false,
            ],
        ];

        foreach ($galleryData as $item) {
            LibraryGallery::query()->updateOrCreate(['title' => $item['title']], $item);
        }

        $officialSettings = [
            'library_name' => 'PRUDENT LIBRARY',
            'institution_name' => 'SMK Manajemen Perkantoran PRUDENT SCHOOL',
            'tagline' => 'Every Book Opens a New World.',
            'subtagline' => 'Sebuah kantor pembelajaran di taman kehidupan.',
            'about_profile' => 'SMK Manajemen Perkantoran PRUDENT SCHOOL adalah institusi pembelajaran formal kejuruan tingkat menengah yang bertujuan membentuk tenaga-tenaga sistem pendukung manajemen bisnis dan/atau perkantoran (Business Support Management System) yang terintegrasi dengan bisnis jasa layanan manajemen perkantoran (Virtual Office). Menghadirkan model pembelajaran yang langsung, nyata, hidup, dan esensial (Real Life – Job Spiritual – Learning) untuk membentuk generasi bangsa yang memiliki kecakapan tinggi sekaligus turut membantu menyelesaikan permasalahan ketenagakerjaan.',
            'about_history' => "Prudent Library merupakan bagian dari lingkungan pendidikan SMK Manajemen Perkantoran PRUDENT SCHOOL yang hadir sebagai pusat sumber belajar, literasi, dan informasi bagi peserta didik, tenaga pendidik, serta seluruh warga sekolah.\n\nPerpustakaan menjadi sarana pendukung proses pembelajaran yang menghubungkan pengetahuan teoritis dengan pengalaman nyata melalui berbagai koleksi bahan bacaan, khususnya buku pelajaran, referensi kejuruan, dan pengetahuan umum.\n\nSeiring perkembangan teknologi informasi, Prudent Library diarahkan untuk mengembangkan layanan perpustakaan berbasis digital agar akses informasi menjadi lebih mudah, modern, dan efisien.",
            'about_vision' => 'Sebuah kantor pembelajaran di taman kehidupan — menjadikan Prudent Library sebagai pusat literasi yang hidup, mendukung pembelajaran nyata, dan menumbuhkan wawasan peserta didik.',
            'about_mission' => "1. Menghasilkan profesional manajemen perkantoran berkualifikasi mahir dengan pengalaman kerja tiga tahun yang kompetitif, siap berkembang, dan siap menggapai kesuksesan kehidupan.\n2. Mengatasi permasalahan ketenagakerjaan melalui upaya menghasilkan lulusan yang 95% mampu menciptakan lapangan pekerjaan minimal untuk dirinya sendiri (self-employee) atau terserap di dunia kerja (employee), selambat-lambatnya pada lulusan angkatan keenam.\n3. Meningkatkan kualitas sumber daya manusia Indonesia melalui indeks kecakapan hidup (Life Skill Index) lulusan minimal 0,75 dari maksimal 1,00, selambat-lambatnya pada lulusan angkatan kedelapan.",
            'about_goals' => "1. SMK Prudent School merupakan institusi pendidikan formal menengah kejuruan sekaligus sebuah kantor institusi bisnis.\n2. SMK Prudent School adalah sebuah kantor dalam pengertian yang sesungguhnya dan seutuhnya.\n3. Pembelajaran manajemen perkantoran dilakukan langsung di dalam institusi bisnis jasa manajemen perkantoran (Virtual Office).\n4. Pembelajaran kecakapan vokasional merupakan bagian yang tidak terpisahkan dari pembelajaran kecakapan hidup.\n5. Pembelajaran tumbuh, berkembang, dapat diperbarui, dan terus berdialog dengan perubahan.",
            'about_org_structure' => "Penanggung Jawab: Kepala SMK Manajemen Perkantoran PRUDENT SCHOOL\nPengelola Perpustakaan: Tim Layanan Pustaka & Literasi Sekolah",
            'about_facilities' => "Ruang utama perpustakaan\nRak koleksi buku pelajaran dan kejuruan\nArea membaca dan diskusi siswa\nKatalog pencarian buku digital",
            'service_borrow_procedure' => "1. Pengunjung mencari buku melalui katalog digital atau rak perpustakaan.\n2. Bawa buku yang akan dipinjam ke meja petugas perpustakaan.\n3. Tunjukkan identitas siswa/anggota kepada petugas untuk pencatatan.\n4. Petugas mencatat kode buku dan tanggal batas pengembalian sesuai kebijakan sekolah.",
            'service_return_procedure' => "1. Kembalikan buku tepat waktu ke meja petugas perpustakaan.\n2. Petugas memeriksa kondisi fisik dan kelengkapan buku.\n3. Petugas memperbarui status peminjaman menjadi tersedia.",
            'service_damaged_policy' => 'Apabila buku mengalami kerusakan atau hilang selama masa peminjaman, peminjam wajib melapor kepada petugas perpustakaan untuk penyelesaian sesuai ketentuan resmi SMK Manajemen Perkantoran PRUDENT SCHOOL.',
            'contact_address' => 'Jl. Tugu Karya I No.1A No 256, RT.005/RW.003, Poris Plawad Utara, Kec. Cipondoh, Kota Tangerang, Banten 15141',
            'contact_location' => 'SMK Manajemen Perkantoran PRUDENT SCHOOL',
            'contact_hours' => 'Senin – Jumat: 07.30 – 15.00 WIB',
            'contact_email' => '',
            'contact_phone' => '',
            'contact_maps_url' => '',
        ];

        foreach ($officialSettings as $key => $value) {
            LibrarySetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
