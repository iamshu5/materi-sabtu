## Daftar Risiko (Risk Register)

1. User Bisa Akses Data Cabang Lain
Resikonya: User non-admin bisa mengubah ID di URL atau field cabang_id di form buat ngakses/ngubah data cabang lain.

Dampak: Data bocor, bisa dimanipulasi orang gak bertanggung jawab.
Seberapa sering terjadi: lumayan, ini celah klasik yang gampang dieksploitasi.

yang udah dilakuin:

Bikin method authorizeCabangAccess() di ProdukController

Query di index udah discope otomatis (where cabang_id = punya nya si user)

Validasi cabang_id di server setiap kali simpan/update

Middleware permission di setiap action

Masih perlu:

Bikin Laravel Policy buat authorization yang lebih rapi

Testing rutin pake OWASP ZAP atau Burp Suite

2. Brute Force - Attack Coba Terus Login
Resikonya: Attacker nyoba login berkali-kali pake wordlist buat nebak password user.

Dampak: Akun user bisa diretas, akses gak sah ke sistem.
Seberapa sering terjadi: lumayan, ini serangan paling umum.

yang udah dilakuin:

Rate limiting 5x percobaan per menit per email dan IP

Logging setiap percobaan gagal

Session di-regenerasi setelah login sukses

Masih perlu:

Pasang Google reCAPTCHA atau hCaptcha di halaman login

2FA, minimal buat admin

Lock akun sementara setelah 10x gagal

Bikin kebijakan password lebih ketat (min 8 karakter, kombinasi)

3. Data Hilang - Gak Bisa Restore
Resikonya: Data produk, cabang, atau user kehapus permanen tanpa bisa dibalikin lagi.

Dampak: Data bisnis hilang selamanya, operasional kacau.
Seberapa sering terjadi: Sedang - bisa gara-gara salah klik, bug, atau serangan.

yang udah dilakuin:

(Belum ada)

Cuma konfirmasi "Yakin?" pake JavaScript doang

Masih perlu:

Pake Soft Delete dari Laravel (SoftDeletes trait)

Contoh: 
// app/Models/Cabang.php
<!-- use Illuminate\Database\Eloquent\SoftDeletes;

class Cabang extends Model
{
    use HasFactory, LogsActivity, SoftDeletes; // tambahin
    
    protected $fillable = ['nama', 'alamat', 'telepon'];
    protected $dates = ['deleted_at']; // tambahin
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->softDeletes(); // tambahin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabangs');
    }
}; -->


Bikin halaman Trash/Recycle Bin buat restore data

Backup database otomatis tiap hari

4. Insider Threat - Karyawan Salah Gunakan Akses
Resikonya: Karyawan yang punya akses sah, tiba-tiba nyalahgunain buat ngerusak atau nyolong data.

Dampak: Data diperjual belikan secara ilegal.

yang udah dilakuin:

RBAC dengan permission (view/create/update/delete)

Activity Log nyatet semua aktivitas user

User gak bisa hapus akun sendiri

Masih perlu:

Dashboard buat monitor aktivitas mencurigakan

Notifikasi kalo ada aksi sensitif (delete produk, hapus user)

Enkripsi data sensitif di database

Review akses tiap 3 bulan sekali

Simpan log cukup lama buat investigasi

5. Data Bocor Lewat Activity Log
Resikonya: Data sensitif (password, email) ikut ke-save di activity log dan kebaca orang.

Dampak: data user bocor.
Seberapa sering terjadi: lumayan, log nyimpen semua perubahan.

yang udah dilakuin:

Field password dan remember_token gak dicatat (logExcept)

Cuma admin yang bisa akses Activity Log

IP Address gak disimpen buat data sensitif

Masih perlu:

Masking data sensitif di log (contoh: email jadi a***@example.com)

Hapus atau pindahin log otomatis kalo udah > 3 bulan

Enkripsi data log di database

Catat siapa aja yang ngakses log, kapan, buat apa

6. Session Hijacking - Cookie Dicuri
Resikonya: Attacker nyolong session cookie user buat akses sistem pake akun orang lain.

Dampak: Akses gak sah ke akun user.
Seberapa sering terjadi: jarang, butuh akses ke jaringan atau celah XSS.

yang udah dilakuin:

Session di-regenerasi abis login

HTTPS (kayanya sih, tapi belum di-set)

CSRF protection

Masih perlu:

Force HTTPS di production

Set cookie pake Secure, HttpOnly, SameSite

Session timeout misal 30 menit idle
Contoh: 
'lifetime' => 30, // Ubah jadi 30 menit
'expire_on_close' => true,

