# Nabila Tajdida — Web & UI/UX Developer Portfolio (Laravel 13)

Website portofolio pribadi **Nabila Tajdida** (Mahasiswa D4 Teknik Informatika PENS) yang dibangun menggunakan **PHP 8.3+ / Laravel 13**, **SQLite / MySQL**, **Blade Templates**, **Custom Dark-Mode CSS**, dan **Vanilla JavaScript**.

---

## Arsitektur & Fitur Utama

- **Lanyard Hero Interaktif (`/`):** Kartu ID Lanyard 3D berbasis Canvas & fisika ayunan pada latar *dark obsidian* dengan *purple glow*.
- **Horizontal Glass Strip (Gaya Selv) + Bottom Navigation Dock:** Menampilkan ringkasan **About**, **Projects** (*3-card fanned deck* interaktif), **Experience** (*pill accordions*), dan **Contact**.
- **Closing Interaktif (Gaya Nuria):** Bagian penutup dengan stiker logo teknologi (*Laravel, React, Figma, Next.js, TypeScript, Flutter*) yang bereaksi terhadap kursor.
- **Halaman Khusus Multi-Route:**
  - `/` — Beranda (*Lanyard Hero + Selv Strip + Nuria Closing*)
  - `/about` — Profil, Pendidikan (PENS), dan keahlian (*Backend, Frontend & Mobile, Design & QA*)
  - `/projects` & `/projects/{slug}` — Daftar 9 proyek dari database lengkap dengan filter kategori dan halaman detail
  - `/experience` — Pengalaman organisasi & kepanitiaan dari database
  - `/contact` — Form kontak dengan validasi `ContactRequest`, proteksi *rate limiting* (`throttle:10,1`), dan penyimpanan ke tabel `contact_messages`
  - `/up` — Health check endpoint untuk cloud deployment
- **Konfigurasi Terpusat:** Data profil, tautan sosial, pendidikan, dan daftar keahlian dikelola terpusat di `config/portfolio.php`.

---

## Struktur Database

```mermaid
erDiagram
    PROJECTS {
        bigint id PK
        string title
        string slug UK
        string category
        string role
        string period
        string summary
        text description
        json tech_stack
        json highlights
        string github_url
        string demo_url
    }
    EXPERIENCES {
        bigint id PK
        string title
        string organization
        string type
        string period
        text description
        json highlights
    }
    CONTACT_MESSAGES {
        bigint id PK
        string name
        string email
        string subject
        text message
    }
```

---

## Menjalankan Secara Lokal

1. Instal dependensi PHP:
   ```bash
   composer install
   ```
2. Siapkan file environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Default siap langsung jalan memakai SQLite. Aktifkan konfigurasi `DB_CONNECTION=mysql` di `.env` jika ingin menggunakan MySQL.)*
3. Jalankan migrasi dan isi data proyek & pengalaman:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Jalankan server pengembangan:
   ```bash
   php artisan serve --port=8002
   ```
   Buka `http://127.0.0.1:8002` di browser.

---

## Automated Testing & Code Style

```bash
php artisan test
./vendor/bin/pint --test
```

---

## Deploy ke Render.com (Docker)

Proyek ini sudah dilengkapi `Dockerfile`, `docker/entrypoint.sh`, dan `render.yaml` (*Blueprint*) untuk deploy otomatis ke **Render.com (Free Tier)**:

1. Push repository ke GitHub.
2. Di dashboard Render, pilih **New → Blueprint** (atau **New → Web Service** dengan runtime **Docker**) lalu pilih repository ini.
3. Isi Environment Variable yang diminta:
   - `APP_KEY` → hasil dari `php artisan key:generate --show`
   - `APP_URL` → URL publik dari Render (contoh: `https://portfolio-nabila-tajdida.onrender.com`)
4. Render akan otomatis membangun container PHP 8.3 + Apache, menjalankan `migrate --force` & `db:seed --force`, dan menayangkan aplikasi via HTTPS.
