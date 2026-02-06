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
            <span class="section-tag">Юридическая документация</span>
            <h1>Политика использования файлов cookie</h1>

            <div class="legal-content">
                <p class="lead-text">
                    Добро пожаловать на <strong><?= $domainTitle ?></strong>! Чтобы улучшить ваш опыт
                    взаимодействия с нашим ресурсом, обеспечить стабильную работу платформы и
                    анализировать предпочтения пользователей, мы используем файлы cookie и
                    схожие технологии отслеживания.
                </p>

                <h2>Что такое файлы cookie?</h2>
                <p>
                    Файл cookie — это небольшой текстовый файл, который веб-сайт сохраняет на вашем устройстве 
                    (компьютере, планшете или смартфоне), когда вы его посещаете. Это позволяет платформе 
                    <strong><?= $domainTitle ?></strong> "запоминать" ваши действия и настройки 
                    (например, язык, предпочтения в консалтинге, регион Италия и другие параметры) 
                    в течение определенного времени, чтобы вам не приходилось вводить их заново.
                </p>

                <h2>Какие типы файлов cookie мы используем?</h2>
                <p>
                    Все используемые на <strong><?= $fullDomain ?></strong> файлы cookie делятся на следующие категории:
                </p>
                <ul class="legal-list">
                    <li>
                        <strong>Строго необходимые:</strong> Они критически важны для функционирования сайта. Без них вы не сможете перемещаться по страницам <strong><?= $domainTitle ?></strong> или пользоваться защищенными разделами.
                    </li>
                    <li>
                        <strong>Аналитические:</strong> Помогают нам собирать анонимную информацию о том, как посетители используют наш сайт, позволяя нам улучшать структуру консалтинг-блога.
                    </li>
                    <li>
                        <strong>Функциональные:</strong> Позволяют запоминать ваш выбор для персонализированного опыта в рамках изучения наших инновационных стратегий.
                    </li>
                    <li>
                        <strong>Маркетинговые:</strong> Используются для отображения релевантных предложений и материалов, соответствующих вашим бизнес-интересам.
                    </li>
                </ul>

                <h2>Зачем мы используем файлы cookie?</h2>
                <ul class="legal-list">
                    <li>Обеспечение безопасной и бесперебойной работы платформы.</li>
                    <li>Анализ пользовательского опыта для оптимизации качества контента.</li>
                    <li>Персонализация предложений для пользователей в странах ЕС (Италия).</li>
                    <li>Предоставление экспертных решений на базе ваших предпочтений.</li>
                </ul>

                <h2>Управление файлами cookie</h2>
                <p>
                    Вы имеете полный контроль над использованием cookie. Большинство браузеров позволяют блокировать или удалять файлы cookie через настройки. Обратите внимание: отключение некоторых типов cookie может ограничить доступ к полному функционалу сайта <strong><?= $fullDomain ?></strong>.
                </p>

                <h2>Сторонние сервисы</h2>
                <p>
                    Мы можем использовать внешние аналитические инструменты и библиотеки (например, для отрисовки графиков и визуализации данных). Эти сервисы могут устанавливать собственные cookie для сбора информации о вашей активности.
                </p>

                <div class="contact-info-block">
                    <h2>Контактная информация</h2>
                    <p>
                        Если у вас остались вопросы касательно данной политики на <strong><?= $domainTitle ?></strong>, наша служба поддержки готова помочь:
                    </p>
                    <ul class="contact-data">
                        <li><strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a></li>
                        <li><strong>Телефон:</strong> <a href="tel:+390697637810">+39 06 9763 7810</a></li>
                        <li><strong>Адрес:</strong> Via Dante, 14, 20121 Milano MI, Italy</li>
                    </ul>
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