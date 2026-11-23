<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->call(ProductionSeeder::class);

            return;
        }

        $admin = User::firstOrCreate(
            ['username' => 'ADM001'],
            [
                'name' => 'Admin IT',
                'email' => 'admin@rsmelati.id',
                'password' => '123456',
                'role' => User::ROLE_ADMIN,
            ]
        );

        $staff1 = User::firstOrCreate(
            ['username' => 'IT001'],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@rsmelati.id',
                'password' => '123456',
                'role' => User::ROLE_STAFF,
            ]
        );

        $staff2 = User::firstOrCreate(
            ['username' => 'IT002'],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@rsmelati.id',
                'password' => '123456',
                'role' => User::ROLE_STAFF,
            ]
        );

        $categories = collect();
        $categories->push(Category::firstOrCreate(
            ['slug' => 'printer'],
            [
                'name' => 'Printer',
                'description' => 'Panduan mengatasi kendala printer dan pencetakan.',
                'icon' => 'bi-printer',
            ]
        ));
        $categories->push(Category::firstOrCreate(
            ['slug' => 'komputer-pc'],
            [
                'name' => 'Komputer / PC',
                'description' => 'Solusi masalah komputer, laptop, dan perangkat keras.',
                'icon' => 'bi-pc-display',
            ]
        ));
        $categories->push(Category::firstOrCreate(
            ['slug' => 'jaringan'],
            [
                'name' => 'Jaringan',
                'description' => 'Troubleshooting jaringan, Wi-Fi, dan internet.',
                'icon' => 'bi-wifi',
            ]
        ));
        $categories->push(Category::firstOrCreate(
            ['slug' => 'software-sistem-operasi'],
            [
                'name' => 'Software & Sistem Operasi',
                'description' => 'Masalah aplikasi, Windows, dan perangkat lunak.',
                'icon' => 'bi-window',
            ]
        ));
        $categories->push(Category::firstOrCreate(
            ['slug' => 'perangkat-lainnya'],
            [
                'name' => 'Perangkat Lainnya',
                'description' => 'Panduan perangkat tambahan seperti scanner, UPS, dan lain-lain.',
                'icon' => 'bi-phone',
            ]
        ));

        $articles = collect([
            [
                'title' => 'Cara Mengatasi Paper Jam pada Printer',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Langkah-langkah praktis membersihkan kertas macet pada printer dengan aman tanpa merusak mekanisme.',
                'views' => 342,
                'content' => '
                    <p>Paper jam atau kertas macet adalah salah satu masalah printer yang paling sering terjadi di lingkungan rumah sakit. Berikut langkah-langkah untuk mengatasinya dengan aman.</p>
                    <h3>1. Matikan Printer Terlebih Dahulu</h3>
                    <p>Selalu matikan printer dan cabut kabel listrik sebelum membuka penutup untuk menghindari risiko tersengat listrik dan mencegah pergerakan roller saat dibersihkan.</p>
                    <h3>2. Buka Penutup Belakang / Atas Printer</h3>
                    <p>Buka penutup access belakang atau atas sesuai tipe printer Anda. Cari kertas yang tersangkut melewati roller.</p>
                    <h3>3. Lepaskan Kertas Secara Perlahan</h3>
                    <p>Tarik kertas yang macet <strong>searah dengan arah keluarnya kertas</strong>. Jangan menarik kertas dengan paksa berlawanan arah karena bisa merobek kertas dan meninggalkan sisa di dalam roller.</p>
                    <h3>4. Periksa Sisa Sobekan Kertas</h3>
                    <p>Gunakan senter untuk memeriksa apakah ada sisa potongan kertas kecil yang tertinggal. Sisa kertas ini sering menjadi penyebab paper jam berulang.</p>
                    <h3>5. Pasang Kembali dan Nyalakan</h3>
                    <p>Pasang kembali semua penutup, hidupkan printer, dan lakukan test print. Jika paper jam terus terjadi, ada kemungkinan roller kotor atau aus — segera hubungi staf IT.</p>
                ',
            ],
            [
                'title' => 'Komputer Tiba-tiba Freeze atau Nge-Stuck, Ini Solusinya',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'PC hang mendadak bisa membuat pekerjaan terganggu. Kenali penyebab dan cara mengatasinya.',
                'views' => 520,
                'content' => '
                    <p>Komputer yang tiba-tiba hang atau tidak merespons (freeze) sering terjadi. Berikut panduan penanganannya.</p>
                    <h3>1. Tunggu Beberapa Saat</h3>
                    <p>Kadang komputer hanya sedang memproses program berat. Tunggu 1-2 menit sebelum mengambil tindakan.</p>
                    <h3>2. Coba Tutup Program yang Tidak Merespons</h3>
                    <p>Tekan <strong>Ctrl + Shift + Esc</strong> untuk membuka Task Manager. Pilih program yang berstatus "Not Responding" lalu klik <strong>End Task</strong>.</p>
                    <h3>3. Restart Menggunakan Tombol Daya</h3>
                    <p>Jika seluruh layar tidak merespons, tekan dan tahan tombol power selama 5-10 detik hingga komputer mati, lalu nyalakan kembali.</p>
                    <h3>4. Periksa Suhu dan Kebersihan</h3>
                    <p>Freeze yang sering terjadi bisa disebabkan panas berlebih. Pastikan ventilasi lancar dan bersihkan debu pada kipas secara berkala.</p>
                    <h3>5. Pindai Virus dan Malware</h3>
                    <p>Jalankan antivirus dengan mode full scan. Malware dapat membebani sistem hingga menyebabkan hang.</p>
                ',
            ],
            [
                'title' => 'Printer Tidak Terdeteksi oleh Komputer',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Printer tidak muncul di perangkat? Simak cara memunculkannya kembali di Windows.',
                'views' => 280,
                'content' => '
                    <p>Printer yang tidak terdeteksi oleh komputer sering karena kabel, driver, atau pengaturan yang belum benar.</p>
                    <h3>1. Cek Koneksi Kabel</h3>
                    <p>Pastikan kabel USB terpasang dengan benar di kedua sisi. Coba gunakan port USB lain di belakang CPU.</p>
                    <h3>2. Pastikan Printer Menyala</h3>
                    <p>Periksa lampu indikator printer. Jika berkedip, kemungkinan ada masalah pada printer itu sendiri.</p>
                    <h3>3. Periksa di Devices and Printers</h3>
                    <p>Buka <strong>Control Panel &gt; Devices and Printers</strong>. Jika printer ada tetapi berstatus offline, klik kanan lalu pilih <strong>Use Printer Online</strong>.</p>
                    <h3>4. Install Ulang Driver</h3>
                    <p>Unduh driver terbaru dari situs resmi vendor printer dan install ulang. Restart komputer setelahnya.</p>
                    <h3>5. Jalankan Troubleshooter Windows</h3>
                    <p>Buka <strong>Settings &gt; Update &amp; Security &gt; Troubleshoot</strong> dan jalankan "Printer". Windows akan mendeteksi dan memperbaiki otomatis.</p>
                ',
            ],
            [
                'title' => 'Internet Rumah Sakit Shutdown Tiba-tiba? Cek Jaringan Ini',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Internet sering putus di jam sibuk. Pelajari langkah diagnosis jaringan dasar untuk staf.',
                'views' => 415,
                'content' => '
                    <p>Koneksi internet yang tiba-tiba terputus sangat mengganggu operasional rumah sakit. Berikut langkah diagnosis dasar.</p>
                    <h3>1. Periksa Lampu Indikator Modem / Router</h3>
                    <p>Pastikan lampu WAN/Internet menyala hijau. Jika merah atau mati, berarti koneksi dari ISP bermasalah.</p>
                    <h3>2. Restart Modem dan Router</h3>
                    <p>Matikan semua perangkat, tunggu 30 detik, lalu nyalakan kembali urut: modem dulu, lalu router, terakhir komputer Anda.</p>
                    <h3>3. Cek Fisik Kabel LAN</h3>
                    <p>Pastikan kabel LAN terpasang kuat dan tidak kendor. Kabel yang rusak sering menjadi penyebab internet putus-putus.</p>
                    <h3>4. Tes Ping ke Server</h3>
                    <p>Buka Command Prompt dan ketik <code>ping 8.8.8.8</code>. Jika balasan timeout terus menerus, ada masalah koneksi jaringan.</p>
                    <h3>5. Catat dan Laporkan ke Staf IT</h3>
                    <p>Jika masalah terjadi berulang di lokasi yang sama, kemungkinan ada kabel atau switch yang rusak. Segera laporkan dengan detail waktu kejadian.</p>
                ',
            ],
            [
                'title' => 'Mengatasi Laptop Lemot Saat Jam Operasional',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Tips cepat membuat laptop di ruangan administrasi kembali responsif.',
                'views' => 610,
                'content' => '
                    <p>Laptop yang terasa lemot akan memperlambat pelayanan administrasi. Ikuti langkah cepat berikut.</p>
                    <h3>1. Tutup Aplikasi yang Tidak Digunakan</h3>
                    <p>Tutup semua aplikasi yang tidak diperlukan. Cek Task Manager untuk melihat program yang memakan RAM besar.</p>
                    <h3>2. Bersihkan File Sampah</h3>
                    <p>Gunakan Disk Cleanup atau Storage Sense untuk menghapus file sementara dan cache yang menumpuk.</p>
                    <h3>3. Matikan Program Startup yang Tidak Perlu</h3>
                    <p>Buka <strong>Task Manager &gt; Startup</strong> dan nonaktifkan aplikasi yang tidak dibutuhkan saat boot (kecuali antivirus).</p>
                    <h3>4. Update Windows dan Driver</h3>
                    <p>Pastikan sistem operasi dan driver selalu terbaru untuk performa dan keamanan optimal.</p>
                    <h3>5. Restart Secara Terjadwal</h3>
                    <p>Rutinkan restart laptop minimal seminggu sekali agar memori tidak menumpuk. Jika masih lemot, hubungi staf IT untuk pengecekan lebih lanjut.</p>
                ',
            ],
            [
                'title' => 'Cara Menambah dan Mengganti Tinta / Toner Printer',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Panduan singkat mengganti cartridge tinta atau toner printer dengan benar.',
                'views' => 198,
                'content' => '
                    <p>Mengetahui cara mengganti tinta/toner dengan benar akan memperpanjang umur printer Anda.</p>
                    <h3>1. Pastikan Printer Mati</h3>
                    <p>Matikan printer dan biarkan dingin sejenak sebelum membuka penutup cartridge.</p>
                    <h3>2. Buka Penutup Cartridge</h3>
                    <p>Buka penutup depan atau atas printer sesuai petunjuk. Carriage cartridge akan bergerak ke posisi tengah.</p>
                    <h3>3. Lepas Cartridge Lama dengan Benar</h3>
                    <p>Tekan klip pengunci lalu tarik cartridge keluar dengan hati-hati. Buang cartridge lama sesuai ketentuan.</p>
                    <h3>4. Pasang Cartridge Baru</h3>
                    <p>Keluarkan cartridge baru dari kemasan, lepaskan segel pelindung, lalu pasang hingga terdengar bunyi klik.</p>
                    <h3>5. Lakukan Test Print</h3>
                    <p>Tutup penutup, nyalakan printer, dan lakukan test print untuk memastikan hasil pencetakan bersih tanpa garis.</p>
                ',
            ],
            [
                'title' => 'Wi-Fi Tidak Muncul di Laptop: Penyebab dan Solusi',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Wi-Fi hilang tiba-tiba dari daftar jaringan? Ini penyebab dan cara mengatasinya.',
                'views' => 320,
                'content' => '
                    <p>Ketika ikon Wi-Fi menghilang dari laptop, biasanya ada masalah pada adapter atau driver jaringan.</p>
                    <h3>1. Cek Tombol Wi-Fi Fisik / Fly Mode</h3>
                    <p>Beberapa laptop memiliki tombol atau kombinasi Fn untuk menyalakan/mematikan Wi-Fi. Pastikan Mode Pesawat (Airplane Mode) tidak aktif.</p>
                    <h3>2. Restart Adapter Jaringan</h3>
                    <p>Buka <strong>Device Manager</strong>, klik kanan pada adapter Wi-Fi, pilih <strong>Disable</strong>, tunggu sebentar lalu <strong>Enable</strong> kembali.</p>
                    <h3>3. Perbarui atau Rollback Driver</h3>
                    <p>Click kanan adapter, pilih <strong>Update Driver</strong>. Jika masalah terjadi setelah update, coba <strong>Properties &gt; Driver &gt; Roll Back Driver</strong>.</p>
                    <h3>4. Jalankan Network Reset</h3>
                    <p>Buka <strong>Settings &gt; Network &amp; Internet &gt; Advanced Network Settings &gt; Network Reset</strong>, lalu restart laptop.</p>
                    <h3>5. Hubungi Staf IT</h3>
                    <p>Jika metode di atas gagal, kemungkinan kartu Wi-Fi rusak secara fisik dan perlu pengecekan staf IT.</p>
                ',
            ],
            [
                'title' => 'Data Tidak Tersimpan di SIMRS? Cek Langkah Ini',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Solusi awal saat aplikasi SIMRS gagal menyimpan data pada form registrasi.',
                'views' => 450,
                'content' => '
                    <p>Kendala data tidak tersimpan pada aplikasi SIMRS (Sistem Informasi Manajemen Rumah Sakit) sering terjadi. Berikut langkah awal yang bisa dicoba.</p>
                    <h3>1. Periksa Koneksi Ke Server</h3>
                    <p>Pastikan koneksi ke server SIMRS stabil. Klik menu lain dan coba muat ulang data — jika lambat, masalah ada pada jaringan.</p>
                    <h3>2. Periksa Koneksi Database</h3>
                    <p>Pastikan aplikasi terhubung ke basis data. Biasanya ditandai dengan pesan "Database Connection Lost". Jika ya, restart aplikasi atau komputer.</p>
                    <h3>3. Refresh Halaman / Restart Aplikasi</h3>
                    <p>Tutup aplikasi SIMRS sepenuhnya (pastikan tidak berjalan di background) lalu buka kembali.</p>
                    <h3>4. Cek Kuota Penyimpanan Server</h3>
                    <p>Kadang penyimpanan server penuh sehingga data tidak bisa ditulis. Hubungi staf IT jika pesan error terkait penyimpanan muncul.</p>
                    <h3>5. Laporkan dengan Detail</h3>
                    <p>Catat pesan error, waktu kejadian, dan form yang bermasalah, lalu laporkan ke helpdesk IT untuk ditindaklanjuti.</p>
                ',
            ],
            [
                'title' => 'Komputer Tidak Bisa Menyala (No Power / Blank)',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Langkah pengecekan berurutan saat komputer tidak merespons tombol power.',
                'views' => 240,
                'content' => '
                    <p>Komputer yang sama sekali tidak menyala bisa disebabkan berbagai hal, dari listrik sampai komponen internal.</p>
                    <h3>1. Cek Sumber Listrik</h3>
                    <p>Pastikan kabel power terpasang di stopkontak dan stopkontak dialiri listrik. Coba gunakan stopkontak lain atau test dengan perangkat lain.</p>
                    <h3>2. Periksa Tombol dan Kabel</h3>
                    <p>Tekan tombol power pada CPU, bukan hanya monitor. Kabel yang kendor atau posisi stopkontak yang longgar juga bisa menjadi penyebab.</p>
                    <h3>3. Cek Lampu Indikator</h3>
                    <p>Jika lampu CPU menyala tetapi layar blank, kemungkinan masalah pada monitor atau kartu grafis. Periksa kabel VGA/HDMI ke monitor.</p>
                    <h3>4. Periksa Power Supply</h3>
                    <p>Jika tidak ada tanda-tanda daya sama sekali, kipas tidak berputar, kemungkinan power supply rusak. Segera hubungi staf IT — jangan dibongkar sendiri.</p>
                ',
            ],
            [
                'title' => 'Scanner Tidak Berhasil Scan Dokumen',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Cara cepat mengatasi scanner yang gagal membaca dokumen atau muncul error.',
                'views' => 160,
                'content' => '
                    <p>Scanner yang gagal memindai dokumen sering disebabkan oleh software atau koneksi. Ikuti langkah ini.</p>
                    <h3>1. Periksa Koneksi Scanner</h3>
                    <p>Pastikan kabel USB scanner terpasang dan scanner menyala. Cek di Devices and Printers apakah scanner terdeteksi.</p>
                    <h3>2. Restart Aplikasi Scan</h3>
                    <p>Tutup aplikasi scanning dan buka Windows Fax and Scan, lalu pilih "New Scan" untuk tes.</p>
                    <h3>3. Bersihkan Kaca Scanner</h3>
                    <p>Kaca scanner yang kotor atau berdebu akan menghasilkan scan buram. Bersihkan dengan kain microfiber yang sedikit lembap.</p>
                    <h3>4. Install Ulang Driver Scanner</h3>
                    <p>Hapus device pada Device Manager, lalu scan hardware changes atau install driver terbaru dari vendor.</p>
                    <h3>5. Cek Antrian Pencetakan</h3>
                    <p>Pastikan tidak ada dokumen yang macet dalam antrian print/scan. Bersihkan antrian bila perlu.</p>
                ',
            ],
            [
                'title' => 'Aplikasi SIMRS Lambat Saat Digunakan Banyak User',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Memahami penyebab aplikasi melambat dan panduan mengurangi beban saat jam sibuk.',
                'views' => 505,
                'content' => '
                    <p>Aplikasi SIMRS yang lambat pada jam ramai biasanya terkait beban server dan jaringan. Berikut yang perlu diketahui.</p>
                    <h3>1. Kenali Jam Sibuk</h3>
                    <p>Biasanya pagi hari saat semua poli baru dibuka. Perencanaan penggunaan aplikasi di luar jam tersebut dapat membantu.</p>
                    <h3>2. Tutup Halaman yang Tidak Dipakai</h3>
                    <p>Jangan menumpuk banyak tab atau form SIMRS terbuka. Setiap form terbuka membebani memori aplikasi.</p>
                    <h3>3. Gunakan Fitur Pencarian dengan Efisien</h3>
                    <p>Hindari pencarian tanpa filter yang membuat query besar. Gunakan tanggal dan kata kunci spesifik.</p>
                    <h3>4. Pastikan Tidak Ada Program Berat Lain</h3>
                    <p>Hentikan aplikasi berat seperti browser dengan banyak tab saat menggunakan SIMRS di komputer kantor biasa.</p>
                    <h3>5. Koordinasi dengan Staf IT</h3>
                    <p>Staf IT dapat memantau beban server dan memutuskan apakah perlu penambahan resource atau optimasi database.</p>
                ',
            ],
            [
                'title' => 'UPS Berbunyi Terus Menerus: Apa Artinya?',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Memahami indikator bunyi UPS dan langkah yang harus diambil agar data aman.',
                'views' => 210,
                'content' => '
                    <p>UPS yang berbunyi terus menerus menandakan adanya kondisi tertentu yang perlu diperhatikan.</p>
                    <h3>1. Bunyi Saat Listrik Padam</h3>
                    <p>Ini normal — UPS sedang menyuplai daya dari baterai. Simpan pekerjaan Anda dan matikan komputer secara normal.</p>
                    <h3>2. Bunyi Terus-menerus Saat Listrik Normal</h3>
                    <p>Artinya UPS kelebihan beban atau baterai lemah. Periksa jumlah peralatan yang tersambung, kurangi bebannya.</p>
                    <h3>3. Periksa Baterai UPS</h3>
                    <p>Baterai UPS umumnya perlu diganti setiap 2-3 tahun. Jika bunyi disertai indikator baterai merah, laporkan ke staf IT.</p>
                    <h3>4. Jangan Cabut Paksa Saat Proses</h3>
                    <p>Jika sedang mematikan komputer karena listrik padam, biarkan UPS bekerja sampai komputer mati sempurna agar data tidak korup.</p>
                ',
            ],
            [
                'title' => 'Hasil Cetak Bergaris atau Buram? Cek Langkah Ini',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Hasil cetak bergaris biasanya berasal dari head printer yang kotor atau tinta yang mulai habis.',
                'views' => 275,
                'content' => '
                    <p>Hasil cetak yang bergaris atau buram membuat dokumen sulit dibaca dan sering membuat pekerjaan harus diulang.</p>
                    <h3>1. Cek Level Tinta atau Toner</h3>
                    <p>Buka status printer dan pastikan tinta atau toner masih cukup. Ganti cartridge jika levelnya sudah sangat rendah.</p>
                    <h3>2. Jalankan Fitur Cleaning Head</h3>
                    <p>Gunakan menu maintenance pada driver printer untuk membersihkan head. Ulangi maksimal dua kali agar tinta tidak terbuang berlebihan.</p>
                    <h3>3. Cetak Test Pattern</h3>
                    <p>Cetak halaman test pattern untuk melihat apakah garis masih muncul. Bandingkan hasilnya sebelum dan sesudah cleaning.</p>
                    <h3>4. Periksa Kertas dan Kualitas Cetak</h3>
                    <p>Pastikan kertas tidak lembap dan pengaturan kualitas tidak disetel terlalu rendah. Gunakan mode normal atau high quality untuk dokumen penting.</p>
                    <h3>5. Laporkan Jika Masih Bermasalah</h3>
                    <p>Jika garis tetap muncul setelah cleaning, kemungkinan head printer perlu pengecekan. Laporkan ke staf IT sebelum membongkar printer sendiri.</p>
                ',
            ],
            [
                'title' => 'Monitor Tidak Menampilkan Gambar Saat CPU Menyala',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'CPU menyala tetapi layar blank? Periksa kabel, sumber input monitor, dan kartu grafis.',
                'views' => 330,
                'content' => '
                    <p>Monitor yang tidak menampilkan gambar saat CPU menyala bisa disebabkan oleh kabel, pengaturan input, atau komponen internal.</p>
                    <h3>1. Pastikan Monitor Menyala</h3>
                    <p>Periksa lampu indikator monitor. Jika tidak menyala, cek kabel power dan tombol daya monitor.</p>
                    <h3>2. Periksa Kabel VGA/HDMI/DisplayPort</h3>
                    <p>Pastikan kabel video terpasang kuat di monitor dan CPU. Coba kencangkan kembali atau gunakan kabel lain yang sudah terbukti berfungsi.</p>
                    <h3>3. Pilih Sumber Input yang Benar</h3>
                    <p>Gunakan tombol source pada monitor untuk memilih port yang sesuai, misalnya HDMI 1 atau VGA. Sumber input yang salah membuat layar tetap blank.</p>
                    <h3>4. Tes dengan Monitor Lain</h3>
                    <p>Jika tersedia, sambungkan CPU ke monitor lain. Sebaliknya, coba monitor tersebut ke komputer lain untuk memastikan letak masalahnya.</p>
                    <h3>5. Hubungi Staf IT</h3>
                    <p>Jika monitor tetap blank, kemungkinan ada masalah pada kartu grafis, RAM, atau kabel internal. Serahkan pengecekan ke staf IT.</p>
                ',
            ],
            [
                'title' => 'Kabel LAN Tidak Terdeteksi di Komputer',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Ikon jaringan berstatus silang? Cek kabel, port, dan adapter LAN sebelum melapor ke IT.',
                'views' => 295,
                'content' => '
                    <p>Kabel LAN yang tidak terdeteksi membuat komputer tidak bisa mengakses jaringan kantor. Ikuti pemeriksaan dasar berikut.</p>
                    <h3>1. Periksa Koneksi Fisik Kabel</h3>
                    <p>Pastikan kabel LAN terpasang hingga terdengar klik di port komputer dan port switch. Kabel yang longgar sering menjadi penyebab utama.</p>
                    <h3>2. Coba Port dan Kabel Lain</h3>
                    <p>Pindahkan kabel ke port switch lain atau gunakan kabel LAN yang sudah terbukti berfungsi untuk mempersempit penyebab.</p>
                    <h3>3. Cek Lampu Indikator Port</h3>
                    <p>Lampu pada port LAN biasanya berkedip saat kabel terhubung. Jika tidak ada lampu sama sekali, koneksi fisik kemungkinan bermasalah.</p>
                    <h3>4. Restart Adapter Ethernet</h3>
                    <p>Buka Device Manager, klik kanan adapter Ethernet, lalu pilih Disable dan Enable kembali. Restart komputer jika diperlukan.</p>
                    <h3>5. Periksa Alamat IP</h3>
                    <p>Pastikan komputer mendapat alamat IP dari jaringan. Jika muncul alamat 169.254.x.x, hubungi staf IT untuk pengecekan DHCP.</p>
                ',
            ],
            [
                'title' => 'Cara Reset Password Akun SIMRS dengan Aman',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Lupa password SIMRS? Ikuti prosedur reset yang aman tanpa membagikan data akun.',
                'views' => 380,
                'content' => '
                    <p>Password akun SIMRS tidak boleh dibagikan sembarangan karena berkaitan dengan data pasien dan operasional rumah sakit.</p>
                    <h3>1. Pastikan Identitas Pengguna</h3>
                    <p>Siapkan nama lengkap, unit kerja, dan username akun. Petugas IT akan memverifikasi identitas sebelum melakukan reset.</p>
                    <h3>2. Hubungi Admin SIMRS atau IT</h3>
                    <p>Ajukan reset melalui kanal resmi helpdesk IT. Jangan meminta bantuan kepada rekan kerja yang tidak berwenang.</p>
                    <h3>3. Jangan Membagikan Password via Chat</h3>
                    <p>Petugas IT tidak akan meminta password lama atau password baru melalui chat. Laporkan jika ada permintaan seperti itu.</p>
                    <h3>4. Gunakan Password Sementara yang Kuat</h3>
                    <p>Setelah direset, gunakan password sementara yang sulit ditebak dan tidak sama dengan password akun lain.</p>
                    <h3>5. Ganti Password Setelah Login</h3>
                    <p>Segera ganti password sementara melalui menu profil. Catat password baru di tempat aman dan jangan menyimpannya di kertas yang mudah terlihat.</p>
                ',
            ],
            [
                'title' => 'Proyektor Ruang Meeting Tidak Menampilkan Layar',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Layar proyektor blank saat presentasi? Cek sumber input, kabel HDMI, dan mode display.',
                'views' => 150,
                'content' => '
                    <p>Proyektor yang tidak menampilkan layar sering membuat presentasi tertunda. Lakukan pemeriksaan cepat berikut sebelum memanggil staf IT.</p>
                    <h3>1. Periksa Daya dan Lampu Proyektor</h3>
                    <p>Pastikan proyektor menyala dan lampu indikator tidak berkedip merah. Tunggu beberapa saat karena proyektor memerlukan waktu pemanasan.</p>
                    <h3>2. Pilih Sumber Input yang Benar</h3>
                    <p>Tekan tombol Source pada proyektor atau remote, lalu pilih HDMI atau VGA sesuai kabel yang digunakan.</p>
                    <h3>3. Periksa Kabel HDMI/VGA</h3>
                    <p>Pastikan kabel terpasang kuat di laptop dan proyektor. Coba gunakan kabel lain jika layar tetap tidak muncul.</p>
                    <h3>4. Atur Mode Display Laptop</h3>
                    <p>Tekan tombol Windows + P, lalu pilih Duplicate atau Extend. Mode yang salah dapat membuat gambar hanya tampil di laptop.</p>
                    <h3>5. Restart Proyektor dan Laptop</h3>
                    <p>Matikan proyektor, tunggu beberapa detik, lalu nyalakan kembali bersama laptop. Jika masih blank, laporkan ke staf IT.</p>
                ',
            ],
            [
                'title' => 'Barcode Scanner Tidak Terbaca di Meja Pendaftaran',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Scanner barcode tidak merespons? Cek koneksi, mode scanner, dan kondisi barcode.',
                'views' => 265,
                'content' => '
                    <p>Barcode scanner yang tidak terbaca dapat memperlambat proses pendaftaran pasien. Berikut langkah pemeriksaan yang bisa dilakukan.</p>
                    <h3>1. Periksa Kabel atau USB Receiver</h3>
                    <p>Pastikan kabel scanner terpasang kuat atau receiver wireless dikenali komputer. Coba gunakan port USB lain.</p>
                    <h3>2. Pastikan Scanner Menyala</h3>
                    <p>Periksa lampu indikator scanner. Jika tidak menyala, ganti baterai atau periksa sumber daya perangkat.</p>
                    <h3>3. Bersihkan Jendela Pemindai</h3>
                    <p>Bersihkan kaca atau jendela scanner dengan kain lembut. Debu dan sidik jari dapat menghalangi pembacaan barcode.</p>
                    <h3>4. Cek Mode Scanner</h3>
                    <p>Pastikan scanner berada pada mode keyboard atau wedge yang sesuai dengan aplikasi pendaftaran. Mode yang salah membuat hasil scan tidak masuk ke kolom input.</p>
                    <h3>5. Tes dengan Barcode Lain</h3>
                    <p>Coba pindai barcode lain yang jelas dan tidak rusak. Jika hanya satu barcode yang gagal, kemungkinan kualitas cetak barcode tersebut bermasalah.</p>
                ',
            ],
        ]);

        $tagsByTitle = [
            'Cara Mengatasi Paper Jam pada Printer' => 'printer, paper jam',
            'Komputer Tiba-tiba Freeze atau Nge-Stuck, Ini Solusinya' => 'windows, performa',
            'Printer Tidak Terdeteksi oleh Komputer' => 'printer, driver, usb',
            'Internet Rumah Sakit Shutdown Tiba-tiba? Cek Jaringan Ini' => 'jaringan, internet',
            'Mengatasi Laptop Lemot Saat Jam Operasional' => 'laptop, performa, windows',
            'Cara Menambah dan Mengganti Tinta / Toner Printer' => 'printer, tinta',
            'Wi-Fi Tidak Muncul di Laptop: Penyebab dan Solusi' => 'wifi, driver, laptop',
            'Data Tidak Tersimpan di SIMRS? Cek Langkah Ini' => 'simrs, aplikasi',
            'Komputer Tidak Bisa Menyala (No Power / Blank)' => 'komputer, hardware',
            'Scanner Tidak Berhasil Scan Dokumen' => 'scanner, driver',
            'Aplikasi SIMRS Lambat Saat Digunakan Banyak User' => 'simrs, performa',
            'UPS Berbunyi Terus Menerus: Apa Artinya?' => 'ups, hardware',
            'Hasil Cetak Bergaris atau Buram? Cek Langkah Ini' => 'printer, hasil cetak, toner',
            'Monitor Tidak Menampilkan Gambar Saat CPU Menyala' => 'monitor, hardware, kabel',
            'Kabel LAN Tidak Terdeteksi di Komputer' => 'jaringan, kabel lan, driver',
            'Cara Reset Password Akun SIMRS dengan Aman' => 'simrs, akun, password',
            'Proyektor Ruang Meeting Tidak Menampilkan Layar' => 'proyektor, hdmi, ruang meeting',
            'Barcode Scanner Tidak Terbaca di Meja Pendaftaran' => 'barcode, scanner, pendaftaran',
        ];

        foreach ($articles as $data) {
            $article = Article::firstOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $categories->firstWhere('slug', $data['category'])->id,
                    'user_id' => $data['author']->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => trim($data['content']),
                    'status' => Article::STATUS_PUBLISHED,
                    'views_count' => $data['views'],
                    'created_at' => now()->subDays(rand(1, 45))->subHours(rand(0, 23)),
                ]
            );

            $tagIds = collect(explode(',', $tagsByTitle[$data['title']] ?? ''))
                ->map(fn (string $name) => trim($name))
                ->filter()
                ->map(fn (string $name) => Tag::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                )->id);

            $article->tags()->sync($tagIds);

            if (! $article->wasRecentlyCreated) {
                continue;
            }

            $article->updated_at = $article->created_at->addHours(rand(2, 24));
            $article->save();

            $fat = str_repeat('a', 16);
            $sessionCount = rand(3, 8);
            for ($s = 0; $s < $sessionCount; $s++) {
                ArticleRating::create([
                    'article_id' => $article->id,
                    'session_id' => md5($fat.$article->id.$s.random_int(1, 9999)),
                    'helpful' => rand(0, 9) > 1,
                    'created_at' => $article->created_at->addDays(rand(0, 5)),
                ]);
            }

            if (rand(0, 1)) {
                ArticleRating::create([
                    'article_id' => $article->id,
                    'user_id' => (rand(0, 1) ? $staff1 : $staff2)->id,
                    'helpful' => (bool) rand(0, 1),
                    'created_at' => $article->created_at->addDays(rand(1, 6)),
                ]);
            }
        }

        $this->call(ExpertSystemArticlesSeeder::class);
    }
}
