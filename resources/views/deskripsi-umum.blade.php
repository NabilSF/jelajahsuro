@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #1a120b;">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <div class="text-sm text-gray-400 mb-6">
                <a href="{{ url('/home') }}" class="gold-text hover:underline">Beranda</a> / 
                <span class="text-gray-300">Deskripsi Umum</span>
            </div>
            
            <h1 class="text-4xl font-bold gold-text mb-6">MALAM SATU SURO</h1>
            <p class="text-xl gold-text mb-2">Tradisi, Pusaka, dan Kerbau Bule</p>
            <p class="text-gray-400 mb-6">Keraton Surakarta dalam Alam Republik Indonesia</p>
            <div class="w-24 h-1 gold-bg rounded mb-8"></div>
            
            <div class="prose prose-lg max-w-none">
                <!-- GAMBAR UTAMA -->
                <div class="mb-8 rounded-xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('storage/deskripsi-umum/keraton.jpeg') }}" 
                         alt="Tradisi 1 Suro" 
                         class="w-full h-auto object-cover"
                         onerror="this.src='https://picsum.photos/id/104/800/400'">
                </div>
                
                <!-- BAB I - Deskripsi Umum: Sejarah, Filosofi, dan Makna Kirab 1 Suro -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                        <i class="fas fa-history mr-2"></i> Bab I: Sejarah, Filosofi, dan Makna Kirab 1 Suro
                    </h2>
                    
                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">1.1 Persilangan Tiga Peradaban</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Malam Satu Suro bukan sekadar pergantian tahun dalam kalender Jawa. Ia adalah titik pertemuan tiga arus besar peradaban yang membentuk identitas Jawa selama berabad-abad: tradisi Hindu-Buddha yang mengakar ribuan tahun, ajaran Islam yang datang melalui jalur perdagangan dan dakwah para wali, serta kosmologi Jawa asli yang meresap jauh ke dalam naluri kolektif masyarakat.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Ketiga arus ini tidak pernah benar-benar melebur menjadi satu — mereka bergerak berdampingan, kadang berselisih, kadang saling meminjam. Hasilnya adalah sebuah tradisi yang berlapis-lapis seperti batang pohon beringin tua yang akar-akarnya menjalar ke segala penjuru tanah, kokoh justru karena kompleksitasnya.
                        </p>
                        <div class="mt-4 p-4 rounded-lg" style="background: #ffb60b57; border-left: 3px solid #c9a03d;">
                            <p class="text-gold-300 italic">"Dalam satu malam, tiga dunia hadir sekaligus: dunia roh leluhur, dunia Islam, dan dunia republik modern."</p>
                        </div>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">1.2 Sultan Agung dan Reformasi Kalender Tahun 1633</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Babak paling penting dalam sejarah Satu Suro dimulai pada tahun 1633 Masehi, ketika Sultan Agung Hanyakrakusuma — penguasa Kesultanan Mataram yang paling besar pengaruhnya — mengambil keputusan bersejarah: melebur Kalender Saka Hindu dengan Kalender Komariah (Hijriyah) Islam.
                        </p>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Keputusan ini bukan sekadar administratif. Ini adalah tindakan politik sekaligus spiritual yang dalam. Sultan Agung ingin menyatukan dua komunitas besar rakyatnya — mereka yang masih kuat memegang tradisi Hindu-Buddha, dan mereka yang telah memeluk Islam. Dengan satu kalender bersama, ia membangun jembatan di atas jurang peradaban.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Hasilnya adalah Kalender Jawa — sistem penanggalan unik yang menggabungkan siklus bulan dari Islam, nama-nama hari dari Hindu, dan hitungan pasaran dari Jawa asli. Dalam sistem ini, tahun baru jatuh pada tanggal 1 Sura (Muharam), yang dalam Islam memiliki kesucian tersendiri sebagai bulan pertama Hijriyah, bulan hijrahnya Nabi Muhammad SAW dari Makkah ke Madinah.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">1.3 Asyura: Hari Berkabung yang Menjelma Menjadi Malam Keramat</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Dalam tradisi Islam, 10 Muharam dikenal sebagai hari Asyura — hari bersejarah yang penuh makna. Hadis yang diriwayatkan Abu Qatadah al-Anshari RA menyebutkan sabda Nabi Muhammad SAW: 'Puasa itu menghapuskan dosa setahun yang lalu.' Di tanah Jawa, makna spiritual ini bertemu dengan kepercayaan lokal tentang pergerakan roh-roh leluhur.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Malam Satu Suro dipercaya sebagai saat di mana tirai antara dunia yang hidup dan dunia yang telah pergi menjadi sangat tipis. Roh-roh leluhur, para pendiri dinasti, dan makhluk halus penghuni alam gaib dipercaya bergerak bebas di malam ini. Inilah mengapa malam Satu Suro bukan malam untuk berpesta atau bersorak-sorai — ia adalah malam untuk diam, untuk berpasrah, untuk merenung.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">1.4 Nilai Filosofis: Atita, Atiki, dan Anagata</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Di balik semua ritual dan prosesi, Kirab 1 Suro menyimpan filosofi Jawa yang sangat mendalam tentang waktu dan keberadaan manusia. Kirab pusaka dipahami sebagai ruang refleksi yang menghubungkan tiga dimensi waktu sekaligus: Atita (masa lalu), Atiki (masa kini), dan Anagata (masa depan).
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Pusaka-pusaka yang diarak adalah perwujudan masa lalu — benda-benda yang menyimpan memori kerajaan, doa para pendiri, dan pengorbanan generasi yang telah tiada. Prosesi kirab yang berjalan di malam ini adalah masa kini — manusia hidup yang mewarisi dan menjaga. Dan doa-doa yang dipanjatkan sepanjang malam adalah harapan untuk masa depan — benih keberkahan yang ditabur untuk generasi mendatang.
                        </p>
                    </div>
                </div>

                <!-- VIDEO DOKUMENTASI -->
                <div class="card-bg p-8 rounded-xl mb-8 border border-gold-border" style="border-color: #c9a03d30;">
                    <h3 class="text-2xl font-bold gold-text mb-4">
                        <i class="fas fa-video mr-2"></i> Video Dokumentasi Tradisi 1 Suro
                    </h3>
                    
                    <div class="aspect-w-16 aspect-h-9">
                        <video controls class="w-full rounded-lg shadow-2xl" style="background: #0a0604;">
                            <source src="{{ asset('storage/deskripsi-umum/videosuro.mp4') }}" type="video/mp4">
                            Browser Anda tidak mendukung video tag.
                        </video>
                    </div>
                    
                    <p class="text-sm text-gray-400 mt-3 text-center">*Dokumentasi prosesi tradisi 1 Suro</p>
                </div>

                <!-- BAB II - Upacara Spiritualitas di Masjid Keraton -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                        <i class="fas fa-mosque mr-2"></i> Bab II: Upacara Spiritualitas di Masjid Keraton Sebelum Kirab
                    </h2>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">2.1 Yang Tak Banyak Diketahui: Inti Islami dari Malam Satu Suro</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Di balik kemeriahan visual Kirab Pusaka yang menyedot perhatian ribuan orang, ada sebuah tradisi yang jauh lebih sunyi dan jarang disorot: upacara spiritualitas Islami yang digelar di dalam Masjid Keraton sebelum prosesi kirab dimulai. Tradisi ini adalah Masjid Pujosono — jantung spiritual keraton yang menjadi pusat takarruf dan bertafakur kepada Allah.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Sayangnya, sejauh ini upacara tradisi penyambutan 1 Suro yang agamis ini kurang terpublikasikan kepada masyarakat. Sehingga yang lebih banyak diketahui publik adalah tradisi kirab pusaka yang lebih kasat mata, sementara inti spiritualnya justru tersimpan dalam keheningan masjid yang tertutup.
                        </p>
                        <div class="mt-4 p-4 rounded-lg" style="background: #ffb60b57; border-left: 3px solid #c9a03d;">
                            <p class="text-gold-300 italic">"Tradisi paling Islami dari malam Satu Suro justru yang paling sunyi — doa-doa yang dipanjatkan di masjid keraton, jauh dari sorotan, jauh dari keramaian."</p>
                        </div>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">2.2 Rangkaian Upacara Spiritual di Keraton Kasunanan</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Menurut pihak Keraton Kasunanan Surakarta, ada sekitar lima kegiatan utama yang dilaksanakan selama malam 1 Suro di dalam kompleks keraton, sebelum prosesi kirab digelar kepada khalayak umum:
                        </p>
                        <ul class="list-decimal list-inside text-gray-300 space-y-2 ml-4">
                            <li><strong class="gold-text">Doa bersama</strong> — seluruh keluarga keraton, para abdi dalem, dan kerabat dekat berkumpul di Masjid Pujosono untuk memanjatkan doa memasuki tahun baru.</li>
                            <li><strong class="gold-text">Hajad di Masjid</strong> — sebuah ritual khusus yang dilaksanakan di masjid keraton sebagai bentuk hajat atau permohonan kepada Allah.</li>
                            <li><strong class="gold-text">Semedi atau meditasi</strong> — setelah rangkaian doa di masjid, keluarga keraton menjalani sesi semedi atau meditasi batin.</li>
                            <li><strong class="gold-text">Kirab pusaka</strong> — baru setelah seluruh rangkaian spiritual di dalam keraton selesai, prosesi kirab dimulai tepat tengah malam.</li>
                            <li><strong class="gold-text">Salat Subuh</strong> — seluruh rangkaian malam Satu Suro ditutup dengan salat Subuh berjamaah.</li>
                        </ul>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">2.3 Labuhan: Persembahan ke Empat Penjuru Alam</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Selain upacara di masjid, Keraton Kasunanan Surakarta juga menggelar tradisi Labuhan — persembahan ritual ke tempat-tempat yang dianggap sakral di empat penjuru. Keempat lokasi tersebut adalah Gunung Lawu, Pantai Parang Kusumo, Gunung Merapi, dan Hutan Krendowahono. Keraton juga menggelar labuhan di petilasan Raden Airlangga yang ada di Dlepih, Kabupaten Wonogiri.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Ada pula tradisi Labuhan Kiblat Sekawan — tradisi yang hanya dilaksanakan setiap bulan Sura atas perintah langsung dari Sinuhun PB XIII. Ini adalah ritual pengiriman sesaji ke empat kiblat atau penjuru arah mata angin sebagai simbol permohonan perlindungan dan keselamatan bagi seluruh wilayah.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">2.4 Jamasan Pusaka: Penyucian Sebelum Malam Kirab</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Sebelum pusaka-pusaka diarak di malam 1 Suro, ia terlebih dahulu harus melalui ritual penyucian yang dikenal sebagai jamasan. Ritual ini digelar menjelang malam 1 Suro — biasanya pada hari-hari Selasa Kliwon atau Jumat Kliwon yang dalam kepercayaan Jawa dianggap sebagai hari dengan nilai spiritual tersendiri.
                        </p>
                    </div>
                </div>

                <!-- BAB III - Kirab Pusaka -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                        <i class="fas fa-crown mr-2"></i> Bab III: Kirab Pusaka — Dari Pencucian Kembang Hingga Selesai
                    </h2>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">3.1 Jamasan: Ritual Pencucian dengan Air Bunga dan Minyak</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Prosesi jamasan atau penyucian pusaka adalah pintu masuk dari seluruh rangkaian Kirab 1 Suro. Sebelum sehelai pun pusaka dibawa keluar dari tempat penyimpanannya, ia harus melewati ritual pembersihan yang penuh ketelitian dan kekhidmatan. Perlengkapan yang digunakan dalam jamasan bukan perlengkapan sembarangan. Air bunga — yang terdiri dari campuran melati putih, mawar merah, dan kantil — menjadi medium utama pencucian.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">3.2 Pusaka-Pusaka yang Diarak: Benda Berjiwa Kerajaan</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Dalam kosmologi Jawa, pusaka bukan sekadar benda bersejarah. Ia adalah wadah kekuatan — tempat tinggal roh pelindung, manifestasi doa para pendiri dinasti, dan pengikat perjanjian antara manusia dengan kekuatan yang lebih besar dari dirinya. Jenis pusaka yang disucikan dan diarak dalam Kirab 1 Suro sangat beragam: keris-keris tua berusia ratusan tahun, tombak-tombak pusaka, pedang, wedung, bendera atau pataka, serta kereta pusaka.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">3.3 Lahirnya Kirab: Pesan Presiden, Jawaban Raja</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Kirab Pusaka dalam bentuknya yang paling dikenal sekarang adalah tradisi yang lahir pada sekitar tahun 1973 — berangkat dari pesan Presiden Soeharto yang disampaikan melalui Soedjono Hoemardani kepada Sinuhun Pakubuwono XII. Presiden meminta keraton mengadakan tirakatan (laku batin) demi keselamatan dan keutuhan bangsa.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">3.4 Prosesi Kirab: Dari Tengah Malam Hingga Fajar</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Tepat di saat jarum jam menyentuh tengah malam, prosesi kirab dimulai. Suara lonceng bergema dari Kamandungan — bagian penting di dalam keraton — sebagai pertanda bahwa momen yang paling sakral telah tiba. Barisan kirab terbentuk dengan urutan yang telah ditentukan secara adat. Di paling depan: Kebo Bule beserta pawangnya, yang dipercaya sebagai penunjuk jalan spiritual.
                        </p>
                    </div>
                </div>

                <!-- BAB IV - Kebo Bule -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                        <i class="fas fa-bull mr-2"></i> Bab IV: Kebo Bule — Arak-Arakan Pusaka Hidup dari Keraton
                    </h2>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">4.1 Asal-Usul: Warisan Silsilah dari Mataram</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Di antara semua elemen Kirab Pusaka Satu Suro, tidak ada yang lebih mencuri perhatian — dan lebih memicu perdebatan — daripada Kebo Bule. Kerbau-kerbau berwarna putih kekuningan ini bukan kerbau biasa. Mereka adalah pewaris silsilah panjang yang dapat dilacak hingga ke masa Kerajaan Mataram Islam.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Nama 'Bule' dalam bahasa Jawa berarti 'putih menyimpang dari biasanya' — sebuah keanehan yang dirayakan, bukan dikucilkan. Warna putih mereka — yang secara biologis merupakan kondisi albino atau bulu yang sangat terang — dikaitkan dengan kemurnian, kesucian, dan hubungan dengan alam gaib.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">4.2 Kehidupan Kebo Bule: Kampung Gurawan dan Pasar Gading</h3>
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Mungkin mengejutkan bagi banyak orang: Kebo Bule tidak tinggal di dalam keraton. Mereka hidup di Kampung Gurawan, sebuah kawasan di sebelah Timur Alun-alun Selatan yang sejak lama menjadi tempat tinggal komunitas abdi dalem dan keluarga-keluarga yang memiliki ikatan khusus dengan keraton.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Di sana, Kebo Bule dipelihara dalam kehidupan yang berbeda dari kerbau pada umumnya. Mereka tidak dipekerjakan di sawah, tidak disembelih, dan tidak diperjualbelikan. Perawatan mereka dipercayakan kepada keluarga-keluarga tertentu yang sudah turun-temurun menjadi 'juru kunci' Kebo Bule.
                        </p>
                        <div class="mt-4 p-4 rounded-lg" style="background: #ffb60b57; border-left: 3px solid #c9a03d;">
                            <p class="text-gold-300 italic">"Kalau Kebo Bule sudah mampir ke warung saya, hati saya tenang. Hari itu pasti lancar." — Pedagang Pasar Gading</p>
                        </div>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">4.3 Malam Kirab: Kebo Bule Memimpin Barisan</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Pada malam Satu Suro, peran Kebo Bule berubah secara dramatis. Dari kerbau yang berkeliaran santai di pasar, mereka menjelma menjadi pemimpin prosesi — berjalan paling depan dalam barisan kirab, mendahului pusaka-pusaka keramat, mendahului abdi dalem berpakaian adat, mendahului gamelan yang bergema. Ini bukan kebetulan. Kebo Bule ditempatkan di depan karena dipercaya memiliki kemampuan mendeteksi dan menangkal gangguan dari alam gaib.
                        </p>
                    </div>

                    <div class="card-bg p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-bold gold-text mb-3">4.4 Akhir Kirab: Fajar Menyambut Tahun Baru</h3>
                        <p class="text-gray-300 leading-relaxed">
                            Ketika barisan kirab akhirnya kembali ke gerbang keraton, langit di timur mulai memucat. Kebo Bule berjalan masuk kembali ke tempat mereka, pusaka-pusaka dikembalikan ke tempat penyimpanannya, dan para abdi dalem mempersiapkan diri untuk salat Subuh berjamaah — penutup dari seluruh rangkaian malam Satu Suro. Matahari perlahan terbit di atas kota Surakarta. Tahun baru Jawa telah resmi dimulai.
                        </p>
                        <div class="mt-4 p-4 rounded-lg" style="background: #ffb60b57; border-left: 3px solid #c9a03d;">
                            <p class="text-gold-300 italic">"Di malam Satu Suro, waktu tidak berjalan maju atau mundur. Ia melingkar. Dan dalam lingkaran itulah, kita semua bertemu — yang hidup dan yang telah pergi, yang percaya dan yang ragu, yang berkuasa dan yang lemah."</p>
                        </div>
                    </div>
                </div>

                <!-- Penutup -->
                <div class="text-center text-gray-500 text-sm mt-8 pt-8 border-t" style="border-color: #c9a03d30;">
                    <p>Sumber: Raja di Alam Republik & Antara News</p>
                    <p class="mt-2">✦ Selesai ✦</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection