<?php
include 'function.php';
?>
    <style>
    .product-item .image-holder {
      position: relative;
      overflow: hidden; /* Opsional */
    }
    .seasonal-info-overlay {
      position: absolute;
      top: 253px;
      left: 10px; /* Atau atur sesuai desain badge Anda */
      background-color: rgba(0, 0, 0, 0.75); /* Latar belakang gelap semi-transparan */
      color: white;
      padding: 8px 12px;
      border-radius: 5px;
      z-index: 10; /* Agar di atas gambar */
      text-align: left; /* Atau center jika mau */
      font-size: 0.8em; /* Ukuran dasar untuk konten di dalam overlay */
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    .seasonal-info-overlay.is-active-season {
      /* Styling khusus jika season aktif, misal border warna tertentu */
      /* border-left: 4px solid #FFD700; /* Contoh: garis emas */
    }

    .seasonal-info-overlay.season-ended-badge {
      background-color: rgba(150, 0, 0, 0.8); /* Latar belakang merah gelap untuk season berakhir */
    }
    .seasonal-info-overlay.season-ended-badge .seasonal-main-text {
      font-weight: bold;
      text-transform: uppercase;
    }


    .seasonal-main-text {
      display: block;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 0.9em; /* Sedikit lebih besar untuk teks utama badge */
      margin-bottom: 5px;
      color: #b5b58c; /* Warna emas untuk teks utama */
    }

    .seasonal-standard-badge { /* Untuk fallback badge jika tidak ada tanggal */
        color: #b5b58c; /* Atau warna lain */
    }

    .seasonal-countdown {
      font-size: 0.9em; /* Ukuran font untuk countdown */
      line-height: 1.4;
    }

    .seasonal-countdown .countdown-prefix {
      color: #f0f0f0; /* Warna lebih soft untuk prefix */
      margin-right: 5px;
    }

    .seasonal-countdown .days,
    .seasonal-countdown .hours,
    .seasonal-countdown .minutes,
    .seasonal-countdown .seconds {
      font-weight: bold;
      color: #FFFFFF; 
    }

    .countdown-error,
    .countdown-ended {
      font-weight: bold;
      color: #ffc107; 
    }
    .scent-quiz-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 2rem;
        background: var(--light-color);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid var(--gray-color-400);
    }

    .scent-quiz-screen {
        display: none;
        min-height: 400px;
    }

    .scent-quiz-screen.active {
        display: block;
        animation: scentQuizFadeIn 0.5s ease;
    }

    @keyframes scentQuizFadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .scent-quiz-btn-custom {
        background: var(--primary-color);
        color: var(--black-color);
        border: none;
        padding: 15px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .scent-quiz-btn-custom:hover {
        background: var(--light-dark);
        color: var(--light-color);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .scent-quiz-btn-secondary {
        background: transparent;
        color: var(--gray-color-600);
        border: 2px solid var(--gray-color-500);
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .scent-quiz-btn-secondary:hover {
        background: var(--gray-color-400);
        border-color: var(--gray-color-600);
    }

    .scent-quiz-progress-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .scent-quiz-progress-bar {
        flex: 1;
        height: 8px;
        background: var(--gray-color-400);
        border-radius: 20px;
        overflow: hidden;
        margin-right: 20px;
    }

    .scent-quiz-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        border-radius: 20px;
        transition: width 0.5s ease;
        width: 0%;
    }

    .scent-quiz-progress-text {
        font-weight: 600;
        color: var(--gray-color-600);
        font-size: 14px;
    }

    .scent-quiz-question-title {
        color: var(--black-color);
        font-weight: 600;
        font-size: 1.5rem;
        line-height: 1.4;
    }

    .scent-quiz-answers-grid {
        display: grid;
        gap: 15px;
    }

    .scent-quiz-answer-option {
        background: var(--gray-color-300);
        border: 2px solid transparent;
        border-radius: 15px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: left;
        width: 100%;
        font-family: inherit;
        text-transform: none;
        letter-spacing: normal;
        appearance: none;
    }

    .scent-quiz-answer-option:hover {
        background: var(--gray-color-400);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .scent-quiz-answer-option:focus-visible {
        outline: none;
        box-shadow: 0 0 0 3px var(--primary-color);
        border-color: var(--primary-color);
    }

    .scent-quiz-answer-option.selected {
        background: rgba(220, 198, 157, 0.2);
        border-color: var(--primary-color);
        color: var(--black-color);
    }

    .scent-quiz-answer-text {
        font-weight: 500;
        font-size: 16px;
        margin: 0;
        display: block;
    }

    .scent-quiz-navigation {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .scent-quiz-result-card {
        background: var(--gray-color-300);
        padding: 3rem 2rem;
        border-radius: 20px;
        border: 1px solid var(--gray-color-400);
    }

    .scent-quiz-product-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--primary-color);
    }

    .scent-quiz-result-title {
        color: var(--black-color);
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .scent-quiz-result-description {
        color: var(--gray-color-600);
        font-size: 16px;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .scent-quiz-result-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .scent-quiz-container {
            margin: 1rem;
            padding: 1.5rem;
        }
        
        .scent-quiz-question-title {
            font-size: 1.25rem;
        }
        
        .scent-quiz-result-actions {
            flex-direction: column;
        }
        
        .scent-quiz-btn-custom, .scent-quiz-btn-secondary {
            width: 100%;
            max-width: 250px;
        }
    }
    </style>
<section id="billboard" class="container">
  <div class="swiper main-swiper">
    <div class="swiper-wrapper">
      <div class="position-relative swiper-slide" style="background-image: url(images/banner-image.jpg); background-size: cover; background-repeat: no-repeat; height: 80vh; background-position: center;">
        <div class="banner-content position-absolute top-0 bottom-0 start-0 end-0 d-flex flex-column justify-content-center align-items-start text-start py-5 shadow" style="background-color: rgba(255, 255, 255, 0.85); padding-left: 10%; padding-right: 10%;">
          <h3 style="font-size: calc(1.325rem + 0.9vw);">Lebih dari Sekadar Kenangan, Ini Kisah Anda.</h3> 
          <p class="lead mt-3">Abadikan momen berharga dengan sentuhan personal yang menyentuh jiwa, melalui cahaya, aroma, dan hadiah penuh makna.</p>
          </div>
      </div>
      <div class="position-relative swiper-slide" style="background-image: url(images/banner-image1.jpg); background-size: cover; background-repeat: no-repeat; height: 80vh; background-position: center;">
        <div class="banner-content position-absolute top-0 bottom-0 start-0 end-0 d-flex flex-column justify-content-center align-items-start text-start py-5 shadow" style="background-color: rgba(255, 255, 255, 0.85); padding-left: 10%; padding-right: 10%;">
          <h3 style="font-size: calc(1.325rem + 0.9vw); margin-bottom: 0.5rem;">Wujudkan Kenangan, Abadikan Kisah.</h3>
          <p class="lead" style="margin-top: 0.5rem;">Ciptakan pesan dalam nyala, kenangan dalam aroma, dan hadiah yang tak lekang oleh waktu bersama kami.</p>
        </div> </div>
    <div class="main-slider-pagination position-absolute text-center"></div> </div>
</section>

    <section id="company-services" class="padding-large">
      <div class="container">
        <h4 class="display-4 text-center mb-5">Services</h4>
        <div class="row">
          <div class="col-lg-4 col-md-4 pb-3">
            <div class="icon-box text-left d-flex">
              <span class="icon-box-icon d-flex justify-content-center align-items-center bg-white rounded-circle shadow">
                <svg width="24" height="24" class="memoar-pesan-nyala text-primary">
                  <use xlink:href="#memoar-pesan-nyala">
                </svg>
              </span>
              <div class="icon-box-content ms-3">
                <h5 class="card-title">Pesan dalam Nyala</h5>
                <p style="text-align: justify;">Memungkinkan Anda untuk mempersonalisasi lilin aromaterapi atau lentera eksklusif dengan kutipan, nama, tanggal, atau bahkan siluet yang bermakna.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 pb-3">
            <div class="icon-box text-left d-flex">
              <div class="icon-box-icon d-flex justify-content-center align-items-center bg-white rounded-circle shadow">
                <svg width="24" height="24" class="memoar-memori-aroma text-primary">
                  <use xlink:href="#memoar-memori-aroma">
                </svg>
              </div>
              <div class="icon-box-content ms-3">
                <h5 class="card-title">Memori dan Aroma</h5>
                <p style="text-align: justify;">Membantu Anda menciptakan atau menemukan kembali aroma yang identik dengan momen atau seseorang yang spesial.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-4 pb-3">
            <div class="icon-box text-left d-flex">
              <div class="icon-box-icon d-flex justify-content-center align-items-center bg-white rounded-circle shadow">
                <svg width="24" height="24" class="memoar-hadiah-personal text-primary">
                  <use xlink:href="#memoar-hadiah-personal">
                </svg>
              </div>
              <div class="icon-box-content ms-3">
                <h5 class="card-title">Hadiah yang Personal</h5>
                <p style="text-align: justify;">Memoar berfokus pada penciptaan kado yang menceritakan sebuah kisah.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="image-holder">
              <img src="images/about-us.png" alt="single" class="single-image img-fluid">
            </div>
          </div>
          <div class="about-content col-lg-6 m-auto px-5">
            <h4 class="display-4">Who we are</h4>
            <p style="text-align: justify;">Memoar adalah bisnis inovatif yang menawarkan produk lilin aromaterapi premium dengan pesan tersembunyi yang dapat dikustomisasi oleh pelanggan. Produk ini tidak hanya berfungsi sebagai aromaterapi dan dekorasi, tetapi juga sebagai media penyampaian pesan emosional yang personal dan berkesan. Melalui platform digital interaktif, pelanggan dapat merancang lilin mereka sendiri—memilih aroma hingga bentuk pesan yang diinginkan.</p>
            <a href="#about" class="btn mt-3">About Us</a>
          </div>
        </div>
      </div>
    </section>

    <section class="product-grid padding-large clearfix" id="products">
      <div class="container">
        <h4 class="display-4 text-center">Products</h4>
        <div class="row">
          <div id="filters" class="button-group d-flex flex-wrap gap-4 justify-content-center py-5">
            <a href="#" class="btn text-uppercase is-checked" data-filter=".all">All</a>
            <a href="#" class="btn text-uppercase" data-filter=".seasonal">Seasonal Scent</a>
            <a href="#" class="btn text-uppercase" data-filter=".original">Original Scent</a>
          </div>

          <div class="grid p-0 clearfix">
            <?php
              if (isset($conn)) {
                  echo displayProductsGrid($conn);
              } else {
                  echo "<div class='col-12'><p class='text-center text-danger py-5'>Kesalahan: Koneksi database tidak tersedia untuk menampilkan produk.</p></div>";
              }
            ?>
          </div> </div> </div> </section>

      <section id="testimonials" class="position-relative padding-large pt-0">
        <div class="container">
          <div class="row">
            <div class="offset-md-2 col-md-8">
              <h3 class="text-center mb-5">What our customers says</h3>
              <div class="review-content position-relative">
                <div class="swiper testimonial-swiper">
                  <div class="swiper-wrapper">
                    <div class="swiper-slide text-center d-flex justify-content-center">
                      <div class="review-item">
                        <blockquote class="fs-1 fw-light">“Lilin dari Memoar benar-benar menenangkan! Aromanya lembut dan desainnya sangat cantik. Cocok sekali untuk hadiah ulang tahun sahabat saya.”</blockquote>
                        <div class="author-detail">
                          <div class="name fw-bold text-uppercase pt-2">Nadia Prameswari</div>
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide text-center d-flex justify-content-center">
                      <div class="review-item">
                        <blockquote class="fs-1 fw-light">“Saya pesan lilin custom untuk souvenir pernikahan dan hasilnya luar biasa! Semua tamu memuji aromanya yang elegan dan kemasannya yang premium.”</blockquote>
                        <div class="author-detail">
                          <div class="name fw-bold text-uppercase pt-2">Raka Dwi Putra</div>
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide text-center d-flex justify-content-center">
                      <div class="review-item">
                        <blockquote class="fs-1 fw-light">“Sudah beli beberapa kali dari Memoar dan selalu puas. Wangi favorit saya adalah lavender—bikin tidur lebih nyenyak. Thank you Memoar!”</blockquote>
                        <div class="author-detail">
                          <div class="name fw-bold text-uppercase pt-2">Felicia Tan</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-buttons text-center mt-5">
                <button class="swiper-prev testimonial-arrow-prev me-2">
                  <svg width="41" height="41"><use xlink:href="#arrow-left"></use></svg>
                </button>
                <span>|</span>
                <button class="swiper-next testimonial-arrow-next ms-2">
                  <svg width="41" height="41"><use xlink:href="#arrow-right"></use></svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>


    <section id="our-video">
      <div class="container">
        <div class="video-section d-flex align-items-center justify-content-center" style="background: url(images/video-image.jpg) no-repeat; background-size: cover; height: 60vh;">
          <div class="video-player text-center">
            <a type="button" data-bs-toggle="modal" data-src="https://www.youtube.com/embed/p7J5dEriGDA?si=y0brG5O829PY0sqs" data-bs-target="#myModal" class="play-btn bg-light rounded-circle p-4">
              <svg width="60" height="60"><use xlink:href="#play"></use></svg>
            </a>
          </div>
        </div>
      </div>
    </section>

    <section id="latest-drops" class="padding-large"> <div class="container">
        <div class="display-header d-flex flex-wrap justify-content-between pb-1">
          <h4 class="display-4">Latest Drops</h4>
          <div class="btn-right d-flex flex-wrap align-items-center">
            <div class="swiper-buttons">
              <button class="swiper-prev product-carousel-prev me-1">
                <svg width="41" height="41"><use xlink:href="#angle-left"></use></svg>
              </button>
              <button class="swiper-next product-carousel-next">
                <svg width="41" height="41"><use xlink:href="#angle-right"></use></svg>
              </button>
            </div>
          </div>
        </div>
        <div class="swiper product-swiper"> <div class="swiper-wrapper">
            <?php
              if (isset($conn)) {
                  echo displayLatestDrops($conn, 8);
              } else {
                  echo '<div class="swiper-slide"><p class="text-center text-danger w-100 py-5">Koneksi database tidak ditemukan.</p></div>';
              }
            ?>
          </div>
        </div>
      </div>
    </section>

    <section id="check-your-scent" class="padding-large pt-0">
      <div class="container">
        <div class="display-header d-flex flex-wrap justify-content-between pb-4">
          <h4 class="display-4">Check Your Scent</h4>
        </div>
        <div class="row">
          <!-- Kuis Interaktif Check Your Scent -->
        <div class="col-12">
            <div class="scent-quiz-container">
                <!-- Quiz Start Screen -->
                <div id="quiz-start" class="scent-quiz-screen active">
                    <div class="text-center mb-5">
                        <h3 class="mb-3" style="color: var(--black-color);">Temukan Aroma yang Sesuai dengan Kepribadianmu</h3>
                        <p class="lead" style="color: var(--gray-color-600);">Jawab beberapa pertanyaan untuk mengetahui wangi lilin yang cocok dengan kepribadian unikmu</p>
                    </div>
                    <div class="text-center">
                        <button id="start-quiz-btn" class="scent-quiz-btn-custom">
                            Mulai Kuis
                        </button>
                    </div>
                </div>

                <!-- Quiz Questions -->
                <div id="quiz-questions" class="scent-quiz-screen">
                    <div class="scent-quiz-progress-container mb-4">
                        <div class="scent-quiz-progress-bar">
                            <div id="progress-fill" class="scent-quiz-progress-fill"></div>
                        </div>
                        <span id="question-counter" class="scent-quiz-progress-text">1 / 8</span>
                    </div>

                    <div id="question-container" aria-live="polite">
                        <h4 id="question-text" class="scent-quiz-question-title mb-4" tabindex="-1"></h4>
                        <div id="answers-container" class="scent-quiz-answers-grid">
                            <!-- Answers will be populated here -->
                        </div>
                    </div>

                    <div class="scent-quiz-navigation mt-4">
                        <button id="prev-btn" class="scent-quiz-btn-secondary me-3" style="display: none;">Sebelumnya</button>
                        <button id="next-btn" class="scent-quiz-btn-custom" style="display: none;">Selanjutnya</button>
                    </div>
                </div>

                <!-- Quiz Result -->
                <div id="quiz-result" class="scent-quiz-screen">
                    <div class="result-container text-center">
                        <div class="scent-quiz-result-card">
                            <div class="result-image mb-4">
                                <img id="result-product-image" src="" alt="Product" class="scent-quiz-product-image">
                            </div>
                            <h3 id="result-title" class="scent-quiz-result-title mb-3"></h3>
                            <p id="result-description" class="scent-quiz-result-description mb-4"></p>
                            <div class="scent-quiz-result-actions">
                                <a id="view-product-btn" href="#" class="scent-quiz-btn-custom me-3">Lihat Produk</a>
                                <button id="restart-quiz-btn" class="scent-quiz-btn-secondary">Ulangi Kuis</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
      </div>
    </section>

  <section id="faq" class="bg-light padding-medium" style="background-image: url(images/hero-img.jpg); background-size: cover; background-repeat: no-repeat;">
    <div class="container">
      <div class="faq">
        <div class="row">
          <div class="col-lg-6 col-md-12 title mb-4">
            <h4 class="display-4">Frequently Asked Questions</h4>
            <p>Temukan jawaban atas pertanyaan umum seputar produk dan layanan Memoar</p>
          </div>
          <div class="col-lg-6 col-md-12">
            <div class="accordion" id="faqAccordion">
              <div class="accordion-item mb-3">
                <h5 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Apakah saya bisa memilih aroma dan bentuk lilin sendiri?
                  </button>
                </h5>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Ya! Memoar menyediakan layanan kustomisasi aroma, warna, dan bentuk lilin sesuai keinginan pelanggan.
                  </div>
                </div>
              </div>
              <div class="accordion-item mb-3">
                <h5 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Berapa lama waktu produksi untuk lilin custom?
                  </button>
                </h5>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Waktu produksi berkisar antara 2-4 hari kerja tergantung tingkat kompleksitas desain yang Anda pilih.
                  </div>
                </div>
              </div>
              <div class="accordion-item mb-3">
                <h5 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Apakah Memoar menerima pesanan dalam jumlah besar untuk acara khusus?
                  </button>
                </h5>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Tentu saja! Kami melayani pesanan besar untuk kebutuhan pernikahan, hampers, event, maupun corporate gift.
                  </div>
                </div>
              </div>
              <div class="accordion-item mb-3">
                <h5 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    Bagaimana cara merawat lilin aromaterapi agar tahan lama?
                  </button>
                </h5>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Simpan lilin di tempat sejuk dan hindari sinar matahari langsung. Potong sumbu hingga 0.5 cm sebelum menyalakan untuk hasil pembakaran maksimal.
                  </div>
                </div>
              </div>
              <div class="accordion-item mb-3">
                <h5 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                    Apakah tersedia layanan pengiriman ke seluruh Indonesia?
                  </button>
                </h5>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">
                    Ya, Memoar bekerja sama dengan berbagai jasa ekspedisi untuk menjangkau pelanggan di seluruh Indonesia.
                  </div>
                </div>
              </div>
            </div> <!-- .accordion -->
          </div>
        </div>
      </div>
    </div>
  </section>
    
  <?php include 'footer.php'; ?>
    
    <!-- Video Popup -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">

          <div class="modal-content">
            
              <div class="modal-body">
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><svg class="bi" width="40" height="40"><use xlink:href="#close-sharp"></use></svg></button>
                  <div class="ratio ratio-16x9">
                    <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                  </div>
              </div>

          </div>

      </div>
    </div>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="js/plugins.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <script type="text/javascript" src="js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const countdownElements = document.querySelectorAll('.seasonal-countdown');

        countdownElements.forEach(function(element) {
            const endDateString = element.getAttribute('data-end-date');
            if (!endDateString) {
                console.warn('Countdown element missing data-end-date attribute:', element);
                return;
            }

            const endDate = new Date(endDateString).getTime();
            if (isNaN(endDate)) {
                console.warn('Invalid data-end-date attribute value:', endDateString, element);
                element.innerHTML = "<span class='countdown-error'>Error waktu.</span>";
                return;
            }

            const daysSpan = element.querySelector('.days');
            const hoursSpan = element.querySelector('.hours');
            const minutesSpan = element.querySelector('.minutes');
            const secondsSpan = element.querySelector('.seconds');
            const prefixSpan = element.querySelector('.countdown-prefix'); // Untuk akses ke teks prefix

            function updateTimer() {
                const now = new Date().getTime();
                const distance = endDate - now;

                if (distance < 0) {
                    clearInterval(interval);
                    // Ganti seluruh konten countdown dengan pesan "berakhir"
                    // atau ubah display dari parentnya (.seasonal-info-overlay)
                    const parentOverlay = element.closest('.seasonal-info-overlay');
                    if (parentOverlay) {
                        const mainText = parentOverlay.querySelector('.seasonal-main-text');
                        if (mainText) {
                            mainText.textContent = 'PERIODE MUSIMAN BERAKHIR';
                            mainText.style.color = '#ff6b6b'; // Contoh: ubah warna teks
                        }
                        element.innerHTML = '<span class="countdown-ended">Penawaran telah berakhir</span>';
                    } else { // Fallback jika parent tidak ditemukan
                        element.innerHTML = '<span class="countdown-ended">Penawaran telah berakhir</span>';
                    }
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                if (daysSpan) daysSpan.textContent = String(days).padStart(2, '0');
                if (hoursSpan) hoursSpan.textContent = String(hours).padStart(2, '0');
                if (minutesSpan) minutesSpan.textContent = String(minutes).padStart(2, '0');
                if (secondsSpan) secondsSpan.textContent = String(seconds).padStart(2, '0');
            }

            const interval = setInterval(updateTimer, 1000);
            updateTimer(); // Panggil sekali saat load agar tidak ada delay 1 detik
        });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const cartDropdown = document.getElementById('cartDropdown');
        const cartToggle = document.getElementById('cartToggle');
        const cartMenu = document.getElementById('cartMenu');
        const isLoggedIn = cartDropdown.dataset.loggedin === 'true';

        cartToggle.addEventListener('click', function (e) {
          if (!isLoggedIn) {
            e.preventDefault();
            Swal.fire({
              icon: 'warning',
              title: 'Login Required',
              text: 'Silakan login terlebih dahulu untuk melihat keranjang.',
              confirmButtonText: 'Login',
              confirmButtonColor: '#3085d6',
            }).then((result) => {
              if (result.isConfirmed) {
                window.location.href = 'login.php';
              }
            });
          } else {
            // Toggle menu dropdown jika login
            e.preventDefault();
            cartMenu.classList.toggle('show');
          }
        });
      });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.update-cart').forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation(); // ⛔ mencegah dropdown tertutup

                const cartItemId = this.dataset.id;
                const action = this.dataset.action;

                fetch('update_cart_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `cart_item_id=${cartItemId}&action=${action}`
                })
                .then(response => {
                    if (response.ok) {
                        // Refresh sebagian atau reload seluruh halaman
                        location.reload(); // atau kamu bisa ganti jadi update cart pakai AJAX
                    }
                });
            });
        });
    });
    </script>
    <script>
    // Quiz Data
    const quizData = [
        {
            question: "Bagaimana cara kamu menghabiskan waktu luang idealmu?",
            answers: [
                { text: "Bersantai di rumah dengan buku atau musik", points: { lavender: 3, whispering_woods: 2 }},
                { text: "Petualangan outdoor atau olahraga", points: { citrus_serenity: 3, minted_clarity: 2 }},
                { text: "Berkumpul dengan teman dan keluarga", points: { velvet_bloom: 3, jegeg_sandya: 2 }},
                { text: "Eksplorasi tempat baru dan budaya", points: { segara_rempah: 3, sekar_kedhaton: 2 }}
            ]
        },
        {
            question: "Warna apa yang paling menarik perhatianmu?",
            answers: [
                { text: "Ungu dan biru muda (tenang & damai)", points: { lavender: 3, minted_clarity: 1 }},
                { text: "Kuning dan oranye (ceria & energik)", points: { citrus_serenity: 3, segara_rempah: 1 }},
                { text: "Merah muda dan putih (lembut & romantis)", points: { velvet_bloom: 3, jegeg_sandya: 1 }},
                { text: "Coklat dan hijau (natural & membumi)", points: { whispering_woods: 3, sekar_kedhaton: 1 }}
            ]
        },
        {
            question: "Suasana seperti apa yang membuatmu merasa paling nyaman?",
            answers: [
                { text: "Kamar yang redup dengan lilin aromaterapi", points: { lavender: 3, velvet_bloom: 1 }},
                { text: "Ruang terbuka dengan cahaya alami yang terang", points: { citrus_serenity: 3, minted_clarity: 2 }},
                { text: "Lingkungan yang hangat dan cozy", points: { whispering_woods: 3, jegeg_sandya: 2 }},
                { text: "Tempat dengan nuansa tradisional dan spiritual", points: { sekar_kedhaton: 3, segara_rempah: 2 }}
            ]
        },
        {
            question: "Dalam situasi stres, apa yang biasanya kamu lakukan?",
            answers: [
                { text: "Meditasi atau teknik pernapasan", points: { lavender: 3, sekar_kedhaton: 1 }},
                { text: "Olahraga atau aktivitas fisik", points: { minted_clarity: 3, citrus_serenity: 2 }},
                { text: "Mendengarkan musik atau aktivitas kreatif", points: { velvet_bloom: 3, jegeg_sandya: 2 }},
                { text: "Mencari ketenangan di alam", points: { whispering_woods: 3, segara_rempah: 1 }}
            ]
        },
        {
            question: "Makanan atau minuman apa yang paling kamu sukai?",
            answers: [
                { text: "Teh herbal dan makanan ringan", points: { lavender: 2, minted_clarity: 2 }},
                { text: "Jus segar dan buah-buahan", points: { citrus_serenity: 3, velvet_bloom: 1 }},
                { text: "Cokelat hangat dan kue manis", points: { whispering_woods: 2, velvet_bloom: 2 }},
                { text: "Kopi dan makanan tradisional", points: { jegeg_sandya: 3, sekar_kedhaton: 2, segara_rempah: 2 }}
            ]
        },
        {
            question: "Bagaimana orang lain biasanya menggambarkan kepribadianmu?",
            answers: [
                { text: "Tenang, bijaksana, dan penuh perhatian", points: { lavender: 3, sekar_kedhaton: 1 }},
                { text: "Energik, optimis, dan mudah bergaul", points: { citrus_serenity: 3, minted_clarity: 1 }},
                { text: "Romantis, lembut, dan penuh kasih", points: { velvet_bloom: 3, jegeg_sandya: 2 }},
                { text: "Stabil, dapat diandalkan, dan down-to-earth", points: { whispering_woods: 3, segara_rempah: 2 }}
            ]
        },
        {
            question: "Aktivitas malam hari mana yang paling menarik bagimu?",
            answers: [
                { text: "Membaca buku dengan segelas teh", points: { lavender: 3, whispering_woods: 1 }},
                { text: "Berjalan-jalan santai atau jogging malam", points: { minted_clarity: 3, citrus_serenity: 2 }},
                { text: "Menonton film romantis atau drama", points: { velvet_bloom: 3, jegeg_sandya: 1 }},
                { text: "Menikmati musik tradisional atau spiritual", points: { sekar_kedhaton: 3, segara_rempah: 2 }}
            ]
        },
        {
            question: "Jenis liburan apa yang paling kamu impikan?",
            answers: [
                { text: "Retreat spa di pegunungan yang damai", points: { lavender: 3, whispering_woods: 2 }},
                { text: "Petualangan diving atau hiking", points: { minted_clarity: 3, citrus_serenity: 2 }},
                { text: "Liburan romantis di kota bersejarah", points: { velvet_bloom: 3, sekar_kedhaton: 2 }},
                { text: "Tur kuliner dan budaya di Nusantara", points: { jegeg_sandya: 3, segara_rempah: 3 }}
            ]
        }
    ];

    // Product Data
    const products = {
        lavender: {
            id: 3,
            name: "Lavender",
            description: "Aroma bunga lavender yang klasik, menenangkan, dan lembut, dengan sentuhan herbal yang menyegarkan. Membawa suasana rileks seperti berada di padang lavender yang luas di bawah langit senja.",
            image: "admin/assets/products/1748575751_lavender.png"
        },
        citrus_serenity: {
            id: 4,
            name: "Citrus Serenity", 
            description: "Perpaduan ceria dari jeruk bergamot yang sedikit pedas dan manisnya grapefruit yang segar. Menciptakan aroma yang membangkitkan semangat, optimisme, dan keceriaan seperti sinar matahari pagi.",
            image: "admin/assets/products/1748575769_citrus-serenity.png"
        },
        whispering_woods: {
            id: 5,
            name: "Whispering Woods",
            description: "Kombinasi hangat, creamy, dan membumi dari kayu cendana (sandalwood) yang eksotis dengan sentuhan manis vanila. Aroma ini dikenal karena sifatnya yang menenangkan, hangat, dan bersahaja.",
            image: "admin/assets/products/1748575784_whispering-whoods.png"
        },
        velvet_bloom: {
            id: 6,
            name: "Velvet Bloom",
            description: "Keharuman lembut dan romantis dari kelopak mawar segar berpadu dengan manisnya bunga peony yang merekah. Aroma floral sering dihubungkan dengan sifat feminin.",
            image: "admin/assets/products/1748575795_velvet-bloom.png"
        },
        minted_clarity: {
            id: 9,
            name: "Minted Clarity",
            description: "Sensasi dingin menyegarkan dari daun peppermint yang tajam bertemu dengan aroma khas eucalyptus yang membersihkan dan melegakan.",
            image: "admin/assets/products/1748575806_minted-clarity.png"
        },
        jegeg_sandya: {
            id: 10,
            name: "Jegeg Sandya",
            description: "Terinspirasi oleh suasana senja di Bali yang menenangkan, aroma ini merangkai keharuman bunga kamboja (frangipani) dan melati, yang kerap menghiasi upacara adat.",
            image: "admin/assets/products/1748576233_jegeg-sandya.png"
        },
        sekar_kedhaton: {
            id: 11,
            name: "Sekar Kedhaton",
            description: "Terinspirasi dari keharuman bunga-bunga yang digunakan dalam tradisi Keraton Yogyakarta, seperti melati dan cempaka, yang sering dimanfaatkan para putri keraton untuk perawatan dan sesaji.",
            image: "admin/assets/products/1748576459_sekar-sedhaton.png"
        },
        segara_rempah: {
            id: 12,
            name: "Segara Rempah",
            description: "Terinspirasi dari kekayaan Kepulauan Maluku sebagai \"Spice Islands\" yang legendaris, dengan dominasi aroma hangat dan sedikit pedas dari cengkeh dan pala.",
            image: "admin/assets/products/1748576518_segara-rempah.png"
        }
    };

    // Quiz State
    let currentQuestion = 0;
    let selectedAnswers = [];
    let scores = {
        lavender: 0,
        citrus_serenity: 0,
        whispering_woods: 0,
        velvet_bloom: 0,
        minted_clarity: 0,
        jegeg_sandya: 0,
        sekar_kedhaton: 0,
        segara_rempah: 0
    };

    // DOM Elements
    const startScreen = document.getElementById('quiz-start');
    const questionsScreen = document.getElementById('quiz-questions');
    const resultScreen = document.getElementById('quiz-result');
    const startBtn = document.getElementById('start-quiz-btn');
    const questionText = document.getElementById('question-text');
    const answersContainer = document.getElementById('answers-container');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const progressFill = document.getElementById('progress-fill');
    const questionCounter = document.getElementById('question-counter');
    const restartBtn = document.getElementById('restart-quiz-btn');

    // Event Listeners
    startBtn.addEventListener('click', startQuiz);
    prevBtn.addEventListener('click', previousQuestion);
    nextBtn.addEventListener('click', nextQuestion);
    restartBtn.addEventListener('click', restartQuiz);

    function startQuiz() {
        startScreen.classList.remove('active');
        questionsScreen.classList.add('active');
        showQuestion();
    }

    function showQuestion() {
        const question = quizData[currentQuestion];
        questionText.textContent = question.question;
        
        answersContainer.innerHTML = '';
        question.answers.forEach((answer, index) => {
            const answerDiv = document.createElement('button');
            answerDiv.type = 'button';
            answerDiv.className = 'scent-quiz-answer-option';
            answerDiv.innerHTML = `<span class="scent-quiz-answer-text">${answer.text}</span>`;
            
            if (selectedAnswers[currentQuestion] === index) {
                answerDiv.classList.add('selected');
                answerDiv.setAttribute('aria-pressed', 'true');
            } else {
                answerDiv.setAttribute('aria-pressed', 'false');
            }
            
            answerDiv.addEventListener('click', () => selectAnswer(index));
            answersContainer.appendChild(answerDiv);
        });
        
        updateProgress();
        updateNavigation();
        document.getElementById('question-text').focus();
    }

    function selectAnswer(answerIndex) {
        selectedAnswers[currentQuestion] = answerIndex;
        
        // Update visual selection
        document.querySelectorAll('.scent-quiz-answer-option').forEach((option, index) => {
            const isSelected = index === answerIndex;
            option.classList.toggle('selected', isSelected);
            option.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        });
        
        // Show next button
        nextBtn.style.display = 'inline-block';
    }

    function nextQuestion() {
        if (selectedAnswers[currentQuestion] === undefined) return;
        
        // Calculate scores for selected answer
        const selectedAnswer = quizData[currentQuestion].answers[selectedAnswers[currentQuestion]];
        Object.keys(selectedAnswer.points).forEach(product => {
            scores[product] += selectedAnswer.points[product];
        });
        
        currentQuestion++;
        
        if (currentQuestion < quizData.length) {
            showQuestion();
        } else {
            showResult();
        }
    }

    function previousQuestion() {
        if (currentQuestion > 0) {
            // Remove scores from previous answer
            const selectedAnswer = quizData[currentQuestion].answers[selectedAnswers[currentQuestion]];
            if (selectedAnswer) {
                Object.keys(selectedAnswer.points).forEach(product => {
                    scores[product] -= selectedAnswer.points[product];
                });
            }
            
            currentQuestion--;
            showQuestion();
        }
    }

    function updateProgress() {
        const progress = ((currentQuestion + 1) / quizData.length) * 100;
        progressFill.style.width = progress + '%';
        questionCounter.textContent = `${currentQuestion + 1} / ${quizData.length}`;
    }

    function updateNavigation() {
        prevBtn.style.display = currentQuestion > 0 ? 'inline-block' : 'none';
        nextBtn.style.display = selectedAnswers[currentQuestion] !== undefined ? 'inline-block' : 'none';
    }

    function showResult() {
        questionsScreen.classList.remove('active');
        resultScreen.classList.add('active');
        
        // Find product with highest score
        const winningProduct = Object.keys(scores).reduce((a, b) => 
            scores[a] > scores[b] ? a : b
        );
        
        const product = products[winningProduct];
        
        // Update result display
        document.getElementById('result-product-image').src = product.image;
        document.getElementById('result-title').textContent = product.name;
        document.getElementById('result-description').textContent = product.description;
        document.getElementById('view-product-btn').href = `single-product.php?id=${product.id}`;
    }

    function restartQuiz() {
        currentQuestion = 0;
        selectedAnswers = [];
        scores = {
            lavender: 0,
            citrus_serenity: 0,
            whispering_woods: 0,
            velvet_bloom: 0,
            minted_clarity: 0,
            jegeg_sandya: 0,
            sekar_kedhaton: 0,
            segara_rempah: 0
        };
        
        resultScreen.classList.remove('active');
        startScreen.classList.add('active');
    }
    </script>
  </body>
</html>