@echo off
setlocal

set "APP_DIR=%~dp0backend"

if not exist "%APP_DIR%\artisan" (
    echo Erreur : le fichier artisan est introuvable dans "%APP_DIR%".
    pause
    exit /b 1
)

if not exist "%APP_DIR%\vendor\autoload.php" (
    echo Erreur : les dependances Composer sont absentes.
    echo Installez-les avec Composer avant de lancer JobConnect.
    pause
    exit /b 1
)

where php >nul 2>nul
if errorlevel 1 (
    echo Erreur : PHP est introuvable dans le PATH.
    pause
    exit /b 1
)

pushd "%APP_DIR%" >nul
php artisan --version
if errorlevel 1 (
    echo.
    echo Erreur : Laravel ne peut pas charger ses dependances.
    echo Reinstallez-les avec "composer install" dans le dossier backend.
    popd
    pause
    exit /b 1
)
popd

echo Demarrage du serveur local JobConnect sur http://127.0.0.1:8000
echo Verifiez que le serveur MySQL local est demarre.
start "JobConnect - serveur local" /D "%APP_DIR%" cmd /k "php artisan serve --host=127.0.0.1 --port=8000"
timeout /t 3 /nobreak >nul
start "" "http://127.0.0.1:8000"

endlocal
