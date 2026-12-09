<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Экспедиции и локации — APEX</title>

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
    <!-- Заголовок страницы + Информер погоды -->
    <!-- Заголовок страницы + Информер погоды по направлениям -->
        <section class="page-header">
          <div class="container">
            <div class="hero-badge">● СЕЗОН НАБЛЮДЕНИЙ 2026</div>
            <h1>Экспедиции и календарь выездов</h1>
            <p>Календарь загородных астрономических выездов, дорожные сводки и оперативный прогноз прозрачности атмосферы.</p>

            <!-- Информер чистоты неба по направлениям -->
            <div class="weather-forecast-board">
              <div class="forecast-header">
                <span class="forecast-title">СВОДКА АТМОСФЕРЫ НА ВЫХОДНЫЕ (ПТ–ВС)</span>
                <span class="forecast-update">Обновлено: сегодня в 15:00</span>
              </div>

              <div class="forecast-grid">
                <!-- Направление 1 -->
                <div class="forecast-direction-card status-good">
                  <div class="direction-top">
                    <span class="direction-name">Северный сектор</span>
                    <span class="direction-status">Отлично</span>
                  </div>
                  <div class="direction-route">Трасса Р-240 · Карьер и Обсерватория</div>
                  <div class="direction-metrics">
                    <div class="metric">
                      <span class="metric-label">Облачность</span>
                      <span class="metric-val">5–10%</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Видимость</span>
                      <span class="metric-val">6.8 mag</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Ветер</span>
                      <span class="metric-val">2 м/с</span>
                    </div>
                  </div>
                </div>

                <!-- Направление 2 -->
                <div class="forecast-direction-card status-warn">
                  <div class="direction-top">
                    <span class="direction-name">Восточный сектор</span>
                    <span class="direction-status">Переменная</span>
                  </div>
                  <div class="direction-route">Степное плато · 110 км от города</div>
                  <div class="direction-metrics">
                    <div class="metric">
                      <span class="metric-label">Облачность</span>
                      <span class="metric-val">35–45%</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Видимость</span>
                      <span class="metric-val">5.9 mag</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Ветер</span>
                      <span class="metric-val">6 м/с</span>
                    </div>
                  </div>
                </div>

                <!-- Направление 3 -->
                <div class="forecast-direction-card status-good">
                  <div class="direction-top">
                    <span class="direction-name">Южный сектор</span>
                    <span class="direction-status">Ясно</span>
                  </div>
                  <div class="direction-route">Пойма реки · Спот «Одинокая сосна»</div>
                  <div class="direction-metrics">
                    <div class="metric">
                      <span class="metric-label">Облачность</span>
                      <span class="metric-val">0–5%</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Видимость</span>
                      <span class="metric-val">7.1 mag</span>
                    </div>
                    <div class="metric">
                      <span class="metric-label">Ветер</span>
                      <span class="metric-val">1 м/с</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Секция: Фильтр и каталог мероприятий -->
        <section id="events-catalog">
          <div class="container">
            <div class="section-head">
              <div class="section-badge">РАСПИСАНИЕ СООБЩЕСТВА</div>
              <h2>Календарь экспедиций</h2>
              <p>Выбирай выезд под свой уровень опыта или присоединяйся к онлайн-разборам софта.</p>
            </div>

            <!-- Кнопки-фильтры -->
            <div class="filter-bar">
              <button class="filter-btn active" data-filter="all">Все форматы (6)</button>
              <button class="filter-btn" data-filter="newbie">Для новичков</button>
              <button class="filter-btn" data-filter="deepsky">Астрофотография</button>
              <button class="filter-btn" data-filter="online">Онлайн-лекторий</button>
            </div>

            <!-- Сетка карточек (6 штук) -->
            <div class="events-detailed-grid">

              <!-- Карточка 1 -->
              <article class="event-card" data-category="newbie">
                <div class="event-card-header">
                  <span class="event-badge badge-primary">МЕТЕОРНЫЙ ПОТОК</span>
                  <span class="bortle-tag bortle-2" title="Шкала Бортля: класс 2">Bortle 2</span>
                </div>
                <h3>Пик потока Леониды и звездные поля</h3>
                <p class="event-desc">Ночной лагерь на краю песчаного карьера. Наблюдения невооруженным глазом, широкоугольные пейзажные таймлапсы и экскурсия по созвездиям от кураторов.</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">14 ноября · Сбор в 18:30</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Локация:</span>
                    <span class="info-val">Северный карьер (95 км)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность мест:</span>
                    <span class="info-val val-success">4 свободных экипажа</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="index.html#join" class="btn btn-primary" style="width: 100%;">Занять место в машине</a>
                </div>
              </article>

              <!-- Карточка 2 -->
              <article class="event-card" data-category="deepsky">
                <div class="event-card-header">
                  <span class="event-badge badge-accent">DEEP SKY ФОТО</span>
                  <span class="bortle-tag bortle-1" title="Шкала Бортля: класс 1">Bortle 1.8</span>
                </div>
                <h3>Большая Туманность Ориона (M42)</h3>
                <p class="event-desc">Практическая сессия по многочасовой выдержке. Разворачиваем экваториальные монтировки HEQ5, настраиваем автогидирование через PHD2 и учимся стекингу.</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">28 ноября · Сбор в 17:00</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Локация:</span>
                    <span class="info-val">Степное плато (110 км)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность мест:</span>
                    <span class="info-val val-warn">Осталось 2 места</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="index.html#join" class="btn btn-primary" style="width: 100%;">Занять место в машине</a>
                </div>
              </article>

              <!-- Карточка 3 -->
              <article class="event-card" data-category="online">
                <div class="event-card-header">
                  <span class="event-badge badge-secondary">DISCORD СТРИМ</span>
                  <span class="bortle-tag bortle-online">ONLINE</span>
                </div>
                <h3>Калибровка и чистка RAW-кадров</h3>
                <p class="event-desc">Стрим в клубном войсе: разбираем темновые (Darks), плоские (Flats) и смещающие (Bias) кадры. Практика в Siril и DeepSkyStacker на реальных материалах выезда.</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">5 декабря · Начало в 20:00</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Площадка:</span>
                    <span class="info-val">Discord (канал #lecture-hall)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность:</span>
                    <span class="info-val">Свободный вход</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="#" class="btn btn-secondary" style="width: 100%;" onclick="alert('Ссылка на подключение к Discord-серверу сообщества'); return false;">Перейти к трансляции</a>
                </div>
              </article>

              <!-- Карточка 4 -->
              <article class="event-card" data-category="newbie">
                <div class="event-card-header">
                  <span class="event-badge badge-primary">ПЛАНЕТАРНЫЙ ВЫЕЗД</span>
                  <span class="bortle-tag bortle-3" title="Шкала Бортля: класс 3">Bortle 3</span>
                </div>
                <h3>Противостояние Юпитера и кольца Сатурна</h3>
                <p class="event-desc">Идеальная поездка для первого знакомства с телескопами. Визуальные наблюдения с большим увеличением (250x-300x): облачные полосы Юпитера, Большое красное пятно и щель Кассини.</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">12 декабря · Сбор в 19:30</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Локация:</span>
                    <span class="info-val">Холм обсерватории (50 км)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность мест:</span>
                    <span class="info-val val-success">5 свободных экипажей</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="index.html#join" class="btn btn-primary" style="width: 100%;">Занять место в машине</a>
                </div>
              </article>

              <!-- Карточка 5 -->
              <article class="event-card" data-category="deepsky">
                <div class="event-card-header">
                  <span class="event-badge badge-accent">МАРАФОН СЪЕМКИ</span>
                  <span class="bortle-tag bortle-1" title="Шкала Бортля: класс 1">Bortle 1.9</span>
                </div>
                <h3>Охота за туманностью «Конская Голова» (B33)</h3>
                <p class="event-desc">Экспедиция для фотографов со светофильтрами H-Alpha (водород). Съемка экстремально тусклых водородных волокон созвездия Ориона на протяжении всей ночи (до 05:00 утра).</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">19 декабря · Сбор в 17:30</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Локация:</span>
                    <span class="info-val">Пойма реки (120 км)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность мест:</span>
                    <span class="info-val val-danger">Мест в машинах нет (только авто)</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="index.html#join" class="btn btn-secondary" style="width: 100%;">Присоединиться на своем авто</a>
                </div>
              </article>

              <!-- Карточка 6 -->
              <article class="event-card" data-category="online">
                <div class="event-card-header">
                  <span class="event-badge badge-secondary">МАСТЕР-КЛАСС</span>
                  <span class="bortle-tag bortle-online">ONLINE</span>
                </div>
                <h3>Работа со сложными градиентами в PixInsight</h3>
                <p class="event-desc">Мастер-класс продвинутой постобработки: удаление паразитной городской засветки, выравнивание фона с помощью DynamicBackgroundExtraction и финальная цветокоррекция.</p>
                <div class="event-info-list">
                  <div class="info-row">
                    <span class="info-name">Дата и старт:</span>
                    <span class="info-val">26 декабря · Начало в 19:00</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Площадка:</span>
                    <span class="info-val">Discord (канал #lecture-hall)</span>
                  </div>
                  <div class="info-row">
                    <span class="info-name">Доступность:</span>
                    <span class="info-val">Свободный вход</span>
                  </div>
                </div>
                <div class="event-card-bottom">
                  <a href="#" class="btn btn-secondary" style="width: 100%;" onclick="alert('Ссылка на подключение к Discord-серверу сообщества'); return false;">Перейти к трансляции</a>
                </div>
              </article>

            </div>
          </div>
        </section>

        <!-- Секция: Каталог спотов для лагеря -->
            <section id="spots-catalog">
              <div class="container">
                <div class="section-head">
                  <div class="section-badge">ТОЧКИ НА КАРТЕ</div>
                  <h2>Проверенные наблюдательные споты</h2>
                  <p>Локации, где клуб разбивает лагерь: чистый горизонт, минимальный световой смог и доступный подъезд на авто.</p>
                </div>

                <div class="spots-grid">
                  <!-- Спот 1 -->
                  <article class="spot-card">
                    <div class="spot-card-top">
                      <div>
                        <span class="spot-bortle">Bortle Class 2</span>
                        <h3>Северный песчаный карьер</h3>
                      </div>
                      <span class="spot-distance">95 км</span>
                    </div>

                    <p class="spot-desc">Глубокая песчаная чаша защищает оптику от порывов ветра. Горизонт открыт на 360°, городская засветка полностью отсекается рельефом холмов.</p>

                    <div class="spot-features">
                      <div class="spot-feature-item">
                        <span class="feat-icon">🚗</span>
                        <div>
                          <strong>Подъезд</strong>
                          <small>Грунтовка, проходима для седанов</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">💨</span>
                        <div>
                          <strong>Ветрозащита</strong>
                          <small>Высокая (склоны карьера 12 м)</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">⚡</span>
                        <div>
                          <strong>Энергия</strong>
                          <small>Только свои пауэрбанки и АКБ</small>
                        </div>
                      </div>
                    </div>

                    <div class="spot-coords-box">
                      <span class="coords-text">GPS: 55.4128° N, 37.9014° E</span>
                      <button class="btn-copy-coords" onclick="navigator.clipboard.writeText('55.4128, 37.9014'); alert('Координаты скопированы!');">Копировать</button>
                    </div>
                  </article>

                  <!-- Спот 2 -->
                  <article class="spot-card">
                    <div class="spot-card-top">
                      <div>
                        <span class="spot-bortle">Bortle Class 1.8</span>
                        <h3>Степное плато «Звездное»</h3>
                      </div>
                      <span class="spot-distance">110 км</span>
                    </div>

                    <p class="spot-desc">Идеальная точка для длинных экспозиций DeepSky. Абсолютная темнота, млечный путь виден от горизонта до горизонта со структурными пылевыми рукавами.</p>

                    <div class="spot-features">
                      <div class="spot-feature-item">
                        <span class="feat-icon">🚗</span>
                        <div>
                          <strong>Подъезд</strong>
                          <small>Полевая колея (в дождь 4WD)</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">💨</span>
                        <div>
                          <strong>Ветрозащита</strong>
                          <small>Низкая (нужны ветровые щиты)</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">⚡</span>
                        <div>
                          <strong>Энергия</strong>
                          <small>Клубный генератор в 60 м</small>
                        </div>
                      </div>
                    </div>

                    <div class="spot-coords-box">
                      <span class="coords-text">GPS: 54.8912° N, 38.3301° E</span>
                      <button class="btn-copy-coords" onclick="navigator.clipboard.writeText('54.8912, 38.3301'); alert('Координаты скопированы!');">Копировать</button>
                    </div>
                  </article>

                  <!-- Спот 3 -->
                  <article class="spot-card">
                    <div class="spot-card-top">
                      <div>
                        <span class="spot-bortle">Bortle Class 3</span>
                        <h3>Поляна старой обсерватории</h3>
                      </div>
                      <span class="spot-distance">52 км</span>
                    </div>

                    <p class="spot-desc">Ближний спот для экспресс-выездов среди недели и наблюдений планет. Ровная асфальтированная площадка с возможностью быстро развернуть тяжелые телескопы.</p>

                    <div class="spot-features">
                      <div class="spot-feature-item">
                        <span class="feat-icon">🚗</span>
                        <div>
                          <strong>Подъезд</strong>
                          <small>Асфальт до самой площадки</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">💨</span>
                        <div>
                          <strong>Ветрозащита</strong>
                          <small>Средняя (стена хвойного леса)</small>
                        </div>
                      </div>
                      <div class="spot-feature-item">
                        <span class="feat-icon">⚡</span>
                        <div>
                          <strong>Энергия</strong>
                          <small>Есть розетка 220V в домике охраны</small>
                        </div>
                      </div>
                    </div>

                    <div class="spot-coords-box">
                      <span class="coords-text">GPS: 55.6720° N, 37.1294° E</span>
                      <button class="btn-copy-coords" onclick="navigator.clipboard.writeText('55.6720, 37.1294'); alert('Координаты скопированы!');">Копировать</button>
                    </div>
                  </article>
                </div>
              </div>
            </section>

            <!-- Секция: Интерактивный чек-лист снаряжения -->
            <section id="gear-checklist">
              <div class="container">
                <div class="checklist-wrapper">
                  <div class="checklist-header">
                    <div>
                      <div class="section-badge">СБОРЫ В ДОРОГУ</div>
                      <h2>Чек-лист экипировки</h2>
                      <p>Отмечай пункты по мере упаковки рюкзака — список сохраняется при перезагрузке.</p>
                    </div>
                    <div class="checklist-progress-card">
                      <div class="progress-title">ГОТОВНОСТЬ:</div>
                      <div class="progress-counter"><span id="packed-count">0</span> / <span id="total-count">8</span></div>
                      <div class="progress-bar-bg">
                        <div class="progress-bar-fill" id="progress-fill"></div>
                      </div>
                    </div>
                  </div>

                  <div class="checklist-grid">
                    <!-- Категория: Критически важно -->
                    <div class="checklist-column">
                      <h3>Обязательный минимум</h3>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Красный фонарик</strong>
                          <small>Белый свет слепит глаза и портит ночную адаптацию</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Термобелье + запасные шерстяные носки</strong>
                          <small>Ночью в поле температура на 5–7°C ниже, чем в городе</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Термос с чаем и калорийный перекус</strong>
                          <small>Орехи, шоколад, горячий сладкий чай для обогрева</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Складной стул / пенка под ноги</strong>
                          <small>Холод от земли идет моментально через подошву обуви</small>
                        </span>
                      </label>
                    </div>

                    <!-- Категория: Оптика и гаджеты -->
                    <div class="checklist-column">
                      <h3>Для тех, кто со своей техникой</h3>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Мощный пауэрбанк (от 20 000 mAh)</strong>
                          <small>На холоде литиевые аккумуляторы разряжаются втрое быстрее</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Грелка для объектива (Dew Heater)</strong>
                          <small>Защитит переднюю линзу от выпадения росы и конденсата</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Штатив с надежной металлической головкой</strong>
                          <small>Легкие пластиковые штативы вибрируют от любого ветра</small>
                        </span>
                      </label>

                      <label class="check-item">
                        <input type="checkbox" class="gear-checkbox">
                        <span class="check-box"></span>
                        <span class="check-details">
                          <strong>Офлайн-карта неба (Stellarium)</strong>
                          <small>Заранее скачанные каталоги, в полях часто нет связи</small>
                        </span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </section>
  </main>

  <footer>
    <div class="container">
      <p>© 2026 Астрономический клуб APEX. Учебный проект по веб-дизайну.</p>
    </div>
  </footer>
    <script>
      const filterButtons = document.querySelectorAll('.filter-btn');
      const eventCards = document.querySelectorAll('.event-card');

      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          // Убираем активный класс со всех кнопок и добавляем кликнутой
          filterButtons.forEach(btn => btn.classList.remove('active'));
          button.classList.add('active');

          const filterValue = button.getAttribute('data-filter');

          eventCards.forEach(card => {
            if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
              card.style.display = 'flex';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });
    </script>

    <script>
        // Логика чек-листа со счетчиком
        const checkboxes = document.querySelectorAll('.gear-checkbox');
        const packedCountElem = document.getElementById('packed-count');
        const totalCountElem = document.getElementById('total-count');
        const progressFill = document.getElementById('progress-fill');

        totalCountElem.innerText = checkboxes.length;

        function updateChecklistProgress() {
          const checkedBoxes = document.querySelectorAll('.gear-checkbox:checked');
          const count = checkedBoxes.length;
          packedCountElem.innerText = count;

          const percentage = (count / checkboxes.length) * 100;
          progressFill.style.width = percentage + '%';
        }

        checkboxes.forEach(box => {
          box.addEventListener('change', updateChecklistProgress);
        });

        updateChecklistProgress();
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
