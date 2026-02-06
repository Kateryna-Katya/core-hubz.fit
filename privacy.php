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
            <span class="section-tag">Privacy Policy</span>
            <h1>Политика конфиденциальности</h1>

            <div class="legal-content">
                <div class="policy-hero-card" style="background: rgba(99, 102, 241, 0.05); padding: 30px; border-radius: 20px; border: 1px dashed var(--accent-color); margin-bottom: 30px;">
                    <p style="margin-bottom: 0;">
                        Настоящая Политика конфиденциальности распространяется на персональные данные,
                        предоставляемые клиентами <strong><?= $domainTitle ?></strong> как для оказания услуг по экспертному консалтингу, так и для других взаимодействий в рамках нашей цифровой инфраструктуры.
                    </p>
                </div>

                <div class="policy-notice" style="margin-bottom: 40px; font-style: italic; color: var(--gray-dark);">
                    <p>
                        <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения в положения Политики. Предоставляя свои данные через формы на сайте <strong><?= $fullDomain ?></strong>, вы даете полное согласие на их обработку способами, предусмотренными настоящим документом.
                    </p>
                </div>

                <h2>Порядок сбора, хранения и уничтожения</h2>
                <div class="storage-info" style="display: flex; gap: 30px; margin: 30px 0;">
                    <div class="storage-item" style="display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="history" style="color: var(--accent-color);"></i>
                        <span>Срок хранения до <strong>75 лет</strong></span>
                    </div>
                    <div class="storage-item" style="display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="user-check" style="color: var(--accent-color);"></i>
                        <span>Только с вашего согласия</span>
                    </div>
                </div>
                <p>
                    Для предотвращения утечки данных мы используем передовые методы защиты информации. Уничтожение или блокирование данных осуществляется по вашему запросу или при достижении целей сбора в рамках законодательства ЕС.
                </p>

                <div class="data-collection-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 40px 0;">
                    <div class="data-box" style="background: #fff; padding: 30px; border-radius: 20px; border: 1px solid var(--gray-light);">
                        <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 1.1rem;">
                            <i data-lucide="cpu" style="color: var(--accent-color); width: 20px;"></i> Техническая информация
                        </h3>
                        <ul class="legal-list" style="font-size: 0.9rem;">
                            <li>IP-адрес и время доступа к платформе</li>
                            <li>Источники перехода на <strong><?= $fullDomain ?></strong></li>
                            <li>Данные браузера и история просмотров секций</li>
                        </ul>
                    </div>
                    <div class="data-box" style="background: #fff; padding: 30px; border-radius: 20px; border: 1px solid var(--gray-light);">
                        <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 1.1rem;">
                            <i data-lucide="contact-2" style="color: var(--accent-color); width: 20px;"></i> Персонализация
                        </h3>
                        <ul class="legal-list" style="font-size: 0.9rem;">
                            <li>Ваше имя (для обращения)</li>
                            <li>E-mail и контактный номер телефона</li>
                            <li>Информация о запрошенных стратегиях и услугах</li>
                        </ul>
                    </div>
                </div>

                <h2>Цели обработки персональных данных</h2>
                <ul class="legal-list">
                    <li>Предоставление доступа к аналитическим инструментам <strong><?= $domainTitle ?></strong>.</li>
                    <li>Учет ваших предпочтений при формировании индивидуальных стратегий роста.</li>
                    <li>Информирование о новых экспертных материалах и инсайтах в нашем блоге.</li>
                    <li>Обеспечение оперативной обратной связи по вашим запросам.</li>
                </ul>

                <h2>Использование Cookies</h2>
                <p>
                    Файлы cookie позволяют нам анализировать трафик и сохранять ваши предпочтения (например, настройки региона Италия), чтобы сделать использование консалтинг-блога удобнее. Вы всегда можете ограничить использование cookie в настройках вашего браузера.
                </p>

                <div class="rights-block" style="margin-top: 50px; padding: 40px; border-radius: 24px; background: var(--text-color); color: #fff; text-align: center;">
                    <h2 style="color: #fff; margin-bottom: 15px;">Ваши права</h2>
                    <p style="color: rgba(255,255,255,0.7); margin-bottom: 30px;">
                        Если вы хотите отозвать согласие, отредактировать свои данные или полностью прекратить их обработку, свяжитесь с нашей службой поддержки:
                    </p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary" style="background: var(--accent-color); border: none; color: #fff; padding: 15px 40px;">hello@<?= $fullDomain ?></a>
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