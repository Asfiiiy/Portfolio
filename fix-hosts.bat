@echo off
:: Run this file: Right-click -> Run as administrator
echo Fixing Windows hosts file for localhost...

(
echo # Copyright (c) 1993-2009 Microsoft Corp.
echo #
echo # This is a sample HOSTS file used by Microsoft TCP/IP for Windows.
echo #
echo # localhost name resolution
echo 127.0.0.1       localhost
echo ::1             localhost
) > C:\Windows\System32\drivers\etc\hosts

if %errorlevel% equ 0 (
    echo Hosts file updated OK.
    ipconfig /flushdns
    echo DNS cache flushed.
    echo.
    echo Open: http://localhost/phpmyadmin
    echo Open: http://localhost/Atiqa/index.php
) else (
    echo Failed. Right-click this file and choose "Run as administrator".
)

pause
