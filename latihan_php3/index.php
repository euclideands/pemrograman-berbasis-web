<?php include "koneksi.php"; ?>
<!doctype html>
<html lang="en" data-bs-theme="light">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta
      name="description"
      content="Nabil's Daily Journal: student profile, class schedule, and projects of Nabhan Nabilah."
    />
    <title>Nabil's Daily Journal</title>
    <link rel="icon" href="img/logo.png" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
    />

    <style>
      :root {
        --bs-body-font-family: "Montserrat", sans-serif;
        --bs-primary: #002060;
        --bs-primary-rgb: 0, 32, 96;
        --bs-success: #21ab4b;
        --bs-success-rgb: 33, 171, 75;
      }
      /* warna khusus tema light */
      [data-bs-theme="light"] {
        --bs-primary-bg-subtle: #e6ebf4;
        --bs-link-color-rgb: 0, 32, 96;
        --bs-link-hover-color-rgb: 33, 171, 75;
      }
      [data-bs-theme="light"] .nav-pills {
        --bs-nav-link-color: #002060;
        --bs-nav-pills-link-active-bg: #002060;
      }
      html {
        scroll-padding-top: 4.5rem;
      }
      #hero p {
        max-width: 40rem;
      }
    </style>
  </head>
  <body>
    <header class="sticky-top">
      <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container">
          <a class="navbar-brand fw-bold" href="#">Nabil's Daily Journal</a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
              <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
              <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
              <li class="nav-item"><a class="nav-link" href="#bloom">At BLOOM</a></li>
              <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
              <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div class="ms-lg-2">
              <button id="dark" class="btn btn-dark border-light" title="Dark">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button id="light" class="btn btn-light" title="Light">
                <i class="bi bi-sun-fill"></i>
              </button>
            </div>
          </div>
        </div>
      </nav>
    </header>

    <main>
      <section id="hero" class="text-center py-5 bg-primary text-white">
        <div class="container">
          <h1 class="display-4 fw-bold">Hi, I'm Nabil</h1>
          <h4 class="lead display-6">Informatics student and Product Coordinator.</h4>
          <h6>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </h6>
          <br>
          <a href="#profile" class="btn btn-success me-2">View profile</a>
          <a href="#schedule" class="btn btn-outline-light">View schedule</a>
        </div>
      </section>

      <section id="profile" class="py-5">
        <div class="container">
          <h1 class="display-4 fw-bold text-primary judul text-center mb-4">Student Profile</h1>
          <div class="card shadow-sm p-4 col-lg-10 mx-auto">
            <div class="row align-items-center g-4">
              <div class="col-md-4 text-center">
                <img
                  src="img/profile.jpg"
                  class="img-fluid rounded-circle border border-4 border-success"
                  width="220"
                  alt="Photo of Nabhan Nabilah"
                />
              </div>
              <div class="col-md-8">
                <h3 class="text-center text-md-start">Nabhan Nabilah</h3>
                <p class="text-success text-center text-md-start">
                  Informatics student at Universitas Dian Nuswantoro
                </p>
                <table class="table table-hover">
                  <caption class="visually-hidden">Student personal data</caption>
                  <tbody>
                    <tr>
                      <th scope="row" class="text-primary judul"><i class="bi bi-person-vcard me-2"></i>NIM</th>
                      <td>A11.2026.16715</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-primary judul"><i class="bi bi-mortarboard me-2"></i>Study program</th>
                      <td>Informatics Engineering (S1), class A11.43RPL</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-primary judul"><i class="bi bi-envelope me-2"></i>Email</th>
                      <td><a href="mailto:nabilahnabhann@gmail.com">nabhannabilah@gmail.com</a></td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-primary judul"><i class="bi bi-telephone me-2"></i>Phone</th>
                      <td>+62 815-4685-8213</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-primary judul"><i class="bi bi-geo-alt me-2"></i>Address</th>
                      <td>Semarang, Central Java</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="schedule" class="text-center py-5 bg-body-tertiary">
        <div class="container">
          <h1 class="display-4 fw-bold text-primary judul">Class Schedule</h1>
          <p class="text-secondary mb-4">
            Odd semester 2026/2027, class A11.43RPL, Universitas Dian Nuswantoro.
          </p>
          <div class="row row-cols-1 row-cols-md-4 g-3">
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-primary d-flex justify-content-between">
                  <strong>Monday</strong>
                  <span class="badge text-bg-light">Free</span>
                </div>
                <div class="card-body text-secondary"><i class="bi bi-cup-hot me-1"></i>No classes</div>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-success d-flex justify-content-between">
                  <strong>Tuesday</strong>
                  <span class="badge text-bg-light">2 classes</span>
                </div>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>16:20 – 18:00</div>
                    <div>Basis Data</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>18:30 – 20:10</div>
                    <div>Pemrograman Berbasis Web</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                </ul>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-danger d-flex justify-content-between">
                  <strong>Wednesday</strong>
                  <span class="badge text-bg-light">2 classes</span>
                </div>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>16:20 – 18:00</div>
                    <div>Basis Data</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>18:30 – 20:10</div>
                    <div>Fisika</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                </ul>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-warning d-flex justify-content-between">
                  <strong>Thursday</strong>
                  <span class="badge text-bg-light">2 classes</span>
                </div>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>15:30 – 18:00</div>
                    <div>Logika Informatika</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>18:30 – 21:00</div>
                    <div>Rekayasa Perangkat Lunak</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                </ul>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-info d-flex justify-content-between">
                  <strong>Friday</strong>
                  <span class="badge text-bg-light">1 class</span>
                </div>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>18:30 – 20:10</div>
                    <div>Fisika</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                </ul>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-secondary d-flex justify-content-between">
                  <strong>Saturday</strong>
                  <span class="badge text-bg-light">1 class</span>
                </div>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item">
                    <div class="fw-semibold"><i class="bi bi-clock me-1"></i>07:00 – 08:40</div>
                    <div>Bimbingan Karir</div>
                    <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>Online</div>
                  </li>
                </ul>
              </article>
            </div>
            <div class="col">
              <article class="card h-100">
                <div class="card-header text-bg-dark d-flex justify-content-between">
                  <strong>Sunday</strong>
                  <span class="badge text-bg-light">Free</span>
                </div>
                <div class="card-body text-secondary"><i class="bi bi-cup-hot me-1"></i>No classes</div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section id="projects" class="text-center py-5">
        <div class="container">
          <h1 class="display-4 fw-bold text-primary judul mb-4">Projects</h1>

          <article class="card mb-5 text-start overflow-hidden">
            <div class="row g-0">
              <div class="col-lg-4 bg-primary-subtle text-center p-5">
                <img src="img/icons/camera-identification.svg" width="150" height="150" alt="" />
              </div>
              <div class="col-lg-8">
                <div class="card-body p-4">
                  <span class="badge text-bg-success mb-3">Final project (D3)</span>
                  <h3 class="card-title text-primary judul">
                    Telling real faces from deepfakes with Swin Transformer V2
                  </h3>
                  <p class="card-text">
                    My thesis at Universitas Negeri Semarang, defended in February
                    2025: “Pengembangan Model Klasifikasi Citra Wajah Asli dan
                    Deepfake Berbasis Swin Transformer V2”. I fine-tuned pre-trained
                    Swin Transformer V2 models on the 140k Real and Fake Faces
                    dataset and compared several variants to find the most accurate
                    and efficient one. Attention maps and pixel attribution show
                    which parts of a face the model relies on.
                  </p>
                  <ul class="list-unstyled">
                    <li><strong>Data:</strong> 140,000 real and fake face images</li>
                    <li><strong>Best model:</strong> SwinV2-S with window size 16</li>
                    <li><strong>Accuracy:</strong> 99.60% validation, 85.75% test</li>
                  </ul>
                  <span class="badge text-bg-light border">Deep learning</span>
                  <span class="badge text-bg-light border">Swin Transformer V2</span>
                  <span class="badge text-bg-light border">Transfer learning</span>
                  <span class="badge text-bg-light border">Computer vision</span>
                </div>
              </div>
            </div>
          </article>

          <ul class="nav nav-pills justify-content-center mb-4">
            <li class="nav-item">
              <button class="nav-link active" type="button" data-bs-toggle="pill" data-bs-target="#intern">
                Internships
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" type="button" data-bs-toggle="pill" data-bs-target="#academic">
                Academic
              </button>
            </li>
          </ul>

          <div class="tab-content text-start">
            <div class="tab-pane fade show active" id="intern">
              <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/shop.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Marketplace data retrieval automation</h5>
                      <p class="small text-secondary">PT AVO Innovation Technology</p>
                      <p class="card-text">
                        Automated data retrieval from four e-commerce seller
                        platforms (Lazada, TikTok, Tokopedia, and Shopee), cutting
                        manual processing time by 75%.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Power Automate</span>
                      <span class="badge text-bg-light border">E-commerce data</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/rating.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Product review extraction</h5>
                      <p class="small text-secondary">PT AVO Innovation Technology</p>
                      <p class="card-text">
                        Extracted 100,000+ product reviews from Female Daily for
                        the top 10 products of 5 major Indonesian skincare brands,
                        giving the market research team input for R&amp;D and
                        branding.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Web scraping</span>
                      <span class="badge text-bg-light border">Market research</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/combo-chart.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">ETL monitoring dashboards</h5>
                      <p class="small text-secondary">PT Bina Pertiwi</p>
                      <p class="card-text">
                        Built 3 dashboards for the Business Process Transformation
                        team to monitor all ETL processes on Google Cloud, so
                        errors are spotted and fixed sooner (30% shorter response
                        time).
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Looker Studio</span>
                      <span class="badge text-bg-light border">Power BI</span>
                      <span class="badge text-bg-light border">Google Cloud</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/automotive.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Vehicle registration reminders</h5>
                      <p class="small text-secondary">PT Bina Pertiwi</p>
                      <p class="card-text">
                        Fixed and improved the automated reminder flow for STNK
                        and KIR renewals, covering 1,000+ vehicle registrations
                        with zero error complaints.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Power Automate</span>
                      <span class="badge text-bg-light border">Microsoft 365</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/idea.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Innovation challenge web app</h5>
                      <p class="small text-secondary">PT Bina Pertiwi</p>
                      <p class="card-text">
                        Built an internal web app with Glide for the Bina Pertiwi
                        Innovation Challenge, with 8 key features used by staff
                        from entry level up to the President Director. Also
                        cleaned the event's influencer activity data across 9
                        branches and 5 head-office divisions.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Glide</span>
                      <span class="badge text-bg-light border">Data cleaning</span>
                    </div>
                  </article>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="academic">
              <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/news.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">SDG classification of news headlines</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        Research paper on classifying Indonesian news headlines
                        into the 17 Sustainable Development Goals with IndoBERT,
                        to see how the goals show up in Indonesian media.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">IndoBERT</span>
                      <span class="badge text-bg-light border">NLP</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/line-chart.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Defect control with a U chart</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        A U chart for monitoring defects in a textile dataset, to
                        see when production goes out of statistical control.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Quality control</span>
                      <span class="badge text-bg-light border">Statistics</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/positive-dynamic.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Sales forecasting with Holt-Winters</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        Time series analysis with Holt-Winters exponential
                        smoothing to forecast sales that have both trend and
                        seasonality.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Time series</span>
                      <span class="badge text-bg-light border">Forecasting</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/scatter-plot.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Classification and clustering</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        Applied K-means clustering, Linear Discriminant Analysis,
                        K-nearest neighbors, and a Multi-Layer Perceptron to
                        grouping and classification problems.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">K-means</span>
                      <span class="badge text-bg-light border">LDA</span>
                      <span class="badge text-bg-light border">KNN</span>
                      <span class="badge text-bg-light border">MLP</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/image-file.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Computer vision with CNN</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        Convolutional Neural Networks applied to computer vision
                        problems.
                      </p>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">Deep learning</span>
                      <span class="badge text-bg-light border">CNN</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/survey.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">Mental health survey website</h5>
                      <p class="small text-secondary">Universitas Negeri Semarang</p>
                      <p class="card-text">
                        A web-based mental health survey with an HTML, CSS, and
                        JavaScript front end, a PHP and MySQL back end, and Python
                        for processing the responses.
                      </p>
                      <a href="https://bit.ly/statistics-mental-health" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">
                        Open the survey
                      </a>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">PHP</span>
                      <span class="badge text-bg-light border">MySQL</span>
                      <span class="badge text-bg-light border">Python</span>
                    </div>
                  </article>
                </div>
                <div class="col">
                  <article class="card h-100">
                    <div class="card-img-top bg-primary-subtle text-center py-4">
                      <img src="img/icons/binoculars.svg" width="80" height="80" alt="" />
                    </div>
                    <div class="card-body">
                      <h5 class="card-title">MasTour, Bangkit capstone</h5>
                      <p class="small text-secondary">Bangkit Academy 2023</p>
                      <p class="card-text">
                        A tourism app that matches travellers with tour guides who
                        share their interests. As the machine learning engineer I
                        built the matchmaking feature. Selected among the top 68
                        capstone projects.
                      </p>
                      <a href="https://github.com/mas-tour" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener">
                        View on GitHub
                      </a>
                    </div>
                    <div class="card-footer">
                      <span class="badge text-bg-light border">TensorFlow</span>
                      <span class="badge text-bg-light border">Recommendation</span>
                    </div>
                  </article>
                </div>
              </div>
              <p class="text-center small text-secondary mt-4">
                More detail on these projects is on my
                <a href="https://nabhan-porto-site.onrender.com/" target="_blank" rel="noopener">earlier portfolio</a>.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section id="bloom" class="text-center py-5 bg-primary-subtle">
        <div class="container">
          <h1 class="display-4 fw-bold text-primary judul">At BLOOM</h1>
          <p class="text-secondary mb-4">
            What I do as Product Coordinator at BLOOM Outdoor Möbel GmbH.
          </p>
          <div id="bloomCarousel" class="carousel carousel-dark slide" data-bs-theme="light">
            <div class="carousel-inner bg-white text-dark border rounded">
              <div class="carousel-item active">
                <img src="img/icons/globe.svg" class="mt-5 mb-3" width="110" height="110" alt="" />
                <div class="col-md-8 mx-auto px-5 pb-5">
                  <h5>Website content for all regions</h5>
                  <p class="text-secondary">
                    I manage the BLOOM website content for every region, and use
                    automation to upload that content to the CMS.
                  </p>
                  <span class="badge text-bg-light border">Sanity CMS</span>
                  <span class="badge text-bg-light border">Content automation</span>
                </div>
              </div>
              <div class="carousel-item">
                <img src="img/icons/document.svg" class="mt-5 mb-3" width="110" height="110" alt="" />
                <div class="col-md-8 mx-auto px-5 pb-5">
                  <h5>Marketing material</h5>
                  <p class="text-secondary">
                    Spec sheets, spec books, care instructions and more, so the
                    sales team can show each piece of furniture in full detail.
                  </p>
                  <span class="badge text-bg-light border">Spec sheets</span>
                  <span class="badge text-bg-light border">Spec books</span>
                  <span class="badge text-bg-light border">Care instructions</span>
                </div>
              </div>
              <div class="carousel-item">
                <img src="img/icons/upload.svg" class="mt-5 mb-3" width="110" height="110" alt="" />
                <div class="col-md-8 mx-auto px-5 pb-5">
                  <h5>CMS upload automation</h5>
                  <p class="text-secondary">
                    One script with several modes (images, cushions, categories,
                    prices and more) that sends product images from Google Drive
                    and product data from Google Sheets to Sanity CMS. Built to
                    run on GitHub Actions.
                  </p>
                  <span class="badge text-bg-light border">Node.js</span>
                  <span class="badge text-bg-light border">Sanity</span>
                  <span class="badge text-bg-light border">GitHub Actions</span>
                </div>
              </div>
              <div class="carousel-item">
                <img src="img/icons/stack-of-photos.svg" class="mt-5 mb-3" width="110" height="110" alt="" />
                <div class="col-md-8 mx-auto px-5 pb-5">
                  <h5>Product image cleaning and gap analysis</h5>
                  <p class="text-secondary">
                    A multi-stage Colab pipeline that renames and validates
                    product photos in Google Drive against the master combination
                    data, then lists missing and invalid images in one two-way
                    gap table.
                  </p>
                  <span class="badge text-bg-light border">Python</span>
                  <span class="badge text-bg-light border">Google Colab</span>
                  <span class="badge text-bg-light border">Drive API</span>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#bloomCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bloomCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </section>

      <!-- article begin -->
      <section id="article" class="text-center py-5">
        <div class="container">
          <h1 class="display-4 fw-bold text-primary judul mb-4">Article</h1>
          <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql);

            while ($row = $hasil->fetch_assoc()) {
            ?>
              <div class="col">
                <div class="card h-100">
                  <?php
                  if ($row["gambar"] != '') {
                    if (file_exists('img/' . $row["gambar"] . '')) {
                      echo '<img src="img/' . $row["gambar"] . '" class="card-img-top" alt="...">';
                    }
                  }
                  ?>
                  <div class="card-body">
                    <h5 class="card-title"><?= $row["judul"] ?></h5>
                    <p class="card-text"><?= $row["isi"] ?></p>
                  </div>
                  <div class="card-footer">
                    <small class="text-body-secondary"><?= $row["tanggal"] ?></small>
                  </div>
                </div>
              </div>
            <?php
            }
            ?>
          </div>
        </div>
      </section>
      <!-- article end -->
    </main>

    <footer id="contact" class="text-center py-5 bg-primary text-white">
      <p class="fw-semibold">Get in touch</p>
      <div>
        <a href="https://www.linkedin.com/in/nabhannabilah" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin h2 p-2 text-white"></i></a>
        <a href="https://github.com/euclideands" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github h2 p-2 text-white"></i></a>
        <a href="mailto:nabhannabilah@gmail.com" aria-label="Email"><i class="bi bi-envelope h2 p-2 text-white"></i></a>
        <a href="https://wa.me/6281546858213" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp h2 p-2 text-white"></i></a>
      </div>
      <div class="mt-2 opacity-75">Nabhan Nabilah &copy; 2026</div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <!-- tombol back to top -->
    <button id="backToTop" class="btn btn-success rounded-circle position-fixed bottom-0 end-0 m-3 d-none" title="Back to Top">
      <i class="bi bi-arrow-up"></i>
    </button>

    <script type="text/javascript">
      // tanggal dan jam
      function tampilWaktu() {
        const waktu = new Date();
        const bulan = waktu.getMonth() + 1;

        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours() + ":" + waktu.getMinutes() + ":" + waktu.getSeconds();
      }
      tampilWaktu();
      setInterval(tampilWaktu, 1000);

      // back to top
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 0) {
          backToTop.classList.remove("d-none");
        } else {
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // theme switcher
      const judul = document.getElementsByClassName("judul");

      document.getElementById("dark").onclick = function () {
        document.documentElement.setAttribute("data-bs-theme", "dark");
        for (let i = 0; i < judul.length; i++) {
          judul[i].classList.remove("text-primary");
          judul[i].classList.add("text-white");
        }
      };

      document.getElementById("light").onclick = function () {
        document.documentElement.setAttribute("data-bs-theme", "light");
        for (let i = 0; i < judul.length; i++) {
          judul[i].classList.remove("text-white");
          judul[i].classList.add("text-primary");
        }
      };
    </script>
  </body>
</html>
