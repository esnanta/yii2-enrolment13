# Yii2 Enrolment

Aplikasi penerimaan peserta didik dengan pendaftaran mandiri di frontend dan pengelolaan event, pendaftar, serta laporan di backend.

## Instalasi dan update

Siapkan PHP 8.4+, MySQL 8, Composer 2, dan Node.js 24+. Buat database dan akun MySQL terlebih dahulu. Isi `.env` dengan koneksi database tujuan dan `DB_TABLE_PREFIX=t_`.

- **Lokal.** Gunakan [panduan Apache lokal](docs/local/README.md) dan buka frontend di [http://enrolment.localhost/](http://enrolment.localhost/).
- **Shared hosting.** Simpan checkout di `$HOME/repositories/yii2-enrolment13`. Siapkan subdomain HTTPS dan DocumentRoot lewat panel hosting. Ikuti [pengaturan URL dan produksi](docs/installation_project.md#shared-hosting). Untuk memasang Taskctl tanpa sudo, unduh arsip sesuai arsitektur dari [rilis Taskctl 1.4.2](https://github.com/taskctl/taskctl/releases/tag/1.4.2), verifikasi SHA-256 dari `checksums.txt`, lalu ekstrak binernya.
- **Database kosong.** Jalankan bagian 4A. Periksa hasil `app/setup` dan dry run sebelum menerapkan migrasi proyek. Seed referensi bersifat opsional.
- **Database yang sudah berisi data.** Jalankan bagian 4B setelah membuat backup yang dapat dipulihkan. Uji upgrade pada salinan database terlebih dahulu. Konversi tabel `tx_` memerlukan lingkungan dev/test dan koneksi MySQL lewat TCP. [Prosedur konversi legacy](docs/console_project.md#one-time-conversion-of-the-known-legacy-source)

Jalankan bagian di bawah ini sesuai kebutuhan. Pilih **4A atau 4B** sesuai kondisi database.

```bash
# 1. Ambil kode. Di hosting, jalankan git clone dari direktori $HOME/repositories.
git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
cd yii2-enrolment13
# Untuk checkout yang sudah ada, sinkronkan kode dengan git pull --ff-only.
test -f .env || cp .env.dist .env
# Isi .env sebelum menjalankan perintah database.

# 2. Pasang dependensi dan build aset. Di hosting, tambahkan --no-dev ke composer install.
composer install --prefer-dist --optimize-autoloader
npm ci
npm run build

# 3. Hosting. Ganti path sumber dengan lokasi biner Taskctl yang sudah diekstrak.
install -Dm0755 /lokasi/ekstrak/taskctl "$HOME/.local/bin/taskctl"
export PATH="$HOME/.local/bin:$PATH"
taskctl --version
taskctl -c taskctl.hosting.yaml run check-install

# 4A. Instalasi baru, hanya pada database kosong.
php console/yii app/setup
php console/yii project/setup --dry-run
# Terapkan setelah memeriksa hasil setup dan target dry run.
php console/yii project/setup
# Opsional: php console/yii project-seed-migrate/up

# 4B. Update database yang sudah berisi data.
php console/yii project/update --dry-run
# Terapkan setelah memeriksa target dan rencana migrasi.
php console/yii project/update

# 5. Hosting. Jalankan setelah instalasi atau update berhasil.
taskctl -c taskctl.hosting.yaml run check
taskctl -c taskctl.hosting.yaml run deploy
```

Pada instalasi baru, ganti [kata sandi akun bawaan](docs/installation.md#default-accounts) sebelum publikasi.

## Documentation

### Guides

- [Installation](docs/installation_project.md)
- [Configuration](docs/configuration.md)
- [Components](docs/components.md)
- [Console commands](docs/console_project.md)
- [Testing](docs/testing.md)
- [FAQ](docs/faq.md)

### Project

- [Contributing](CONTRIBUTING.md)
- [Development workflow](docs/development-workflow.md)
- [Changelog](CHANGELOG.md)
- [Upgrading from 4.x](docs/upgrade-5.0.md)
- [Security policy](SECURITY.md)

## Kredit

Proyek ini dikembangkan dari [Yii2 Starter Kit](https://github.com/yii-starter-kit/yii2-starter-kit) yang dirintis oleh [Yevhen Terentiev](https://github.com/trntv). Lisensi [BSD 3-Clause](LICENSE.md).
