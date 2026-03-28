# PowerShell script to build Tailwind CSS once
# Usage: .\build-css-once.ps1

Write-Host "Building Tailwind CSS (minified)..." -ForegroundColor Green

try {
    tailwindcss -i .\src\input.css -o .\assets\css\style.css --minify
    Write-Host "CSS built successfully!" -ForegroundColor Green
    Write-Host "Output: .\assets\css\style.css" -ForegroundColor Cyan
} catch {
    Write-Host "Error: tailwindcss command not found in PATH" -ForegroundColor Red
    Write-Host "Please ensure tailwindcss.exe is in your PATH or use build-with-exe.ps1" -ForegroundColor Yellow
}

pause
