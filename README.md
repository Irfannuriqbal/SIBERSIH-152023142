# SIBERSIH

SIBERSIH adalah aplikasi web sistem pelaporan sampah liar berbasis Laravel yang dibuat untuk tugas UTS Cloud Computing.

## Identitas
- Nama: Irfan Nur Iqbal
- NIM: 1520322142

## Fitur Utama
- Login dan register user
- Membuat laporan sampah
- Upload foto laporan
- Melihat status laporan
- Dashboard admin
- CRUD jadwal pengangkutan

## Teknologi
- Laravel
- MySQL
- Docker
- GitHub Actions
- AWS EC2
- AWS RDS
- AWS S3

## Cara Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
