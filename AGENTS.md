# AGENTS.md

Имиджевый сайт Марины Новожиловой (управленческий учёт в 1С). SvelteKit 3 + Svelte 5 (runes), Vite 8, Tailwind 4, adapter-static, GitHub Pages.

## Команды

- Установка: `npm ci`
- Dev-сервер: `npm run dev -- --port 5191 --strictPort` (в Claude: `.claude/launch.json`, имя `novozhilova`)
- Проверка типов: `npm run check` (должно быть 0 errors, 0 warnings)
- Сборка как на Pages: `BASE_PATH=/Novozhilova npm run build`. В Git Bash нужно `MSYS_NO_PATHCONV=1 BASE_PATH=/Novozhilova npm run build`, иначе путь `/Novozhilova` портится
- Тестов нет. Проверка: `npm run check`, сборка и просмотр в браузере на ширинах около 1440, 375 и 320

## Публикация

- Пуш в `main` сразу публикует сайт: `.github/workflows/deploy.yml` → https://slavadobro.github.io/Novozhilova/
- Статус деплоя: `gh run list --branch main --limit 1`

## Нельзя без прямой просьбы пользователя

- Пушить в `main` (это публикация).
- Менять контакты и реквизиты в `src/lib/site.ts` и подвале: они настоящие.
- Указывать Claude соавтором в коммитах.

## WordPress-версия

- Рабочий сайт: https://marina-finance.ru (REG.RU, ispmanager). Архивы на него загружает пользователь, тексты там правит владелец в «Содержании сайта».
- `wordpress/marina-finance` — тема, `wordpress/marina-finance-content` — плагин с текстами. Стили темы правятся прямо в `assets/css/site.css`, сборки нет.
- Архивы для загрузки: `python wordpress/build.py`, результат в `wordpress/dist/`. Перед выпуском поднять `Version` в `style.css` и в заголовке плагина.
- Стенд: в папке `wordpress` запустить `docker compose up -d`, сайт на http://localhost:8092. Вход и команды описаны в начале `docker-compose.yml`. Порты 8088 и 8089 заняты стендами brobobber.
- Перед сдачей проверять архивы из `dist` на стенде: сайт, сохранение и отмену в админке, страницу и 404 на 1440, 375 и 320.
- Текст или вёрстку меняем и в Svelte-версии, и здесь, пока живы обе. Исключение: политика и уведомление о куки есть только здесь.
- Счётчики и рекламные коды живут только в «Содержание сайта → Куки и политика». В тему их не вписывать: сработают без согласия.

## Особенности

- Модули из `src/lib` импортируются через `#lib/...` (поле `imports` в package.json): `.ts` с расширением `.js` (`#lib/site.js`), `.svelte` как есть.
- Проект лежит в `E:\1\1\sait\Novozhilova`, OneDrive больше нет. Polling в `vite.config.ts` был обходом для OneDrive и убран 19.12.2026: Vite замечает правки и без него. Возвращать только если папка снова окажется в облачной синхронизации.
- Факты (стаж, сертификаты, кейсы, отзывы) лежат в `facts` в `src/lib/site.ts`. Пустое поле скрывает свой блок.
- Анимации: CSS и action `inview` из `src/lib/motion.ts`. Длительность Svelte-переходов задаётся через `ms()`. Всё движение выключается при `prefers-reduced-motion`.
- Исходники фото лежат в `_photos_raw/`, папка в .gitignore. На сайте используются webp из `static/img/`.
