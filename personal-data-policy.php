<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Экспертный консалтинг и инновации</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='20' y='20' width='60' height='60' rx='15' fill='none' stroke='%236366f1' stroke-width='8'/><circle cx='50' cy='50' r='15' fill='%236366f1'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Space+Grotesque:wght@500;700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-canvas-wrapper">
        <canvas id="bg-canvas"></canvas>
    </div>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__icon"><i data-lucide="activity"></i></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            <nav class="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#strategies" class="nav__link">Стратегии</a></li>
                    <li><a href="./#insights" class="nav__link">Инсайты</a></li>
                    <li><a href="./#expertise" class="nav__link">Экспертиза</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                </ul>
            </nav>
            <a href="./#contact" class="btn btn--header">Связаться</a>
            <button class="burger" id="burger">
                <span></span>
            </button>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="section-tag">Privacy & Security</span>
            <h1>Политика обработки персональных данных</h1>

            <div class="legal-content">
                <div class="policy-intro">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных (далее —
                        «Политика») определяет порядок и условия обработки персональных
                        данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                        устанавливает меры по обеспечению безопасности этих данных в соответствии с регламентами ЕС.
                    </p>
                    <p>
                        1.1. Соблюдение прав и свобод граждан при обработке их данных — наш приоритет. Мы гарантируем защиту прав на неприкосновенность частной жизни и коммерческую тайну в рамках предоставления консалтинговых услуг.
                    </p>
                    <p>
                        1.2. Настоящая Политика применяется ко всей информации, которую
                        Оператор может получить о посетителях (далее — «Пользователи»)
                        веб-сайта <strong><?= $fullDomain ?></strong>.
                    </p>
                </div>

                <div class="policy-section">
                    <h2>2. Основные понятия</h2>
                    <ul class="terminology-list">
                        <li>
                            <strong>Веб-сайт</strong> — совокупность графических и
                            информационных материалов, доступных по адресу <strong><?= $fullDomain ?></strong>.
                        </li>
                        <li><strong>Пользователь</strong> — любой посетитель веб-сайта.</li>
                        <li>
                            <strong>Персональные данные</strong> — любая информация,
                            относящаяся прямо или косвенно к определенному Пользователю.
                        </li>
                        <li>
                            <strong>Обработка данных</strong> — автоматизированное или ручное действие (сбор, хранение, уточнение, удаление).
                        </li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 30px 0;">
                        <div class="data-item" style="background: #fff; padding: 20px; border: 1px solid var(--gray-light); border-radius: 16px; display: flex; align-items: center; gap: 15px;">
                            <i data-lucide="user-check" style="color: var(--accent-color);"></i>
                            <div>
                                <strong style="display: block;">Личные данные:</strong>
                                <span style="font-size: 0.9rem; color: var(--gray-dark);">Имя, Email, контактный телефон.</span>
                            </div>
                        </div>
                        <div class="data-item" style="background: #fff; padding: 20px; border: 1px solid var(--gray-light); border-radius: 16px; display: flex; align-items: center; gap: 15px;">
                            <i data-lucide="fingerprint" style="color: var(--accent-color);"></i>
                            <div>
                                <strong style="display: block;">Технические данные:</strong>
                                <span style="font-size: 0.9rem; color: var(--gray-dark);">Cookies, IP-адрес, тип браузера.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="policy-section">
                    <h2>4. Цели обработки данных</h2>
                    <ul class="legal-list">
                        <li>Идентификация Пользователя для предоставления доступа к инновационным инструментам платформы.</li>
                        <li>Установление обратной связи для проведения бесплатных консультаций.</li>
                        <li>Реализация стратегий роста и предоставление экспертных инсайтов.</li>
                        <li>Улучшение качества работы консалтинг-блога и адаптация контента под рынок Италии.</li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h2>5. Правовые основания</h2>
                    <p>Обработка данных осуществляется на основании вашего добровольного согласия при заполнении формы обратной связи или при активации файлов «cookie» в настройках вашего браузера. Мы не передаем ваши данные третьим лицам без явного уведомления.</p>
                </div>

                <div class="policy-section contact-footer-policy" style="margin-top: 50px; padding: 30px; background: var(--bg-color); border-radius: 20px; text-align: center;">
                    <h2>6. Вопросы и отзывы</h2>
                    <p>Для запроса на удаление или изменение ваших данных, пожалуйста, направьте официальное обращение:</p>
                    <div style="margin-top: 20px;">
                        <a href="mailto:hello@<?= $fullDomain ?>" class="policy-mail" style="font-size: 1.2rem; font-weight: 700; color: var(--accent-color);">hello@<?= $fullDomain ?></a>
                        <p style="margin-top: 10px; font-size: 0.85rem;">Via Dante, 14, 20121 Milano MI, Italy</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo logo--footer">
                        <span class="logo__text"><?= $domainTitle ?></span>
                    </a>
                    <p class="footer__description">
                        Переосмыслите подход к развитию бизнеса с помощью экспертных решений нового поколения.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#strategies">Стратегии</a></li>
                        <li><a href="./#expertise">Экспертиза</a></li>
                        <li><a href="./#blog">Блог</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Юридическая информация</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Политика конфиденциальности</a></li>
                        <li><a href="./cookies.php">Cookie файлы</a></li>
                        <li><a href="./terms.php">Условия использования</a></li>
                        <li><a href="./return.php">Политика возврата</a></li>
                        <li><a href="./contact.php">Контакты</a></li>
                        <li><a href="./disclaimer.php">Отказ от ответственности</a></li>
                        <li><a href="./personal-data-policy.php">Обработка данных</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact-info">
                        <li>
                            <i data-lucide="phone" class="icon-sm"></i>
                            <a href="tel:+390697637810">+39 06 9763 7810</a>
                        </li>
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>Via Dante, 14, 20121 Milano MI, Italy</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer__bottom">
                <p>&copy; 2026 <?= $fullDomain ?>. Все права защищены. Предложение активно в странах ЕС.</p>
            </div>
        </div>
    </footer>
    <div class="cookie-popup" id="cookie-popup">
        <div class="cookie-popup__content">
            <div class="cookie-popup__icon">
                <i data-lucide="cookie"></i>
            </div>
            <div class="cookie-popup__text">
                <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            </div>
            <div class="cookie-popup__actions">
                <button class="btn btn--small btn--primary" id="cookie-accept">Принять</button>
            </div>
        </div>
    </div>
    
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu__container">
            <ul class="mobile-menu__list">
                <li><a href="./#hero" class="mobile-menu__link">Главная</a></li>
                <li><a href="./#strategies" class="mobile-menu__link">Стратегии</a></li>
                <li><a href="./#insights" class="mobile-menu__link">Инсайты</a></li>
                <li><a href="./#expertise" class="mobile-menu__link">Экспертиза</a></li>
                <li><a href="./#blog" class="mobile-menu__link">Блог</a></li>
                <li><a href="./#contact" class="mobile-menu__link btn btn--primary">Связаться</a></li>
            </ul>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>