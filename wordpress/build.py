"""Собирает архивы темы и плагина для загрузки в админку WordPress.

Запуск из корня проекта: python wordpress/build.py
"""
import re
import zipfile
from pathlib import Path

root = Path(__file__).resolve().parent
dist = root / "dist"
dist.mkdir(exist_ok=True)

for name, main in (("marina-finance", "style.css"), ("marina-finance-content", "marina-finance-content.php")):
    version = re.search(r"Version:\s*([\d.]+)", (root / name / main).read_text(encoding="utf-8")).group(1)
    target = dist / f"{name}.zip"
    with zipfile.ZipFile(target, "w", zipfile.ZIP_DEFLATED) as archive:
        for path in sorted((root / name).rglob("*")):
            if path.is_file():
                archive.write(path, path.relative_to(root).as_posix())
    print(f"{target.name}  версия {version}  {target.stat().st_size // 1024} КБ")