->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\Illuminate\Session\Middleware\AuthenticateSession::class);
})

Notifikasi kalo login dari IP/device baru

7. SQL Injection
Resikonya: Attacker nyisipin query SQL lewat input user buat ngambil/ngubah data.

Dampak: Database compromise, data bocor.
Seberapa sering terjadi: Rendah - Laravel Eloquent udah pake parameter binding.

yang udah dilakuin:

Pake Eloquent ORM (parameter binding otomatis)

Validasi input di controller

Gak pake raw query yang rentan

Masih perlu:

Audit SQL buat mastiin gak ada raw query

Pake Database Firewall kalo udah production

Penetration testing khusus SQL Injection

Penanggung jawab: Tim Dev
Target selesai: 10 Februari 2026

8. XSS - Script Disisipin
Resikonya: Attacker nyisipin script berbahaya lewat input user yang gak di-sanitize.

Dampak: Cookie dicuri, defacement, redirect ke malware.
Seberapa sering terjadi: Jarang, Blade udah auto escaping.

yang udah dilakuin:

Blade pake {{ }} yang auto escaping

Validasi input di controller

Masih perlu:

Pasang CSP (Content Security Policy) Header

Kalo pake {!! !!} harus bener-bener yakin dan udah di sanitize

Pake library sanitasi input (kayak HTMLPurifier)

9. CSRF - Aksi Gak Sah
Resikonya: Attacker nyuruh user ngeklik link/button buat ngelakuin aksi tanpa sepengetahuan user.

Dampak: Aksi gak sah bisa terjadi.
Seberapa sering terjadi: Jarang, Laravel udah ada CSRF protection.

yang udah dilakuin:

@csrf di semua form

Validasi token CSRF otomatis

Masih perlu:

SameSite cookie

Token CSRF custom kalo buat API

10. Mass Assignment
Resikonya: Attacker ngirim field tambahan di form buat ngubah data yang gak seharusnya.

Dampak: Data bisa dimanipulasi.
Seberapa sering terjadi: Rendah - pake $fillable di semua model.

yang udah dilakuin:

$fillable di semua model (Cabang, Produk, User)

Validasi input di controller

Masih perlu:

Pake Form Request buat validasi terpisah

DTO pattern kalo perlu

11. Log Membesar - Performa Jadi Lambat
Resikonya: Activity log numpuk banyak, bikin query jadi lambat.

Dampak: Sistem lemot, user badung.
Seberapa sering terjadi: Sedang - semua aksi dicatat, bisa sampe jutaan record.

yang udah dilakuin:

Index di kolom action, model_type, model_id

Pagination 20 per halaman

Filter buat ngurangin data yang ditampilin

Masih perlu:

Arsipin log > 3 bulan ke tabel archive

Hapus otomatis log > 6 bulan

Contoh: php artisan make:command CleanActivityLogs
// app/Console/Commands/CleanActivityLogs.php
public function handle()
{
    // Hapus log > 6 bulan
    $deleted = ActivityLog::where('created_at', '<', now()->subMonths(6))->delete();
    $this->info("Deleted {$deleted} old activity logs.");
}

// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('logs:clean')->daily();
}

Partitioning by date range (khusus PostgreSQL)

Pake Read Replica kalo traffik udah berat

Pindahin ke Elasticsearch kalo datanya > 10 juta

12. Library/Third Party Ada Celah
Resikonya: Package/library yang dipake ternyata punya vulnerability.

Dampak: Bisa dieksploitasi lewat library.
Seberapa sering terjadi: lumayan, sering banget ditemuin vulnerability di package populer.

yang udah dilakuin:

Belum ada scanning

Masih perlu:

Jalanin composer audit dan npm audit di CI/CD

Pasang Dependabot atau Snyk buat notifikasi otomatis

Update package rutin (minimal sebulan sekali)

Pake lock file biar versi konsisten

13. Backup Database Kurang
Resikonya: Gak ada backup otomatis dan prosedur kalo misal database korup.

Dampak: Data ilang, gak bisa recovery.
Seberapa sering terjadi: di development jarang down.

yang udah dilakuin:

Belum ada backup otomatis

Belum ada disaster recovery plan

Masih perlu:

Backup database otomatis tiap hari

Backup di multiple tempat (local + cloud)

Uji coba recovery tiap 3 bulan
Contoh: composer require spatie/laravel-backup
BACKUP_MAIL_TO=admin@example.com

// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('backup:run')->daily();
}

Bikin dokumentasi prosedur restore

