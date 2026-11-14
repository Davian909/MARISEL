@echo off
if exist "public\hot" del /f /q "public\hot"
"C:\Users\ASUS\.config\herd-lite\bin\php.exe" artisan serve %*
