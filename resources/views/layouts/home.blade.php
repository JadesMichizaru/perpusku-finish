<!--Section: Hero Block-->
<section id="hero" class="hero-section">
  <div class="hero-content">
    <h1 class="hero-title">Selamat Datang di <span class="text"></span></h1>
    <p class="hero-subtitle">
      Perpustakaan adalah rumah kedua bagi mereka yang mengerti bahwa setiap buku adalah tiket menuju petualangan baru.
    </p>
    <a href="#!" class="hero-btn">Jelajahi Sekarang <i class="fas fa-arrow-right ms-2"></i></a>
  </div>
  </section>

  <section id="about" class="about-section" data-aos="fade-down" data-aos-duration="1000">
    <div class="about-content">
      <img src="{{ Vite::asset('resources/assets/img/about-img.jpg') }}">
      <div class="about-title">
        <h1>About Us</h1>
        <p>
          Kami percaya setiap cerita, setiap fakta, dan setiap ide memiliki kekuatan untuk mengubah hidup. Itulah mengapa kami menyediakan koleksi yang beragam, dari karya klasik hingga publikasi terbaru,
          yang dapat diakses oleh semua orang. Lebih dari sekadar tempat membaca, kami adalah pusat di mana ide-ide bertemu, wawasan dibagikan, dan potensi tak terbatas ditemukan.
          <br>
          <br>
          Kami adalah jembatan menuju dunia pengetahuan. Didirikan dengan satu tujuan: untuk membuka pintu bagi siapa saja yang ingin belajar, tumbuh, dan terhubung. Di sini, kami tidak hanya mengoleksi buku, tetapi juga membangun komunitas.

          <br>
          <br>
          Bergabunglah dengan kami dan mulailah petualangan pengetahuan Anda.
        </p>
      </div>
    </div>
  </section>

  <!-- Section: Books -->
  <section id="books" data-aos="fade-up" data-aos-duration="1000" class="books-section py-5" style="background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%); border-radius: 24px; margin: 48px 0; box-shadow: 0 4px 24px 0 rgba(31, 38, 135, 0.08);">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold" style="font-size:2.4rem; color:#3a3a3a; letter-spacing:0.04em;">Koleksi Buku</h2>
        <p class="text-muted" style="font-size:1.1rem;">Temukan berbagai buku menarik di perpustakaan kami</p>
      </div>
      <div class="row justify-content-center g-4">
        @foreach($books->take(5) as $book)
        <div class="col-md-4 col-sm-6">
          <div class="card h-100 shadow-sm border-0" style="border-radius:18px;">
            @if($book->cover)
            <img src="{{ Vite::asset('resources/' . $book->cover) }}" class="card-img-top" alt="{{ $book->title }}" style="height:260px; object-fit:cover; border-radius:18px 18px 0 0;">
            @else
            <img src="{{ Vite::asset('resources/assets/img/about-img.jpg') }}" class="card-img-top" alt="Default Cover" style="height:260px; object-fit:cover; border-radius:18px 18px 0 0;">
            @endif
            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold">{{ $book->title }}</h5>
              <p class="card-text text-muted flex-grow-1">
                {{ $book->description ?? 'Tidak ada deskripsi.' }}
              </p>
              <p class="author">
                Penulis : {{ $book->author }}
              </p>
              @if($book->category)
              <span class="badge bg-info text-dark mb-2" style="width:max-content;">{{ $book->category }}</span>
              @endif
              <a href="{{ url('/login') }}?redirect={{ urlencode('/perpusku') }}" class="btn btn-outline-primary mt-auto" style="border-radius:20px;">Lihat Koleksi</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Section: FAQ -->
  <section id="faq" class="faq-section py-5" style="background: linear-gradient(120deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 24px; margin-bottom: 48px; box-shadow: 0 4px 24px 0 rgba(31, 38, 135, 0.08);">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-down" data-aos-duration="1000">
        <h2 class="fw-bold" style="font-size:2.2rem; color:#3a3a3a; letter-spacing:0.04em;">Frequently Asked Questions</h2>
        <p class="text-muted" style="font-size:1.1rem;">Pertanyaan yang sering diajukan tentang perpustakaan kami</p>
      </div>
      <div class="accordion" id="faqAccordion" style="max-width:800px; margin:auto;">
        <!-- FAQ 1 -->
        <div class="accordion-item" style="border-radius:12px; margin-bottom:12px;" data-aos="fade-down" data-aos-duration="1100">
          <h2 class="accordion-header" id="faqHeadingOne">
            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne" style="border-radius:12px;">
              Bagaimana cara meminjam buku di perpustakaan?
            </button>
          </h2>
          <div id="faqCollapseOne" class="accordion-collapse collapse show" aria-labelledby="faqHeadingOne" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Anda dapat meminjam buku dengan mendaftar sebagai anggota, lalu memilih buku yang diinginkan dan mengisi formulir peminjaman di bagian layanan perpustakaan.
            </div>
          </div>
        </div>
        <!-- FAQ 2 -->
        <div class="accordion-item" style="border-radius:12px; margin-bottom:12px;" data-aos="fade-down" data-aos-duration="1200">
          <h2 class="accordion-header" id="faqHeadingTwo">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo" style="border-radius:12px;">
              Berapa lama durasi peminjaman buku?
            </button>
          </h2>
          <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Durasi peminjaman buku adalah 14 hari dan dapat diperpanjang jika tidak ada pemesanan dari anggota lain.
            </div>
          </div>
        </div>
        <!-- FAQ 3 -->
        <div class="accordion-item" style="border-radius:12px; margin-bottom:12px;" data-aos="fade-down" data-aos-duration="1300">
          <h2 class="accordion-header" id="faqHeadingThree">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree" style="border-radius:12px;">
              Apakah tersedia koleksi buku digital?
            </button>
          </h2>
          <div id="faqCollapseThree" class="accordion-collapse collapse" aria-labelledby="faqHeadingThree" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Ya, kami menyediakan koleksi buku digital yang dapat diakses melalui website perpustakaan setelah Anda login sebagai anggota.
            </div>
          </div>
        </div>
        <!-- FAQ 4 -->
        <div class="accordion-item" style="border-radius:12px;" data-aos="fade-down" data-aos-duration="1400">
          <h2 class="accordion-header" id="faqHeadingFour">
            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour" style="border-radius:12px;">
              Bagaimana jika buku yang saya pinjam hilang atau rusak?
            </button>
          </h2>
          <div id="faqCollapseFour" class="accordion-collapse collapse" aria-labelledby="faqHeadingFour" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Jika buku hilang atau rusak, Anda diwajibkan mengganti dengan buku yang sama atau membayar denda sesuai ketentuan perpustakaan.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact-section py-5" style="background: linear-gradient(120deg, #e0e7ef 0%, #f5f7fa 100%); border-radius: 24px; box-shadow: 0 4px 24px 0 rgba(31, 38, 135, 0.08); margin: 48px 0;">
    <div class="container">
      <div class="row align-items-center">
        <!-- Contact Form -->
        <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-right" data-aos-duration="1000">
          <div class="p-4 bg-white rounded-4 shadow-sm">
            <h2 class="fw-bold mb-3" style="color: #637AB9;">Hubungi Kami</h2>
            <p class="mb-4" style="color: #4e5d6c;">Ada pertanyaan, saran, atau ingin mengetahui lebih lanjut tentang layanan kami? Silakan isi formulir di bawah ini.</p>
            <form>
              <div class="mb-3">
                <label for="contactName" class="form-label">Nama</label>
                <input type="text" class="form-control" id="contactName" placeholder="Nama Anda" required>
              </div>
              <div class="mb-3">
                <label for="contactEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="contactEmail" placeholder="email@domain.com" required>
              </div>
              <div class="mb-3">
                <label for="contactMessage" class="form-label">Pesan</label>
                <textarea class="form-control" id="contactMessage" rows="4" placeholder="Tulis pesan Anda di sini..."></textarea>
              </div>
              <button type="submit" class="btn btn-outline-primary">Kirim Pesan</button>
            </form>
          </div>
        </div>
        <!-- Support CS Card -->
        <div class="col-lg-5 d-flex align-items-center justify-content-center" data-aos="fade-left" data-aos-duration="1000">
          <div class="support-cs-card text-center p-4" style="background: linear-gradient(135deg, #637AB9 80%, #ffb347 100%); border-radius: 18px; box-shadow: 0 4px 24px 0 rgba(99, 122, 185, 0.12); color: #fff; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -30px; right: -30px; opacity: 0.08; font-size: 7rem;">
              <i class="bi bi-headset"></i>
            </div>
            <div class="mb-3">
              <i class="bi bi-headset" style="color: #fff; background: #ffb347; border-radius: 50%; padding: 18px 20px; box-shadow: 0 2px 12px 0 rgba(255,179,71,0.18);"></i>
            </div>
            <h4 class="fw-bold mb-2" style="letter-spacing: 1px;">Support Customer Service</h4>
            <p class="mb-3" style="color: #f8f9fa;">Tim CS kami siap membantu Anda setiap hari kerja pukul 08.00 - 16.00 WIB.</p>
            <div class="d-flex flex-column align-items-center gap-2">
              <a href="mailto:support@perpustakaan.com" class="btn btn-light fw-bold" style="color: #637AB9; border-radius: 30px; min-width: 180px;">
                <i class="bi bi-envelope-at"></i> support@perpustakaan.com
              </a>
              <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success fw-bold" style="border-radius: 30px; min-width: 180px;">
                <i class="bi bi-whatsapp"></i> Chat via WhatsApp
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Contact Section -->


