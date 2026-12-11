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

## Особенности

- Модули из `src/lib` импортируются через `#lib/...` (поле `imports` в package.json): `.ts` с расширением `.js` (`#lib/site.js`), `.svelte` как есть.
- Проект в OneDrive, поэтому Vite следит за файлами через polling (`vite.config.ts`).
- Факты (стаж, сертификаты, кейсы, отзывы) лежат в `facts` в `src/lib/site.ts`. Пустое поле скрывает свой блок.
- Анимации: CSS и action `inview` из `src/lib/motion.ts`. Длительность Svelte-переходов задаётся через `ms()`. Всё движение выключается при `prefers-reduced-motion`.
- Исходники фото лежат в `_photos_raw/`, папка в .gitignore. На сайте используются webp из `static/img/`.
