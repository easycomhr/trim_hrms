@echo off
setlocal

REM Chuyen thu muc lam viec ve dung thu muc chua file .bat nay (cd /d de doi ca o dia)
cd /d "%~dp0"

REM Tu dong tim php.exe (uu tien XAMPP o E:, C:, D: roi den PATH)
set "PHP_EXE="
if exist "E:\xampp\php\php.exe" set "PHP_EXE=E:\xampp\php\php.exe"
if not defined PHP_EXE if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if not defined PHP_EXE if exist "D:\xampp\php\php.exe" set "PHP_EXE=D:\xampp\php\php.exe"
if not defined PHP_EXE set "PHP_EXE=php.exe"

"%PHP_EXE%" "%~dp0ScheduledTasks_PerDay.php" %*
set "EXIT_CODE=%ERRORLEVEL%"

endlocal & exit /b %EXIT_CODE%
