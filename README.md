# Docker Laravel App — SEO Tool + Promotion Analyzer

Два AI-инструмента в одном Laravel-приложении на Docker.

---

## 1️⃣ SEO Content Tool

**AI-powered SEO content generation** через Google Gemini API.

### Возможности
- 📝 **Статья** — анализ конкурентов → AI-структура → поблочный контент → HTML
- ✏️ **Рерайт** — улучшение SEO существующей статьи
- 🔗 **Линкбилдинг** — крауд-маркетинговые материалы с анкором

**URL:** `/seo-tool`

---

## 2️⃣ Promotion Analyzer

**AI-анализ промоакций и бонусных механик** — парсинг и оценка условий.

### Возможности
- 🏠 **Главная** — статистика, избранные предложения, последние добавленные
- 📋 **Каталог акций** — фильтрация по типу, статусу, бренду + AJAX infinite scroll
- 🔍 **Детальный просмотр** — параметры предложения, вердикт AI, скрытые условия
- 🏢 **Бренды** — список компаний со сгруппированными акциями
- 🤖 **AI-парсинг** — анализ страниц и текстов через Gemini (ScraperAPI как опция)

**URL:** `/` (главная), `/bonuses`, `/bonuses/{slug}`, `/brands`, `/brands/{slug}`

---

## Админ-панель

- 📊 **Дашборд** — статистика, модерация, featured-переключение
- 🤖 **AI Парсер** — загрузка предложений по URL или из текста

## Технологический стек

| Слой | Технологии |
|------|------------|
| **Backend** | PHP 8.1, Laravel 10, Eloquent ORM |
| **AI** | Google Gemini API (gemini-2.5-flash) |
| **Frontend** | Blade, Tailwind CSS, Alpine.js |
| **БД** | MySQL 8.0 |
| **Инфраструктура** | Docker, Docker Compose, Nginx, phpMyAdmin |

## Быстрый старт

```bash
git clone git@github.com:Max-Semian/Docker_Laravel_App.git
cd Docker_Laravel_App

# Указать API ключи в src/.env
# GEMINI_API_KEY=your-key-here
# SCRAPER_API_KEY=your-scraperapi-key-here (опционально)

docker compose up -d --build

# http://localhost:8000          — Promotion Analyzer
# http://localhost:8000/seo-tool — SEO Content Tool
# http://localhost:8080          — phpMyAdmin
```

## Структура проекта

```
Docker_Laravel_App/
├── docker/                  # Entrypoint-скрипт
├── nginx_config/            # Конфиг Nginx
├── docker-compose.yml       # app, nginx, mysql, phpmyadmin
├── Dockerfile               # PHP 8.1-fpm + Composer
└── src/                     # Laravel приложение
    ├── app/
    │   ├── Models/          # SeoProject, Bonus, Brand, BonusTranslation, Admin, AffiliateStat
    │   ├── Services/        # GeminiAI, Scraper, SeoProjectService, BonusAnalyzerService
    │   └── Http/            # Контроллеры + Admin middleware
    ├── database/migrations/ # Все таблицы
    └── resources/views/     # Blade: seo-tool/ + bonus-parser/ + admin/