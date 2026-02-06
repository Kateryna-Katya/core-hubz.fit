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
            <span class="section-tag">Payment & Refunds</span>
            <h1>Политика возврата средств</h1>
            
            <div class="legal-content">
                <div class="policy-hero-card refund-accent" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); padding: 30px; border-radius: 20px; margin-bottom: 40px;">
                    <p style="margin-bottom: 0;">
                        Мы стремимся к максимальной прозрачности во взаимоотношениях с нашими клиентами. 
                        В <strong><?= $domainTitle ?></strong> предусмотрена четкая процедура возврата средств, 
                        основанная на качестве предоставляемых экспертных услуг и защите прав потребителей в рамках законодательства Италии и ЕС.
                    </p>
                </div>

                <h2>Условия для оформления возврата</h2>
                <div class="refund-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-bottom: 50px;">
                    <div class="refund-card" style="background: #fff; padding: 30px; border-radius: 24px; border: 1px solid var(--gray-light); transition: var(--transition);">
                        <i data-lucide="file-text" style="color: var(--accent-color); margin-bottom: 20px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 15px;">Несоответствие программе</h3>
                        <p style="font-size: 0.9rem; color: var(--gray-dark);">Если содержание консультационных материалов существенно отличается от заявленного на платформе <strong><?= $domainTitle ?></strong>.</p>
                    </div>
                    <div class="refund-card" style="background: #fff; padding: 30px; border-radius: 24px; border: 1px solid var(--gray-light); transition: var(--transition);">
                        <i data-lucide="settings" style="color: var(--accent-color); margin-bottom: 20px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 15px;">Технические проблемы</h3>
                        <p style="font-size: 0.9rem; color: var(--gray-dark);">Критические ошибки на стороне <strong><?= $fullDomain ?></strong>, препятствующие доступу к инновационной инфраструктуре.</p>
                    </div>
                    <div class="refund-card" style="background: #fff; padding: 30px; border-radius: 24px; border: 1px solid var(--gray-light); transition: var(--transition);">
                        <i data-lucide="clock" style="color: var(--accent-color); margin-bottom: 20px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 15px;">Период охлаждения</h3>
                        <p style="font-size: 0.9rem; color: var(--gray-dark);">Отказ в течение 14 дней с момента оплаты при условии, что экспертные решения не были использованы в полном объеме.</p>
                    </div>
                </div>

                <div class="procedure-block" style="background: var(--bg-color); padding: 40px; border-radius: 30px; margin-bottom: 50px;">
                    <h2>Процедура запроса на возврат</h2>
                    <p style="margin-bottom: 30px;">Чтобы инициировать процедуру на платформе <strong><?= $domainTitle ?></strong>, выполните следующие шаги:</p>
                    <div class="steps-mini" style="display: grid; gap: 15px;">
                        <div class="step-mini" style="display: flex; align-items: center; gap: 15px;">
                            <span style="width: 32px; height: 32px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">1</span>
                            Письмо на <a href="mailto:hello@<?= $fullDomain ?>" style="color: var(--accent-color); font-weight: 600;">hello@<?= $fullDomain ?></a>
                        </div>
                        <div class="step-mini" style="display: flex; align-items: center; gap: 15px;">
                            <span style="width: 32px; height: 32px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">2</span>
                            Тема сообщения: «Запрос на возврат средств»
                        </div>
                        <div class="step-mini" style="display: flex; align-items: center; gap: 15px;">
                            <span style="width: 32px; height: 32px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">3</span>
                            Укажите ФИО, Email и название выбранной стратегии роста
                        </div>
                        <div class="step-mini" style="display: flex; align-items: center; gap: 15px;">
                            <span style="width: 32px; height: 32px; background: var(--accent-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">4</span>
                            Приложите краткое описание причины запроса
                        </div>
                    </div>
                </div>

                <h2>Сроки и способ возврата</h2>
                <p>
                    После одобрения вашего запроса, возврат денежных средств будет
                    произведен в течение <strong>7–14 рабочих дней</strong>. Средства возвращаются
                    тем же способом, которым была совершена оплата. Обратите внимание, что фактический срок зачисления
                    зависит от регламента вашего банка в <strong>Италии</strong> или стране вашего пребывания.
                </p>

                <div class="warning-block" style="margin-top: 50px; border-top: 1px solid var(--gray-light); padding-top: 40px;">
                    <h2 style="color: #ef4444;">Исключения и ограничения</h2>
                    <ul class="legal-list">
                        <li>Запрос подан по истечении 14 календарных дней с момента совершения транзакции.</li>
                        <li>Пользователь уже получил доступ к более чем 50% материалов программы или стратегии.</li>
                        <li>Технические проблемы вызваны на стороне пользователя (соединение, ПО).</li>
                        <li>Выявлено нарушение условий Пользовательского соглашения <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="contact-footer-policy" style="margin-top: 60px; text-align: center;">
                    <h2>Свяжитесь с нами</h2>
                    <p>По всем вопросам, связанным с возвратом средств, обращайтесь в нашу службу заботы о клиентах:</p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="btn btn--primary" style="margin-top: 20px;">hello@<?= $fullDomain ?></a>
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