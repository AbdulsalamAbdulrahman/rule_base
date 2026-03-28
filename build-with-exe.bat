@echo off
echo Building Tailwind CSS with executable...

REM Check if tailwindcss.exe exists in current directory
if exist "tailwindcss.exe" (
    echo Using local tailwindcss.exe
    tailwindcss.exe -i ./src/input.css -o ./assets/css/style.css --minify
) else (
    echo tailwindcss.exe not found in current directory
    echo Please either:
    echo 1. Copy tailwindcss.exe to this directory, or
    echo 2. Add tailwindcss to your system PATH
    echo.
    echo You can download the standalone executable from:
    echo https://github.com/tailwindlabs/tailwindcss/releases/latest
    pause
    exit /b 1
)

echo.
echo Tailwind CSS build complete!
echo Output file: ./assets/css/style.css
echo.
pause
