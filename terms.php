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
            <span class="section-tag">Terms & Conditions</span>
            <h1>Условия использования</h1>

            <div class="legal-content">
                <div class="policy-hero-card terms-accent" style="background: rgba(99, 102, 241, 0.03); border-left: 4px solid var(--accent-color); padding: 30px; border-radius: 0 20px 20px 0; margin-bottom: 40px;">
                    <p style="margin-bottom: 0;">
                        Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                        представляют собой юридически обязывающий договор между вами (далее — «Пользователь») и администрацией <strong><?= $domainTitle ?></strong>.
                        Используя наш ресурс, вы подтверждаете свое полное и безоговорочное согласие с данными Условиями в редакции 2026 года.
                    </p>
                </div>

                <div class="legal-section">
                    <h2>1. Предмет Соглашения</h2>
                    <p>
                        Оператор предоставляет Пользователю доступ к контенту сайта
                        <strong><?= $fullDomain ?></strong>, включая: экспертные аналитические материалы, статьи блога, 
                        описания стратегий пассивного дохода и инструменты для оценки перспектив проектов. 
                        Настоящее Соглашение регулирует все аспекты цифрового взаимодействия на территории Италии и других стран ЕС.
                    </p>
                </div>

                <div class="legal-section">
                    <h2>2. Обязанности и права Пользователя</h2>
                    <p>При использовании платформы <strong><?= $domainTitle ?></strong> строго запрещается:</p>
                    <ul class="legal-list">
                        <li>Распространять информацию, нарушающую законодательство ЕС или права третьих лиц.</li>
                        <li>Вмешиваться в работу программного кода или цифровой инфраструктуры <strong><?= $domainTitle ?></strong>.</li>
                        <li>Использовать автоматизированные системы (скреперы, боты) для извлечения данных без письменного согласия.</li>
                        <li>Искажать личные данные при заполнении форм на получение бесплатной консультации.</li>
                    </ul>
                </div>

                <div class="legal-section">
                    <h2>3. Интеллектуальная собственность</h2>
                    <div class="property-block" style="display: flex; gap: 20px; background: #fff; padding: 25px; border-radius: 16px; border: 1px solid var(--gray-light); align-items: flex-start; margin: 30px 0;">
                        <i data-lucide="copyright" style="color: var(--accent-color); flex-shrink: 0;"></i>
                        <p style="margin: 0; font-size: 0.95rem;">
                            Весь контент, включая уникальные методологии, дизайн-систему и AI-алгоритмы на <strong><?= $fullDomain ?></strong>, является объектом авторского права. 
                            Вам предоставляется неисключительная лицензия на чтение и ознакомление. Копирование или коммерческое использование материалов без прямой ссылки на источник запрещено.
                        </p>
                    </div>
                </div>

                <div class="legal-section">
                    <h2>4. Ограничение ответственности</h2>
                    <div class="warning-block" style="background: #fef2f2; border: 1px solid #fee2e2; padding: 25px; border-radius: 16px; margin: 30px 0;">
                        <p style="margin: 0; color: #991b1b; font-size: 0.95rem;">
                            <strong>Отказ от ответственности:</strong> Услуги и информация предоставляются по принципу <strong>«как есть» (as is)</strong>. 
                            <strong><?= $domainTitle ?></strong> не несет ответственности за финансовые или иные результаты, достигнутые Пользователем после прочтения материалов блога.
                        </p>
                    </div>
                </div>

                <div class="legal-section">
                    <h2>5. Изменения и юрисдикция</h2>
                    <p>
                        Мы оставляем за собой право обновлять данные Условия для соответствия передовым стандартам безопасности. 
                        Все споры решаются путем переговоров. В случае невозможности достижения согласия, применимым правом считается право страны регистрации Оператора (Италия).
                    </p>
                </div>

                <div class="contact-footer-policy" style="margin-top: 60px; padding-top: 40px; border-top: 1px solid var(--gray-light);">
                    <h2>Контактная информация</h2>
                    <p>Для уточнения правовых аспектов работы <strong><?= $domainTitle ?></strong>, свяжитесь с юридическим отделом:</p>
                    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                        <a href="mailto:hello@<?= $fullDomain ?>" class="policy-mail" style="font-weight: 700; color: var(--accent-color); font-size: 1.1rem;">hello@<?= $fullDomain ?></a>
                        <span>Via Dante, 14, 20121 Milano MI, Italy</span>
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