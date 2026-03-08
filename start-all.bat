@echo off
echo Starting MySQL Server...
start "MySQL" "D:\scandiweb\mysql\bin\mysqld.exe" --basedir=D:\scandiweb\mysql --datadir=D:\scandiweb\mysql\data --port=3306 --console
timeout /t 5 /nobreak >nul

echo Starting PHP Backend Server on http://localhost:8080...
start "PHP Server" "D:\scandiweb\php\php.exe" -S localhost:8080 -t "D:\scandiweb\backend\public" "D:\scandiweb\backend\public\router.php"
timeout /t 2 /nobreak >nul

echo Starting Vite Frontend Dev Server...
cd /d D:\scandiweb\frontend
start "Vite Dev" cmd /c "npx vite --port 5173"

echo.
echo ============================================
echo   All servers starting!
echo   Backend:  http://localhost:8080/graphql
echo   Frontend: http://localhost:5173
echo ============================================
echo.
pause
