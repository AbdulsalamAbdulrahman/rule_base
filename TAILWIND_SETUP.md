# Tailwind CSS Setup Instructions (Latest v4+ Method)

## Prerequisites
- You have the Tailwind CSS standalone executable
- Following the latest Tailwind CLI documentation

## Setup Steps

### 1. Place Tailwind Executable
Either:
- **Option A**: Add `tailwindcss.exe` to your system PATH
- **Option B**: Copy `tailwindcss.exe` to the project root: `c:\laragon\www\rule_base\`

### 2. Build CSS (First Time)
Open Command Prompt or PowerShell in the project directory and run:

**If tailwindcss is in PATH:**
```bash
# Command Prompt
tailwindcss -i ./src/input.css -o ./assets/css/style.css --minify

# PowerShell
tailwindcss -i .\src\input.css -o .\assets\css\style.css --minify
```

**If tailwindcss.exe is in project root:**
```bash
# Command Prompt
tailwindcss.exe -i ./src/input.css -o ./assets/css/style.css --minify

# PowerShell
.\tailwindcss.exe -i .\src\input.css -o .\assets\css\style.css --minify
```

**Or use the batch files:**
- Double-click: `build-css-once.bat` (if in PATH)
- Double-click: `build-with-exe.bat` (if .exe in project folder)

**Or use PowerShell scripts:**
- `.\build-css-once.ps1` (if in PATH)
- `.\build-with-exe.ps1` (if .exe in project folder)

### 3. Development Mode (Watch for Changes)
For continuous development:

**If tailwindcss is in PATH:**
```bash
# Command Prompt
tailwindcss -i ./src/input.css -o ./assets/css/style.css --watch

# PowerShell
tailwindcss -i .\src\input.css -o .\assets\css\style.css --watch
```

**If tailwindcss.exe is in project root:**
```bash
# Command Prompt
tailwindcss.exe -i ./src/input.css -o ./assets/css/style.css --watch

# PowerShell
.\tailwindcss.exe -i .\src\input.css -o .\assets\css\style.css --watch
```

**Or double-click**: `build-css.bat`

**Or use PowerShell scripts:**
- `.\build-css.ps1` (if in PATH)
- `.\watch-with-exe.ps1` (if .exe in project folder)

## Key Changes from v3 to v4+

✅ **New Import Syntax**: `@import "tailwindcss"` (instead of `@tailwind` directives)  
✅ **No Config File**: `tailwind.config.js` is no longer needed - everything is in CSS  
✅ **CSS-First Configuration**: Use `@theme` directive in CSS for customization  
✅ **Better Performance**: Improved compilation speed  
✅ **Full Compatibility**: All your existing classes still work  

## File Structure
```
rule_base/
├── src/
│   └── input.css              # Contains @import "tailwindcss" and @theme
├── assets/
│   └── css/
│       └── style.css          # Generated CSS
├── build-css.bat             # Watch mode (PATH version)
├── build-css-once.bat        # One-time build (PATH version)
├── build-with-exe.bat        # Build with local .exe
├── build-css.ps1             # PowerShell watch mode (PATH version)
├── build-css-once.ps1        # PowerShell one-time build (PATH version)
├── build-with-exe.ps1        # PowerShell build with local .exe
├── watch-with-exe.ps1        # PowerShell watch with local .exe
└── [your PHP files]
```

## Benefits of Standalone Setup

✅ **No Node.js required**  
✅ **Faster builds** - only includes used CSS classes  
✅ **Custom color palette** included  
✅ **Production-ready** minified CSS  
✅ **Offline development** - no CDN dependency  
✅ **Better performance** - smaller file sizes  

## Custom Classes Available

You can now use these custom classes in your HTML:

### Buttons
- `.btn-primary` - Forest green button
- `.btn-secondary` - Yellow button  
- `.btn-danger` - Red button

### Forms
- `.form-input` - Styled input fields
- `.form-textarea` - Styled textareas
- `.form-select` - Styled select boxes

### Cards
- `.card` - Basic card styling
- `.card-header` - Card header styling

### Badges
- `.badge-success` - Green badge
- `.badge-warning` - Yellow badge
- `.badge-danger` - Red badge
- `.badge-info` - Blue badge

### Alerts
- `.alert-success` - Success message
- `.alert-error` - Error message
- `.alert-warning` - Warning message
- `.alert-info` - Info message

## Next Steps

1. Run the build command to generate your CSS
2. Update all PHP files to use local CSS
3. Test the application
4. Use watch mode during development

Your custom color palette and all Tailwind utilities are now available!
