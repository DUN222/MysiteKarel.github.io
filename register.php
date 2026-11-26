<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Заявка на кредит — Банк «Kuzbass»</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

  <header>
    <nav class="navbar navbar-dark bg-primary">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
          <i class="bi bi-building-fill-check fs-4"></i>
          <span class="fw-bold">Kuzbass</span>
        </a>
        <a href="index.php" class="btn btn-outline-light btn-sm">
          <i class="bi bi-arrow-left me-1"></i>На главную
        </a>
      </div>
    </nav>
  </header>

  <div class="register-hero text-white">
    <div class="container py-4">
      <div class="row align-items-center">
        <div class="col-md-7">
          <h1 class="h3 fw-bold mb-1">Заявка на кредит</h1>
          <p class="mb-0 opacity-75">Заполните форму — решение за 15 минут</p>
        </div>
        <div class="col-md-5 d-none d-md-block text-end">
          <!-- Путь исправлен на bank-house.jpg -->
          <img src="img/bank-house.jpg" alt="Кредит" class="register-hero-img">
        </div>
      </div>
    </div>
  </div>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card form-card">
          <div class="card-body p-4 p-md-5">

            <form id="creditForm" novalidate>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label for="amount" class="form-label fw-semibold">Сумма кредита, ₽</label>
                  <input type="number" class="form-control form-control-lg" id="amount"
                         placeholder="300 000" min="50000" max="3000000" required>
                  <div class="form-text">от 50 000 до 3 000 000 ₽</div>
                </div>
                <div class="col-md-6">
                  <label for="term" class="form-label fw-semibold">Срок, месяцев</label>
                  <select class="form-select form-select-lg" id="term" required>
                    <option value="" selected disabled>Выберите срок</option>
                    <option value="6">6 месяцев</option>
                    <option value="12">12 месяцев</option>
                    <option value="24">24 месяца</option>
                    <option value="36">36 месяцев</option>
                    <option value="60">60 месяцев</option>
                  </select>
                </div>
              </div>

              <h6 class="fw-bold text-primary mb-3">Контактные данные</h6>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label for="lastName" class="form-label">Фамилия</label>
                  <input type="text" class="form-control" id="lastName" required>
                </div>
                <div class="col-md-6">
                  <label for="firstName" class="form-label">Имя</label>
                  <input type="text" class="form-control" id="firstName" required>
                </div>
                <div class="col-md-6">
                  <label for="phone" class="form-label">Телефон</label>
                  <input type="tel" class="form-control" id="phone" placeholder="+7 (999) 123-45-67" required>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" placeholder="name@example.com">
                </div>
              </div>

              <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="agree" required>
                <label class="form-check-label small" for="agree">
                  Я согласен(а) на обработку персональных данных и получение информационных сообщений от банка
                </label>
              </div>

              <button type="submit" class="btn btn-accent btn-lg w-100 py-3 fw-semibold">
                <i class="bi bi-send-fill me-2"></i>Отправить заявку
              </button>
            </form>

            <div id="successMessage" class="text-center d-none py-4">
              <i class="bi bi-check-circle-fill text-success display-3 mb-3"></i>
              <h4 class="fw-bold">Заявка отправлена!</h4>
              <p class="text-muted mb-4">Мы свяжемся с вами в ближайшее время для уточнения деталей.</p>
              <a href="index.php" class="btn btn-outline-primary">Вернуться на главную</a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white-50 text-center py-3 small">
    © 2026 Банк «Kuzbass». Все права защищены.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('creditForm').addEventListener('submit', function (e) {
      e.preventDefault();
      if (!this.checkValidity()) {
        e.stopPropagation();
        this.classList.add('was-validated');
        return;
      }
      this.classList.add('d-none');
      document.getElementById('successMessage').classList.remove('d-none');
    });
  </script>
</body>
</html>