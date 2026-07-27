# SEO Content Tool

**AI-powered SEO content generation tool** на базе Laravel 10 + Google Gemini API.

Инструмент для автоматизированного создания SEO-оптимизированного контента: статьи, рерайт существующих материалов и линкбилдинг-кампании.

## Возможности

| Режим | Описание |
|-------|----------|
| 📝 **Статья** | Генерация структуры и контента с нуля: анализ конкурентов → AI-структура (H2-H6) → поблочный контент (текст, таблицы, списки, FAQ) → финальный HTML |
| ✏️ **Рерайт** | Переписывание существующей статьи с улучшением SEO-показателей, уникальности и структуры |
| 🔗 **Линкбилдинг** | Генерация крауд-маркетинговых материалов с естественным вхождением анкора и ссылки |

### Пошаговый workflow

1. **Скраппинг конкурентов** — парсинг title, description, H1, структуры заголовков и полного текста
2. **AI-генерация структуры** — анализ конкурентов + ключевые слова → оптимальная структура статьи
3. **Генерация контента** — для каждого раздела создаётся SEO-текст с учётом плотности ключевых слов
4. **Сборка HTML** — автоматическая конвертация в готовый к публикации HTML

### Дополнительно

- Сохранённые промпты
- Настройка плотности ключевых слов (%)
- Выбор геотаргетинга (global, Россия, Казахстан, Беларусь)
- Мультиязычность (Русский, English)
- Копирование HTML в буфер / скачивание файлом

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
# 1. Клонировать репозиторий
git clone git@github.com:Max-Semian/Docker_Laravel_App.git
cd Docker_Laravel_App

# 2. Указать Gemini API ключ в src/.env
# GEMINI_API_KEY=your-key-here

# 3. Запустить контейнеры
docker compose up -d --build

# 4. Открыть в браузере
# http://localhost:8000/seo-tool
# http://localhost:8080 — phpMyAdmin
```

## Структура проекта

```
Docker_Laravel_App/
├── docker/                  # Docker-файлы (entrypoint)
├── nginx_config/            # Конфиг Nginx
├── docker-compose.yml       # Сервисы: app, nginx, mysql, phpmyadmin
├── Dockerfile               # PHP 8.1-fpm + Composer
└── src/                     # Laravel приложение
    ├── app/
    │   ├── Models/          # SeoProject, SeoSavedPrompt
    │   ├── Services/        # GeminiAI, Scraper, SeoProjectService
    │   └── Http/Controllers/# SeoProjectController, AjaxController
    ├── database/migrations/ # Таблицы seo_projects, seo_saved_prompts
    └── resources/views/     # Blade-шаблоны (index, workspace)# laravel-seo-tool
