@echo off
echo ================================
echo   BACKUP DE BASE DE DATOS BLOG
echo ================================
echo.

set year=%date:~-4%
set month=%date:~-7,2%
set day=%date:~-10,2%
set hour=%time:~0,2%
set minute=%time:~3,2%

if "%hour:~0,1%" == " " set hour=0%hour:~1,1%

set timestamp=%year%%month%%day%_%hour%%minute%
set filename=backup_blog_%timestamp%.sql

echo Creando backup de la base de datos 'blog'...
echo Archivo: %filename%
echo.

C:\xampp\mysql\bin\mysqldump.exe -u root --skip-password blog > %filename%

if %errorlevel% equ 0 (
    echo.
    echo ================================
    echo   BACKUP CREADO EXITOSAMENTE
    echo ================================
    echo.
    echo Ubicacion: %cd%\%filename%
    echo.
    echo IMPORTANTE:
    echo - Guarda este archivo en un lugar seguro
    echo - Para restaurar: Importa este archivo en phpMyAdmin
    echo.
) else (
    echo.
    echo ================================
    echo   ERROR AL CREAR BACKUP
    echo ================================
    echo.
    echo Verifica que:
    echo 1. XAMPP MySQL este corriendo
    echo 2. La ruta sea correcta: C:\xampp\mysql\bin\mysqldump.exe
    echo.
)

pause
