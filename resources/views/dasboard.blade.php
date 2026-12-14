<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Presentasi Laporan PKL - Ahmad Saefud</title>
  <style>
    /* Pengaturan Dasar Halaman */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #ffffff;
      color: #1e293b;
      font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Area Utama Slide */
    main {
      flex: 1;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 36px 28px;
      overflow-y: auto;
    }

    .slide {
      display: none;
      width: 100%;
      max-width: 1050px;
      margin: auto 0;
    }

    .slide.aktif {
      display: block;
    }

    /* Animasi Tulisan Semua Slide Muncul dari Bawah ke Atas */
    @keyframes naikDariBawah {
      0% {
        opacity: 0;
        transform: translateY(36px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .slide.aktif .teks-naik {
      opacity: 0;
      animation: naikDariBawah 0.65s ease-out forwards;
    }

    .slide.aktif .teks-naik-1 {
      animation-delay: 0.05s;
    }

    .slide.aktif .teks-naik-2 {
      animation-delay: 0.16s;
    }

    .slide.aktif .teks-naik-3 {
      animation-delay: 0.27s;
    }

    .slide.aktif .teks-naik-4 {
      animation-delay: 0.38s;
    }

    /* Styling Khusus Halaman Cover */
    .cover {
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: space-between;
      min-height: 75vh;
    }

    .cover h1 {
      font-size: 38px;
      font-weight: 700;
      line-height: 1.4;
      color: #0f172a;
      letter-spacing: 0.5px;
    }

    .cover img {
      width: 240px;
      height: auto;
      margin: 24px 0;
    }

    .cover-footer {
      text-align: center;
    }

    .cover-footer > p {
      font-size: 22px;
      font-weight: 600;
      color: #475569;
      margin-bottom: 12px;
    }

    .identitas {
      display: inline-block;
      text-align: left;
      font-size: 24px;
      line-height: 1.8;
      color: #1e293b;
    }

    .identitas b {
      display: inline-block;
      width: 95px;
      color: #0f172a;
    }

    /* Styling Halaman Materi */
    .materi h2 {
      font-size: 40px;
      font-weight: 700;
      color: #0f172a;
      border-bottom: 2px solid #e2e8f0;
      padding-bottom: 14px;
      margin-bottom: 28px;
    }

    .materi h3 {
      font-size: 28px;
      font-weight: 600;
      color: #1e293b;
      margin: 24px 0 12px 0;
    }

    .materi p, .materi li {
      font-size: 24px;
      line-height: 1.65;
      color: #334155;
      margin-bottom: 14px;
    }

    .materi ul {
      padding-left: 32px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 22px;
      font-size: 23px;
    }

    td, th {
      border-bottom: 1px solid #e2e8f0;
      padding: 18px 14px;
      text-align: left;
    }

    th {
      width: 280px;
      color: #0f172a;
      font-weight: 600;
    }

    td {
      color: #334155;
    }

    /* Styling Khusus Slide 4 (Tools Showcase dengan Background Berbeda Tiap Card) */
    .slide-tools {
      text-align: center;
    }

    .tools-header {
      margin-bottom: 34px;
    }

    .tools-header h2 {
      font-size: 32px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.35;
      border-bottom: none;
      padding-bottom: 0;
      margin-bottom: 6px;
    }

    .tools-header p {
      font-size: 22px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 0;
    }

    .tool-card {
      position: relative;
      overflow: hidden;
      color: #000000;
      border-radius: 10px;
      padding: 36px 44px;
      display: flex;
      align-items: center;
      gap: 44px;
      text-align: left;
      box-shadow: 0 14px 30px rgba(10, 22, 100, 0.25);
      margin-bottom: 24px;
    }

    /* Background berbeda-beda untuk tiap card */
    .tool-card-1 {
      background:
        linear-gradient(120deg, rgba(103, 111, 199, 0.78) 0%, rgba(11, 25, 118, 0.72) 55%, rgba(6, 15, 82, 0.82) 100%),
        url("{{ asset('images/baground.jpeg') }}") center / cover no-repeat;
    }

    .tool-card-2 {
      background:
        linear-gradient(120deg, rgba(45, 52, 69, 0.82) 0%, rgba(30, 41, 59, 0.76) 55%, rgba(15, 23, 42, 0.86) 100%),
        url("{{ asset('images/bghitam.jpeg') }}") center / cover no-repeat;
    }

    .tool-card-3 {
      background:
        linear-gradient(120deg, rgba(162, 136, 203, 0.8) 0%, rgba(88, 28, 135, 0.74) 55%, rgba(59, 7, 100, 0.85) 100%),
        url("{{ asset('images/bgungu.jpeg') }}") center / cover no-repeat;
    }

    .tool-card-4 {
      background:
        linear-gradient(120deg, rgba(0, 115, 255, 0.8) 0%, rgba(37, 157, 147, 0.74) 55%, rgba(6, 75, 70, 0.85) 100%),
        url("{{ asset('images/bgcyan.jpeg') }}") center / cover no-repeat;
        color: black;
    }

    .tool-card-5 {
      background:
        linear-gradient(120deg, rgba(220, 114, 114, 0.8) 0%, rgba(94, 17, 17, 0.74) 55%, rgba(78, 19, 19, 0.85) 100%),
        url("{{ asset('images/bgmerah.jpeg') }}") center / cover no-repeat;
    }

    .tool-card-logo {
      flex: 0 0 230px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .tool-card-logo img {
      max-width: 220px;
      max-height: 220px;
      width: auto;
      height: auto;
      object-fit: contain;
      filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.45));
    }

    .tool-card-body h3 {
      font-size: 30px;
      font-weight: 700;
      color: #ffffff;
      margin: 0 0 16px 0;
    }

    .tool-card-body p {
      font-size: 20px;
      line-height: 1.65;
      color: #e2e8f0;
      margin-bottom: 14px;
    }

    .tool-card-body p:last-child {
      margin-bottom: 0;
    }

    .tool-card-body i {
      font-style: italic;
      color: #ffffff;
    }

    .tools-nav-pills {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-top: 12px;
    }

    .tool-pill {
      font-size: 15px;
      padding: 7px 14px;
      border-radius: 999px;
      background-color: #f1f5f9;
      color: #1e293b;
      border: 1px solid #cbd5e1;
    }

    .tool-pill.aktif-pill {
      background-color: #0d1d82;
      color: #ffffff;
      border-color: #0d1d82;
    }

    @media (max-width: 768px) {
      .tool-card {
        flex-direction: column;
        text-align: center;
        padding: 28px 22px;
        gap: 24px;
      }

      .tool-card-logo {
        flex: none;
      }

      .tool-card-body h3 {
        font-size: 25px;
      }

      .tool-card-body p {
        font-size: 17px;
      }
    }

    /* Navigasi Bawah */
    footer {
      padding: 16px 32px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #f8fafc;
      font-size: 16px;
      color: #64748b;
    }

    button {
      font-family: inherit;
      font-size: 16px;
      font-weight: 600;
      padding: 10px 20px;
      color: #1e293b;
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover:not(:disabled) {
      background-color: #f1f5f9;
    }

    button:disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }
  </style>
</head>
<body>

  <main id="area-slide">
    <!-- SLIDE 1: COVER -->
    <div class="slide slide-1 aktif">
      <div class="cover">
        <div class="teks-naik teks-naik-1">
          <h1>PRESENTASI LAPORAN PRAKTIK KERJA LAPANGAN<br>DI<br>Atrem Project</h1>
        </div>

        <img src="{{ asset('images/SMK.jpeg') }}" alt="Logo SMK TI Bali Global Denpasar" class="teks-naik teks-naik-2">

        <div class="cover-footer teks-naik teks-naik-3">
          <p>Dipersembahkan oleh:</p>
          <div class="identitas">
            <p><b>Nama</b>: Ahmad Saefud</p>
            <p><b>NIS</b>: 7447</p>
            <p><b>Kelas</b>: XI RPL 2</p>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 2: PENDAHULUAN -->
    <div class="slide materi">
      <h2 class="teks-naik teks-naik-1">1. Informasi Umum Perusahaan :</h2>
      <img src="{{ asset('images/atrem.jpeg') }}" alt="Logo Atrem Project" class="teks-naik teks-naik-2" style="max-width: 240px; height: auto; margin-bottom: 16px;">
      <h3 class="teks-naik teks-naik-2">Makna Logo :</h3>
      <p class="teks-naik teks-naik-2">
        Logo perusahaan terinspirasi dari minat pendiri, beliau yang gemar menyusun LEGO. Kegemarannya ini melambangkan pendekatan perusahaan dalam menciptakan produk dan solusi secara bertahap, menyusun elemen-elemen kecil menjadi satu kesatuan. Sedangkan untuk nama Atrem Project sendiri, merupakan nama pendiri perusahaan itu sendiri.
      </p>
      <h3 class="teks-naik teks-naik-3">Visi - Misi Atrem :</h3>
      <div class="teks-naik teks-naik-4">
        <h3>Visi :</h3>
        <ul>
          <li>Menjadi solusi utama dalam digitalisasi usaha, membantu bisnis beradaptasi dengan perubahan zaman melalui penerapan teknologi.</li>
        </ul>
        <h3>Misi :</h3>
        <ul>
          <li>Memberikan layanan digital berkualitas tinggi untuk meningkatkan efisiensi produktivitas bisnis.</li>
          <li>Menyediakan inovasi yang mendukung pertumbuhan usaha kecil dan menengah.</li>
          <li>Dapat menghadirkan pendekatan yang adaptif dan berfokus pada kebutuhan klien.</li>
        </ul>
      </div>
    </div>

    <!-- SLIDE 3: PROFIL PERUSAHAAN -->
    <div class="slide materi">
      <h2 class="teks-naik teks-naik-1">2. Sejarah Perusahaan Atrem</h2>
      <p class="teks-naik teks-naik-2">
        <b>Atrem Project</b> lahir dari perjalanan inspiratif pendirinya, yang pertama kali mengenal dunia pemrograman saat masih duduk di bangku Sekolah Menengah Pertama pada tahun 2014–2015. Ketertarikannya pada fleksibilitas profesi seorang programmer mendorong beliau untuk memilih jurusan Rekayasa Perangkat Lunak (RPL) saat melanjutkan pendidikannya di Sekolah Menengah Kejuruan (SMK). Setelah mengetahui tentang peluang kerja freelance, beliau mendirikan Atrem Project yang bergerak sejak tahun 2018–2019 dengan mengembangkan berbagai proyek digital yang berfokus pada solusi untuk membantu usaha kecil dan menengah dalam proses digitalisasi. Tujuan utama perusahaan adalah menyediakan solusi yang dapat menjawab tantangan bisnis konvensional yang masih dominan pada masa itu.
      </p>
      <table class="teks-naik teks-naik-3">
        <tr>
          <th>Nama Perusahaan</th>
          <td>Atrem Project</td>
        </tr>
        <tr>
          <th>Pemimpin</th>
          <td>IGA. Dwi Permana Merta Yoga, S.Kom</td>
        </tr>
        <tr>
          <th>Bidang Usaha</th>
          <td>Pembuatan website &amp; aplikasi</td>
        </tr>
        <tr>
          <th>Lokasi</th>
          <td>https://maps.app.goo.gl/g1JRQCHCJu3zvYzt6 <br> Dauh Puri Kaja, Kec. Denpasar Utara, Kota Denpasar, Bali</td>
        </tr>
        <tr>
          <th>Website</th>
          <td>https://www.atremproject.com</td>
        </tr>
      </table>
      <p class="teks-naik teks-naik-4" style="margin-top: 20px;">
        <b>Atrem Project:</b> adalah agensi digital mandiri yang berlokasi di Dauh Puri Kaja, Denpasar Utara, dengan fokus utama pada pembuatan website, sistem manajemen usaha, desain UI/UX, serta kursus coding bagi UMKM dan bisnis lokal.
      </p>
    </div>

    <!-- SLIDE 4: TOOLS YANG DIGUNAKAN -->
    <div class="slide slide-tools">
      <div class="tools-header teks-naik teks-naik-1">
        <h2>Tools Yang Saya Gunakan Saat Di</h2>
        <p>Atrem Project</p>
      </div>

      <!-- Card 1 -->
      <div class="tool-card tool-card-1 teks-naik teks-naik-2">
        <div class="tool-card-logo">
          <img src="{{ asset('images/vs.svg') }}" alt="Visual Studio Code">
        </div>
        <div class="tool-card-body">
          <h3>Visual Studio Code</h3>
          <p>
            Visual Studio Code adalah sebuah <i>Code Editor</i> yang populer dan sangat berguna.
          </p>
          <p>
            Komunitasnya juga sangat aktif mengembangkan <i>extension</i> yang membuat <i>software</i> ini dapat menjadi <i>IDE (Integrated Development Environment)</i> kedua para developer.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="tool-card tool-card-2 teks-naik teks-naik-2">
        <div class="tool-card-logo">
          <img src="{{ asset('images/git.png') }}" alt="Git & GitHub">
        </div>
        <div class="tool-card-body">
          <h3>Git &amp; GitHub</h3>
          <p>
            Git dan GitHub digunakan untuk mengelola versi kode program serta berkolaborasi dengan tim.
          </p>
          <p>
            Memudahkan pelacakan perubahan kode, <i>branching</i>, dan penggabungan fitur secara aman.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="tool-card tool-card-3 teks-naik teks-naik-2">
        <div class="tool-card-logo">
          <img src="{{ asset('images/figma.svg') }}" alt="Figma">
        </div>
        <div class="tool-card-body">
          <h3>Figma</h3>
          <p>
            Figma digunakan untuk melihat dan menyelaraskan rancangan desain antarmuka (<i>UI/UX</i>).
          </p>
          <p>
            Membantu proses <i>slicing</i> tampilan agar presisi sesuai kebutuhan desain proyek.
          </p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="tool-card tool-card-4 teks-naik teks-naik-2">
        <div class="tool-card-logo">
          <img src="{{ asset('images/laragon.jpeg') }}" alt="Postman">
        </div>
        <div class="tool-card-body">
          <h3>Laragon</h3>
          <p>
            Laragon adalah aplikasi lingkungan pengembangan lokal (local development environment) gratis yang cepat dan ringan untuk membangun serta menguji website atau aplikasi web secara offline di komputer.
          </p>
        </div>
      </div>

      <div class="tools-header teks-naik teks-naik-1">
        <h2>framework utama Yang Saya Gunakan Saat Di</h2>
        <p>Atrem Project</p>
      </div>
      
      <div class="tool-card tool-card-5 teks-naik teks-naik-2">
        <div class="tool-card-logo">
          <img src="{{ asset('images/laravel.png') }}" alt="Postman">
        </div>
        <div class="tool-card-body">
          <h3>Laravel</h3>
          <p>
            Laravel adalah framework (kerangka kerja) aplikasi web berbasis PHP yang bersifat open-source dan gratis, pertama kali dibuat oleh Taylor Otwell pada tahun 2011. Framework ini membantu developer membangun aplikasi web lebih cepat, rapi, dan terstruktur dengan pola arsitektur MVC (Model–View–Controller).
          </p>
        </div>
      </div>

    </div>

    <div class="slide materi">
        <h2 class="teks-naik teks-naik-1">4. Pembelajaran Yang Didapat</h2>
        <ul>
            <li>
                <h3 class="teks-naik teks-naik-2">Ilmu Pengunaan Framework</h3>
                <p class="teks-naik teks-naik-2">
                    Selama melaksanakan PKL di Atrem Project, saya mendapatkan banyak pengalaman baru pembelajaran yang 
                    belum saya pelajari penggunaan <b>Framework</b>, sesudah PKL di atrem project saya tau cara penggunaan 
                    <b>LARAVEL</b> untuk pembuatan website yang bisa sangat beguna bagi pemula untuk mendalami sebuah 
                    pembuatan website.
                </p>
            </li>

             <li>
                <h3 class="teks-naik teks-naik-2">Kerjasama Antar tim</h3>
                <p class="teks-naik teks-naik-2">
                    Mendapat kesempatan untuk acak dan membuat tim, menguji perfoma diri sendiri dengan <b>Kerjasama</b>, dari 
                    sini tau bahwa dalam dunia kerja, <b>Kerjasama</b> sangat penting dan harus bisa bekerjasama antar tim karena
                    saat didalam dunia kerja kekompaan adalah yang utama.
                </p>
            </li>

             <li>
                <h3 class="teks-naik teks-naik-2">Kecekatan & Response</h3>
                <p class="teks-naik teks-naik-2">
                    Kecekatan dan Response sangat penting karena ada sebuah makna <b>terlambat bangun akan tertinggal kereta
                    </b> yang berarti (<b>Jikalau kita lalai dalam dunia kerja atau kita malas kita akan tertinggal waktu yang
                     berharga.</b>)
                </p>
            </li>

             <li>
                <h3 class="teks-naik teks-naik-2">Niat</h3>
                <p class="teks-naik teks-naik-2">
                    Ada perjuangan juga pasti ada <b>Niat</b>, <b>Niat</b> sangat penting dan ini adalah hal yang paling umum jika tidak ada niat dalam dunia kerja kita sangat kesusahan dalam bekerja dan tertinggal berbagai hal seperti waktu, ilmu, uang, dah bahkan bisa lebih parah yaitu kehilangan pekerjaan. Jadi <b>Niat</b> sangat di butuhkan ketika ingin mendisiplinkan diri, ketika ingin berubah maka butuh <b>Niat</b>.
                </p>
            </li>

             <li>
                <h3 class="teks-naik teks-naik-2">Tata krama</h3>
                <p class="teks-naik teks-naik-2">
                    Tata Krama juga sama pentingnya karena ketika ingin bekerjasama atau ingin menghadapi tamu maka harus memiliki <b>Tata Krama</b> karena kita wajib bersikap sopan terhadap sesama dan adil.
                </p>
            </li>

            
        </ul>
        
    </div>
    
    <!-- SLIDE 5: PENUTUP -->
    <div class="slide materi">
      <h2 class="teks-naik teks-naik-1">4. Kesimpulan &amp; Penutup</h2>
      <h3 class="teks-naik teks-naik-2">Kesimpulan</h3>
      <p class="teks-naik teks-naik-2">
        Jadi banyak hal didalam dunia kerja yang belum di pahami oleh mahasiswa atau pelajar dan harus menghargai waktu, bekerja tidak mudah bahkan ada hal yang sangat sulit untuk dilakukan contohnya perubahan tiba-tiba dengan sekitar, dan lain sebagainya.
        Terkadang orang bilang bekerja sebagai IT itu mudah hanya duduk diam dan mengetik nyatanya tidak, kita harus bahkan harus keluar waktu dan tenaga.
        Bekerja bukan masalah uang tapi tentang keinginan untuk hidup didunia dan tujuan kita selanjutnya.
      </p>
      <h3 class="teks-naik teks-naik-3" style="text-align: center; font-size: 42px; margin-top: 60px; letter-spacing: 1px;">TERIMA KASIH</h3>
    </div>
  </main>

  <!-- TOMBOL NAVIGASI -->
  <footer>
    <span id="info-slide">Slide 1 dari 5</span>
    <div style="display: flex; gap: 10px;">
      <button id="btn-prev" onclick="gantiSlide(-1)">&laquo; Sebelumnya</button>
      <button id="btn-next" onclick="gantiSlide(1)">Selanjutnya &raquo;</button>
    </div>
  </footer>

  <!-- JAVASCRIPT SEDERHANA -->
  <script>
    let slideSekarang = 0;
    const semuaSlide = document.querySelectorAll('.slide');
    const areaSlide = document.getElementById('area-slide');
    const infoSlide = document.getElementById('info-slide');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');

    function tampilkanSlide() {
      for (let i = 0; i < semuaSlide.length; i++) {
        semuaSlide[i].classList.remove('aktif');
      }

      const slideAktif = semuaSlide[slideSekarang];

      const elemenNaik = slideAktif.querySelectorAll('.teks-naik');
      elemenNaik.forEach(el => {
        el.style.animation = 'none';
        void el.offsetWidth;
        el.style.animation = '';
      });

      slideAktif.classList.add('aktif');
      areaSlide.scrollTop = 0;

      infoSlide.innerText = `Slide ${slideSekarang + 1} dari ${semuaSlide.length}`;
      btnPrev.disabled = (slideSekarang === 0);
      btnNext.disabled = (slideSekarang === semuaSlide.length - 1);
    }

    function gantiSlide(arah) {
      slideSekarang += arah;
      tampilkanSlide();
    }

    document.addEventListener('keydown', function(event) {
      if (event.key === 'ArrowRight' && slideSekarang < semuaSlide.length - 1) {
        gantiSlide(1);
      } else if (event.key === 'ArrowLeft' && slideSekarang > 0) {
        gantiSlide(-1);
      }
    });

    tampilkanSlide();
  </script>

</body>
</html>