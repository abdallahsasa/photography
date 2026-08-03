import os
import glob

base_dir = '/Users/abdullahalsasa/Documents/photography/app/Filament/Resources'
for root, dirs, files in os.walk(base_dir):
    for file in files:
        if file.startswith('Edit') or file.startswith('List'):
            if file == 'EditContactMessage.php' or file == 'ListContactMessages.php':
                continue
            path = os.path.join(root, file)
            with open(path, 'r') as f:
                content = f.read()
            
            if 'LocaleSwitcher::make()' not in content:
                # Add LocaleSwitcher::make() inside the array returned by getHeaderActions()
                if 'return [' in content:
                    content = content.replace('return [', 'return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),')
                    with open(path, 'w') as f:
                        f.write(content)
                    print(f"Fixed {path}")

