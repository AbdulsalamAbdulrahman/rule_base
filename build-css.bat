@echo off
echo Building Tailwind CSS with watch mode...

REM Build the CSS file using Tailwind standalone (latest syntax)
tailwindcss -i ./src/input.css -o ./assets/css/style.css --watch

echo Tailwind CSS build complete!
pause
