Price Tracker - Сервіс стеження за ціною оголошень OLX
Сервіс дозволяє підписатись на зміну ціни оголошення на OLX і отримувати сповіщення на email.

Стек: PHP 8.3, MySQL 8.0, Apache, Docker / Docker Compose, PHPUnit 12.

Запуск проекту
1. Клонувати або скопіювати проект
2. Запустити контейнери
  docker compose up -d
3. Створити таблиці в базі даних  
  відкрити в браузері http://localhost:8080/database/datatables.php
4. Відкрити сервіс  
  http://localhost:8080
  
Функціонал
1. Користувач залишає посилання на оголошення OLX і свій email
2. Посилання перевіряється по масці
3. Якщо користувач новий - надсилається лист з посиланням для верифікації
Стеження за ціною
4. Кожну годину крон парсить ціни всіх оголошень
5. Якщо ціна змінилась - всім підписникам з підтвердженим email надсилається лист з новою та старою ціною
6. Одне оголошення перевіряється один раз незалежно від кількості підписників
Відправка листів
7. Листи зберігаються в чергу в таблиці email_lists
8. Окремий крон відправляє листи кожну хвилин
9. Використовується lock-файл щоб уникнути паралельного запуску

Структура бази даних
users - Користувачі (email, статус верифікації)
advert_list - Оголошення (URL, поточна ціна)
users_adverts - Зв'язок користувачів з оголошеннями
advert_pars_log - Історія змін цін
email_lists - Черга листів для відправки

Перегляд листів
Всі листи перехоплюються Mailpit: http://localhost:8025

Тести
docker compose exec app bash
cd /var/www/html
./vendor/bin/phpunit --bootstrap tests/bootstrap.php --coverage-text --coverage-filter /var/www/html/classes tests/

Структура проекту
src/
├── index.php                   # Головна сторінка з формою підписки
├── subscribe.php               # Обробка підписки
├── verify.php                  # Верифікація email по токену
├── assets/
│   ├── css/          
│   │   └─ style.css            # Файл з стилями
│   └─── js/          
│       ├─ jquery-3.7.1.min.js  # jquery
│       └─ script.js            # Файл з скриптами
│   
├── classes/
│   ├── dbconf.php              # Підключення до бази даних (Singleton)
│   └── mailer.php              # Відправка email
├── cron/
│   ├── pars_adverts.php        # Парсинг цін оголошень
│   └── send_emails.php         # Відправка листів з черги
├── database/
│   └── datatables.php          # Створення таблиць
└── tests/
    ├── bootstrap.php
    ├── DbTest.php
    ├── MailerTest.php
    ├── UrlValidationTest.php
    └── ParsAdvertsTest.php