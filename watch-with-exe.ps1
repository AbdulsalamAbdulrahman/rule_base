# PowerShell script to build CSS in watch mode using local tailwindcss.exe
# Usage: .\watch-with-exe.ps1

Write-Host "Building Tailwind CSS in watch mode with local executable..." -ForegroundColor Green
Write-Host "Press Ctrl+C to stop watching" -ForegroundColor Yellow

if (Test-Path ".\tailwindcss.exe") {
    try {
        .\tailwindcss.exe -i .\src\input.css -o .\assets\css\style.css --watch
    } catch {
        Write-Host "Error running tailwindcss.exe" -ForegroundColor Red
        Write-Host $_.Exception.Message -ForegroundColor Red
    }
} else {
    Write-Host "Error: tailwindcss.exe not found in current directory" -ForegroundColor Red
    Write-Host "Please download tailwindcss.exe and place it in: $PWD" -ForegroundColor Yellow
    pause
}
