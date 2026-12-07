<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleRating;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExpertSystemArticlesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(['username' => 'ADM001'], ['name' => 'Admin IT', 'email' => 'admin@rsmelati.id', 'password' => '123456', 'role' => User::ROLE_ADMIN]);
        $staff1 = User::firstOrCreate(['username' => 'IT001'], ['name' => 'Budi Santoso', 'email' => 'budi@rsmelati.id', 'password' => '123456', 'role' => User::ROLE_STAFF]);
        $staff2 = User::firstOrCreate(['username' => 'IT002'], ['name' => 'Siti Rahmawati', 'email' => 'siti@rsmelati.id', 'password' => '123456', 'role' => User::ROLE_STAFF]);

        $categories = Category::all();
        if ($categories->isEmpty()) {
            return;
        }

        $articles = [
            // --- 1. PRINTER (6 artikel) ---
            [
                'title' => 'Printer Kasir Thermal Tidak Mengeluarkan Kertas (Struk Macet)',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Langkah cepat menangani printer thermal kasir atau loket antrean yang macet, kertas terbalik, atau lampu indikator merah berkedip.',
                'views' => 410,
                'tags' => 'printer, thermal, kasir, struk',
                'content' => '
                    <p>Printer kasir jenis thermal sering mengalami macet kertas atau hasil cetak kosong saat antrean pembayaran sedang ramai. Berikut panduan perbaikannya.</p>
                    <h3>1. Periksa Posisi Kertas Thermal (Jangan Terbalik)</h3>
                    <p>Kertas thermal hanya memiliki lapisan kimia di satu sisi. Pastikan kertas terpasang dari bawah ke atas sehingga sisi licin menghadap ke thermal head pemanas.</p>
                    <h3>2. Cek Pisau Pemotong Otomatis (Auto-Cutter)</h3>
                    <p>Jika penutup printer tidak bisa dibuka, pisau cutter kemungkinan tersangkut di tengah. Matikan printer, buka penutup putaran manual di bawah/depan cutter, lalu putar roda gigi hingga pisau kembali ke posisi awal.</p>
                    <h3>3. Bersihkan Thermal Head</h3>
                    <p>Gunakan kapas atau alkohol swab medis yang diperas kering untuk mengusap garis pemanas head dari debu kertas hitam.</p>
                    <h3>4. Restart Printer Thermal</h3>
                    <p>Matikan tombol daya selama 10 detik, lalu nyalakan kembali sambil menahan tombol FEED untuk melakukan test print otomatis.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika lampu indikator ERROR merah tetap berkedip cepat setelah kertas diganti dan tutup rapat, segera hubungi tim IT untuk penggantian unit cadangan.</p>
                ',
            ],
            [
                'title' => 'Cetak Label Barcode & Etiket Obat Farmasi Terpotong atau Miring',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Panduan kalibrasi printer barcode TSC/Xprinter di farmasi dan rawat inap agar etiket obat dan stiker resep tercetak presisi.',
                'views' => 380,
                'tags' => 'printer, barcode, farmasi, etiket',
                'content' => '
                    <p>Etiket obat yang terpotong atau tercetak melewati 2 stiker sekaligus bisa membahayakan identifikasi obat pasien. Lakukan kalibrasi sensor celah (gap sensor) berikut.</p>
                    <h3>1. Rapikan Penjepit Roll Label (Media Guide)</h3>
                    <p>Buka penutup printer, pastikan dua penjepit plastik hijau/hitam menahan sisi roll label dengan pas dan tidak terlalu longgar agar stiker tidak bergeser miring saat ditarik.</p>
                    <h3>2. Jalankan Auto-Calibration Sensor</h3>
                    <p>Matikan printer barcode. Tekan dan tahan tombol <strong>PAUSE</strong> atau <strong>FEED</strong>, lalu nyalakan tombol power. Lepaskan tombol setelah printer mengeluarkan 2-3 label secara otomatis. Printer akan mengenali batas antar-stiker.</p>
                    <h3>3. Periksa Pengaturan Ukuran Label di Windows</h3>
                    <p>Buka <em>Devices and Printers &gt; Printing Preferences &gt; Page Setup</em>. Pastikan ukuran kertas (Width &amp; Height) sama persis dengan ukuran stiker fisik (misalnya: 50mm x 30mm).</p>
                    <h3>4. Bersihkan Sensor Celah dari Sisa Lem</h3>
                    <p>Gunakan kuas kecil untuk membersihkan debu perekat label yang sering menutupi sensor inframerah di bawah jalur kertas.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika lampu printer berubah menjadi warna merah solid (error sensor) dan kalibrasi otomatis tidak merespons, hubungi IT Ext. 104.</p>
                ',
            ],
            [
                'title' => 'Printer Dot Matrix Hasil Cetak Putus-putus atau Tembusan Buram',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Solusi hasil cetak surat rujukan, kwitansi rangkap (NCR), dan form BPJS tidak jelas pada printer dot matrix Epson.',
                'views' => 295,
                'tags' => 'printer, dot matrix, rujukan, epson',
                'content' => '
                    <p>Printer dot matrix (Epson LX/LQ series) sering digunakan untuk mencetak berkas rangkap berkarbon. Berikut cara mengatasi cetakan tipis atau putus-putus.</p>
                    <h3>1. Sesuaikan Tuas Ketebalan Kertas (Platen Gap Lever)</h3>
                    <p>Di samping kanan/kiri printer terdapat tuas bertingkat (angka 0 hingga 4). Untuk kertas rangkap 3 atau 4 (NCR), geser tuas ke angka yang lebih tinggi agar jarum tidak terlalu menekan dan merusak pita.</p>
                    <h3>2. Kencangkan atau Pasang Ulang Pita Ribbon</h3>
                    <p>Putar knop bundar pada cartridge pita searah jarum jam untuk mengencangkan pita yang kendor. Pastikan pita berada tepat di antara jarum print head dan pelindung pita transparan.</p>
                    <h3>3. Periksa Jarum Print Head</h3>
                    <p>Jika ada garis horizontal yang kosong permanen di seluruh baris teks, salah satu jarum print head kemungkinan patah atau tersumbat serat kertas.</p>
                    <h3>4. Ganti Cartridge Ribbon Baru</h3>
                    <p>Jika pita sudah berwarna abu-abu terang, gantilah dengan ribbon cartridge baru dari stok ruangan Anda.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika setelah ganti pita baru hasil cetakan tetap berbayang atau putus parah, print head memerlukan penggantian jarum oleh teknisi IT.</p>
                ',
            ],
            [
                'title' => 'Error Print Spooler Service is Not Running Saat Mencetak Dokumen',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Solusi cepat mengatasi printer yang macet total akibat service Print Spooler di sistem Windows berhenti bekerja.',
                'views' => 540,
                'tags' => 'printer, print spooler, windows, error',
                'content' => '
                    <p>Pesan error "The local print spooler service is not running" terjadi ketika antrean dokumen korup dan membuat layanan cetak Windows macet.</p>
                    <h3>1. Buka Menu Services Windows</h3>
                    <p>Tekan tombol <strong>Windows + R</strong> pada keyboard, ketik <code>services.msc</code> lalu tekan <strong>Enter</strong>.</p>
                    <h3>2. Cari Layanan Print Spooler</h3>
                    <p>Gulir ke bawah hingga menemukan <strong>Print Spooler</strong>. Periksa kolom Status. Jika kosong atau Stopped, klik kanan lalu pilih <strong>Start</strong> atau <strong>Restart</strong>.</p>
                    <h3>3. Bersihkan Berkas Cetak yang Menggantung</h3>
                    <p>Jika spooler sering mati lagi, buka File Explorer dan buka folder: <code>C:\Windows\System32\spool\PRINTERS</code>. Hapus semua file di dalam folder tersebut (file berakhiran .SHD dan .SPL).</p>
                    <h3>4. Nyalakan Kembali Print Spooler</h3>
                    <p>Kembali ke menu Services dan klik <strong>Start</strong> pada Print Spooler. Coba cetak dokumen kembali.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika layanan Print Spooler terus mati sendiri setiap kali komputer menerima perintah cetak dari aplikasi resep/SIMRS.</p>
                ',
            ],
            [
                'title' => 'Printer Berstatus Offline Padahal Kabel USB Sudah Menancap Rapat',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Langkah memulihkan status printer offline di Windows agar bisa kembali menerima perintah cetak dokumen pasien.',
                'views' => 460,
                'tags' => 'printer, offline, usb, driver',
                'content' => '
                    <p>Status "Offline" pada printer sering membuat staf panik karena dokumen resep atau rujukan tidak kunjung tercetak. Berikut solusinya.</p>
                    <h3>1. Hapus Centang Opsi Use Printer Offline</h3>
                    <p>Buka <em>Control Panel &gt; Devices and Printers</em>. Klik dua kali pada printer Anda untuk membuka jendela antrean. Klik menu <strong>Printer</strong> di pojok kiri atas, lalu klik <strong>Use Printer Offline</strong> untuk menghilangkan tanda centangnya.</p>
                    <h3>2. Pindahkan Kabel USB ke Port Belakang CPU</h3>
                    <p>Port USB depan pada casing sering mengalami kekurangan daya listrik. Pindahkan kabel printer ke salah satu port USB langsung di bagian belakang motherboard CPU.</p>
                    <h3>3. Setel Sebagai Default Printer</h3>
                    <p>Klik kanan pada printer yang aktif, lalu pilih <strong>Set as default printer</strong> agar aplikasi otomatis mengirim dokumen ke printer tersebut.</p>
                    <h3>4. Matikan Daya Selama 30 Detik</h3>
                    <p>Cabut kabel power dan kabel USB printer, tunggu 30 detik, lalu tancapkan kembali dalam kondisi komputer tetap menyala.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika komputer mengeluarkan bunyi "USB device not recognized" setiap kali kabel printer dicolokkan (indikasi kabel data USB rusak).</p>
                ',
            ],
            [
                'title' => 'Printer Terus Menerus Mencetak Kertas Kosong Tanpa Henti',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Cara membatalkan dokumen sampah yang menyangkut di antrean cetak dan menghentikan pemborosan kertas di ruangan.',
                'views' => 310,
                'tags' => 'printer, cetak kosong, spooler, kertas',
                'content' => '
                    <p>Terkadang printer mencetak ratusan lembar kosong atau baris simbol aneh tanpa henti akibat file dokumen rusak yang terkirim ke memori printer.</p>
                    <h3>1. Tindakan Darurat: Tarik Keluar Baki Kertas</h3>
                    <p>Segera tarik keluar tray/baki kertas printer agar printer berhenti membuang kertas secara sia-sia.</p>
                    <h3>2. Bersihkan Antrean Dokumen di Windows</h3>
                    <p>Klik ikon printer di pojok kanan bawah taskbar Windows. Pada jendela yang terbuka, klik menu <strong>Printer &gt; Cancel All Documents</strong>.</p>
                    <h3>3. Cabut Kabel Data USB</h3>
                    <p>Cabut kabel USB dari printer ke komputer untuk memutus aliran data sampah yang sedang dikirim komputer.</p>
                    <h3>4. Matikan Daya Printer untuk Membersihkan Memori</h3>
                    <p>Matikan printer, cabut kabel listriknya selama 1 menit agar memori buffer internal printer ter-reset bersih.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Pasang kembali kertas dan kabel USB. Jika printer langsung kembali mencetak simbol aneh saat baru dinyalakan, segera panggil tim IT.</p>
                ',
            ],

            // --- 2. KOMPUTER & PC (5 artikel) ---
            [
                'title' => 'Komputer Sering Restart Sendiri Saat Membuka Data Pasien',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Diagnosis penyebab PC mati atau restart mendadak di ruang pelayanan: suhu panas, debu kipas, atau colokan listrik kendor.',
                'views' => 490,
                'tags' => 'komputer, restart, panas, hardware',
                'content' => '
                    <p>Komputer pelayanan yang tiba-tiba mati atau restart sendiri di tengah input rekam medis sangat berisiko merusak data. Ikuti langkah diagnosis ini.</p>
                    <h3>1. Raba Suhu Casing Komputer</h3>
                    <p>Raba bagian belakang atau samping casing CPU. Jika terasa sangat panas atau kipas berbunyi mendesing keras, prosesor mengalami panas berlebih (overheat).</p>
                    <h3>2. Singkirkan Berkas dari Ventilasi CPU</h3>
                    <p>Pastikan lubang sirkulasi udara pada CPU tidak terhalang tumpukan map rekam medis, kardus, atau mepet langsung ke dinding meja.</p>
                    <h3>3. Periksa Colokan Kabel Power dan UPS</h3>
                    <p>Goyangkan perlahan kabel power di bagian belakang CPU dan colokan steker di dinding. Kabel yang longgar akan memutus aliran daya saat meja tersenggol.</p>
                    <h3>4. Hindari Multitasking Berlebihan</h3>
                    <p>Tutup tab browser yang tidak dipakai dan jangan membuka beberapa aplikasi berat sekaligus jika PC memiliki spesifikasi standar.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika PC tetap restart sendiri setiap 10-15 menit sekali, thermal paste prosesor atau power supply (PSU) sudah aus dan butuh penanganan teknisi IT.</p>
                ',
            ],
            [
                'title' => 'Layar Biru (Blue Screen of Death / BSOD): Tindakan Penyelamatan',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'Panduan apa yang harus dilakukan staf saat monitor menampilkan layar biru dengan kode error berhenti sebelum memanggil IT.',
                'views' => 670,
                'tags' => 'komputer, bsod, bluescreen, windows',
                'content' => '
                    <p>Layar Biru (BSOD) menandakan sistem operasi Windows mengalami error fatal untuk melindungi komponen hardware dari kerusakan permanen.</p>
                    <h3>1. Foto Pesan Stop Code Menggunakan Kamera HP</h3>
                    <p>Sebelum komputer restart, segera foto layar monitor Anda. Pastikan bagian bawah layar yang memuat tulisan <strong>Stop Code</strong> (misal: <em>MEMORY_MANAGEMENT</em> atau <em>CRITICAL_PROCESS_DIED</em>) terbaca jelas.</p>
                    <h3>2. Cabut Flashdisk atau Perangkat USB yang Baru Dipasang</h3>
                    <p>Sering kali driver flashdisk lama atau perangkat USB baru memicu crash pada sistem operasi Windows.</p>
                    <h3>3. Biarkan Proses Pengumpulan Data Selesai</h3>
                    <p>Tunggu hingga persentase di layar mencapai 100%. Komputer akan mencoba restart secara otomatis ke kondisi normal.</p>
                    <h3>4. Jika Masuk ke Menu Automatic Repair</h3>
                    <p>Pilih opsi <strong>Restart my PC</strong>. Jangan memilih reset sistem tanpa konfirmasi dari staf IT karena dapat menghapus data lokal.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Kirimkan foto Stop Code ke WhatsApp IT Helpdesk agar teknisi dapat membawa modul RAM atau harddisk pengganti yang sesuai ke ruangan Anda.</p>
                ',
            ],
            [
                'title' => 'Jam dan Tanggal Komputer Selalu Mundur ke Tahun Lama',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Penyebab browser tidak bisa membuka web rumah sakit karena jam sistem tidak akurat dan solusi sinkronisasinya.',
                'views' => 350,
                'tags' => 'komputer, jam, cmos, windows',
                'content' => '
                    <p>Jika jam komputer selalu kembali ke tahun 2000 atau jam 00:00 setiap kali dinyalakan, hampir seluruh web yang membutuhkan sertifikat SSL (BPJS, SIMRS, Email) akan menolak akses.</p>
                    <h3>1. Sinkronisasi Jam Melalui Pengaturan Windows</h3>
                    <p>Klik kanan pada jam di pojok kanan bawah taskbar &gt; pilih <strong>Adjust date/time</strong>. Aktifkan opsi <em>Set time automatically</em>, lalu klik tombol <strong>Sync now</strong>.</p>
                    <h3>2. Periksa Zona Waktu (Time Zone)</h3>
                    <p>Pastikan Time Zone disetel ke <strong>(UTC+07:00) Bangkok, Hanoi, Jakarta</strong> (WIB). Jika salah, jam akan bergeser otomatis beberapa jam.</p>
                    <h3>3. Atur Jam Manual Jika Internet Offline</h3>
                    <p>Jika sinkronisasi otomatis gagal, matikan <em>Set time automatically</em>, klik <em>Change</em> di bawah <em>Set date and time manually</em>, lalu masukkan tanggal dan jam saat ini dengan benar.</p>
                    <h3>4. Muat Ulang Halaman Web yang Error</h3>
                    <p>Setelah jam benar, tutup browser Anda dan buka kembali. Error SSL/Koneksi Tidak Aman akan langsung hilang.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika jam selalu ter-reset setiap kali stopkontak meja dimatikan di sore hari, baterai koin CMOS (CR2032) pada motherboard CPU sudah habis dan perlu diganti baru oleh IT.</p>
                ',
            ],
            [
                'title' => 'Keyboard atau Mouse USB Tiba-tiba Tidak Merespons Sama Sekali',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'Solusi cepat ketika kursor tidak bergerak atau tombol keyboard tidak merespons di komputer pelayanan loket.',
                'views' => 430,
                'tags' => 'komputer, mouse, keyboard, usb',
                'content' => '
                    <p>Mouse atau keyboard yang tidak merespons secara tiba-tiba dapat menghentikan pelayanan pendaftaran dan kasir. Ikuti langkah diagnosis cepat berikut.</p>
                    <h3>1. Pindahkan Colokan USB ke Belakang CPU</h3>
                    <p>Cabut konektor USB mouse/keyboard dari colokan depan dan pasang ke colokan USB di panel belakang CPU. Colokan belakang terhubung langsung ke motherboard dan memiliki daya listrik lebih stabil.</p>
                    <h3>2. Periksa Lampu Indikator Fisik</h3>
                    <p>Periksa lampu optik merah di bawah mouse atau tekan tombol <strong>NumLock</strong> / <strong>CapsLock</strong> pada keyboard. Jika lampu menyala, berarti daya listrik masuk dan kendala ada pada sistem software.</p>
                    <h3>3. Cek Baterai untuk Perangkat Wireless</h3>
                    <p>Jika menggunakan mouse tanpa kabel (wireless), buka penutup bawah dan ganti baterai AA/AAA dengan yang baru. Pastikan USB dongle receiver terpasang kencang.</p>
                    <h3>4. Cara Restart Komputer Tanpa Mouse</h3>
                    <p>Jika hanya mouse yang macet: tekan tombol <strong>Windows</strong> pada keyboard, gunakan tombol panah untuk memilih Power &gt; Restart, atau tekan kombinasi <strong>Alt + F4</strong> lalu tekan Enter.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika seluruh port USB belakang tidak mengenali perangkat apa pun, hubungi tim IT Ext. 104 untuk penggantian keyboard/mouse cadangan.</p>
                ',
            ],
            [
                'title' => 'Monitor Tiba-tiba Berkedip (Flickering) di Ruang Tindakan Poli',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Langkah penanganan tampilan layar monitor yang bergetar, berkedip hitam, atau distorsi gambar saat dokter bekerja.',
                'views' => 310,
                'tags' => 'komputer, monitor, layar, kabel vga',
                'content' => '
                    <p>Layar monitor yang berkedip-kedip dapat membuat mata cepat lelah dan mengganggu penglihatan gambar medis. Berikut langkah perbaikannya.</p>
                    <h3>1. Kencangkan Baut Kabel VGA / HDMI</h3>
                    <p>Kabel display VGA berwarna biru memiliki dua baut pemutar. Pastikan kabel menancap rapat dan baut diputar kencang di belakang monitor dan CPU.</p>
                    <h3>2. Jauhkan dari Perangkat Elektromagnetik Besar</h3>
                    <p>Alat medis tertentu (seperti mesin suction, autoclave, atau transformator UPS besar) dapat memancarkan gelombang elektromagnetik yang mengganggu sinyal kabel VGA. Beri jarak minimal 50 cm.</p>
                    <h3>3. Atur Kecepatan Refresh Layar (Refresh Rate)</h3>
                    <p>Klik kanan desktop &gt; <em>Display settings &gt; Advanced display settings</em>. Pastikan Refresh Rate disetel pada angka <strong>60 Hz</strong> standar.</p>
                    <h3>4. Uji Tekan Tombol Menu Monitor</h3>
                    <p>Tekan tombol fisik MENU pada monitor. Jika menu bawaan monitor ikut berkedip, masalah ada pada lampu latar (backlight) monitor. Jika menu monitor stabil, masalah ada pada kabel atau CPU.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika kabel display sudah dikencangkan namun layar tetap berkedip, tim IT akan melakukan penggantian unit monitor.</p>
                ',
            ],

            // --- 3. JARINGAN & INTERNET (5 artikel) ---
            [
                'title' => 'WiFi Terhubung tapi Muncul No Internet Access (Tanda Seru Kuning)',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Solusi saat laptop atau komputer ruangan terhubung ke sinyal WiFi RS namun tidak bisa membuka website atau SIMRS.',
                'views' => 620,
                'tags' => 'jaringan, wifi, internet, dns',
                'content' => '
                    <p>Kondisi "Connected, no internet" sering terjadi saat komputer berhasil terhubung ke antena WiFi namun belum mendapatkan rute gateway internet yang valid.</p>
                    <h3>1. Disconnect dan Reconnect WiFi</h3>
                    <p>Klik ikon WiFi di kanan bawah, pilih jaringan WiFi RS Melati, klik <strong>Disconnect</strong>. Tunggu 10 detik lalu klik <strong>Connect</strong> kembali.</p>
                    <h3>2. Lupakan Jaringan (Forget Network)</h3>
                    <p>Buka <em>Settings &gt; Network &amp; Internet &gt; Wi-Fi &gt; Manage known networks</em>. Pilih nama WiFi ruangan, klik <strong>Forget</strong>, lalu sambungkan ulang dengan memasukkan password kembali.</p>
                    <h3>3. Bersihkan Cache DNS (Flush DNS)</h3>
                    <p>Tekan <strong>Windows + R</strong>, ketik <code>cmd</code>, tekan Enter. Pada layar hitam, ketik perintah: <code>ipconfig /flushdns</code> lalu tekan Enter.</p>
                    <h3>4. Pastikan Mode Pesawat (Airplane Mode) Mati</h3>
                    <p>Periksa tombol fungsi Fn pada laptop untuk memastikan sinyal radio adapter menyala penuh.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika seluruh rekan satu ruangan mengalami masalah yang sama pada waktu bersamaan, perangkat Access Point WiFi ruangan kemungkinan memerlukan reboot dari panel pusat IT.</p>
                ',
            ],
            [
                'title' => 'Notifikasi IP Conflict: Ada Komputer Lain Memakai Alamat IP yang Sama',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Langkah memperbaiki tabrakan alamat IP antara komputer poli dengan perangkat lain di jaringan rumah sakit.',
                'views' => 470,
                'tags' => 'jaringan, ip conflict, dhcp, ethernet',
                'content' => '
                    <p>Error IP Conflict muncul saat dua perangkat di jaringan rumah sakit memiliki nomor alamat IP yang sama, menyebabkan salah satu komputer terputus dari internet.</p>
                    <h3>1. Cabut dan Pasang Kembali Kabel LAN</h3>
                    <p>Cabut kabel jaringan LAN dari belakang komputer Anda. Tunggu selama 15 detik, lalu tancapkan kembali hingga berbunyi klik.</p>
                    <h3>2. Minta Alamat IP Baru Lewat Command Prompt</h3>
                    <p>Buka menu Run (<strong>Windows + R</strong>), ketik <code>cmd</code> lalu tekan Enter. Ketik perintah: <code>ipconfig /release</code> lalu tekan Enter (koneksi akan terlepas). Kemudian ketik: <code>ipconfig /renew</code> lalu tekan Enter.</p>
                    <h3>3. Periksa Apakah IP Disetel Otomatis (DHCP)</h3>
                    <p>Buka <em>Control Panel &gt; Network Connections</em> &gt; klik kanan <em>Ethernet &gt; Properties &gt; Internet Protocol Version 4 (TCP/IPv4)</em>. Pastikan opsi <strong>Obtain an IP address automatically</strong> terpilih.</p>
                    <h3>4. Restart Komputer Ruangan</h3>
                    <p>Restart komputer agar router rumah sakit menetapkan alamat IP baru yang belum digunakan perangkat lain.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika notifikasi IP Conflict terus muncul, kemungkinan ada perangkat printer atau router liar yang dipasang tanpa konfigurasi dari tim IT.</p>
                ',
            ],
            [
                'title' => 'Folder Berbagi (Shared Folder / Network Drive) Tidak Bisa Diakses',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Cara mengatasi error Network path was not found saat membuka folder dokumen bersama antar-bagian atau poli.',
                'views' => 395,
                'tags' => 'jaringan, shared folder, network drive, windows',
                'content' => '
                    <p>Folder bersama antar-ruangan memudahkan pengiriman berkas tanpa flashdisk. Jika tiba-tiba tidak bisa dibuka, ikuti langkah berikut.</p>
                    <h3>1. Pastikan Komputer Penyimpan Folder Sedang Menyala</h3>
                    <p>Shared folder disimpan pada komputer tertentu (misalnya komputer kepala ruangan atau komputer administrasi). Pastikan komputer tersebut dalam kondisi menyala dan tidak sedang sleep/hibernate.</p>
                    <h3>2. Akses Menggunakan Alamat IP Komputer</h3>
                    <p>Tekan tombol <strong>Windows + R</strong>, ketik dua garis miring terbalik diikuti alamat IP komputer tujuan, contoh: <code>\\192.168.1.50</code> lalu tekan Enter.</p>
                    <h3>3. Periksa Pengaturan Network Discovery</h3>
                    <p>Buka <em>Control Panel &gt; Network and Sharing Center &gt; Advanced sharing settings</em>. Pastikan opsi <strong>Turn on network discovery</strong> dan <strong>Turn on file and printer sharing</strong> aktif.</p>
                    <h3>4. Masukkan Kredensial Login dengan Benar</h3>
                    <p>Jika diminta username dan password, gunakan kredensial akun komputer yang membagikan folder tersebut.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika muncul pesan "You do not have permission to access", hubungi staf IT untuk pengecekan hak akses izin folder (Security Permissions).</p>
                ',
            ],
            [
                'title' => 'Kecepatan Internet Lemot di Jam Sibuk Pelayanan Rawat Jalan',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Tips mengoptimalkan koneksi internet komputer kerja agar aplikasi SIMRS dan BPJS tetap lancar saat jam sibuk.',
                'views' => 510,
                'tags' => 'jaringan, bandwidth, lemot, optimasi',
                'content' => '
                    <p>Pada jam 08.00 hingga 11.00 pagi, pemakaian bandwidth rumah sakit melonjak tajam. Ikuti tips praktis ini agar komputer pelayanan tetap gesit.</p>
                    <h3>1. Hentikan Streaming Non-Pekerjaan</h3>
                    <p>Pastikan tidak ada aplikasi pemutar musik atau video streaming (YouTube, radio online, media sosial) yang berjalan di latar belakang.</p>
                    <h3>2. Tunda Unduhan Otomatis Windows Update</h3>
                    <p>Buka <em>Settings &gt; Windows Update</em>, klik tombol <strong>Pause updates for 1 week</strong> agar komputer tidak mengunduh pembaruan besar di saat jam pelayanan pasien.</p>
                    <h3>3. Bersihkan Cache Peramban (Browser Cache)</h3>
                    <p>Tekan <strong>Ctrl + Shift + Delete</strong> pada browser Chrome atau Edge, centang <em>Cached images and files</em>, lalu klik <strong>Clear data</strong>.</p>
                    <h3>4. Prioritaskan Koneksi Kabel LAN Dibanding WiFi</h3>
                    <p>Komputer meja di loket pelayanan selalu disarankan menggunakan kabel LAN fisik karena jauh lebih stabil dan tahan interferensi dibanding WiFi.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika seluruh sistem rumah sakit melambat serentak, tim IT akan melakukan manajemen prioritas lalu lintas jaringan (QoS) di router pusat.</p>
                ',
            ],
            [
                'title' => 'Panduan Tes Ping Jaringan Mandiri Menggunakan Command Prompt',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Cara mudah bagi staf untuk mengetahui apakah kendala ada pada komputer lokal, server rumah sakit, atau internet luar.',
                'views' => 340,
                'tags' => 'jaringan, ping, cmd, troubleshooting',
                'content' => '
                    <p>Perintah PING adalah alat diagnosis paling cepat untuk mengetahui titik putusnya jaringan sebelum menelepon bantuan IT.</p>
                    <h3>1. Buka Command Prompt (CMD)</h3>
                    <p>Tekan <strong>Windows + R</strong>, ketik <code>cmd</code>, lalu tekan <strong>Enter</strong>. Jendela berlatar belakang hitam akan muncul.</p>
                    <h3>2. Tes Jaringan Lokal Ruangan (Router Gateway)</h3>
                    <p>Ketik: <code>ping 192.168.1.1</code> lalu tekan Enter. Jika muncul <em>Reply from... time=&lt;1ms</em>, kabel dan switch ruangan berfungsi normal.</p>
                    <h3>3. Tes Koneksi ke Server SIMRS</h3>
                    <p>Ketik: <code>ping 192.168.1.10</code> lalu tekan Enter. Jika Reply, server SIMRS hidup dan bisa diakses komputer Anda.</p>
                    <h3>4. Tes Koneksi ke Internet Luar</h3>
                    <p>Ketik: <code>ping 8.8.8.8</code> lalu tekan Enter. Jika tertulis <em>Request timed out</em>, berarti jaringan rumah sakit tidak memiliki akses ke internet publik.</p>
                    <h3>5. Sampaikan Hasil Tes ke Tim IT</h3>
                    <p>Menyebutkan hasil tes ping (apakah putus di gateway atau di server) saat menghubungi IT Ext. 104 akan mempercepat penyelesaian kendala hingga 70%.</p>
                ',
            ],

            // --- 4. SOFTWARE & SISTEM OPERASI (5 artikel) ---
            [
                'title' => 'Sesi Login SIMRS Sering Keluar Sendiri (Auto Logout / Session Expired)',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Penyebab aplikasi SIMRS otomatis keluar saat staf sedang mengisi data pasien dan tips pencegahannya.',
                'views' => 580,
                'tags' => 'simrs, session, login, software',
                'content' => '
                    <p>Munculnya pesan "Session Expired" saat sedang mengetik resume medis pasien sering membuat data yang belum tersimpan hilang. Simak aturan mainnya.</p>
                    <h3>1. Pahami Batas Waktu Idle (Inaktivitas)</h3>
                    <p>Sistem SIMRS secara otomatis keluar jika tidak ada aktivitas mouse/keyboard selama 15 menit. Ini adalah standar keamanan rekam medis agar data pasien tidak terbaca orang lain saat meja ditinggalkan.</p>
                    <h3>2. Selalu Klik Tombol Simpan Draft Berkala</h3>
                    <p>Biasakan menekan tombol "Simpan Sementara" atau "Simpan Draft" sebelum memeriksa fisik pasien atau meninggalkan komputer.</p>
                    <h3>3. Jangan Membuka Akun di Dua Komputer Sekaligus</h3>
                    <p>Jika Anda login di komputer Ruang Rawat Inap lalu login lagi di komputer Ruang Dokter, sistem akan otomatis menendang login pertama demi mencegah duplikasi entri.</p>
                    <h3>4. Cek Stabilitas Koneksi LAN</h3>
                    <p>Kabel LAN yang kendor dapat menyebabkan koneksi terputus mikro selama 1 detik, cukup untuk merusak sesi cookie login di browser.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika auto logout terjadi setiap 1-2 menit sekali padahal staf sedang aktif mengetik, hubungi IT untuk pengecekan session timeout di server aplikasi.</p>
                ',
            ],
            [
                'title' => 'Web BPJS VClaim / P-Care Error: Muncul Peringatan SSL Tidak Aman',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Solusi sertifikat keamanan SSL error saat membuka aplikasi bridging BPJS Kesehatan di browser komputer rumah sakit.',
                'views' => 610,
                'tags' => 'software, bpjs, vclaim, ssl, chrome',
                'content' => '
                    <p>Peringatan merah "Your connection is not private" atau "NET::ERR_CERT_DATE_INVALID" sering menghentikan proses pembuatan SEP BPJS. Berikut solusinya.</p>
                    <h3>1. Cocokkan Jam dan Tanggal Komputer Terlebih Dahulu</h3>
                    <p>Penyebab paling sering (lebih dari 90%) adalah jam komputer yang tidak cocok dengan jam server BPJS pusat. Pastikan tanggal, bulan, tahun, dan jam di pojok kanan bawah sudah tepat hari ini.</p>
                    <h3>2. Lewati Peringatan Melalui Menu Advanced</h3>
                    <p>Jika jam sudah tepat namun web internal RS tetap memunculkan peringatan, klik tombol <strong>Advanced</strong> (Lanjutan) di bawah layar, lalu klik tautan <em>Proceed to ... (unsafe)</em>.</p>
                    <h3>3. Bersihkan Cache Halaman dengan Hard Refresh</h3>
                    <p>Tekan tombol kombinasi <strong>Ctrl + F5</strong> secara bersamaan pada tab web BPJS yang bermasalah.</p>
                    <h3>4. Coba Buka Menggunakan Browser Alternatif</h3>
                    <p>Jika Google Chrome memblokir ketat, buka aplikasi VClaim/P-Care menggunakan Microsoft Edge atau Mozilla Firefox.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika pesan error menyebutkan "Server BPJS Sedang Maintenance" atau API Bridging gagal mengirim respon HTTP 500, hubungi PIC IT BPJS di ruangan IT.</p>
                ',
            ],
            [
                'title' => 'Muncul Pop-up Iklan atau Notifikasi Mengganggu di Browser Ruang Poli',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Cara membersihkan notifikasi iklan dan adware yang mengganggu konsentrasi pelayanan dokter dan perawat.',
                'views' => 360,
                'tags' => 'software, browser, iklan, notifikasi, keamanan',
                'content' => '
                    <p>Notifikasi iklan mencurigakan di pojok kanan bawah desktop biasanya berasal dari situs web luar yang pernah diizinkan secara tidak sengaja.</p>
                    <h3>1. Buka Pengaturan Notifikasi Google Chrome</h3>
                    <p>Buka Chrome &gt; klik tanda titik tiga di pojok kanan atas &gt; pilih <strong>Settings</strong> &gt; <strong>Privacy and security</strong> &gt; <strong>Site settings</strong> &gt; <strong>Notifications</strong>.</p>
                    <h3>2. Hapus Situs Mencurigakan dari Daftar Izin</h3>
                    <p>Pada bagian <em>Allowed to send notifications</em>, cari alamat web yang aneh atau tidak dikenal. Klik tanda titik tiga di samping nama web tersebut, lalu pilih <strong>Remove</strong> atau <strong>Block</strong>.</p>
                    <h3>3. Nonaktifkan Ekstensi yang Tidak Dikenal</h3>
                    <p>Ketik <code>chrome://extensions</code> di address bar browser. Jika ada ekstensi yang mencurigakan atau tidak pernah diinstal oleh IT, klik <strong>Remove</strong>.</p>
                    <h3>4. Hindari Mengklik Tombol Allow Saat Browsing</h3>
                    <p>Jika saat membuka situs internet muncul kotak kecil bertuliskan "Show notifications?", selalu klik tombol <strong>Block</strong> atau tutup kotaknya.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika browser tetap membuka tab iklan baru secara otomatis saat komputer dinyalakan (indikasi adware/malware), segera minta staf IT melakukan pembersihan.</p>
                ',
            ],
            [
                'title' => 'File PDF Hasil Laboratorium atau Radiologi Tidak Bisa Dibuka',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Solusi file dokumen medis PDF rusak, berukuran 0 KB, atau tidak memiliki aplikasi pembaca default di Windows.',
                'views' => 420,
                'tags' => 'software, pdf, hasil lab, radiologi',
                'content' => '
                    <p>Dokumen hasil pemeriksaan penunjang (laboratorium, radiologi, USG) berformat PDF wajib bisa dibuka cepat oleh dokter. Ikuti langkah ini.</p>
                    <h3>1. Buka Menggunakan Browser (Open With)</h3>
                    <p>Jika Adobe Reader bermasalah: klik kanan pada file PDF &gt; pilih <strong>Open with</strong> &gt; pilih <strong>Google Chrome</strong> atau <strong>Microsoft Edge</strong>. Browser modern memiliki pembaca PDF bawaan yang sangat stabil.</p>
                    <h3>2. Cek Ukuran File PDF (Jangan 0 KB)</h3>
                    <p>Periksa kolom &quot;Size&quot; file di File Explorer. Jika tertulis <strong>0 KB</strong>, berarti file gagal terunduh sempurna dari server SIMRS. Silakan klik tombol cetak/unduh ulang dari SIMRS.</p>
                    <h3>3. Atur Aplikasi Pembaca PDF Default di Windows</h3>
                    <p>Klik kanan file PDF &gt; <em>Properties</em> &gt; pada bagian <em>Opens with</em> klik <strong>Change</strong> &gt; pilih browser atau PDF reader favorit Anda, lalu klik <strong>OK</strong>.</p>
                    <h3>4. Periksa Kapasitas Drive C:</h3>
                    <p>Jika penyimpanan lokal komputer penuh (garis merah di Windows Explorer), file PDF sementara tidak dapat dimuat ke memori.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika file PDF terenkripsi password khusus atau sistem arsip radiologi (PACS) tidak merespons pengiriman data.</p>
                ',
            ],
            [
                'title' => 'Flashdisk Berisi Shortcut Semua: Pertolongan Pertama Virus Shortcut',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Langkah menyelamatkan data dokumen rekam medis penting yang disembunyikan oleh virus shortcut di flashdisk.',
                'views' => 780,
                'tags' => 'keamanan, virus, flashdisk, shortcut, cmd',
                'content' => '
                    <p>Ketika flashdisk dicolokkan dan seluruh folder berubah menjadi ikon shortcut panah, file asli Anda sebenarnya tidak hilang, melainkan hanya disembunyikan (hidden) oleh virus.</p>
                    <h3>1. JANGAN KLIK Ikon Shortcut Tersebut!</h3>
                    <p>Mengklik ikon shortcut akan mengaktifkan program virus ke komputer ruangan dan menulari flashdisk lain yang dicolokkan berikutnya.</p>
                    <h3>2. Periksa Huruf Drive Flashdisk Anda</h3>
                    <p>Buka File Explorer, lihat huruf drive flashdisk Anda (misalnya: drive <strong>E:</strong> atau <strong>F:</strong> atau <strong>G:</strong>).</p>
                    <h3>3. Buka Command Prompt (CMD)</h3>
                    <p>Tekan <strong>Windows + R</strong>, ketik <code>cmd</code> lalu tekan Enter.</p>
                    <h3>4. Ketik Perintah Penyelamat Data</h3>
                    <p>Ketik huruf drive Anda diikuti titik dua, misal: <code>E:</code> lalu tekan Enter. Kemudian ketik perintah berikut dengan spasi yang tepat: <code>attrib -h -r -s /s /d *.*</code> lalu tekan Enter. Tunggu sekitar 30-60 detik hingga kursor kembali berkedip.</p>
                    <h3>5. Buka Kembali Flashdisk Anda</h3>
                    <p>Folder dan file asli Anda akan muncul kembali dalam bentuk normal. Hapus seluruh file shortcut (.lnk) yang tersisa. Segera hubungi IT untuk pembersihan antivirus di PC tersebut.</p>
                ',
            ],

            // --- 5. PERANGKAT LAINNYA / HARDWARE (4 artikel) ---
            [
                'title' => 'Barcode Scanner Bunyi Beep tapi Karakter Tidak Masuk ke Kolom Input',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Cara mengatasi barcode reader scanner yang berbunyi saat ditembakkan namun teks nomor rekam medis tidak muncul di layar.',
                'views' => 480,
                'tags' => 'perangkat, barcode scanner, rekam medis, input',
                'content' => '
                    <p>Barcode scanner yang berbunyi "bip" namun tidak mengetikkan nomor rekam medis sering membingungkan staf loket. Berikut pemeriksaan dasarnya.</p>
                    <h3>1. Pastikan Kursor Sedang Aktif di Kolom Input</h3>
                    <p>Barcode scanner bekerja persis seperti keyboard otomatis. Klik mouse terlebih dahulu di dalam kotak teks (misalnya kolom No. RM atau No. Antrean) sebelum menembakkan scanner.</p>
                    <h3>2. Pastikan Tombol Caps Lock Sedang Mati</h3>
                    <p>Beberapa jenis scanner barcode salah membaca karakter angka jika tombol <strong>Caps Lock</strong> pada keyboard sedang menyala.</p>
                    <h3>3. Pindahkan Colokan USB Scanner</h3>
                    <p>Cabut kabel USB scanner dari komputer, tunggu 5 detik, lalu pasang kembali ke port USB lain di belakang CPU.</p>
                    <h3>4. Scan Lembar Barcode Factory Reset</h3>
                    <p>Jika scanner salah mode konfigurasi, scan barcode bertuliskan "Reset to Factory Default" pada lembar panduan bawaan scanner (biasanya disimpan di laci loket pendaftaran).</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika sinar laser pemindai tidak keluar atau kabel scanner melingkar mengalami kerusakan fisik/terkelupas, hubungi IT Ext. 104.</p>
                ',
            ],
            [
                'title' => 'Mesin Fingerprint Absensi Pegawai Selalu Menolak Sidik Jari',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Tips mengatasi sensor sidik jari absensi yang gagal membaca jari pegawai saat jam masuk atau pulang kerja.',
                'views' => 370,
                'tags' => 'perangkat, fingerprint, absensi, sensor',
                'content' => '
                    <p>Mesin absensi yang berulang kali mengeluarkan suara "Silakan coba lagi" dapat menyebabkan antrean panjang pegawai. Ikuti petunjuk praktis ini.</p>
                    <h3>1. Bersihkan Kaca Sensor dengan Tisu Kering</h3>
                    <p>Kaca sensor fingerprint sering buram oleh minyak tangan atau bekas debu. Usap kaca sensor dengan tisu kering yang bersih dan lembut (jangan gunakan hand sanitizer langsung ke kaca sensor).</p>
                    <h3>2. Pastikan Jari Tidak Terlalu Basah atau Berminyak</h3>
                    <p>Jika Anda baru saja mencuci tangan atau menggunakan lotion/hand sanitizer, keringkan jari terlebih dahulu sebelum menempelkannya ke mesin.</p>
                    <h3>3. Atur Posisi dan Tekanan Tempelan Jari</h3>
                    <p>Tempelkan bagian tengah ruas sidik jari (bukan ujung kuku) dengan tekanan wajar. Jangan menekan terlalu keras dan jangan terlalu mengambang.</p>
                    <h3>4. Gunakan Jari Cadangan yang Terdaftar</h3>
                    <p>Jika jari telunjuk kanan sedang luka atau mengelupas, gunakan jari cadangan (misalnya ibu jari atau telunjuk kiri) yang didaftarkan saat registrasi awal pegawai.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika mesin mati total, lampu indikator mati, atau jam di layar mesin absensi tidak cocok dengan jam resmi rumah sakit.</p>
                ',
            ],
            [
                'title' => 'Alat Fingerprint Reader BPJS Tidak Terdeteksi di Loket Pendaftaran',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Langkah menghubungkan kembali alat pemindai biometrik sidik jari BPJS di loket pendaftaran rawat jalan.',
                'views' => 530,
                'tags' => 'perangkat, bpjs, fingerprint reader, pendaftaran',
                'content' => '
                    <p>Saat pasien BPJS melakukan verifikasi sidik jari di loket dan aplikasi mengeluarkan error "Device biometric tidak ditemukan", periksa langkah berikut.</p>
                    <h3>1. Periksa Lampu Indikator Pemindai Biometrik</h3>
                    <p>Periksa lampu pada alat scanner sidik jari (misal DigitalPersona). Lampu merah/biru kecil harus menyala menandakan alat menerima daya listrik.</p>
                    <h3>2. Cabut dan Pasang Kembali Kabel USB Pemindai</h3>
                    <p>Cabut kabel USB pemindai biometrik, tunggu 5 detik, lalu tancapkan kembali ke port USB 2.0 (port warna hitam). Hindari port USB 3.0 (warna biru) jika ada kendala kompatibilitas driver lama.</p>
                    <h3>3. Jalankan Ulang Service Fingerprint BPJS</h3>
                    <p>Di desktop komputer loket biasanya terdapat ikon pintasan bernama <strong>Restart Service BPJS</strong> atau <em>Fingerprint Agent</em>. Klik dua kali pada ikon tersebut untuk menyegarkan koneksi.</p>
                    <h3>4. Tutup Browser dan Buka Kembali</h3>
                    <p>Tutup seluruh tab browser VClaim, buka kembali, dan coba verifikasi sidik jari pasien berikutnya.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika lampu alat biometrik tidak menyala sama sekali di semua port komputer, tim IT akan membawa unit scanner cadangan ke loket.</p>
                ',
            ],
            [
                'title' => 'Harddisk Eksternal / Flashdisk Tidak Muncul di File Explorer',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Cara memperbaiki media penyimpanan USB yang terdengar bunyi terhubung di Windows namun drive partisi tidak muncul.',
                'views' => 360,
                'tags' => 'perangkat, harddisk, flashdisk, disk management',
                'content' => '
                    <p>Terdengar nada notifikasi USB saat harddisk eksternal dicolokkan, tetapi drive partisi tidak muncul di File Explorer? Ikuti panduan Disk Management ini.</p>
                    <h3>1. Gunakan Port USB Belakang CPU (Khusus Harddisk Eksternal)</h3>
                    <p>Harddisk eksternal memerlukan daya listrik 5V yang kuat untuk memutar piringan cakram di dalamnya. Port USB depan sering kali kekurangan arus listrik sehingga harddisk tidak mampu berputar sempurna.</p>
                    <h3>2. Buka Menu Disk Management Windows</h3>
                    <p>Tekan tombol <strong>Windows + X</strong> pada keyboard, lalu pilih <strong>Disk Management</strong>.</p>
                    <h3>3. Periksa Status Disk dan Tetapkan Huruf Drive</h3>
                    <p>Cari disk Anda di bagian bawah. Jika tertulis "Offline", klik kanan dan pilih <strong>Online</strong>. Jika partisi berwarna biru tetapi tidak ada hurufnya, klik kanan partisi &gt; pilih <strong>Change Drive Letter and Paths</strong> &gt; klik <strong>Add</strong> &gt; pilih huruf drive (misal E: atau F:) lalu klik OK.</p>
                    <h3>4. Periksa Apakah Harddisk Mengeluarkan Bunyi Aneh</h3>
                    <p>Dekatkan telinga ke harddisk. Jika terdengar bunyi berdecit atau <em>clicking</em> berulang (klik-klik-klik), komponen mekanis di dalam harddisk mengalami kerusakan fisik.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika harddisk memuat dokumen rekam medis arsip lama dan memerlukan penyelamatan data (data recovery) darurat oleh staf IT.</p>
                ',
            ],
            [
                'title' => 'Antrean Cetak Printer Macet (Print Queue Stuck) dan Tidak Mau Dihapus',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Langkah cepat membersihkan dokumen cetak yang nyangkut di antrean printer Windows agar printer kembali bisa dipakai.',
                'views' => 290,
                'tags' => 'printer, antrean cetak, spooler, windows',
                'content' => '
                    <p>Dokumen yang terus berstatus "Deleting" atau "Error - Printing" di antrean cetak akan menahan seluruh dokumen berikutnya. Bersihkan antrean dengan cara aman berikut.</p>
                    <h3>1. Batalkan Semua Dokumen di Antrean Printer</h3>
                    <p>Buka ikon printer di pojok kanan bawah taskbar (atau melalui <strong>Control Panel &gt; Devices and Printers</strong>), klik menu <strong>Printer</strong>, lalu pilih <strong>Cancel All Documents</strong>.</p>
                    <h3>2. Matikan Printer Sejenak</h3>
                    <p>Matikan tombol daya printer dan tunggu 10 detik agar memori buffer di dalam printer ikut terhapus.</p>
                    <h3>3. Restart Layanan Print Spooler Windows</h3>
                    <p>Tekan <strong>Windows + R</strong>, ketik <code>services.msc</code> lalu tekan Enter. Cari layanan bernama <strong>Print Spooler</strong>, klik kanan lalu pilih <strong>Restart</strong>.</p>
                    <h3>4. Nyalakan Kembali Printer dan Coba Cetak Ulang</h3>
                    <p>Hidupkan printer kembali dan coba cetak satu halaman uji. Pastikan ukuran kertas di aplikasi sesuai dengan kertas di baki printer.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika dokumen tetap macet setelah Print Spooler di-restart atau muncul pesan akses ditolak saat menghapus antrean, hubungi staf IT.</p>
                ',
            ],
            [
                'title' => 'Printer Jaringan / Sharing Tidak Bisa Diakses dari Komputer Lain',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Panduan memeriksa printer sharing antar komputer ruangan yang gagal mencetak atau muncul error Access Denied.',
                'views' => 245,
                'tags' => 'printer, sharing, jaringan, access denied',
                'content' => '
                    <p>Satu printer yang dipakai bersama dalam satu ruangan sering gagal mencetak jika komputer induk sedang mati atau koneksi jaringan berubah.</p>
                    <h3>1. Pastikan Komputer Induk Printer Menyala</h3>
                    <p>Printer sharing membutuhkan komputer utama (tempat kabel USB printer tertancap) dalam kondisi menyala dan tidak dalam mode <em>Sleep</em>.</p>
                    <h3>2. Cek Koneksi Jaringan Kedua Komputer</h3>
                    <p>Pastikan komputer induk dan komputer pengguna terhubung ke jaringan lokal (LAN/WiFi) yang sama dan tidak terputus.</p>
                    <h3>3. Periksa Status Sharing di Komputer Induk</h3>
                    <p>Buka <strong>Devices and Printers</strong> di komputer induk, klik kanan printer &gt; <strong>Printer properties &gt; Sharing</strong>, pastikan opsi <strong>Share this printer</strong> tercentang.</p>
                    <h3>4. Hapus dan Sambungkan Ulang Printer Sharing</h3>
                    <p>Jika muncul error koneksi atau nama komputer induk berubah, hapus printer lama lalu sambungkan ulang lewat alamat jaringan komputer induk.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika muncul pesan error <code>0x0000011b</code> atau <code>Access Denied</code> setelah pembaruan Windows, segera hubungi tim IT untuk penyesuaian konfigurasi driver/registry.</p>
                ',
            ],
            [
                'title' => 'Suara Audio dan Mikrofon Laptop Tidak Keluar Saat Meeting Online',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Solusi cepat mengatasi speaker bisu atau mikrofon tidak terdengar di Zoom, Google Meet, dan Microsoft Teams.',
                'views' => 310,
                'tags' => 'audio, mikrofon, laptop, zoom',
                'content' => '
                    <p>Kendala suara tidak keluar atau mikrofon mati saat rapat daring sering kali disebabkan oleh pemilihan perangkat audio yang keliru atau izin mikrofon yang belum aktif.</p>
                    <h3>1. Cek Volume Utama dan Tombol Mute Fisik</h3>
                    <p>Klik ikon speaker di pojok kanan bawah taskbar Windows, pastikan tidak dalam posisi <em>Mute</em> (tanda silang) dan geser volume minimal 60%.</p>
                    <h3>2. Pilih Perangkat Output &amp; Input yang Benar</h3>
                    <p>Klik panah kecil di sebelah pengatur volume atau masuk ke pengaturan audio Zoom/Meet, lalu pastikan speaker dan mikrofon mengarah ke perangkat yang sedang dipakai (misal <em>Realtek Audio</em> atau headset Anda).</p>
                    <h3>3. Periksa Izin Mikrofon di Windows</h3>
                    <p>Buka <strong>Settings &gt; Privacy &amp; security &gt; Microphone</strong>, pastikan <strong>Microphone access</strong> dan izin untuk aplikasi meeting/browser dalam status <strong>On</strong>.</p>
                    <h3>4. Cabut dan Pasang Ulang Headset</h3>
                    <p>Jika memakai headset USB atau jack 3.5mm, cabut lalu colokkan ulang dengan rapat, kemudian keluar dan masuk kembali ke ruang meeting.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika perangkat audio tidak muncul sama sekali di daftar Windows atau berstatus silang merah, hubungi staf IT untuk instalasi ulang driver audio.</p>
                ',
            ],
            [
                'title' => 'Laptop Tidak Mengisi Daya (Plugged In Not Charging) atau Baterai Cepat Habis',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'Langkah pemeriksaan adaptor charger, kabel power, dan kesehatan baterai laptop sebelum mengganti unit.',
                'views' => 270,
                'tags' => 'baterai, charger, laptop, hardware',
                'content' => '
                    <p>Ikon baterai menunjukkan kabel tercolok tetapi persentase baterai tidak bertambah atau justru turun? Lakukan pengecekan berikut dengan aman.</p>
                    <h3>1. Pastikan Stopkontak dan Sambungan Adaptor Rapat</h3>
                    <p>Periksa sambungan kabel power di stopkontak dinding, bagian tengah kotak adaptor charger, serta colokan DC/USB-C ke bodi laptop.</p>
                    <h3>2. Periksa Lampu Indikator Charger</h3>
                    <p>Lihat apakah lampu LED pada adaptor atau samping port charger laptop menyala. Coba colokkan ke stopkontak lain untuk memastikan listrik mengalir.</p>
                    <h3>3. Kurangi Beban Sementara dan Restart Laptop</h3>
                    <p>Tutup aplikasi berat, lepaskan perangkat USB yang tidak dipakai, lalu restart laptop untuk menyegarkan sistem manajemen daya (ACPI).</p>
                    <h3>4. Cek Suhu Adaptor dan Baterai</h3>
                    <p>Jika baterai terasa sangat panas atau bagian bawah laptop menggembung, segera matikan laptop dan cabut charger demi keselamatan.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika charger tidak menyala di semua stopkontak atau baterai tetap 0% saat kabel dicabut, segera laporkan ke tim IT untuk pengecekan adaptor atau penggantian baterai.</p>
                ',
            ],
            [
                'title' => 'Browser Muncul ERR_CONNECTION_TIMED_OUT Saat Membuka Aplikasi Web Internal',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Cara mengatasi halaman web kantor atau SIMRS yang gagal dimuat karena timeout atau cache DNS bermasalah.',
                'views' => 305,
                'tags' => 'browser, timeout, jaringan, dns',
                'content' => '
                    <p>Pesan <code>ERR_CONNECTION_TIMED_OUT</code> atau <code>This site can\'t be reached</code> menandakan browser gagal menerima balasan dari server tujuan tepat waktu.</p>
                    <h3>1. Cek Koneksi Jaringan Komputer</h3>
                    <p>Pastikan kabel LAN atau WiFi kantor terhubung dengan baik dan coba buka halaman intranet lain untuk memastikan bukan hanya satu komputer yang putus.</p>
                    <h3>2. Muat Ulang Paksa dan Bersihkan Cache Browser</h3>
                    <p>Tekan <strong>Ctrl + Shift + R</strong> untuk memuat ulang halaman tanpa cache lama. Jika belum berhasil, bersihkan cache dan cookies browser untuk situs tersebut.</p>
                    <h3>3. Pastikan Alamat URL Menggunakan HTTPS / Port yang Benar</h3>
                    <p>Periksa kembali apakah alamat situs yang diketik sudah sesuai dengan bookmark resmi dari tim IT (termasuk awalan <code>https://</code>).</p>
                    <h3>4. Nonaktifkan VPN atau Proxy yang Tidak Perlu</h3>
                    <p>Jika menggunakan komputer internal kantor, pastikan tidak ada VPN pihak ketiga atau ekstensi proxy aktif yang membelokkan akses jaringan lokal.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika semua komputer di ruangan memunculkan error timeout yang sama ke server internal, segera hubungi staf IT karena kemungkinan layanan server atau jalur jaringan sedang gangguan.</p>
                ',
            ],
            [
                'title' => 'VPN Kantor Tidak Bisa Terhubung dari Luar Gedung',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Panduan dasar memeriksa koneksi internet, kredensial akun, dan aplikasi VPN saat akses remote gagal.',
                'views' => 225,
                'tags' => 'vpn, remote, jaringan, akun',
                'content' => '
                    <p>Saat mengakses sistem kerja dari luar gedung melalui VPN, kegagalan koneksi umumnya berasal dari internet lokal, salah kata sandi, atau waktu perangkat yang tidak sinkron.</p>
                    <h3>1. Pastikan Internet Lokal Stabil</h3>
                    <p>Coba buka situs umum terlebih dahulu. Koneksi tethering atau WiFi publik yang memblokir port tertentu dapat membuat VPN gagal tersambung.</p>
                    <h3>2. Periksa Username, Password, dan Kode OTP</h3>
                    <p>Pastikan tombol Caps Lock tidak aktif saat mengetik password dan masukkan kode autentikasi dua langkah (jika ada) sebelum kedaluwarsa.</p>
                    <h3>3. Sinkronkan Jam dan Tanggal Laptop</h3>
                    <p>Jam sistem yang meleset dapat membuat sertifikat keamanan VPN ditolak. Aktifkan <strong>Set time automatically</strong> di pengaturan tanggal Windows.</p>
                    <h3>4. Restart Aplikasi VPN Client</h3>
                    <p>Putuskan koneksi yang menggantung, tutup penuh aplikasi VPN dari system tray, lalu buka kembali dan coba hubungkan ulang.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika muncul pesan sertifikat kedaluwarsa atau akun terkunci setelah beberapa kali gagal login, hubungi staf IT untuk pembaruan profil VPN.</p>
                ',
            ],
            [
                'title' => 'Microsoft Excel atau Word Not Responding Saat Membuka File Laporan',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Langkah aman menyelamatkan dokumen dan mengatasi aplikasi Office yang tiba-tiba macet atau crash.',
                'views' => 340,
                'tags' => 'excel, word, office, performa',
                'content' => '
                    <p>File laporan berukuran besar dengan banyak rumus atau gambar sering membuat Microsoft Excel maupun Word berhenti merespons sementara.</p>
                    <h3>1. Tunggu Sebentar Sebelum Menutup Paksa</h3>
                    <p>Jika sedang membuka file besar atau menghitung ulang rumus, tunggu 1-2 menit agar proses selesai dan data yang belum tersimpan tidak hilang.</p>
                    <h3>2. Tutup Paksa Melalui Task Manager Jika Benar-Benar Macet</h3>
                    <p>Tekan <strong>Ctrl + Shift + Esc</strong>, pilih Microsoft Excel/Word yang berstatus <em>Not Responding</em>, lalu klik <strong>End Task</strong>.</p>
                    <h3>3. Pulihkan Dokumen dari AutoRecover</h3>
                    <p>Saat aplikasi dibuka kembali, periksa panel <strong>Document Recovery</strong> di sebelah kiri layar untuk menyimpan versi terakhir dokumen Anda.</p>
                    <h3>4. Coba Buka dalam Safe Mode Office</h3>
                    <p>Tahan tombol <strong>Ctrl</strong> sambil mengklik ganda ikon Excel/Word hingga muncul pertanyaan Safe Mode, lalu pilih <strong>Yes</strong> untuk melewati add-in yang bermasalah.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika error muncul pada semua file atau aplikasi meminta aktivasi lisensi ulang, laporkan ke tim IT untuk perbaikan instalasi Office.</p>
                ',
            ],
            [
                'title' => 'Penyimpanan Drive C Penuh: Cara Membersihkan File Aman Tanpa Hapus Data Kerja',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Panduan mengosongkan ruang disk Drive C yang merah penuh agar Windows dan aplikasi kerja tidak macet.',
                'views' => 390,
                'tags' => 'storage, drive c, windows, performa',
                'content' => '
                    <p>Drive C yang hampir penuh (berwarna merah di File Explorer) membuat komputer sangat lambat, gagal menyimpan file, dan gagal memperbarui aplikasi.</p>
                    <h3>1. Kosongkan Recycle Bin</h3>
                    <p>Klik kanan ikon <strong>Recycle Bin</strong> di desktop lalu pilih <strong>Empty Recycle Bin</strong> jika yakin file di dalamnya sudah tidak diperlukan.</p>
                    <h3>2. Hapus File Sementara via Disk Cleanup</h3>
                    <p>Buka Start Menu, ketik <strong>Disk Cleanup</strong>, pilih drive <strong>C:</strong>, centang <em>Temporary files</em>, <em>Downloaded Program Files</em>, dan <em>Thumbnails</em>, lalu klik OK.</p>
                    <h3>3. Pindahkan File Besar dari Folder Downloads</h3>
                    <p>Periksa folder <strong>Downloads</strong> dan <strong>Desktop</strong>. Pindahkan file PDF, video, atau installer besar yang masih dipakai ke drive D: atau penyimpanan bersama.</p>
                    <h3>4. Jangan Menghapus Folder Windows atau Program Files</h3>
                    <p>Hindari menghapus isi folder <code>C:\Windows</code> atau <code>C:\Program Files</code> secara manual karena dapat merusak sistem operasi.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika ruang kosong masih di bawah 5 GB setelah pembersihan, hubungi staf IT untuk pengecekan ukuran log sistem atau penambahan kapasitas disk.</p>
                ',
            ],
            [
                'title' => 'Webcam atau Kamera Laptop Tidak Terdeteksi Saat Rapat Online',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Solusi mengatasi layar kamera hitam atau pesan No Camera Found pada laptop dan webcam USB.',
                'views' => 215,
                'tags' => 'webcam, kamera, zoom, perangkat',
                'content' => '
                    <p>Kamera yang tidak muncul saat telekonferensi atau rapat daring sering kali hanya tertutup penutup fisik atau terblokir pengaturan privasi Windows.</p>
                    <h3>1. Periksa Penutup Kamera Fisik (Privacy Shutter)</h3>
                    <p>Banyak laptop kerja memiliki penggeser kecil di atas lensa kamera atau tombol pintas kamera di baris atas keyboard (ikon kamera dicoret). Pastikan penutupnya terbuka.</p>
                    <h3>2. Aktifkan Izin Kamera di Pengaturan Windows</h3>
                    <p>Buka <strong>Settings &gt; Privacy &amp; security &gt; Camera</strong>, lalu pastikan akses kamera utama dan akses untuk aplikasi meeting/browser dalam kondisi aktif.</p>
                    <h3>3. Tutup Aplikasi Lain yang Sedang Memakai Kamera</h3>
                    <p>Kamera hanya bisa dipakai satu aplikasi dalam satu waktu. Tutup tab browser atau aplikasi lain yang masih membuka kamera.</p>
                    <h3>4. Cek Koneksi Webcam Eksternal</h3>
                    <p>Jika memakai webcam USB tambahan, cabut dan pindahkan ke port USB lain yang langsung terhubung ke komputer (hindari USB hub tanpa daya).</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika kamera tidak muncul di aplikasi Camera bawaan Windows dengan kode error <code>0xA00F4244</code>, hubungi tim IT untuk pemeriksaan driver atau perangkat.</p>
                ',
            ],
            [
                'title' => 'Smart Card Reader atau Pad Tanda Tangan Elektronik Tidak Terbaca di Loket',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Langkah pemeriksaan cepat perangkat card reader dan signature pad USB di meja administrasi atau loket layanan.',
                'views' => 195,
                'tags' => 'card reader, usb, loket, perangkat',
                'content' => '
                    <p>Perangkat pembaca kartu pintar atau pad tanda tangan elektronik di loket yang tidak merespons dapat mengganggu antrean pelayanan.</p>
                    <h3>1. Pastikan Kabel USB Terpasang Langsung ke CPU</h3>
                    <p>Colokkan kabel perangkat langsung ke port USB belakang CPU, bukan melalui sambungan hub panjang yang rentan kekurangan daya.</p>
                    <h3>2. Periksa Lampu Indikator Perangkat</h3>
                    <p>Amati lampu status pada reader atau pad. Jika berkedip terus atau mati total, pindahkan ke port USB lain yang berfungsi.</p>
                    <h3>3. Restart Aplikasi Layanan atau Service Pendukung</h3>
                    <p>Tutup aplikasi loket/browser sepenuhnya, cabut perangkat selama 5 detik, pasang kembali hingga terdengar bunyi deteksi Windows, lalu buka ulang aplikasi.</p>
                    <h3>4. Bersihkan Permukaan Kontak Kartu atau Layar Pad</h3>
                    <p>Pastikan chip kartu bersih dari kotoran dan masukkan kartu dengan posisi yang benar hingga menyentuh dasar slot.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika perangkat tetap berstatus tanda seru kuning di Device Manager atau tidak ada respons sama sekali, segera hubungi staf IT untuk penggantian unit atau driver.</p>
                ',
            ],
            [
                'title' => 'Printer Laserjet Mengeluarkan Bunyi Berdecit atau Bau Hangus',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Tindakan darurat saat printer laser mengeluarkan suara gesekan keras atau bau panas dari unit pemanas (fuser).',
                'views' => 175,
                'tags' => 'printer, laserjet, fuser, hardware',
                'content' => '
                    <p>Printer laser menggunakan pemanas (fuser) bersuhu tinggi untuk merekatkan bubuk toner ke kertas. Jika terdengar bunyi berdecit keras atau tercium bau hangus, segera hentikan pencetakan.</p>
                    <h3>1. Matikan Printer dan Cabut Kabel Listrik</h3>
                    <p>Tekan tombol power ke posisi mati dan cabut kabel listrik dari stopkontak untuk mencegah kerusakan lebih lanjut atau risiko korsleting.</p>
                    <h3>2. Biarkan Printer Mendingin Minimal 15 Menit</h3>
                    <p>Jangan langsung menyentuh bagian dalam printer atau area fuser karena suhunya sangat panas dan dapat melukai tangan.</p>
                    <h3>3. Periksa Apakah Ada Kertas, Klip, atau Staples Tersangkut</h3>
                    <p>Setelah dingin, buka penutup belakang dan area toner. Periksa apakah ada kertas terlipat, klip kertas, atau isi staples yang ikut masuk ke roller.</p>
                    <h3>4. Jangan Memaksa Mencetak Ulang</h3>
                    <p>Jika bunyi kasar tetap muncul saat printer dinyalakan tanpa mencetak, hentikan penggunaan agar film fuser atau gir penggerak tidak patah.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Segera laporkan ke tim IT agar unit fuser atau roller diperiksa dan diganti sebelum printer digunakan kembali.</p>
                ',
            ],
            [
                'title' => 'Hasil Cetak Printer Terpotong atau Ukuran Kertas Tidak Sesuai (A4 / F4 / Legal)',
                'category' => 'printer',
                'author' => $staff2,
                'excerpt' => 'Cara menyamakan pengaturan ukuran kertas di Word/Excel, PDF, dan driver printer agar dokumen tidak terpotong.',
                'views' => 260,
                'tags' => 'printer, kertas, page setup',
                'content' => '
                    <p>Dokumen yang terpotong di bagian bawah atau samping biasanya terjadi karena ukuran kertas di aplikasi (misal F4/Folio) berbeda dengan pengaturan di driver printer (Letter/A4).</p>
                    <h3>1. Samakan Ukuran Kertas di Aplikasi (Page Setup)</h3>
                    <p>Di Microsoft Word atau Excel, buka tab <strong>Layout &gt; Size</strong> lalu pilih ukuran kertas yang sesuai (misal <strong>A4</strong> atau <strong>Legal/Folio</strong>).</p>
                    <h3>2. Sesuaikan Ukuran Kertas di Jendela Print</h3>
                    <p>Saat menekan <strong>Ctrl + P</strong>, klik <strong>Printer Properties</strong> atau <strong>Preferences</strong>, lalu pastikan kolom <em>Paper Size</em> memakai ukuran yang sama persis.</p>
                    <h3>3. Gunakan Opsi Fit to Page untuk File PDF</h3>
                    <p>Jika mencetak file PDF atau hasil cetak dari browser, aktifkan opsi <strong>Fit</strong> atau <strong>Shrink oversized pages</strong> agar tepi dokumen tidak terpotong.</p>
                    <h3>4. Rapikan Pembatas Baki Kertas Fisik</h3>
                    <p>Geser penjepit plastik biru/abu-abu di laci kertas printer agar pas dengan lebar dan panjang kertas yang dimasukkan.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika ukuran kertas F4 (215 x 330 mm) belum tersedia di daftar driver printer, hubungi staf IT untuk menambahkan ukuran kertas kustom.</p>
                ',
            ],
            [
                'title' => 'Scanner Printer Multifungsi (All-in-One) Tidak Mau Mengirim Hasil ke Komputer',
                'category' => 'printer',
                'author' => $staff1,
                'excerpt' => 'Panduan mengatasi printer multifungsi yang bisa mencetak tetapi fitur scan tidak terhubung ke komputer.',
                'views' => 210,
                'tags' => 'printer, scanner, multifungsi, driver',
                'content' => '
                    <p>Printer multifungsi (Print-Scan-Copy) kadang tetap bisa mencetak normal namun gagal saat dipakai memindai dokumen ke komputer.</p>
                    <h3>1. Pastikan Kabel USB Terhubung atau IP Printer Sama</h3>
                    <p>Jika memakai koneksi jaringan/WiFi, pastikan komputer dan printer berada di segmen jaringan yang sama dan tidak terputus.</p>
                    <h3>2. Tutup Aplikasi Scan Lain yang Sedang Terbuka</h3>
                    <p>Hanya satu aplikasi yang dapat mengakses modul scanner dalam satu waktu. Tutup aplikasi pemindai yang menggantung.</p>
                    <h3>3. Tes Menggunakan Windows Fax and Scan</h3>
                    <p>Buka Start Menu, cari <strong>Windows Fax and Scan</strong>, klik <strong>New Scan</strong>, lalu pilih nama printer multifungsi Anda.</p>
                    <h3>4. Restart Layanan Windows Image Acquisition (WIA)</h3>
                    <p>Tekan <strong>Windows + R</strong>, ketik <code>services.msc</code>, cari <strong>Windows Image Acquisition (WIA)</strong>, klik kanan lalu pilih <strong>Restart</strong>.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika hanya fitur print yang muncul tetapi driver scanner (WIA/TWAIN) tidak terdeteksi, hubungi staf IT untuk instalasi paket driver lengkap.</p>
                ',
            ],
            [
                'title' => 'Kipas CPU atau Laptop Berisik dan Terasa Sangat Panas (Overheating)',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'Cara mencegah komputer mati mendadak akibat suhu panas berlebih dan sirkulasi udara yang tersumbat debu.',
                'views' => 255,
                'tags' => 'komputer, laptop, overheating, kipas',
                'content' => '
                    <p>Kipas yang berputar sangat kencang disertai bodi yang panas menandakan prosesor bekerja berat atau aliran udara pendingin terhambat.</p>
                    <h3>1. Pastikan Lubang Ventilasi Udara Tidak Tertutup</h3>
                    <p>Untuk laptop, gunakan di atas permukaan meja yang keras dan rata. Jangan meletakkan laptop di atas kain, bantal, atau tumpukan kertas yang menutup lubang udara.</p>
                    <h3>2. Periksa Aplikasi yang Membebani CPU</h3>
                    <p>Tekan <strong>Ctrl + Shift + Esc</strong> untuk membuka Task Manager, lalu urutkan kolom <strong>CPU</strong> dari yang tertinggi untuk melihat program yang macet atau bekerja terus-menerus.</p>
                    <h3>3. Beri Jarak di Belakang Casing CPU</h3>
                    <p>Untuk komputer desktop, pastikan bagian belakang dan samping casing tidak menempel rapat ke dinding sehingga udara panas bisa keluar.</p>
                    <h3>4. Matikan Komputer Sejenak Jika Terlalu Panas</h3>
                    <p>Jika suhu terasa tidak wajar, simpan pekerjaan, matikan komputer selama 10-15 menit, lalu nyalakan kembali.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika kipas berbunyi kasar, berhenti berputar, atau komputer sering mati sendiri, segera hubungi tim IT untuk pembersihan debu internal dan penggantian thermal paste.</p>
                ',
            ],
            [
                'title' => 'Layar Komputer Terbalik atau Miring 90 Derajat (Screen Rotation)',
                'category' => 'komputer-pc',
                'author' => $staff1,
                'excerpt' => 'Tampilan Windows tiba-tiba terbalik atau miring karena salah tekan tombol? Kembalikan dalam hitungan detik.',
                'views' => 285,
                'tags' => 'monitor, windows, display',
                'content' => '
                    <p>Tampilan layar yang tiba-tiba miring atau terbalik 180 derajat umumnya terjadi akibat tombol pintas keyboard tidak sengaja tertekan.</p>
                    <h3>1. Gunakan Pengaturan Display Settings Windows</h3>
                    <p>Klik kanan area kosong di desktop (bila perlu miringkan kepala sebentar), lalu pilih <strong>Display settings</strong>.</p>
                    <h3>2. Ubah Display Orientation ke Landscape</h3>
                    <p>Gulir ke bagian <strong>Scale &amp; layout</strong>, cari menu <strong>Display orientation</strong>, ubah dari <em>Portrait</em> atau <em>Landscape (flipped)</em> menjadi <strong>Landscape</strong>, lalu klik <strong>Keep changes</strong>.</p>
                    <h3>3. Coba Pintasan Keyboard (Khusus Kartu Grafis Intel)</h3>
                    <p>Pada beberapa komputer, menekan <strong>Ctrl + Alt + Panah Atas</strong> akan langsung mengembalikan orientasi layar ke posisi normal.</p>
                    <h3>4. Kunci Orientasi Layar Laptop 2-in-1</h3>
                    <p>Jika memakai laptop lipat/layar sentuh, buka Action Center di pojok kanan bawah dan aktifkan <strong>Rotation lock</strong> agar layar tidak berputar otomatis.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika menu orientasi terkunci atau gambar tetap miring setelah restart, hubungi staf IT untuk pengecekan driver grafis.</p>
                ',
            ],
            [
                'title' => 'Touchpad Laptop Tidak Berfungsi atau Kursor Bergerak Sendiri',
                'category' => 'komputer-pc',
                'author' => $staff2,
                'excerpt' => 'Langkah cepat mengaktifkan kembali touchpad laptop yang terkunci atau menstabilkan kursor yang meloncat-loncat.',
                'views' => 235,
                'tags' => 'laptop, touchpad, driver',
                'content' => '
                    <p>Touchpad yang tiba-tiba mati sering disebabkan oleh tombol kunci touchpad di keyboard yang tidak sengaja tersentuh.</p>
                    <h3>1. Cek Tombol Pintas Touchpad di Keyboard</h3>
                    <p>Perhatikan tombol <strong>F1 sampai F12</strong> yang memiliki ikon kotak touchpad dicoret. Tekan tombol tersebut (atau kombinasikan dengan tombol <strong>Fn</strong>) untuk mengaktifkannya kembali.</p>
                    <h3>2. Periksa Pengaturan Touchpad Windows</h3>
                    <p>Buka <strong>Settings &gt; Bluetooth &amp; devices &gt; Touchpad</strong>, pastikan sakelar Touchpad dalam posisi <strong>On</strong>.</p>
                    <h3>3. Bersihkan Permukaan Touchpad</h3>
                    <p>Kursor yang bergerak sendiri biasanya disebabkan oleh percikan air, tangan lembap, atau debu di permukaan touchpad. Lap dengan tisu kering atau kain lembut.</p>
                    <h3>4. Gunakan Mouse USB Sementara</h3>
                    <p>Colokkan mouse USB jika pekerjaan mendesak, lalu cek apakah opsi <em>Leave touchpad on when a mouse is connected</em> sudah aktif di pengaturan Windows.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika touchpad tetap mati setelah restart dan driver tidak muncul di Device Manager, hubungi tim IT untuk perbaikan atau penggantian driver.</p>
                ',
            ],
            [
                'title' => 'Sinyal WiFi Lemah atau Sering Putus di Ruangan Ujung Gedung',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Tips memaksimalkan penerimaan sinyal WiFi dan mengenali titik akses terdekat di area kerja.',
                'views' => 240,
                'tags' => 'wifi, sinyal, access point',
                'content' => '
                    <p>Sinyal WiFi yang hanya 1 bar membuat koneksi lambat dan sering terputus karena terhalang dinding beton atau jarak dari Access Point.</p>
                    <h3>1. Pilih Nama WiFi (SSID) Ruangan Terdekat</h3>
                    <p>Pastikan laptop tidak masih menempel pada pemancar WiFi dari lantai atau gedung lain. Putuskan koneksi lalu sambungkan ulang agar perangkat menangkap pemancar terdekat.</p>
                    <h3>2. Hindari Penghalang Logam di Sekitar Laptop</h3>
                    <p>Lemari arsip besi, sekat logam, atau posisi laptop di bawah meja besi dapat melemahkan sinyal WiFi secara drastis.</p>
                    <h3>3. Matikan dan Nyalakan Ulang WiFi Laptop</h3>
                    <p>Klik ikon jaringan di pojok kanan bawah, matikan WiFi selama 5 detik lalu nyalakan lagi untuk menyegarkan pemilihan kanal sinyal.</p>
                    <h3>4. Gunakan Kabel LAN Jika Tersedia Port Jaringan</h3>
                    <p>Untuk komputer meja atau perangkat kerja tetap di ruangan dengan sinyal lemah, koneksi kabel LAN jauh lebih stabil dibanding WiFi.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika di ruangan tersebut sinyal selalu di bawah 2 bar bagi semua staf, laporkan ke tim IT agar dilakukan survei penempatan Access Point tambahan.</p>
                ',
            ],
            [
                'title' => 'Tidak Bisa Login ke Portal WiFi (Captive Portal Tidak Muncul)',
                'category' => 'jaringan',
                'author' => $staff2,
                'excerpt' => 'Cara memunculkan halaman login WiFi tamu atau staf ketika browser gagal mengarahkan otomatis.',
                'views' => 190,
                'tags' => 'wifi, captive portal, browser',
                'content' => '
                    <p>Beberapa jaringan WiFi meminta login di browser setelah terhubung. Namun halaman login tersebut kadang tidak muncul otomatis karena cache HTTPS.</p>
                    <h3>1. Buka Situs Non-HTTPS di Browser</h3>
                    <p>Ketik alamat <code>http://neverssl.com</code> atau <code>http://detectportal.firefox.com</code> di address bar browser agar sistem jaringan bisa mengalihkan Anda ke halaman login.</p>
                    <h3>2. Putuskan dan Lupakan Jaringan (Forget Network)</h3>
                    <p>Klik kanan nama WiFi di daftar jaringan Windows, pilih <strong>Forget</strong>, lalu hubungkan kembali dari awal.</p>
                    <h3>3. Matikan Sementara VPN atau DNS Pribadi</h3>
                    <p>DNS kustom (DNS over HTTPS) di browser atau aplikasi VPN dapat memblokir munculnya portal login WiFi. Matikan sementara hingga login berhasil.</p>
                    <h3>4. Coba Gunakan Mode Incognito / Private Window</h3>
                    <p>Buka jendela penyamaran (<strong>Ctrl + Shift + N</strong>) lalu akses halaman portal atau coba browser lain.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika halaman login tetap tidak terbuka atau username/password WiFi ditolak, hubungi tim IT untuk pengecekan akun hotspot.</p>
                ',
            ],
            [
                'title' => 'Akses Internet Lambat Hanya di Satu Komputer (Komputer Lain Normal)',
                'category' => 'jaringan',
                'author' => $staff1,
                'excerpt' => 'Langkah mendiagnosis komputer yang koneksinya terasa sangat lambat sendirian dibanding rekan satu ruangan.',
                'views' => 275,
                'tags' => 'jaringan, internet, windows, performa',
                'content' => '
                    <p>Jika komputer rekan di sebelah Anda lancar tetapi komputer Anda sangat lambat membuka halaman web, penyebabnya hampir pasti ada di perangkat atau kabel komputer tersebut.</p>
                    <h3>1. Cek Pemakaian Jaringan di Task Manager</h3>
                    <p>Tekan <strong>Ctrl + Shift + Esc</strong>, buka tab <strong>Processes</strong>, lalu klik header kolom <strong>Network</strong> untuk melihat aplikasi mana yang sedang menyedot bandwidth (misal Windows Update atau sinkronisasi cloud).</p>
                    <h3>2. Periksa Kabel LAN atau Ubah Posisi Receiver WiFi</h3>
                    <p>Pastikan kabel LAN terpasang klik dengan sempurna. Kabel yang setengah longgar dapat menurunkan kecepatan dari 1000 Mbps menjadi 10 Mbps.</p>
                    <h3>3. Bersihkan Ekstensi Browser yang Mencurigakan</h3>
                    <p>Buka menu Extensions di Chrome/Edge, lalu hapus ekstensi yang tidak dikenal atau tidak pernah Anda pasang.</p>
                    <h3>4. Flush DNS Cache Windows</h3>
                    <p>Buka Command Prompt, ketik <code>ipconfig /flushdns</code> lalu tekan Enter, kemudian restart browser Anda.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika kecepatan tetap sangat lambat setelah pengecekan di atas, laporkan ke staf IT untuk pemeriksaan kabel LAN atau pemindaian malware.</p>
                ',
            ],
            [
                'title' => 'Windows Update Macet atau Stuck di Layar Restart Terus-menerus',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Panduan aman menangani proses pembaruan Windows yang berhenti lama di persentase tertentu.',
                'views' => 220,
                'tags' => 'windows, update, boot',
                'content' => '
                    <p>Layar bertuliskan "Working on updates" atau "Getting Windows ready" memang terkadang memakan waktu lebih lama, namun perlu ditangani dengan hati-hati agar sistem tidak rusak.</p>
                    <h3>1. Tunggu Minimal 20-30 Menit Jika Indikator Disk Berkedip</h3>
                    <p>Perhatikan lampu LED indikator harddisk di CPU/laptop. Jika masih berkedip dan titik animasi berputar, artinya proses penulisan sistem masih berjalan — jangan dimatikan paksa dulu.</p>
                    <h3>2. Lepaskan Perangkat USB yang Tidak Perlu</h3>
                    <p>Cabut flashdisk, harddisk eksternal, atau printer sementara karena beberapa driver USB dapat menghambat proses restart pembaruan Windows.</p>
                    <h3>3. Pastikan Charger Laptop Terpasang</h3>
                    <p>Jangan biarkan baterai laptop habis di tengah proses pembaruan sistem karena berisiko membuat Windows gagal booting.</p>
                    <h3>4. Lakukan Hard Restart Hanya Jika Benar-Benar Beku &gt; 1 Jam</h3>
                    <p>Jika animasi berhenti total lebih dari 1 jam, tahan tombol power selama 10 detik hingga mati, tunggu 10 detik, lalu nyalakan lagi agar Windows memulihkan pembaruan secara otomatis.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika komputer terus berputar kembali ke layar pembaruan (boot loop) atau muncul pesan gagal masuk desktop, segera hubungi staf IT.</p>
                ',
            ],
            [
                'title' => 'Aplikasi Kantor Muncul Error VCRUNTIME140.dll is Missing',
                'category' => 'software-sistem-operasi',
                'author' => $staff1,
                'excerpt' => 'Penjelasan dan penanganan error file DLL hilang saat membuka aplikasi kerja di Windows.',
                'views' => 180,
                'tags' => 'windows, dll, aplikasi',
                'content' => '
                    <p>Pesan error <code>VCRUNTIME140.dll was not found</code> atau <code>MSVCP140.dll is missing</code> terjadi karena komponen Microsoft Visual C++ Redistributable belum terpasang atau rusak.</p>
                    <h3>1. Jangan Mengunduh File DLL Satuan dari Situs Acak</h3>
                    <p>Mengunduh file <code>.dll</code> dari situs tidak resmi sangat berisiko membawa virus atau versi file yang tidak cocok dengan Windows Anda.</p>
                    <h3>2. Restart Komputer Terlebih Dahulu</h3>
                    <p>Jika error muncul tepat setelah instalasi atau pembaruan aplikasi, lakukan restart agar pendaftaran komponen sistem selesai.</p>
                    <h3>3. Periksa Antivirus (Karantina File)</h3>
                    <p>Kadang antivirus mengkarantina file program secara keliru. Jangan mematikan antivirus sendiri, catat nama aplikasi dan file yang dilaporkan.</p>
                    <h3>4. Siapkan Nama Aplikasi yang Bermasalah</h3>
                    <p>Catat pesan error lengkap (misal 32-bit atau 64-bit) agar tim IT bisa langsung memasang paket resmi <em>Visual C++ Redistributable</em>.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Segera ajukan permintaan ke helpdesk IT karena instalasi paket runtime resmi memerlukan hak akses Administrator.</p>
                ',
            ],
            [
                'title' => 'Browser Google Chrome atau Edge Berat dan Memakan RAM Terlalu Besar',
                'category' => 'software-sistem-operasi',
                'author' => $staff2,
                'excerpt' => 'Cara membuat browser lebih ringan dan menghemat RAM saat membuka banyak tab aplikasi web.',
                'views' => 265,
                'tags' => 'browser, chrome, ram, performa',
                'content' => '
                    <p>Membuka puluhan tab sekaligus di Google Chrome atau Microsoft Edge dapat menghabiskan memori RAM komputer kantor sehingga aplikasi lain ikut melambat.</p>
                    <h3>1. Tutup Tab yang Sudah Tidak Dipakai</h3>
                    <p>Biasakan menutup tab lama dan gunakan fitur <strong>Bookmark (Ctrl + D)</strong> untuk menyimpan halaman yang akan dibuka nanti.</p>
                    <h3>2. Aktifkan Fitur Memory Saver / Sleeping Tabs</h3>
                    <p>Di Chrome buka <strong>Settings &gt; Performance</strong> dan aktifkan <strong>Memory Saver</strong>. Di Edge aktifkan <strong>Save resources with sleeping tabs</strong> agar tab yang menganggur tidak memakan RAM.</p>
                    <h3>3. Nonaktifkan Ekstensi yang Tidak Penting</h3>
                    <p>Buka menu <strong>Extensions</strong>, matikan atau hapus ekstensi yang jarang dipakai karena setiap ekstensi berjalan di memori secara terus-menerus.</p>
                    <h3>4. Gunakan Task Manager Bawaan Browser</h3>
                    <p>Tekan <strong>Shift + Esc</strong> di dalam Chrome/Edge untuk melihat tab atau ekstensi mana yang memakai memori paling besar, lalu klik <strong>End process</strong>.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika komputer tetap terasa sangat lambat meski hanya membuka 2-3 tab, hubungi staf IT untuk evaluasi kapasitas RAM atau pembersihan sistem.</p>
                ',
            ],
            [
                'title' => 'Telepon IP / PABX Meja Tidak Ada Nada Sambung atau Tidak Bisa Menelepon',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Pemeriksaan awal kabel gagang, kabel jaringan, dan daya listrik pesawat telepon internal unit kerja.',
                'views' => 205,
                'tags' => 'telepon, pabx, voip, kabel',
                'content' => '
                    <p>Telepon ekstensi ruangan yang mati atau tidak mengeluarkan nada sambung bisa mengganggu koordinasi antar unit layanan.</p>
                    <h3>1. Periksa Layar dan Lampu Indikator Pesawat Telepon</h3>
                    <p>Jika layar telepon IP mati total, pastikan kabel adaptor daya atau kabel jaringan PoE di bagian belakang pesawat terpasang rapat.</p>
                    <h3>2. Cek Kabel Spiral Gagang Telepon</h3>
                    <p>Jika nada sambung tidak terdengar di gagang tetapi mode <em>Speakerphone</em> berbunyi, periksa kabel spiral yang menghubungkan gagang ke port <strong>Handset</strong> (bukan port Headset).</p>
                    <h3>3. Pastikan Gagang Telepon Tidak Mengganjal</h3>
                    <p>Pastikan posisi gagang diletakkan pas di dudukannya sehingga tombol pengait (hook switch) tidak tersangkut setengah turun.</p>
                    <h3>4. Restart Telepon IP (Cabut Kabel Daya 10 Detik)</h3>
                    <p>Untuk telepon IP (VoIP), cabut kabel power atau kabel LAN yang masuk ke port bertanda <strong>LAN/SW</strong> selama 10 detik lalu pasang kembali hingga telepon selesai booting.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika layar muncul tulisan <em>No Service</em>, <em>Registering</em> terus-menerus, atau kabel jaringan ke dinding rusak, segera laporkan ke tim IT beserta nomor ekstensi ruangan.</p>
                ',
            ],
            [
                'title' => 'Mesin Antrean atau Layar TV Display Poliklinik Tidak Menampilkan Nomor',
                'category' => 'perangkat-lainnya',
                'author' => $staff2,
                'excerpt' => 'Langkah cepat mengecek sumber HDMI TV, mini PC display, dan koneksi jaringan papan antrean.',
                'views' => 230,
                'tags' => 'tv display, antrean, hdmi, perangkat',
                'content' => '
                    <p>Layar TV display antrean yang tiba-tiba hitam atau menampilkan pesan "No Signal" umumnya disebabkan sumber input TV berubah atau mini PC di belakang TV dalam keadaan mati.</p>
                    <h3>1. Cek Lampu Daya TV dan Mini PC Display</h3>
                    <p>Pastikan TV dalam posisi menyala (bukan standby merah) dan kotak mini PC atau STB di belakang/bawah TV juga menyala lampu indikatornya.</p>
                    <h3>2. Periksa Sumber Input HDMI pada Remote TV</h3>
                    <p>Tekan tombol <strong>Source / Input</strong> di remote TV, lalu pastikan terpilih ke port <strong>HDMI 1</strong> atau <strong>HDMI 2</strong> tempat kabel dari mini PC terhubung.</p>
                    <h3>3. Pastikan Kabel HDMI Terpasang Rapat</h3>
                    <p>Periksa kedua ujung kabel HDMI (di TV dan di mini PC) tidak kendor akibat getaran atau pembersihan ruangan.</p>
                    <h3>4. Cek Koneksi Jaringan Mini PC</h3>
                    <p>Jika layar TV tampil tetapi nomor antrean tidak bergerak atau halaman browser error, pastikan kabel LAN mini PC terhubung dengan baik.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika mini PC tidak mau menyala atau aplikasi display antrean meminta login ulang, segera hubungi staf IT agar layanan loket tetap lancar.</p>
                ',
            ],
            [
                'title' => 'Monitor Tambahan (Dual Monitor) Tidak Terdeteksi di Komputer Kerja',
                'category' => 'perangkat-lainnya',
                'author' => $staff1,
                'excerpt' => 'Panduan mengatur dua layar monitor agar tampil rapi dengan mode Extend atau Duplicate di Windows.',
                'views' => 185,
                'tags' => 'monitor, dual monitor, display, kabel',
                'content' => '
                    <p>Penggunaan dua layar sangat membantu pekerjaan administrasi atau pemantauan sistem, namun monitor kedua kadang gagal terdeteksi oleh Windows.</p>
                    <h3>1. Cek Daya dan Input Monitor Kedua</h3>
                    <p>Pastikan kabel power monitor kedua menyala dan tombol input/source di monitor sudah diarahkan ke port kabel yang dipakai (HDMI, DisplayPort, atau VGA).</p>
                    <h3>2. Tekan Tombol Pintas Windows + P</h3>
                    <p>Tekan <strong>Windows + P</strong> pada keyboard, lalu pilih <strong>Extend</strong> (layar terpisah luas) atau <strong>Duplicate</strong> (tampilan sama). Jangan pilih <em>PC screen only</em>.</p>
                    <h3>3. Klik Tombol Detect di Display Settings</h3>
                    <p>Klik kanan desktop &gt; <strong>Display settings</strong> &gt; gulir ke bawah ke bagian <strong>Multiple displays</strong> lalu klik tombol <strong>Detect</strong>.</p>
                    <h3>4. Pastikan Kabel Terpasang di Port GPU (Jika Ada VGA Tambahan)</h3>
                    <p>Pada CPU yang memiliki kartu grafis terpisah, pastikan kedua monitor dicolokkan ke deretan port bagian bawah (GPU), bukan dicampur dengan port motherboard.</p>
                    <h3>5. Kapan Harus Menghubungi IT</h3>
                    <p>Jika monitor kedua tetap tidak muncul setelah kabel dicek, kemungkinan diperlukan konverter aktif (misal HDMI ke VGA) atau pengecekan driver oleh tim IT.</p>
                ',
            ],
        ];

        foreach ($articles as $data) {
            $category = $categories->firstWhere('slug', $data['category']);
            if (! $category) {
                continue;
            }

            $article = Article::firstOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $category->id,
                    'user_id' => $data['author']->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => trim($data['content']),
                    'status' => Article::STATUS_PUBLISHED,
                    'views_count' => $data['views'],
                    'created_at' => now()->subDays(rand(1, 30))->subHours(rand(0, 23)),
                ]
            );

            if (! empty($data['tags'])) {
                $tagIds = collect(explode(',', $data['tags']))
                    ->map(fn (string $name) => trim($name))
                    ->filter()
                    ->map(fn (string $name) => Tag::firstOrCreate(
                        ['slug' => Str::slug($name)],
                        ['name' => $name]
                    )->id);

                $article->tags()->sync($tagIds);
            }

            if ($article->wasRecentlyCreated) {
                $sessionCount = rand(3, 8);
                for ($s = 0; $s < $sessionCount; $s++) {
                    ArticleRating::create([
                        'article_id' => $article->id,
                        'session_id' => md5($article->id . $s . random_int(1, 9999)),
                        'helpful' => rand(0, 9) > 1,
                        'created_at' => $article->created_at->addDays(rand(0, 3)),
                    ]);
                }
            }
        }
    }
}
