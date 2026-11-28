@echo off
title Practice Portfolio PHP Server (Port 8765)
start "" http://127.0.0.1:8765/index.html
if exist "e:\Files\htdocs\php\php.exe" (
    "e:\Files\htdocs\php\php.exe" -S 127.0.0.1:8765 -t "%~dp0." "%~dp0portfolio-router.php"
) else (
    php -S 127.0.0.1:8765 -t "%~dp0." "%~dp0portfolio-router.php"
)
