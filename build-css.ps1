# PowerShell script to build Tailwind CSS in watch mode
# Usage: .\build-css.ps1

Write-Host "Building Tailwind CSS in watch mode..." -ForegroundColor Green
Write-Host "Press Ctrl+C to stop watching" -ForegroundColor Yellow

try {
    tailwindcss -i .\src\input.css -o .\assets\css\style.css --watch
} catch {
    Write-Host "Error: tailwindcss command not found in PATH" -ForegroundColor Red
    Write-Host "Please ensure tailwindcss.exe is in your PATH or use build-with-exe.ps1" -ForegroundColor Yellow
    pause
}
