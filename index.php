<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Банк «Kuzbass» — Надёжный банк для жизни и бизнеса</title>
  <meta name="description" content="Банк Kuzbass — депозиты, кредиты, безопасность и выгодные курсы валют. Оформите заявку онлайн.">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ========== HEADER / NAV ========== -->
  <header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
          <i class="bi bi-building-fill-check fs-3"></i>
          <span class="fw-bold">Kuzbass</span>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-3 text-white-50 small me-4">
          <a href="tel:+73842000000" class="text-white text-decoration-none">
            <i class="bi bi-telephone-fill me-1"></i> 8 (3842) 00-00-00
          </a>
          <span class="text-white-50">|</span>
          <a href="mailto:info@kuzbass-bank.ru" class="text-white text-decoration-none">
            <i class="bi bi-envelope-fill me-1"></i> info@kuzbass-bank.ru
          </a>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Меню">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="index.php">Главная</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#promo">Акции</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#security">Безопасность</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#rates">Курсы валют</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="register.php">
                <i class="bi bi-person-plus-fill me-1"></i>Регистрация
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main>

    <!-- ========== HERO ========== -->
    <section id="hero" class="hero-section d-flex align-items-center text-white">
      <div class="container py-5">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <h1 class="display-4 fw-bold mb-3">Банк «Kuzbass»</h1>
            <p class="lead mb-4 opacity-90">
              Надёжность. Скорость. Безопасность.<br>
              Депозиты и кредиты для тех, кто ценит своё время.
            </p>
            <a href="register.php" class="btn btn-accent btn-lg px-4 py-3 fw-semibold">
              <i class="bi bi-credit-card-2-front me-2"></i>Оформить заявку на кредит
            </a>
          </div>
          <div class="col-lg-5 d-none d-lg-block text-center">
            <!-- Путь исправлен на handshake.webp -->
            <img src="img/handshake.webp" alt="Надёжность и партнерство" class="hero-image">
          </div>
        </div>
      </div>
    </section>

    <!-- ========== АКЦИИ ========== -->
    <section id="promo" class="py-5 bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Акции банка</h2>
          <p class="text-muted">Выгодные предложения для новых и постоянных клиентов</p>
          <!-- Путь исправлен на illustration.jpeg -->
          <img src="img/illustration.jpeg" alt="Финансовые услуги" class="img-fluid promo-main-img mt-3">
        </div>

        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm promo-card">
              <div class="card-body p-4">
                <div class="promo-icon mb-3">
                  <i class="bi bi-piggy-bank-fill text-primary"></i>
                </div>
                <h5 class="card-title fw-bold">Вклад «Выгодный старт»</h5>
                <p class="card-text text-muted">
                  Ставка до <strong class="text-success">14,5%</strong> годовых при открытии вклада от 100 000 ₽ на срок 12 месяцев.
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Без частичного снятия</li>
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Капитализация процентов</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm promo-card">
              <div class="card-body p-4">
                <div class="promo-icon mb-3">
                  <i class="bi bi-cash-coin text-primary"></i>
                </div>
                <h5 class="card-title fw-bold">Кредит наличными 0% первый месяц</h5>
                <p class="card-text text-muted">
                  Оформите кредит до 3 000 000 ₽ — первый месяц без процентов. Решение за 15 минут онлайн.
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Без справок о доходах до 500 тыс.</li>
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Досрочное погашение без комиссий</li>
                </ul>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm promo-card">
              <div class="card-body p-4">
                <div class="promo-icon mb-3">
                  <i class="bi bi-gift-fill text-primary"></i>
                </div>
                <h5 class="card-title fw-bold">Кэшбэк 5% по карте</h5>
                <p class="card-text text-muted">
                  Дебетовая карта с кэшбэком 5% в категориях «Супермаркеты» и «АЗС» первые 3 месяца.
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Бесплатное обслуживание</li>
                  <li><i class="bi bi-check-circle-fill text-success me-1"></i> Бесплатные переводы</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== БЕЗОПАСНОСТЬ ========== -->
    <section id="security" class="py-5">
      <div class="container">
        <div class="row align-items-center mb-5">
          <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
            <h2 class="fw-bold">Безопасность онлайн-банка</h2>
            <p class="text-muted mb-0">Простые правила, которые защитят ваши деньги. Мы используем современные протоколы шифрования, чтобы ваши средства всегда были в безопасности.</p>
          </div>
          <div class="col-md-6 text-center">
            <!-- Путь исправлен на laptop.webp -->
            <img src="img/laptop.webp" alt="Безопасность онлайн-банка" class="img-fluid security-img rounded shadow-sm">
          </div>
        </div>

        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="security-item text-center p-4 h-100">
              <div class="security-icon mb-3">
                <i class="bi bi-phone-fill"></i>
              </div>
              <h6 class="fw-bold">Никому не сообщайте код из СМС</h6>
              <p class="small text-muted mb-0">Сотрудники банка никогда не просят код подтверждения по телефону или в чате.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="security-item text-center p-4 h-100">
              <div class="security-icon mb-3">
                <i class="bi bi-lock-fill"></i>
              </div>
              <h6 class="fw-bold">Используйте сложный пароль</h6>
              <p class="small text-muted mb-0">Минимум 8 символов, буквы, цифры и спецсимволы. Не используйте один пароль везде.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="security-item text-center p-4 h-100">
              <div class="security-icon mb-3">
                <i class="bi bi-wifi-off"></i>
              </div>
              <h6 class="fw-bold">Не заходите с публичного Wi-Fi</h6>
              <p class="small text-muted mb-0">Для операций с деньгами используйте только мобильный интернет или доверенную сеть.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="security-item text-center p-4 h-100">
              <div class="security-icon mb-3">
                <i class="bi bi-shield-check"></i>
              </div>
              <h6 class="fw-bold">Включайте уведомления</h6>
              <p class="small text-muted mb-0">Мгновенные push и СМС о любой операции помогут быстро заметить подозрительную активность.</p>
            </div>
          </div>
        </div>

        <div class="alert alert-primary mt-5 d-flex align-items-start gap-3" role="alert">
          <i class="bi bi-info-circle-fill fs-4 flex-shrink-0"></i>
          <div>
            <strong>Если вы заметили подозрительную операцию</strong> — немедленно заблокируйте карту в приложении или по телефону 8 (3842) 00-00-00 и сообщите в банк.
          </div>
        </div>
      </div>
    </section>

    <!-- ========== КУРСЫ ВАЛЮТ ========== -->
    <section id="rates" class="py-5 bg-light">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Курсы валют</h2>
          <p class="text-muted">Актуальные курсы покупки и продажи на сегодня</p>
        </div>

        <div class="row justify-content-center align-items-center">
          <div class="col-lg-4 d-none d-lg-block text-center mb-4 mb-lg-0">
            <!-- Путь исправлен на deposit.webp -->
            <img src="img/deposit.webp" alt="Валютные операции" class="img-fluid rates-img rounded shadow-sm">
          </div>
          <div class="col-lg-8">
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle bg-white shadow-sm rates-table">
                <thead class="table-primary">
                  <tr>
                    <th>Валюта</th>
                    <th class="text-center">Покупка</th>
                    <th class="text-center">Продажа</th>
                    <th class="text-center">ЦБ РФ</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <span class="fw-semibold"><i class="bi bi-currency-dollar text-success me-1"></i>USD</span>
                      <small class="text-muted d-block">Доллар США</small>
                    </td>
                    <td class="text-center fw-bold text-success">89,50 ₽</td>
                    <td class="text-center fw-bold text-danger">91,20 ₽</td>
                    <td class="text-center">90,15 ₽</td>
                  </tr>
                  <tr>
                    <td>
                      <span class="fw-semibold"><i class="bi bi-currency-euro text-primary me-1"></i>EUR</span>
                      <small class="text-muted d-block">Евро</small>
                    </td>
                    <td class="text-center fw-bold text-success">96,80 ₽</td>
                    <td class="text-center fw-bold text-danger">98,90 ₽</td>
                    <td class="text-center">97,40 ₽</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="small text-muted text-center mt-3 mb-0">
              * Курсы обновляются ежедневно. Для крупных сумм возможны индивидуальные условия.
            </p>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ========== FOOTER ========== -->
  <footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="fw-bold mb-3">
            <i class="bi bi-building-fill-check me-2"></i>Банк «Kuzbass»
          </h5>
          <p class="small text-white-50 mb-2">
            <i class="bi bi-geo-alt-fill me-2"></i>г. Кемерово, пр. Советский, 45
          </p>
          <p class="small text-white-50 mb-2">
            <i class="bi bi-telephone-fill me-2"></i>
            <a href="tel:+73842000000" class="text-white-50 text-decoration-none">8 (3842) 00-00-00</a>
          </p>
          <p class="small text-white-50 mb-0">
            <i class="bi bi-envelope-fill me-2"></i>
            <a href="mailto:info@kuzbass-bank.ru" class="text-white-50 text-decoration-none">info@kuzbass-bank.ru</a>
          </p>
        </div>

        <div class="col-md-3">
          <h6 class="fw-semibold mb-3">Навигация</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none">Главная</a></li>
            <li class="mb-2"><a href="#promo" class="text-white-50 text-decoration-none">Акции</a></li>
            <li class="mb-2"><a href="#security" class="text-white-50 text-decoration-none">Безопасность</a></li>
            <li class="mb-2"><a href="#rates" class="text-white-50 text-decoration-none">Курсы валют</a></li>
            <li class="mb-2"><a href="register.php" class="text-white-50 text-decoration-none">Регистрация</a></li>
          </ul>
        </div>

        <div class="col-md-5">
          <h6 class="fw-semibold mb-3">Как нас найти</h6>
          <div class="map-placeholder rounded overflow-hidden">
            <iframe
              src="https://yandex.ru/map-widget/v1/?um=constructor%3A0&amp;source=constructor"
              width="100%" height="180" frameborder="0" allowfullscreen="true"
              style="display:block; border:0; filter: grayscale(30%);"
              title="Карта расположения банка Kuzbass">
            </iframe>
            <div class="map-overlay text-center small text-white-50 py-2 bg-dark bg-opacity-75">
              г. Кемерово, пр. Советский, 45
            </div>
          </div>
        </div>
      </div>

      <hr class="border-secondary my-4">

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
        <p class="mb-2 mb-md-0">© 2026 Банк «Kuzbass». Все права защищены.</p>
        <p class="mb-0">Лицензия ЦБ РФ № XXXX</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JS -->
  <script src="js/main.js"></script>
</body>
</html>