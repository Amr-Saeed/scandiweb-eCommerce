@echo off
echo Stopping all Scandiweb servers...
taskkill /F /IM mysqld.exe 2>nul
taskkill /F /IM php.exe 2>nul
echo Done.
pause
