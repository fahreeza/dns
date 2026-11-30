Saya ingin membuat sebuah website bernama Server Diagnostic Tools menggunakan Laravel 12.

Target deployment menggunakan aaPanel dengan PHP 8.3+, Apache/Nginx, MariaDB, dan Filament 3 sebagai admin panel.

Gunakan Blade + TailwindCSS + AlpineJS.

Jangan gunakan React, Vue, atau Inertia.

Website harus menggunakan clean architecture. Pisahkan seluruh business logic ke dalam Service Class. Controller hanya bertugas menerima request dan mengembalikan response.

==================================================
TUJUAN WEBSITE
==================================================

Website digunakan sebagai toolkit untuk melakukan pengecekan domain dan server secara realtime.

Semua pengecekan dijalankan secara paralel agar hasil muncul lebih cepat.

Apabila salah satu pengecekan gagal, pengecekan lainnya tetap berjalan.

==================================================
HALAMAN UTAMA
==================================================

Buat halaman dengan satu input:

Masukkan Domain atau Hostname

Contoh

example.com
sub.example.com

Tombol

Check

Ketika tombol ditekan tampilkan loading.

Setiap hasil pengecekan ditampilkan dalam Card terpisah.

==================================================
FITUR
==================================================

1. WHOIS Lookup

Tampilkan

- Domain
- Registrar
- Created Date
- Updated Date
- Expiration Date
- Domain Status
- Name Server
- DNSSEC
- Registrant Country

==================================================

2. DNS Lookup

Support

- A Record
- AAAA
- MX
- TXT
- CNAME
- NS
- SOA

Tampilkan seluruh record dalam bentuk tabel.

Untuk TXT Record deteksi otomatis

- SPF
- DKIM
- DMARC

==================================================

3. IP Information

Resolve domain menjadi IP.

Tampilkan

- IPv4
- IPv6
- Reverse DNS
- Hostname
- ASN
- ISP
- Organization
- Country
- Region
- City

==================================================

4. SSL Checker

Lakukan pengecekan sertifikat SSL.

Tampilkan

- Status
- Issuer
- Common Name
- SAN
- Signature Algorithm
- Valid From
- Expired On
- Days Remaining

Status

Valid
Expired
Self Signed
Unknown

==================================================

5. HTTP Information

Tampilkan

- HTTP Version
- Status Code
- Redirect
- Server Header
- Content Type
- Compression
- HSTS
- Powered By

==================================================

6. Security Header

Periksa

- Content Security Policy
- Strict Transport Security
- X Frame Options
- X Content Type Options
- Referrer Policy
- Permissions Policy
- Cross Origin Opener Policy
- Cross Origin Embedder Policy
- Cross Origin Resource Policy

Berikan status

Good
Warning
Missing

==================================================

7. Port Scanner

Periksa

21
22
25
53
80
110
143
443
465
587
993
995

Status

Open
Closed
Filtered

Gunakan timeout agar proses tidak terlalu lama.

==================================================

8. DNS Propagation

Bandingkan hasil query menggunakan

Google DNS
Cloudflare DNS
Quad9
OpenDNS

==================================================

9. Response Time

Lakukan request HTTP sebanyak lima kali.

Hitung

Minimum
Maximum
Average

==================================================
ADMIN PANEL
==================================================

Gunakan Filament 3.

Menu

Dashboard

Search History

API Settings

Application Settings

Logs

==================================================
SEARCH HISTORY
==================================================

Simpan

- Domain
- Waktu pengecekan
- IP
- SSL Status
- HTTP Status
- User IP
- User Agent

Tambahkan tombol

Check Again

Delete

==================================================
SETTINGS
==================================================

Semua API Key harus dapat diatur melalui Filament tanpa mengubah source code.

Gunakan .env sebagai default.

Buat halaman API Settings.

API yang dapat dikonfigurasi:

- Whois Provider
- IP Geolocation Provider
- ASN Provider
- SSL Provider
- DNS Provider

==================================================
BACKEND
==================================================

Pisahkan service menjadi

WhoisService

DnsService

SslService

IpService

HttpService

SecurityHeaderService

PortScannerService

PropagationService

==================================================
UI
==================================================

Gunakan tampilan modern seperti Cloudflare Dashboard.

Support

Dark Mode

Loading Skeleton

Toast Notification

Badge

Accordion

Copy Button

Responsive

==================================================
ERROR HANDLING
==================================================

Invalid Domain

NXDOMAIN

Connection Timeout

SSL Not Found

DNS Error

WHOIS Error

Semua error harus ditampilkan secara user friendly.

==================================================
CODE QUALITY
==================================================

Gunakan

Dependency Injection

Type Hint

Return Type

PHPDoc

PSR-12

Laravel Best Practice

Kode harus production-ready dan mudah dikembangkan.