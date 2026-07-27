# Docker Laravel App — SEO Tool + Bonus Parser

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

## 2️⃣ Smart Bonus Navigator (Bonus Parser)

**AI-анализ бонусов казино** — парсинг и оценка условий (вейджер, лимиты, скрытые риски).

### Возможности
- 🏠 **Главная** — статистика, избранные бонусы, последние добавленные
- 📋 **Каталог бонусов** — фильтрация по типу, статусу, бренду + AJAX infinite scroll
- 🔍 **Детальный просмотр** — параметры бонуса, вердикт AI, скрытые условия
- 🏢 **Бренды** — список казино со сгруппированными бонусами
- 🤖 **AI-парсинг** — анализ через Gemini (ScraperAPI как опция)

**URL:** `/` (главная), `/bonuses`, `/bonuses/{slug}`, `/brands`, `/brands/{slug}`

---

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
# 1. Клонировать
git clone git@github.com:Max-Semian/Docker_Laravel_App.git
cd Docker_Laravel_App

# 2. Указать API ключи в src/.env
# GEMINI_API_KEY=your-gemini-key-here
# SCRAPER_API_KEY=your-scraperapi-key-here (опционально)

# 3. Запустить контейнеры
docker compose up -d --build

# 4. Открыть в браузере
# http://localhost:8000          — Smart Bonus Navigator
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
    │   ├── Models/          # SeoProject, Bonus, Brand, BonusTranslation
    │   ├── Services/        # GeminiAI, Scraper, SeoProjectService, BonusAnalyzerService
    │   └── Http/Controllers/# SeoProject*, Bonus, Brand, Home
    ├── database/migrations/ # Все таблицы
    └── resources/views/     # Blade: seo-tool/ + bonus-parser/