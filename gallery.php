<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Архив наблюдений и техника — APEX</title>

  <!-- Шрифты Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&family=Space+Mono&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- Сквозной Header -->
  <header>
    <div class="container">
        <nav>
                <a href="index.html" class="logo">
                  <div class="logo-dot"></div>
                  APEX SKY
                </a>

                <ul class="nav-links" id="nav-menu">
                  <li><a href="events.html">Выезды</a></li>
                  <li><a href="gallery.html">Кадры</a></li>
                  <li><a href="index.html#join">О клубе</a></li>
                  <li class="mobile-only-cta"><a href="index.html#join" class="btn btn-primary">Вступить в клуб</a></li>
                </ul>

                <div class="nav-right">
                  <a href="index.html#join" class="btn btn-primary desktop-cta">Вступить</a>
                  <button class="burger-btn" id="burger-toggle" aria-label="Открыть меню">
                    <span></span>
                    <span></span>
                    <span></span>
                  </button>
                </div>
              </nav>
    </div>
  </header>

  <main>
      <!-- Заголовок страницы -->
          <section class="page-header">
            <div class="container">
              <div class="hero-badge">● ФОТОАРХИВ СООБЩЕСТВА</div>
              <h1>Глубокий космос в объективе</h1>
              <p>Кадры туманностей, далеких галактик и ночных пейзажей, снятые участниками клуба на выездах за город.</p>
            </div>
          </section>

          <!-- Секция: Фильтры и расширенная сетка галереи -->
          <section id="gallery-archive">
            <div class="container">

              <!-- Табы фильтрации -->
              <div class="filter-bar">
                <button class="filter-btn active" data-filter="all">Все снимки (6)</button>
                <button class="filter-btn" data-filter="deepsky">Глубокий космос (DeepSky)</button>
                <button class="filter-btn" data-filter="planets">Планеты и Луна</button>
                <button class="filter-btn" data-filter="landscapes">Пейзажи и Млечный Путь</button>
              </div>

              <!-- Сетка карточек астрофото -->
              <div class="gallery-full-grid">

                <!-- Фото 1: DeepSky -->
                <article class="astro-card" data-category="deepsky">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1543722530-d2c3201371e7?auto=format&fit=crop&w=900&q=80" alt="Галактика Андромеды">
                    <span class="astro-category-tag">DeepSky</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Галактика Андромеды (M31)</h3>
                      <span class="astro-author">@alex_sky</span>
                    </div>
                    <p class="astro-note">Ближайшая крупная спиральная галактика на расстоянии 2.5 млн световых лет. Съемка в холодную безлунную ночь.</p>

                    <!-- EXIF параметры -->
                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">Sky-Watcher 200/1000 Newton</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">МОНТИРОВКА</span>
                        <span class="exif-val">HEQ5 Pro SynScan</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">42 × 180с (Σ 2ч 06м)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ФИЛЬТРЫ / ISO</span>
                        <span class="exif-val">Optolong L-Pro · ISO 800</span>
                      </div>
                    </div>
                  </div>
                </article>

                <!-- Фото 2: Пейзаж -->
                <article class="astro-card" data-category="landscapes">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=900&q=80" alt="Млечный путь над озером">
                    <span class="astro-category-tag">Пейзаж</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Арка Млечного Пути над карьером</h3>
                      <span class="astro-author">@masha_raw</span>
                    </div>
                    <p class="astro-note">Панорама ночного неба из 6 вертикальных кадров. Ядро Галактики над южным горизонтом в зоне Bortle 2.</p>

                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">Sony A7 III + 24mm f/1.4 GM</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">МОНТИРОВКА</span>
                        <span class="exif-val">Штатив + трекер Sky-Watcher 2i</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">6 кадров × 60с (панорама)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ФИЛЬТРЫ / ISO</span>
                        <span class="exif-val">Без фильтра · ISO 1600</span>
                      </div>
                    </div>
                  </div>
                </article>

                <!-- Фото 3: Планеты -->
                <article class="astro-card" data-category="planets">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1614728894747-a83421e2b9c9?auto=format&fit=crop&w=900&q=80" alt="Кратеры Луны">
                    <span class="astro-category-tag">Луна / Планеты</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Кратер Тихо и море Дождей</h3>
                      <span class="astro-author">@dmitry_optic</span>
                    </div>
                    <p class="astro-note">Съемка лунного терминатора методом удачной съемки (Lucky Imaging) через скоростную астрокамеру.</p>

                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">Шмидт-Кассегрен 8" + Линза Барлоу 2x</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">КАМЕРА</span>
                        <span class="exif-val">ZWO ASI290MC (видеопоток)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">Лучшие 15% из 5000 кадров</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">СОФТ</span>
                        <span class="exif-val">AutoStakkert!3 + Registax 6</span>
                      </div>
                    </div>
                  </div>
                </article>

                <!-- Фото 4: DeepSky -->
                <article class="astro-card" data-category="deepsky">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1541185933-ef5d8ed016c2?auto=format&fit=crop&w=900&q=80" alt="Туманность Ориона">
                    <span class="astro-category-tag">DeepSky</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Большая Туманность Ориона (M42)</h3>
                      <span class="astro-author">@gleb_star</span>
                    </div>
                    <p class="astro-note">Яркая эмиссионная туманность в созвездии Ориона. Видны газовые волокна и звездная трапеция в центре ядра.</p>

                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">TS-Optics 72mm ED Refractor</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">МОНТИРОВКА</span>
                        <span class="exif-val">iOptron GEM28 + Гидирование</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">30 × 300с (Σ 2ч 30м)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ФИЛЬТРЫ / ISO</span>
                        <span class="exif-val">Optolong L-eXtreme (Dual-Narrowband)</span>
                      </div>
                    </div>
                  </div>
                </article>

                <!-- Фото 5: Пейзаж -->
                <article class="astro-card" data-category="landscapes">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=900&q=80" alt="Северное сияние">
                    <span class="astro-category-tag">Пейзаж</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Вспышка северного сияния (Kp-6)</h3>
                      <span class="astro-author">@kate_aurora</span>
                    </div>
                    <p class="astro-note">Редкая геомагнитная буря на наших широтах. Снято во время спонтанного ночного выезда на Северный карьер.</p>

                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">Canon EOS R6 + Samyang 14mm f/2.8</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">МОНТИРОВКА</span>
                        <span class="exif-val">Статичный штатив Benro</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">Одиночный кадр 6с</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ФИЛЬТРЫ / ISO</span>
                        <span class="exif-val">Без фильтра · ISO 3200</span>
                      </div>
                    </div>
                  </div>
                </article>

                <!-- Фото 6: Планеты -->
                <article class="astro-card" data-category="planets">
                  <div class="astro-img-box">
                    <img src="https://images.unsplash.com/photo-1614728423169-3f65fd722b7e?auto=format&fit=crop&w=900&q=80" alt="Юпитер со спутниками">
                    <span class="astro-category-tag">Луна / Планеты</span>
                  </div>
                  <div class="astro-content">
                    <div class="astro-header">
                      <h3>Юпитер в противостоянии</h3>
                      <span class="astro-author">@dmitry_optic</span>
                    </div>
                    <p class="astro-note">Снимок газового гиганта во время максимального сближения с Землей. Четко читаются экваториальные пояса.</p>

                    <div class="exif-grid">
                      <div class="exif-item">
                        <span class="exif-label">ОПТИКА</span>
                        <span class="exif-val">Celestron C8-XLT (2032 мм)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">КАМЕРА</span>
                        <span class="exif-val">Player One Uranus-C Color</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">ВЫДЕРЖКА</span>
                        <span class="exif-val">Серия 90 секунд (60 fps)</span>
                      </div>
                      <div class="exif-item">
                        <span class="exif-label">СОФТ</span>
                        <span class="exif-val">WinJUPOS (деротация) + Siril</span>
                      </div>
                    </div>
                  </div>
                </article>

              </div>
            </div>
          </section>

          <!-- Секция: Арсенал клуба (Оборудование) -->
              <section id="club-gear">
                <div class="container">
                  <div class="section-head">
                    <div class="section-badge">ТЕХНИКА В ОБЩЕМ ДОСТУПЕ</div>
                    <h2>Арсенал клуба</h2>
                    <p>Оптика и аксессуары сообщества, которые мы привозим на каждый загородный выезд. Новичкам покупать ничего не нужно — всё можно протестировать в полевых условиях.</p>
                  </div>

                  <div class="gear-grid">

                    <!-- Оборудование 1 -->
                    <article class="gear-card">
                      <div class="gear-badge">ВИЗУАЛ & ДИПСКАЙ</div>
                      <div class="gear-icon">🔭</div>
                      <h3>Sky-Watcher Dob 8" (200 мм)</h3>
                      <p class="gear-desc">Классический рефлектор Ньютона на монтировке Добсона. Главная «рабочая лошадка» для новичков: собирает в 840 раз больше света, чем человеческий глаз.</p>

                      <div class="gear-specs-list">
                        <div class="gear-spec-row">
                          <span>Апертура / Фокус:</span>
                          <strong>203 мм / 1200 мм (f/5.9)</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Что смотрим:</span>
                          <strong>Спирали галактик, шаровые скопления, туманности</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Комплект:</span>
                          <strong>Окуляры Plössl 25мм, 10мм + широкоугольный 82°</strong>
                        </div>
                      </div>

                      <div class="gear-status available">● Доступен на всех выездах</div>
                    </article>

                    <!-- Оборудование 2 -->
                    <article class="gear-card">
                      <div class="gear-badge">АСТРОФОТОГРАФИЯ</div>
                      <div class="gear-icon">🌌</div>
                      <h3>TS-Optics Photoline 72mm ED</h3>
                      <p class="gear-desc">Компактный двухлинзовый апохромат с дублетом из стекла FPL-53. Дает абсолютно резкую картинку без хроматических аберраций по всему кадру полнокадровой матрицы.</p>

                      <div class="gear-specs-list">
                        <div class="gear-spec-row">
                          <span>Апертура / Фокус:</span>
                          <strong>72 мм / 432 мм (f/6.0)</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Что снимаем:</span>
                          <strong>Протяженные туманности (Калифорния, Андромеда, Розетка)</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Комплект:</span>
                          <strong>Редуктор-корректор 0.79x (f/4.74) + T-кольца под Sony/Canon</strong>
                        </div>
                      </div>

                      <div class="gear-status available">● Доступен на всех выездах</div>
                    </article>

                    <!-- Оборудование 3 -->
                    <article class="gear-card">
                      <div class="gear-badge">ДЛЯ ФОТОАППАРАТОВ</div>
                      <div class="gear-icon">⏱️</div>
                      <h3>Звездный трекер Sky-Watcher Star Adventurer 2i</h3>
                      <p class="gear-desc">Компактная экваториальная монтировка для съемки на обычный фотоаппарат. Компенсирует суточное вращение Земли, позволяя снимать на выдержках до 3–5 минут без смазывания звезд.</p>

                      <div class="gear-specs-list">
                        <div class="gear-spec-row">
                          <span>Грузоподъемность:</span>
                          <strong>до 5 кг (камера + объектив до 300 мм)</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Питание:</span>
                          <strong>4 батарейки AA или Micro-USB от пауэрбанка</strong>
                        </div>
                        <div class="gear-spec-row">
                          <span>Функции:</span>
                          <strong>Звездная, солнечная, лунная скорости + таймлапс-режимы</strong>
                        </div>
                      </div>

                      <div class="gear-status available">● 2 штуки в клубе</div>
                    </article>

                  </div>
                </div>
              </section>

              <!-- Секция: Форма загрузки кадра в архив -->
              <section id="upload-shot">
                <div class="container">
                  <div class="upload-wrapper">
                    <div class="upload-intro">
                      <div class="section-badge">ДЛЯ УЧАСТНИКОВ ВЫЕЗДОВ</div>
                      <h2>Пополни архив сообщества</h2>
                      <p>Снял туманность, красивый пейзаж или таймлапс на прошедшем выезде? Заполни данные о съемке и прикрепи снимок — модераторы добавят его в клубную галерею с указанием твоего авторства.</p>

                      <div class="upload-rules">
                        <div class="rule-item">
                          <span class="rule-icon">✔</span>
                          <span>Форматы: JPG, PNG или TIFF высокого качества</span>
                        </div>
                        <div class="rule-item">
                          <span class="rule-icon">✔</span>
                          <span>Обязательно указывай реальную оптику и суммарную выдержку</span>
                        </div>
                        <div class="rule-item">
                          <span class="rule-icon">✔</span>
                          <span>Кадр должен быть сделан на одном из выездов APEX SKY</span>
                        </div>
                      </div>
                    </div>

                    <!-- Сама форма загрузки -->
                    <div class="upload-form-box">
                      <form class="photo-upload-form" onsubmit="event.preventDefault(); alert('Кадр успешно отправлен на модерацию в архив клуба!'); this.reset();">

                        <!-- Зона Drag & Drop -->
                        <div class="drop-zone" onclick="document.getElementById('file-input').click();">
                          <div class="drop-zone-icon">📷</div>
                          <div class="drop-zone-text">
                            <strong>Перетащи фото сюда или кликни для выбора</strong>
                            <small>Максимальный размер файла: 25 МБ</small>
                          </div>
                          <input type="file" id="file-input" style="display: none;" accept="image/*" onchange="if(this.files[0]) alert('Файл выбран: ' + this.files[0].name);">
                        </div>

                        <div class="form-row">
                          <div class="form-group">
                            <label class="form-label">Название объекта</label>
                            <input type="text" class="form-input" placeholder="Например: Плеяды (M45)" required>
                          </div>
                          <div class="form-group">
                            <label class="form-label">Автор (Telegram / Никнейм)</label>
                            <input type="text" class="form-input" placeholder="@username" required>
                          </div>
                        </div>

                        <div class="form-row">
                          <div class="form-group">
                            <label class="form-label">Оптика / Объектив</label>
                            <input type="text" class="form-input" placeholder="Камера + стекло или труба" required>
                          </div>
                          <div class="form-group">
                            <label class="form-label">Суммарная выдержка и ISO</label>
                            <input type="text" class="form-input" placeholder="30 кадров по 60 сек, ISO 1600" required>
                          </div>
                        </div>

                        <div class="form-group">
                          <label class="form-label">Категория снимка</label>
                          <select class="form-select">
                            <option value="deepsky">Глубокий космос (DeepSky)</option>
                            <option value="planets">Планеты и Луна</option>
                            <option value="landscapes">Пейзажи и Млечный Путь</option>
                          </select>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">Отправить снимок в архив</button>
                      </form>
                    </div>
                  </div>
                </div>
              </section>
  </main>

  <!-- Сквозной Footer -->
  <footer>
    <div class="container">
      <p>© 2026 Астрономический клуб APEX. Учебный проект по веб-дизайну.</p>
    </div>
  </footer>

  <!-- Скрипт фильтрации галереи -->
    <script>
      const filterButtons = document.querySelectorAll('.filter-btn');
      const astroCards = document.querySelectorAll('.astro-card');

      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          filterButtons.forEach(btn => btn.classList.remove('active'));
          button.classList.add('active');

          const filterValue = button.getAttribute('data-filter');

          astroCards.forEach(card => {
            if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });
    </script>

    <!-- Скрипт мобильного бургер-меню -->
      <script>
        const burgerBtn = document.getElementById('burger-toggle');
        const navMenu = document.getElementById('nav-menu');

        burgerBtn.addEventListener('click', () => {
          burgerBtn.classList.toggle('open');
          navMenu.classList.toggle('active');
        });

        // Закрывать меню при клике на любую ссылку
        navMenu.querySelectorAll('a').forEach(link => {
          link.addEventListener('click', () => {
            burgerBtn.classList.remove('open');
            navMenu.classList.remove('active');
          });
        });
      </script>
</body>
</html>
