<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дизайн человека - Тест на тип личности. Расшифровка | ihumandesign.su</title>
    <meta name="description" content="Дизайн Человека - ваша уникальная карта к самопознанию. Тест на тип личности. Получите персональную расшифровку бодиграфа и откройте свой истинный потенциал.">
    <meta name="keywords" content="дизайн человека, human design, бодиграф, расшифровка карты, типы, профили, тест на тип личности, типы личности, рассчитать">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        
        .nav-links a:hover {
            opacity: 0.8;
        }
        
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><radialGradient id="g" cx="50%" cy="50%"><stop offset="0%" stop-color="rgba(255,255,255,0.1)"/><stop offset="100%" stop-color="rgba(255,255,255,0)"/></radialGradient></defs><circle cx="20" cy="20" r="3" fill="url(%23g)"/><circle cx="80" cy="40" r="2" fill="url(%23g)"/><circle cx="40" cy="80" r="1" fill="url(%23g)"/></svg>');
            animation: float 20s infinite linear;
        }
        
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-100vh) rotate(360deg); }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .section {
            padding: 5rem 0;
            background: white;
        }
        
        .section:nth-child(even) {
            background: #f8f9fa;
        }
        
        .section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }
        
        .intro-text {
            text-align: center;
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 3rem;
            color: #666;
        }
        
        .types-grid, .profiles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .type-card, .profile-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid #eee;
        }
        
        .type-card:hover, .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .type-icon, .profile-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .type-card h3, .profile-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .authorities-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .authority-item {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .authority-item:hover {
            transform: scale(1.05);
        }
        
        .offer-section {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 5rem 0;
        }
        
        .offer-content {
            text-align: center;
        }
        
        .offer-section h2 {
            color: white;
            font-size: 3rem;
            margin-bottom: 2rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .feature {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .feature h3 {
            color: #feca57;
            margin-bottom: 1rem;
        }
        
        .price-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 3rem 2rem;
            border-radius: 20px;
            margin: 3rem auto;
            max-width: 500px;
            text-align: center;
            border: 2px solid #feca57;
        }
        
        .price {
            font-size: 3rem;
            color: #feca57;
            font-weight: bold;
            margin: 1rem 0;
        }
        
        .testimonial {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            font-style: italic;
            border-left: 4px solid #feca57;
        }
        
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem 0;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section h2 {
                font-size: 2rem;
            }
            
            .types-grid, .profiles-grid {
                grid-template-columns: 1fr;
            }
            
            .offer-section h2 {
                font-size: 2.5rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .smooth-scroll {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="smooth-scroll">
    <header>
        <nav class="container">
            <div class="logo">ihumandesign.su</div>
            <ul class="nav-links">
                <li><a href="#about">О дизайне</a></li>
                <li><a href="#types">Типы</a></li>
                <li><a href="#profiles">Профили</a></li>
                <li><a href="#authorities">Авторитеты</a></li>
                <li><a href="#offer">Расшифровка</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Откройте Себя Заново</h1>
                <p>Дизайн Человека - ваша уникальная карта к самопознанию и истинному предназначению</p>
                <a href="#offer" class="cta-button">Получить Расшифровку 🏔</a>
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <h2>Что такое Дизайн Человека</h2>
            <div class="intro-text">
                Дизайн Человека — это прорывная система познания своей истинной природы, синтезирующая мудрость древних традиций с точностью квантовой физики. Ваш уникальный энергетический "отпечаток" — Бодиграф — рассчитывается с математической точностью на основе космических влияний в момент вашего рождения.
            </div>
            <p style="text-align: center; max-width: 900px; margin: 0 auto; font-size: 1.1rem; color: #555;">
                Это не гадание, а практическая наука о том, как ваша уникальная энергетическая конституция взаимодействует с миром. Система раскрывает механизмы принятия решений, источники жизненной силы и ключи к реализации вашего подлинного предназначения. Дизайн Человека не навязывает, кем стать — он показывает совершенство того, кем вы созданы быть.
            </p>
        </div>
    </section>

    <section id="types" class="section">
        <div class="container">
            <h2>Пять Типов в Дизайне Человека</h2>
            <div class="types-grid">
                <div class="type-card">
                    <div class="type-icon">⚡</div>
                    <h3>Генератор (70%)</h3>
                    <p>Энергетические творцы мира. Обладают неиссякаемой жизненной силой для созидания через отклик на вдохновляющие стимулы. Стратегия: ожидать возможности для отклика.</p>
                </div>
                <div class="type-card">
                    <div class="type-icon">🎯</div>
                    <h3>Манифестор (9%)</h3>
                    <p>Врожденные лидеры и катализаторы перемен. Единственный тип, способный инициировать новые циклы и влиять на ход событий. Стратегия: информировать окружающих перед действием.</p>
                </div>
                <div class="type-card">
                    <div class="type-icon">👁</div>
                    <h3>Проектор (20%)</h3>
                    <p>Мудрые наставники и системные аналитики. Видят общую картину и способны эффективно направлять энергию других. Стратегия: дождаться искреннего приглашения.</p>
                </div>
                <div class="type-card">
                    <div class="type-icon">🌙</div>
                    <h3>Рефлектор (1%)</h3>
                    <p>Живые барометры коллективного здоровья. Уникальная способность отражать состояние сообщества и принимать мудрые решения. Стратегия: ожидание полного лунного цикла.</p>
                </div>
                <div class="type-card">
                    <div class="type-icon">⚡🎯</div>
                    <h3>Ман. Генератор</h3>
                    <p>Многогранные созидатели с даром инициации. Сочетают устойчивую энергию Генератора со способностью к манифестации. Стратегия: откликаться и своевременно информировать.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="profiles" class="section">
        <div class="container">
            <h2>Профили</h2>
            <div class="intro-text">
                Профиль показывает, как вы взаимодействуете с миром и какую роль играете в жизни
            </div>
            <div class="profiles-grid">
                <div class="profile-card">
                    <div class="profile-icon">1/3</div>
                    <h3>Исследователь/Мученик</h3>
                    <p>Глубокое изучение основ через опыт проб и ошибок</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">1/4</div>
                    <h3>Исследователь/Оппортунист</h3>
                    <p>Изучение основ с влиянием через социальные связи</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">2/4</div>
                    <h3>Отшельник/Оппортунист</h3>
                    <p>Естественный талант с влиянием через дружбу</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">2/5</div>
                    <h3>Отшельник/Еретик</h3>
                    <p>Природные способности с универсальным влиянием</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">3/5</div>
                    <h3>Мученик/Еретик</h3>
                    <p>Обучение через эксперименты с практическими решениями</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">3/6</div>
                    <h3>Мученик/Образец</h3>
                    <p>Жизненный опыт через эксперименты к мудрости</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">4/6</div>
                    <h3>Оппортунист/Образец</h3>
                    <p>Влияние через дружбу к роли модели</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">4/1</div>
                    <h3>Оппортунист/Исследователь</h3>
                    <p>Социальное влияние с глубоким пониманием основ</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">5/1</div>
                    <h3>Еретик/Исследователь</h3>
                    <p>Универсальные решения на основе глубоких знаний</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">5/2</div>
                    <h3>Еретик/Отшельник</h3>
                    <p>Практические решения через естественные таланты</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">6/2</div>
                    <h3>Образец/Отшельник</h3>
                    <p>Мудрость жизни с природными способностями</p>
                </div>
                <div class="profile-card">
                    <div class="profile-icon">6/3</div>
                    <h3>Образец/Мученик</h3>
                    <p>Жизненная мудрость через постоянные эксперименты</p>
                </div>
            </div>
        </div>
    </section>

    <section id="authorities" class="section">
        <div class="container">
            <h2>Внутренние Авторитеты</h2>
            <div class="intro-text">
                Внутренний Авторитет — это ваш персональный компас для принятия жизненно важных решений, основанный на уникальной энергетической конфигурации вашего Бодиграфа
            </div>
            <div class="authorities-list">
                <div class="authority-item">
                    <h3>Эмоциональный</h3>
                    <p>Принятие решений через эмоциональную ясность после проживания полного цикла</p>
                </div>
                <div class="authority-item">
                    <h3>Сакральный</h3>
                    <p>Мгновенные решения через внутренний отклик "угу-угу" или "неа"</p>
                </div>
                <div class="authority-item">
                    <h3>Селезеночный</h3>
                    <p>Интуитивные решения в текущем моменте через внутреннее знание</p>
                </div>
                <div class="authority-item">
                    <h3>Эго</h3>
                    <p>Решения через внутреннюю силу воли и самоуважение</p>
                </div>
                <div class="authority-item">
                    <h3>G-Центр</h3>
                    <p>Решения через направление жизни и высшую любовь к себе</p>
                </div>
                <div class="authority-item">
                    <h3>Ментальный</h3>
                    <p>Решения через вербальный процесс и обсуждение с доверенными людьми</p>
                </div>
                <div class="authority-item">
                    <h3>Лунный</h3>
                    <p>Решения через наблюдение в течение полного 28-дневного цикла</p>
                </div>
            </div>
        </div>
    </section>

    <section id="offer" class="offer-section">
        <div class="container">
            <div class="offer-content">
                <h2>Ваша Уникальная Карта Human Design</h2>
                <p style="font-size: 1.3rem; margin-bottom: 2rem;">
                    Получите эксклюзивную персональную расшифровку более чем на 100 страниц — ваш индивидуальный путеводитель к раскрытию истинного потенциала и достижению жизненного предназначения
                </p>

                <div class="features-grid">
                    <div class="feature">
                        <h3>🧬 Глубинный Персональный Анализ</h3>
                        <p>Более 100 страниц детального анализа всех аспектов вашего уникального дизайна с конкретными практическими стратегиями для ежедневного применения и трансформации жизни.</p>
                    </div>
                    <div class="feature">
                        <h3>🍃 Эксклюзивный PHS-Анализ</h3>
                        <p>Революционное понимание вашего метаболизма и оптимальной среды — откройте секреты правильного питания, идеального окружения и максимизации жизненной энергии.</p>
                    </div>
                    <div class="feature">
                        <h3>💎 Трансформационные Генные Ключи</h3>
                        <p>Глубокое погружение в ваш эволюционный потенциал через Инкарнационный Крест, алхимию Даров и Теней, Жемчужную Последовательность процветания.</p>
                    </div>
                    <div class="feature">
                        <h3>🎯 Прикладные Жизненные Стратегии</h3>
                        <p>Конкретные пошаговые рекомендации для построения карьеры, гармоничных отношений, крепкого здоровья и принятия решений в соответствии с вашим аутентичным дизайном.</p>
                    </div>
                    <div class="feature">
                        <h3>⚡ Мастерство Энергетических Центров</h3>
                        <p>Исчерпывающий анализ всех 9 энергетических центров — понимание ваших источников силы, зон уязвимости и механизмов взаимодействия с коллективной энергией.</p>
                    </div>
                    <div class="feature">
                        <h3>🌟 Активация Каналов и Ворот</h3>
                        <p>Детальная расшифровка всех активированных каналов и ворот — раскрытие скрытых талантов, характерных особенностей и неиспользованного потенциала для самореализации.</p>
                    </div>
                </div>

                <div class="testimonial">
                    "Эта расшифровка стала поворотным моментом в моей жизни. Впервые я получила четкое понимание своих внутренних механизмов и научилась принимать решения, которые действительно резонируют с моей природой. Теперь я живу в потоке, а не против течения."<br>
                    <strong>— Елена, Манифестор 5/1</strong>
                </div>

                <div class="price-card">
                    <h3>Полная Трансформационная Расшифровка</h3>
                    <div style="text-decoration: line-through; color: #ccc; font-size: 1.2rem;">
                        Стоимость индивидуальных консультаций: от 31 000₽
                    </div>
                    <div class="price">5 990₽</div>
                    <p>✅ Экспресс-готовность за 24 часа<br>
                    ✅ Отправка на email и в мессенджеры<br>
                    ✅ Все премиум-разделы включены<br>
                    ✅ Доступ к материалам всегда под рукой</p>
                    <a href="https://media-seller.ru/" class="cta-button" style="margin-top: 1rem;">Заказать Трансформацию</a>
                </div>

                <div style="margin-top: 3rem;">
                    <h3 style="color: #feca57; margin-bottom: 1rem;">15 детальных разделов вашей расшифровки:</h3>
                    <div style="text-align: left; max-width: 800px; margin: 0 auto; font-size: 0.95rem; line-height: 1.8;">
                        <p><strong>1. Информация о Дизайне Человека</strong></p>
                        <p>Что такое дизайн человека и как использовать эти знания.</p>
                        
                        <p><strong>2. Расчёт вашего Бодиграфа</strong></p>
                        <p>На основе положения планет рассчитывается ваша рейв-карта.</p>
                        
                        <p><strong>3. Тип, стратегия и авторитет</strong></p>
                        <p>Как принимать решения, в чём ваше направление и «ложное Я».</p>
                        
                        <p><strong>4. Профиль</strong></p>
                        <p>Ваша социальная роль и путь реализации.</p>
                        
                        <p><strong>5. Энергетические центры</strong></p>
                        <p>Где вы устойчивы, где подвержены влиянию.</p>
                        
                        <p><strong>6. Каналы</strong></p>
                        <p>Ваши сильные стороны, внутренняя энергия и как её использовать.</p>
                        
                        <p><strong>7. Ворота</strong></p>
                        <p>Сознательные и бессознательные черты характера.</p>
                        
                        <p><strong>8. PHS-анализ</strong></p>
                        <p>Питание, диетарный режим, комфортная среда.</p>
                        
                        <p><strong>9. Переменные</strong></p>
                        <p>Цвет, Тон, База. Мотивация, восприятие мира, иммунная система.</p>
                        
                        <p><strong>10. Генные ключи — подробный анализ</strong></p>
                        <p>Как применять тени и дары для улучшения жизни.</p>
                        
                        <p><strong>11. Сводка Даров в контексте планет</strong></p>
                        <p>Связь генных ключей с планетами.</p>
                        
                        <p><strong>12. Сводка Даров и Теней</strong></p>
                        <p>Краткие тезисы для самонаблюдения.</p>
                        
                        <p><strong>13. Жемчужная последовательность</strong></p>
                        <p>Как развивать силу для материального успеха.</p>
                        
                        <p><strong>14. Последовательность Активации</strong></p>
                        <p>Ваш Инкарнационный крест и основные дары.</p>
                        
                        <p><strong>15. Последовательность Венеры</strong></p>
                        <p>Путь к гармонии в отношениях и личному счастью.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 ihumandesign.su - Дизайн Человека. Все права защищены.</p>
            <p style="margin-top: 0.5rem; opacity: 0.7;">Откройте свой истинный потенциал через науку самопознания</p>
        </div>
    </footer>

    <script>
        // Плавная прокрутка к разделам
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Анимация при прокрутке
        function animateOnScroll() {
            const elements = document.querySelectorAll('.type-card, .profile-card, .feature, .authority-item');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        }

        // Инициализация анимаций
        document.querySelectorAll('.type-card, .profile-card, .feature, .authority-item').forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });

        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
    </script>
</body>
</html>
