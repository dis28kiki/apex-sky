<?php
// ==========================================
// ЗАДАНИЕ 1: Основные данные сайта
// ==========================================
$siteName = "APEX SKY";
$pageTitle = "Клуб любителей ночного неба";
$orgDescription = "Сообщество наблюдателей и астрофотографов. Выезжаем за город подальше от уличных фонарей, смотрим в телескопы и снимаем далекий космос.";

// ==========================================
// ЗАДАНИЕ 2: Контактная информация
// ==========================================
$orgAddress = "г. Москва, ул. Космонавтов, д. 14, офис 302 (штаб клуба)";
$orgPhone = "+7 (999) 482-19-61";
$orgEmail = "hello@apexsky-club.ru";
$workHours = "Пн–Пт с 18:00 до 22:00, выезды по выходным";

// ==========================================
// ЗАДАНИЕ 3: Карточка по предметной области (Выезд / Экспедиция)
// ==========================================
$cardTitle = "Экспедиция «Пик потока Леониды» (пакет участника)";
$cardDesc = "Ночной выезд в зону темного неба (Bortle 2) с предоставлением клубного телескопа Sky-Watcher Dob 8\", горячим чаем в лагере и сопровождением куратора.";
$cardExtra = "Удаленность от города: 95 км · Засветка: Класс 2 (Черное небо)";
$cardImage = "https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=800&q=80";
$cardImageAlt = "Млечный Путь над ночным лагерем астрономического клуба";

// ==========================================
// ЗАДАНИЕ 4: Расчёт по предметной области (Калькулятор поездки)
// ==========================================
// Фиксированная ставка топливного и лагерного сбора на 1 км пути (руб/км)
const RATE_PER_KM = 12;

// Изменяемые исходные данные
$distanceKm = 190;        // Путь туда и обратно (95 км * 2)
$peopleInCar = 4;         // Количество человек в экипаже
$equipmentRent = 600;     // Фиксированный взнос за прокат клубного окуляра/трекера (руб)

// Вычисляемые суммы
$totalFuelCost = $distanceKm * RATE_PER_KM;           // Общая стоимость дороги на экипаж
$fuelPerPerson = $totalFuelCost / $peopleInCar;       // Доля топлива на одного участника
$totalTripCost = $fuelPerPerson + $equipmentRent;     // Итоговая сумма участия с прокатом
// ==========================================
// ЗАДАНИЕ 5: Расчёт авансового платежа
// ==========================================
const PREPAYMENT_PERCENT = 30; // Процент аванса

