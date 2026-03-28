# PowerShell script to build CSS using local tailwindcss.exe
# Usage: .\build-with-exe.ps1

Write-Host "Building Tailwind CSS with local executable..." -ForegroundColor Green

if (Test-Path ".\tailwindcss.exe") {
    try {
        .\tailwindcss.exe -i .\src\input.css -o .\assets\css\style.css --minify
        Write-Host "CSS built successfully!" -ForegroundColor Green
        Write-Host "Output: .\assets\css\style.css" -ForegroundColor Cyan
    } catch {
        Write-Host "Error running tailwindcss.exe" -ForegroundColor Red
        Write-Host $_.Exception.Message -ForegroundColor Red
    }
} else {
    Write-Host "Error: tailwindcss.exe not found in current directory" -ForegroundColor Red
    Write-Host "Please download tailwindcss.exe and place it in: $PWD" -ForegroundColor Yellow
}

pause
