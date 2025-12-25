@echo off
setlocal

title Servidor Barbearia MN
color 0A

echo ==========================================
echo      INICIANDO SERVIDOR BARBEARIA MN
echo ==========================================
echo.

set PHP_PATH=php

:: 1. Tenta encontrar no PATH do Windows
where php >nul 2>nul
if %errorlevel% equ 0 (
    echo [OK] PHP encontrado no sistema.
    goto START_SERVER
)

:: 2. Tenta encontrar no XAMPP (C:)
if exist "C:\xampp\php\php.exe" (
    set PHP_PATH="C:\xampp\php\php.exe"
    echo [OK] PHP encontrado no XAMPP (C:\xampp).
    goto START_SERVER
)

:: 3. Tenta encontrar no XAMPP (D:)
if exist "D:\xampp\php\php.exe" (
    set PHP_PATH="D:\xampp\php\php.exe"
    echo [OK] PHP encontrado no XAMPP (D:\xampp).
    goto START_SERVER
)

echo.
echo [ERRO] O PHP nao foi encontrado!
echo.
echo Possiveis solucoes:
echo 1. Instale o XAMPP (https://www.apachefriends.org)
echo 2. Se ja instalou, verifique se esta em C:\xampp
echo.
pause
exit /b

:START_SERVER
echo.
echo Iniciando backend em http://localhost:8000 ...
echo Mantenha esta janela ABERTA enquanto usa o site.
echo.
echo Pressione Ctrl+C para parar.
echo.

cd backend/public
%PHP_PATH% -S localhost:8000
pause