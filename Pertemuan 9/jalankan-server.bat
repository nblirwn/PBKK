@echo off
title GoCourt Server
cd /d "%~dp0"
php83\php.exe spark serve --port 8080
pause
