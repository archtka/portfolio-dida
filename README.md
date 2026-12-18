# Nabila Tajdida — Web & UI/UX Developer Portfolio (Laravel)

Website portofolio pribadi **Nabila Tajdida** (Mahasiswa D4 Teknik Informatika PENS) yang dibangun menggunakan **PHP / Laravel**, **SQLite / MySQL**, **Blade Templates**, **Responsive Dark-Mode CSS**, dan **Vanilla JavaScript**.

---

## Konsep Desain & Arsitektur

- **Hero Lanyard Interaktif:** Kartu ID Lanyard yang dapat bereaksi terhadap gerakan dan tarikan kursor pada tema *dark obsidian* dengan *purple glow*.
- **Horizontal Deck (Gaya Selv) + Navigasi Bawah:** Bagian utama bergeser secara horizontal (kiri–kanan) melalui *bottom navigation dock* atau swipe, memuat 4 bagian utama:
  1. **Tentang & Pendidikan** (D4 Teknik Informatika PENS, IPK 3.64)
  2. **Proyek** (9 proyek dari database + filter kategori + halaman detail `/projects/{slug}`)
  3. **Pengalaman Organisasi & Kepanitiaan** (Pemandu LKMM PENS, Teman Lestari, Dies Natalis PENS, IT-COMP, Suksesi HIMIT)
  4. **Keahlian & Form Kontak** (pesan tersimpan ke database `contact_messages` dengan validasi `ContactRequest`)
- **Footer Interaktif (Gaya Nuria):** Area penutup dengan logo-logo teknologi dan media sosial yang melayang dan bereaksi terhadap gerakan kursor.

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

## Cara Menjalankan Secara Lokal

1. Masuk ke folder proyek & instal dependensi:
   ```bash
   composer install
   ```
2. Siapkan file environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default siap langsung jalan memakai SQLite, atau aktifkan konfigurasi `DB_CONNECTION=mysql` di `.env` jika ingin memakai MySQL.)*
3. Jalankan migrasi dan isi seluruh data proyek & pengalaman secara otomatis:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Jalankan server pengembangan:
   ```bash
   php artisan serve --port=8002
   ```
   Buka `http://127.0.0.1:8002` di browser.

---

## Menjalankan Automated Test (PHPUnit)

```bash
php artisan test
```
