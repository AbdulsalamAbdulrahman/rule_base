@echo off
echo Building Tailwind CSS (one-time build)...

REM Build the CSS file using Tailwind standalone (latest syntax)
tailwindcss -i ./src/input.css -o ./assets/css/style.css --minify

echo Tailwind CSS build complete!
echo Output file: ./assets/css/style.css
pause