$prepaymentAmount = $totalTripCost * (PREPAYMENT_PERCENT / 100); // Сумма аванса
$remainingAmount = $totalTripCost - $prepaymentAmount;           // Остаток к оплате
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle . " – " . $siteName; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&family=Space+Mono&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header>
    <div class="container">
      <nav>
        <a href="index.php" class="logo">
          <div class="logo-dot"></div>
          <?php echo $siteName; ?>
        </a>

        <ul class="nav-links" id="nav-menu">
          <li><a href="events.php">Выезды</a></li>
          <li><a href="gallery.php">Кадры</a></li>
          <li><a href="index.php#join">О клубе</a></li>
          <li class="mobile-only-cta"><a href="index.php#join" class="btn btn-primary">Вступить в клуб</a></li>
        </ul>

        <div class="nav-right">
          <a href="index.php#join" class="btn btn-primary desktop-cta">Вступить</a>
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
    <!-- Hero экран с информером -->
    <section class="hero">
      <div class="container">
        <div class="hero-badge">● СЛЕДУЮЩИЙ ВЫЕЗД: 14 НОЯБРЯ</div>
        <h1><?php echo $pageTitle; ?> — ловим свет сквозь миллионы лет</h1>
        <p><?php echo $orgDescription; ?></p>

        <div class="hero-actions">
          <a href="#join" class="btn btn-primary">Поехать на выезд</a>
          <a href="events.php" class="btn btn-secondary">Смотреть даты</a>
        </div>

        <!-- Информер «Небо сегодня» -->
        <div class="sky-informer">
          <div class="sky-item">
            <span class="sky-icon">🌒</span>
            <div>
              <div class="sky-title">Растущий серп (18%)</div>
              <div class="sky-sub">Заход Луны в 21:40 · Темное небо</div>
            </div>
          </div>
          <div class="sky-item">
            <span class="sky-icon">✨</span>
            <div>
              <div class="sky-title">Облачность 10%</div>
              <div class="sky-sub">Видимость отличная (до 6.5 mag)</div>
            </div>
          </div>
          <div class="sky-item">
            <span class="sky-icon">🔭</span>
            <div>
              <div class="sky-title">Атмосфера: Стабильная</div>
              <div class="sky-sub">Идеально для DeepSky и планет</div>
            </div>
          </div>
        </div>

        <div class="stats">
          <div>
            <div class="stat-num">140+</div>
            <div class="stat-label">участников в чате</div>
          </div>
          <div>
            <div class="stat-num">12</div>
            <div class="stat-label">выездов за сезон</div>
          </div>
          <div>
            <div class="stat-num">0 руб</div>
            <div class="stat-label">свободный вход</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Блок «Что мы делаем» (4 направления) -->
    <section id="about">
      <div class="container">
        <div class="section-head">
          <div class="section-badge">НАПРАВЛЕНИЯ КЛУБА</div>
          <h2>Чем мы занимаемся</h2>
          <p>Объединяем тех, кому тесно под городским смогом и фонарями.</p>
        </div>

        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-num">01</div>
            <div class="feature-icon">🌌</div>
            <h3>Загородные астровыезды</h3>
            <p>Организуем ночные полевые лагеря в 80–120 км от города в зонах с нулевым световым загрязнением (Bortle 2–3). Координируем места в машинах для тех, у кого нет своего авто.</p>
            <div class="feature-tags">
              <span>Экипажи</span>
              <span>Палатки</span>
              <span>Чай из термоса</span>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-num">02</div>
            <div class="feature-icon">🔭</div>
            <h3>Клубная оптика для всех</h3>
            <p>Новичку не нужно сразу покупать телескоп за сотни тысяч. На каждом выезде разворачиваем клубные рефлекторы Ньютона и рефракторы — даем протестировать технику в деле.</p>
            <div class="feature-tags">
              <span>Телескопы 200 мм</span>
              <span>Окуляры</span>
              <span>Монтировки</span>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-num">03</div>
            <div class="feature-icon">📷</div>
            <h3>Астрофотография</h3>
            <p>Показываем, как закрепить зеркалку или беззеркалку на звездный трекер и получить четкие снимки Млечного Пути и туманностей без смазанных звездных треков.</p>
            <div class="feature-tags">
              <span>Длинные выдержки</span>
              <span>Трекеры</span>
              <span>Калибровка</span>
            </div>
          </div>

          <div class="feature-card">
            <div class="feature-num">04</div>
            <div class="feature-icon">💻</div>
            <h3>Лекторий и софт</h3>
            <p>Проводим регулярные разборы в Discord: учим калибровать темные кадры, делать стекинг сотен снимков в DSS и вытягивать цвет глубокого космоса без артефактов.</p>
            <div class="feature-tags">
              <span>Discord-стримы</span>
              <span>Стекинг</span>
              <span>База знаний</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Промо-карточка ключевого выезда с таймером -->
    <section class="featured-expedition">
      <div class="container">
        <div class="featured-card">
          <div class="featured-glow"></div>

          <div class="featured-content">
            <div class="featured-top">
              <span class="pulse-tag">● ГЛАВНОЕ СОБЫТИЕ СЕЗОНА</span>
              <span class="featured-date">14–15 ноября · Суббота, 19:00</span>
            </div>

            <h2>Большая ночь падающих звезд: пик Леонид</h2>
            <p>Осенний метеорный шторм на максимальной высоте радианта. Уезжаем на 95 км от города в зону глухой темноты (Bortle 2.5). В лагере разворачиваем 3 клубных телескопа, горячий чай в шатре и радиосвязь между экипажами.</p>

            <div class="featured-specs">
              <div class="spec-item">
                <span class="spec-label">ЛОКАЦИЯ</span>
                <span class="spec-val">Северный карьер (95 км)</span>
              </div>
              <div class="spec-item">
                <span class="spec-label">ЗАСВЕТКА</span>
                <span class="spec-val">Класс 2 (Черное небо)</span>
              </div>
              <div class="spec-item">
                <span class="spec-label">СВОБОДНО В МАШИНАХ</span>
                <span class="spec-val highlight-val">4 места в экипажах</span>
              </div>
            </div>

            <div class="featured-actions">
              <a href="#join" class="btn btn-primary">Занять место в экипаже</a>
              <a href="events.php" class="btn btn-secondary">Подробности маршрута</a>
            </div>
          </div>

          <!-- Блок таймера -->
          <div class="countdown-box">
            <div class="countdown-title">ДО СТАРТА КОЛОННЫ:</div>
            <div class="timer-grid">
              <div class="timer-slot">
                <span class="timer-num" id="days">03</span>
                <span class="timer-label">дней</span>
              </div>
              <div class="timer-divider">:</div>
              <div class="timer-slot">
                <span class="timer-num" id="hours">18</span>
                <span class="timer-label">часов</span>
              </div>
              <div class="timer-divider">:</div>
              <div class="timer-slot">
                <span class="timer-num" id="minutes">42</span>
                <span class="timer-label">минут</span>
              </div>
              <div class="timer-divider">:</div>
              <div class="timer-slot">
                <span class="timer-num" id="seconds">00</span>
                <span class="timer-label">секунд</span>
              </div>
            </div>
            <div class="countdown-hint">Сбор колонны на АЗС в 18:30</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Карточки выездов -->
    <section id="events">
      <div class="container">
        <div class="section-head">
          <h2>Ближайшие экспедиции</h2>
          <p>Берем с собой новичков даже без оборудования — техника клуба в общем доступе.</p>
        </div>

        <div class="events-grid">
          <div class="card">
            <div>
              <div class="card-tag">МЕТЕОРНЫЙ ПОТОК · 14 НОЯБРЯ</div>
              <h3>Пик потока Леониды</h3>
              <p class="card-meta">Локация: Карьер за Дубной (80 км). Наблюдения невооруженным глазом и широкоугольная съемка.</p>
            </div>
            <span class="card-footer">Занять место →</span>
          </div>

          <div class="card">
            <div>
              <div class="card-tag">ГЛУБОКИЙ КОСМОС · 28 НОЯБРЯ</div>
              <h3>Туманность Ориона</h3>
              <p class="card-meta">Локация: Поляна обсерватории (110 км). Работа с монтировками и съемка на длинных выдержках.</p>
            </div>
            <span class="card-footer">Занять место →</span>
          </div>

          <div class="card">
            <div>
              <div class="card-tag">ЛЕКТОРИЙ В DISCORD · 5 ДЕКАБРЯ</div>
              <h3>Обработка RAW-кадров</h3>
              <p class="card-meta">Онлайн-разбор базового стекинга кадров в DeepSkyStacker и калибровка шумов матрицы.</p>
            </div>
            <span class="card-footer">Ссылка на стрим →</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ЗАДАНИЯ 3 и 4: Карточка объекта и расчёт по предметной области -->
    <section id="expedition-calc">
      <div class="container">
        <div class="section-head">
          <div class="section-badge">КАЛЬКУЛЯТОР ЭКСПЕДИЦИИ</div>
          <h2>Детали выезда и расчёт взноса</h2>
          <p>Прозрачный расчёт топливного и лагерного сбора на одного участника экипажа.</p>
        </div>

        <div class="calc-layout">
          <!-- ЗАДАНИЕ 3: Карточка по предметной области -->
          <article class="php-subject-card">
            <div class="subject-img-wrap">
              <img src="<?php echo $cardImage; ?>" alt="<?php echo $cardImageAlt; ?>">
            </div>
            <div class="subject-body">
              <h3><?php echo $cardTitle; ?></h3>
              <p class="subject-desc"><?php echo $cardDesc; ?></p>
              <div class="subject-extra">
                <?php echo $cardExtra; ?>
              </div>
            </div>
          </article>

          <!-- ЗАДАНИЕ 4: Расчёт по предметной области -->
          <div class="php-calc-box">
            <h3>Расчёт стоимости для: <?php echo $cardTitle; ?></h3>

            <div class="calc-rows">
              <div class="calc-row">
                <span>Протяжённость маршрута (туда и обратно):</span>
                <strong><?php echo $distanceKm; ?> км</strong>
              </div>
              <div class="calc-row">
                <span>Базовый тариф на топливо (константа):</span>
                <strong><?php echo RATE_PER_KM; ?> руб./км</strong>
              </div>
              <div class="calc-row">
                <span>Количество участников в экипаже:</span>
                <strong><?php echo $peopleInCar; ?> чел.</strong>
              </div>
              <div class="calc-row">
                <span>Аренда клубного оборудования:</span>
                <strong><?php echo $equipmentRent; ?> руб.</strong>
              </div>

              <div class="calc-divider"></div>

              <div class="calc-row intermediate">
                <span>Общий топливный фонд на машину:</span>
                <strong><?php echo $totalFuelCost; ?> руб.</strong>
              </div>
              <div class="calc-row intermediate">
                <span>Доля топлива на 1 участника:</span>
                <strong><?php echo $fuelPerPerson; ?> руб.</strong>
              </div>

              <div class="calc-total">
                <span>Итого к оплате с участника:</span>
                <span class="total-sum"><?php echo $totalTripCost; ?> руб.</span>
              </div>
              <!-- ЗАДАНИЕ 5: Условия оплаты и расчёт аванса -->
                          <div class="payment-terms-box">
                            <h4>Условия оплаты (аванс <?php echo PREPAYMENT_PERCENT; ?>%)</h4>
                            <div class="calc-rows">
                              <div class="calc-row">
                                <span>Общая стоимость участия:</span>
                                <strong><?php echo $totalTripCost; ?> руб.</strong>
                              </div>
                              <div class="calc-row">
                                <span>Размер предоплаты (аванс <?php echo PREPAYMENT_PERCENT; ?>%):</span>
                                <strong class="val-success"><?php echo $prepaymentAmount; ?> руб.</strong>
                              </div>
                              <div class="calc-row">
                                <span>Остаток к оплате перед стартом колонны:</span>
                                <strong><?php echo $remainingAmount; ?> руб.</strong>
                              </div>
                            </div>
                          </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Галерея -->
    <section id="gallery">
      <div class="container">
        <div class="section-head">
          <h2>Снимки участников</h2>
          <p>Кадры, снятые ребятами из клуба на прошлых выездах.</p>
        </div>

        <div class="gallery-grid">
          <div class="photo-card">
            <img src="https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?auto=format&fit=crop&w=800&q=80" alt="Звездное небо">
            <div class="photo-overlay">
              <strong>Млечный Путь</strong>
              <span>ISO 3200 · 20 сек</span>
            </div>
          </div>

          <div class="photo-card">
            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80" alt="Космос">
            <div class="photo-overlay">
              <strong>Северное сияние</strong>
              <span>ISO 1600 · 8 сек</span>
            </div>
          </div>

          <div class="photo-card">
            <img src="https://images.unsplash.com/photo-1543722530-d2c3201371e7?auto=format&fit=crop&w=800&q=80" alt="Туманность">
            <div class="photo-overlay">
              <strong>Галактика Андромеды</strong>
              <span>Стек из 40 кадров</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ (Вопрос-Ответ) -->
    <section id="faq">
      <div class="container">
        <div class="section-head">
          <div class="section-badge">ЧАСТЫЕ ВОПРОСЫ</div>
          <h2>Все, что нужно знать перед первой поездкой</h2>
          <p>Собрали ответы на главные сомнения тех, кто еще ни разу не выезжал с нами под ночное небо.</p>
        </div>

        <div class="faq-list">
          <details class="faq-item" open>
            <summary class="faq-question">
              <span>Нужен ли свой телескоп или камера, чтобы поехать?</span>
              <span class="faq-toggle"></span>
            </summary>
            <div class="faq-answer">
              <p>Абсолютно нет. На каждом выезде клуб разворачивает как минимум 2–3 телескопа разного диаметра (Ньютоны 200 мм и рефракторы) и дает попробовать трекеры. Большинство новичков приезжают просто посмотреть глазами или с обычным биноклем и смартфоном.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary class="faq-question">
              <span>Как добраться до спота, если у меня нет машины?</span>
              <span class="faq-toggle"></span>
            </summary>
            <div class="faq-answer">
              <p>За 2–3 дня до старта в клубном чате открывается таблица экипажей. Водители отмечают свободные места в своих машинах и точку старта в городе, а пассажиры просто вписываются к ним и делят расходы на бензин.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary class="faq-question">
              <span>Сколько стоит участие в выезде?</span>
              <span class="faq-toggle"></span>
            </summary>
            <div class="faq-answer">
              <p>Выезды клуба полностью бесплатные — мы не коммерческая экскурсия, а открытое сообщество энтузиастов. Единственные траты — топливо для машины (скидываемся водителю экипажа) и личный перекус/термос с чаем.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary class="faq-question">
              <span>Что делать, если в день выезда испортится погода?</span>
              <span class="faq-toggle"></span>
            </summary>
            <div class="faq-answer">
              <p>Окончательный прогноз по спутниковым картам облачности мы оцениваем в день выезда в 14:00. Если небо затягивает на 100%, выезд переносится на запасную дату (воскресенье) либо в этот вечер мы собираемся в Discord на стрим по обработке архивов.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary class="faq-question">
              <span>Какое главное правило поведения на ночной площадке?</span>
              <span class="faq-toggle"></span>
            </summary>
            <div class="faq-answer">
              <p><strong>Никакого белого света на локации.</strong> Человеческий глаз адаптируется к темноте около 20–30 минут, а любая вспышка смартфона или белый фонарь сбивают ночное зрение всем участникам. В лагере используем только тусклые красные фонари.</p>
            </div>
          </details>
        </div>
      </div>
    </section>

    <!-- Заявка на вступление -->
    <section id="join">
      <div class="container">
        <div class="cta-box">
          <div class="section-badge">СТАНЬ ЧАСТЬЮ КЛУБА</div>
          <h2>Готов увидеть настоящий Млечный Путь?</h2>
          <p>Заполни короткую анкету. Координатор добавит тебя в закрытый чат выездов и распределит в экипаж.</p>

          <form class="join-form" onsubmit="event.preventDefault(); alert('Спасибо! Заявка принята, координатор свяжется с тобой в Telegram.');">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Имя</label>
                <input type="text" class="form-input" placeholder="Как тебя зовут?" required>
              </div>
              <div class="form-group">
                <label class="form-label">Telegram для связи</label>
                <input type="text" class="form-input" placeholder="@username" required>
              </div>
            </div>

            <!-- Радио-кнопки выбора уровня и техники -->
            <div class="form-group">
              <label class="form-label">Твой опыт и снаряжение:</label>
              <div class="radio-options">
                <label class="radio-card">
                  <input type="radio" name="experience" value="newbie" checked>
                  <span class="radio-custom"></span>
                  <span class="radio-text">
                    <strong>Новичок</strong>
                    <small>Еду впервые, техники нет</small>
                  </span>
                </label>

                <label class="radio-card">
                  <input type="radio" name="experience" value="photo">
                  <span class="radio-custom"></span>
                  <span class="radio-text">
                    <strong>Есть фотоаппарат</strong>
                    <small>Хочу учиться астрофото</small>
                  </span>
                </label>

                <label class="radio-card">
                  <input type="radio" name="experience" value="advanced">
                  <span class="radio-custom"></span>
                  <span class="radio-text">
                    <strong>Своя оптика / телескоп</strong>
                    <small>Готов делиться опытом</small>
                  </span>
                </label>
              </div>
            </div>

            <!-- Селектор авто -->
            <div class="form-group">
              <label class="form-label">Как планируешь добираться?</label>
              <select class="form-select">
                <option value="passenger">Ищу свободное место в машине (пассажир)</option>
                <option value="driver">Поеду на своем авто (могу взять 1–3 попутчиков)</option>
                <option value="driver-solo">Поеду на своем авто (мест нет)</option>
              </select>
            </div>

            <button type="submit" class="btn btn-primary btn-submit">Отправить анкету в клуб</button>
            <div class="form-privacy">Нажимая кнопку, ты соглашаешься с правилами ночной светомаскировки и безопасности.</div>
          </form>
        </div>
      </div>
    </section>

    <!-- ЗАДАНИЕ 2: Блок контактов -->
    <section id="contacts">
      <div class="container">
        <div class="section-head">
          <div class="section-badge">СВЯЗЬ СО ШТАБОМ</div>
          <h2>Контакты клуба <?php echo $siteName; ?></h2>
          <p>По вопросам снаряжения, вступления в экипажи и партнерства.</p>
        </div>

        <div class="contacts-grid">
          <div class="contact-card">
            <span class="contact-label">Адрес</span>
            <p class="contact-value"><?php echo $orgAddress; ?></p>
          </div>

          <div class="contact-card">
            <span class="contact-label">Телефон</span>
            <p class="contact-value">
              <a href="tel:<?php echo $orgPhone; ?>"><?php echo $orgPhone; ?></a>
            </p>
          </div>

          <div class="contact-card">
            <span class="contact-label">Электронная почта</span>
            <p class="contact-value">
              <a href="mailto:<?php echo $orgEmail; ?>"><?php echo $orgEmail; ?></a>
            </p>
          </div>

          <div class="contact-card">
            <p class="contact-value">
              <?php echo "Режим работы: " . $workHours; ?>
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- ЗАДАНИЕ 6: Временный диагностический вывод (удалить после скриншота) -->
        <div class="container">
          <pre class="debug-pre"><?php
            echo "=== 1. ПРОВЕРКА РАБОЧИХ ПЕРЕМЕННЫХ ===\n";
            var_dump($cardTitle);
            var_dump(RATE_PER_KM);
            var_dump($distanceKm);
            var_dump($totalTripCost);

            echo "\n=== 2. ПРОВЕРКА ТИПА ЧИСЛА И СТРОКИ ===\n";
            $testTariff = 12;
            var_dump($testTariff);

            $testTariff = "12";
            var_dump($testTariff);

            echo "\n=== 3. ПРОВЕРКА extraInfo И isset() ===\n";
            $extraInfo = null;
            var_dump($extraInfo);
            var_dump(isset($extraInfo));

            $extraInfo = "";
            var_dump($extraInfo);
            var_dump(isset($extraInfo));

            $extraInfo = 0;
            var_dump($extraInfo);
            var_dump(isset($extraInfo));
          ?></pre>
        </div>
  </main>

  <!-- Полноценный Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="logo">
            <div class="logo-dot"></div>
            <?php echo $siteName; ?>
          </a>
          <p><?php echo $orgAddress; ?><br>Тел: <?php echo $orgPhone; ?></p>
        </div>

        <div class="footer-col">
          <div class="footer-title">Разделы</div>
          <ul>
            <li><a href="index.php">Главная</a></li>
            <li><a href="events.php">Календарь экспедиций</a></li>
            <li><a href="gallery.php">Галерея снимков</a></li>
            <li><a href="#about">О клубе</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <div class="footer-title">Материалы</div>
          <ul>
            <li><a href="events.php#gear-checklist">Чек-лист экипировки</a></li>
            <li><a href="events.php#spots-catalog">Карта спотов Bortle</a></li>
            <li><a href="#faq">Регламент лагеря</a></li>
            <li><a href="gallery.php#club-gear">Оптика сообщества</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <div class="footer-title">Сообщество</div>
          <ul>
            <li><a href="#" onclick="alert('Ссылка на закрытый канал в Telegram'); return false;">Telegram-канал</a></li>
            <li><a href="#" onclick="alert('Ссылка на сервер сообщества в Discord'); return false;">Discord-сервер</a></li>
            <li><a href="#" onclick="alert('Группа сообщества во ВКонтакте'); return false;">Группа ВКонтакте</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2026 Астрономический клуб <?php echo $siteName; ?>. Учебный проект по веб-дизайну.</p>
        <span class="footer-tag">Dark Sky Initiative Supporter</span>
      </div>
    </div>
  </footer>

  <!-- Таймер обратного отсчета -->
  <script>
    const targetDate = new Date('2026-11-14T19:00:00').getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const difference = targetDate - now;

      if (difference <= 0) {
        document.getElementById('days').innerText = '00';
        document.getElementById('hours').innerText = '00';
        document.getElementById('minutes').innerText = '00';
        document.getElementById('seconds').innerText = '00';
        return;
      }

      const days = Math.floor(difference / (1000 * 60 * 60 * 24));
      const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((difference % (1000 * 60)) / 1000);

      document.getElementById('days').innerText = String(days).padStart(2, '0');
      document.getElementById('hours').innerText = String(hours).padStart(2, '0');
      document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
      document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
  </script>

  <!-- Скрипт мобильного бургер-меню -->
  <script>
    const burgerBtn = document.getElementById('burger-toggle');
    const navMenu = document.getElementById('nav-menu');

    burgerBtn.addEventListener('click', () => {
      burgerBtn.classList.toggle('open');
      navMenu.classList.toggle('active');
    });

    navMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        burgerBtn.classList.remove('open');
        navMenu.classList.remove('active');
      });
    });
  </script>

</body>
</html>
