<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'App Pegawai (HRIS & RESTful API)',
                'slug' => 'app-pegawai',
                'category' => 'Laravel',
                'role' => 'Fullstack Laravel Developer',
                'period' => '2025 – 2026',
                'summary' => 'Sistem manajemen karyawan lengkap (Pegawai, Departemen, Jabatan, Absensi, Penggajian) dengan Laravel 11, MySQL, Session Auth, & RESTful API Sanctum.',
                'description' => 'Aplikasi HRIS berbasis Laravel 11 dan MySQL yang mengelola siklus data kepegawaian dari hulu ke hilir. Dilengkapi autentikasi web, RESTful API v1 berbasis Laravel Sanctum, validasi Form Request terpusat, pencegahan N+1 query, foreign key RESTRICT untuk melindungi integritas data, kalkulator gaji live dengan JavaScript, serta 13 PHPUnit Feature tests dan GitHub Actions CI.',
                'tech_stack' => ['PHP 8.2+', 'Laravel 11', 'MySQL', 'Laravel Sanctum', 'Blade', 'JavaScript', 'PHPUnit'],
                'highlights' => [
                    'Dashboard HR dengan KPI real-time (pegawai aktif, absensi hari ini, total payroll bulanan).',
                    'RESTful API /api/v1/* dengan Bearer Token Sanctum, JsonResource, dan status code standar (201/401/409/422).',
                    'Integritas database MySQL: restrictOnDelete(), DECIMAL(15,2), dan composite unique index absensi & gaji.',
                    '13 automated PHPUnit Feature & Unit tests berjalan otomatis di GitHub Actions CI.',
                ],
                'github_url' => 'https://github.com/archtka/app-pegawai',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'TechNova (Pelaporan Infrastruktur Jalan)',
                'slug' => 'technova',
                'category' => 'React / Next.js',
                'role' => 'Fullstack Next.js Developer',
                'period' => '2025 – 2026',
                'summary' => 'Platform pengaduan kerusakan jalan fullstack menggunakan Next.js 15 App Router, TypeScript, Prisma ORM, Zod, dan Playwright E2E Testing.',
                'description' => 'Aplikasi pelaporan infrastruktur jalan bagi warga dan petugas dinas PU. Dibangun ulang dengan arsitektur modern Next.js 15 App Router dan TypeScript strict, memiliki API Route Handlers Node.js dengan validasi Zod, autentikasi Signed HTTP-only Cookie (HMAC-SHA256), transaksi atomik Prisma saat pembuatan laporan & notifikasi pesan, serta 4 skenario tes End-to-End otomatis dengan Playwright.',
                'tech_stack' => ['Next.js 15', 'TypeScript', 'React 19', 'Tailwind CSS', 'Prisma ORM', 'Zod', 'Playwright'],
                'highlights' => [
                    'Portal warga & admin dinas berbasis role dengan proteksi server-side layout.',
                    'Upload foto bukti kerusakan jalan, filter status laporan, dan kotak pesan 2 panel.',
                    'Transaksi database atomik ($transaction) yang otomatis menerbitkan nomor tiket & pesan konfirmasi.',
                    '4 Playwright E2E tests & GitHub Actions CI (typecheck, lint, build, test:e2e).',
                ],
                'github_url' => 'https://github.com/archtka/Project-TechNova',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'AjakMain E-Voting (Inlife Surabaya)',
                'slug' => 'ajakmain-inlife',
                'category' => 'React / Next.js',
                'role' => 'Frontend & Supabase Developer',
                'period' => '2026',
                'summary' => 'Website e-voting multi-event dan katalog produk Telkomsel dengan arsitektur dual-bundle (Publik & Admin) serta keamanan Supabase RLS & RPC.',
                'description' => 'Platform e-voting multi-event untuk acara Inlife Surabaya yang disponsori produk Telkomsel. Menghasilkan dua bundle Vite terpisah (dist/ publik dan dist-admin/ internal), memakai PostgreSQL SECURITY DEFINER RPC dengan FOR UPDATE row locking untuk mencegah race condition kuota suara & stok, kompresi gambar sisi klien via Canvas API, dan UI dark glassmorphic responsif.',
                'tech_stack' => ['React 19', 'Vite', 'Tailwind CSS', 'Supabase', 'PostgreSQL RLS', 'ESLint'],
                'highlights' => [
                    'Dual-entry Vite build yang memisahkan kode panel Admin dari bundle publik.',
                    'Transaksi atomik PostgreSQL RPC (cast_vote, purchase_product) dengan row locking anti double-spend.',
                    'Kompresi foto otomatis ke WebP/JPEG maksimal 1200px sebelum diunggah ke Supabase Storage.',
                    'ErrorBoundary, aksesibilitas modal, dan GitHub Actions CI lint + dual build.',
                ],
                'github_url' => 'https://github.com/archtka/inlife-evoting',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'DayOff — Employee Leave Management',
                'slug' => 'dayoff-pdbl',
                'category' => 'UI/UX & Mobile',
                'role' => 'UI/UX Designer & Front-End Developer',
                'period' => 'Feb 2026 – Sekarang',
                'summary' => 'Platform presensi dan manajemen cuti karyawan (PBL bermitra dengan PT Sinergi Dinamika) dengan design system Figma dan landing page React.',
                'description' => 'Proyek Project-Based Learning (PBL) dalam tim Agile beranggotakan 7 orang yang bermitra langsung dengan PT Sinergi Dinamika. Merancang wireframe, prototype interaktif, user flow pengajuan cuti di Figma untuk antarmuka mobile (manajer & karyawan) serta web (HR & admin), sekaligus mengembangkan landing page React berisi 11 section beserta aset identitas visual produk.',
                'tech_stack' => ['Figma', 'React.js', 'Tailwind CSS', 'Agile Scrum', 'UI/UX Design'],
                'highlights' => [
                    'Merancang design system konsisten (warna, tipografi, komponen) untuk platform mobile & web.',
                    'Mengembangkan landing page React terdiri dari 11 section pengenalan fitur & profil tim.',
                    'Membuat aset identitas visual produk termasuk maskot & desain kanal YouTube.',
                    'Kolaborasi Agile sprint review dan iterasi desain langsung bersama PT Sinergi Dinamika.',
                ],
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'TB Care — Pemantauan Minum Obat TBC',
                'slug' => 'tb-care',
                'category' => 'UI/UX & Mobile',
                'role' => 'UI/UX Designer & Mobile Developer',
                'period' => 'Mei 2026 – Jul 2026',
                'summary' => 'Aplikasi mobile Flutter & SQLite untuk kepatuhan minum obat pasien TBC dengan desain 7–8 layar Figma, fitur streak harian, dan pengingat jadwal.',
                'description' => 'Proyek Tugas Akhir tim 3 orang yang berfokus membantu pasien tuberkulosis (TBC) menjaga kepatuhan minum obat harian. Merancang 7–8 layar aplikasi secara menyeluruh di Figma mulai dari pencatatan konsumsi obat hingga progres streak harian, serta turut mengimplementasikan antarmuka front-end di Flutter dan pengujian fitur pengingat harian.',
                'tech_stack' => ['Flutter', 'Dart', 'SQLite', 'Figma', 'Local Notifications'],
                'highlights' => [
                    'Desain UI/UX dark emerald & mint di Figma (7–8 layar alur utama pasien).',
                    'Fitur streak harian, riwayat kepatuhan, dan pengingat dosis terlewat.',
                    'Penyimpanan lokal SQLite terstruktur dengan 9 tabel relasional.',
                ],
                'github_url' => 'https://github.com/salmariza/2026-TBCare',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Sistem Peminjaman Ruangan Kampus',
                'slug' => 'peminjaman-ruang',
                'category' => 'Fullstack / ML',
                'role' => 'Fullstack Developer',
                'period' => '2026',
                'summary' => 'Aplikasi peminjaman ruangan dengan frontend React TypeScript dan backend REST API ASP.NET Core 8 + Entity Framework Core.',
                'description' => 'Sistem manajemen ruangan dan jadwal peminjaman kampus yang memisahkan frontend React TypeScript dengan backend REST API ASP.NET Core 8 (.NET) dan SQLite/EF Core. Mendukung CRUD ruangan, pengajuan booking beserta rentang waktu, status persetujuan (Pending, Approved, Rejected), dan pencarian data.',
                'tech_stack' => ['React', 'TypeScript', 'ASP.NET Core 8', 'C#', 'EF Core', 'SQLite', 'Bootstrap'],
                'highlights' => [
                    'Pemisahan arsitektur Frontend React TypeScript & Backend Web API ASP.NET Core.',
                    'Dokumentasi endpoint interaktif dengan Swagger / OpenAPI.',
                    'Alur persetujuan peminjaman ruangan & pengecekan jadwal bentrok.',
                ],
                'github_url' => 'https://github.com/archtka/2026-peminjaman-ruangan-frontend',
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'AutoScore — Prediksi Kelayakan Mobil (ML)',
                'slug' => 'autoscore',
                'category' => 'Fullstack / ML',
                'role' => 'Fullstack & ML Developer',
                'period' => '2026',
                'summary' => 'Aplikasi web Machine Learning (Decision Tree) menggunakan Python FastAPI dengan Clean Architecture, React Vite, dan Explainable AI.',
                'description' => 'Platform evaluasi kelayakan mobil berbasis model Decision Tree (scikit-learn) yang dibungkus dalam backend Python FastAPI berlapis rapi (routers, services, domain, infrastructure) dan frontend React Vite. Menampilkan probabilitas tiap kelas, alur jalur keputusan (decision path), serta riwayat prediksi tersimpan di SQL/SQLite.',
                'tech_stack' => ['Python', 'FastAPI', 'scikit-learn', 'React', 'Vite', 'SQLite / PostgreSQL'],
                'highlights' => [
                    'Arsitektur berlapis bersih (Clean Architecture) dengan validasi Pydantic ketat.',
                    'Explainable AI: menampilkan jalur aturan Decision Tree & feature importances.',
                    'Autentikasi Bearer Token pada endpoint prediksi, log riwayat, dan statistik.',
                ],
                'github_url' => 'https://github.com/zuzustack/AutoScore-Backend',
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'E-Mart — Website E-Commerce React',
                'slug' => 'e-mart',
                'category' => 'React / Next.js',
                'role' => 'Frontend React Developer',
                'period' => '2024',
                'summary' => 'Aplikasi e-commerce frontend menggunakan React 18, Redux Toolkit untuk manajemen keranjang belanja, dan React Router.',
                'description' => 'Proyek mata kuliah Workshop Desain Web berupa aplikasi toko online (E-Mart) yang dibangun dengan React 18, Redux Toolkit untuk state management keranjang belanja & produk, serta React Router untuk navigasi antar halaman katalog dan detail produk.',
                'tech_stack' => ['React 18', 'Redux Toolkit', 'React Router', 'JavaScript', 'CSS'],
                'highlights' => [
                    'Manajemen state global keranjang belanja menggunakan Redux Toolkit.',
                    'Navigasi multi-halaman lancar dengan React Router DOM.',
                ],
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'title' => 'UTS Portal PENS — Web Desain Bootstrap',
                'slug' => 'uts-portal-pens',
                'category' => 'Web Dasar',
                'role' => 'Web Designer & Frontend',
                'period' => '2024',
                'summary' => 'Mockup portal informasi kampus PENS responsif menggunakan HTML5 semantik dan Bootstrap 5 grid system.',
                'description' => 'Proyek Ujian Tengah Semester mata kuliah Workshop Desain Web yang merancang halaman portal informasi Politeknik Elektronika Negeri Surabaya (PENS) dengan navigasi, banner informasi akademik, dan tata letak responsif berbasis Bootstrap 5.',
                'tech_stack' => ['HTML5', 'CSS3', 'Bootstrap 5'],
                'highlights' => [
                    'Implementasi tata letak grid Bootstrap 5 dan komponen navigasi responsif.',
                ],
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }

        $experiences = [
            [
                'title' => 'Pemandu & Komisi Kreatif',
                'organization' => 'Pemandu LKMM PENS',
                'type' => 'organization',
                'period' => 'Agu 2025 – Sekarang',
                'description' => 'Memandu pelaksanaan Latihan Keterampilan Manajemen Mahasiswa (Pra-TD dan TD) sebagai fasilitator & pengisi materi, serta memproduksi konten kreatif pelatihan.',
                'highlights' => [
                    'Menyusun konsep pelatihan, kerangka diskusi, dan observasi sesuai kurikulum.',
                    'Memimpin diskusi kelompok, mengawal simulasi, dan mengevaluasi pencapaian peserta.',
                    'Memproduksi 16 konten video, poster, dan feed Instagram per periode menggunakan CapCut, Figma, dan Canva.',
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Anggota Publikasi dan Media Kreatif',
                'organization' => 'Teman Lestari (Gerakan Kaum Muda)',
                'type' => 'organization',
                'period' => 'Mar 2026 – Okt 2026',
                'description' => 'Memproduksi konten publikasi rutin untuk komunitas relawan yang berfokus pada pemberdayaan masyarakat pesisir dan kepedulian lingkungan.',
                'highlights' => [
                    'Memproduksi 2–3 konten setiap bulan berupa video, poster, dan feed Instagram.',
                    'Mengedit video dan mendesain materi visual menggunakan CapCut, Canva, dan Figma.',
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Anggota Divisi Publikasi, Desain, & Dokumentasi (PDD)',
                'organization' => 'Dies Natalis PENS 2026',
                'type' => 'committee',
                'period' => 'Agustus 2026',
                'description' => 'Bertanggung jawab atas materi publikasi visual, desain acara, dan dokumentasi kegiatan Dies Natalis PENS 2026.',
                'highlights' => [],
                'sort_order' => 3,
            ],
            [
                'title' => 'Bendahara',
                'organization' => 'IT-COMP PENS (Informatics Technology Competition)',
                'type' => 'committee',
                'period' => 'April 2026',
                'description' => 'Mengelola perencanaan anggaran, pencatatan transaksi, dan pelaporan keuangan kompetisi teknologi informatika tingkat kampus.',
                'highlights' => [],
                'sort_order' => 4,
            ],
            [
                'title' => 'Anggota Divisi Publikasi, Desain, & Dokumentasi (PDD)',
                'organization' => 'Suksesi HIMIT PENS 2024',
                'type' => 'committee',
                'period' => 'November 2025',
                'description' => 'Menyiapkan desain visual publikasi dan dokumentasi rangkaian acara Suksesi Himpunan Mahasiswa Teknik Informatika PENS.',
                'highlights' => [],
                'sort_order' => 5,
            ],
        ];

        Experience::query()->delete();
        foreach ($experiences as $exp) {
            Experience::create($exp);
        }
    }
}
