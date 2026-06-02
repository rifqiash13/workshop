import os
import re

classes_to_remove = set([
    'bg-white', 'border', 'border-zinc-200', 'border-zinc-100', 'transition-all', 'transition-colors', 'duration-300', 'transition', 'ease-in-out', 'ease-out'
])

def process_file(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    def replacer(match):
        class_str = match.group(1)
        classes = class_str.split()
        
        has_rounded = any(c.startswith('rounded-') and c not in ['rounded-full', 'rounded-sm', 'rounded'] for c in classes)
        has_bg = 'bg-white' in classes
        has_border = 'border' in classes
        has_shadow = any(c.startswith('shadow') for c in classes)
        has_dark_bg = any(c.startswith('dark:bg-') for c in classes)
        
        is_card = has_rounded and has_bg and has_border and (has_shadow or has_dark_bg)
        
        # Exclude common inputs or buttons
        if 'focus:ring' in class_str or 'outline-none' in class_str or 'active:scale' in class_str or 'hover:bg-zinc-50' in class_str or 'text-center' in class_str:
            is_card = False
            
        if not is_card:
            return match.group(0)
            
        new_classes = ['dashboard-card']
        for c in classes:
            if c in classes_to_remove:
                continue
            if c.startswith('shadow'):
                continue
            if c.startswith('dark:bg-'):
                continue
            if c.startswith('dark:border-'):
                continue
            if c.startswith('rounded-') and not (c.startswith('rounded-t-') or c.startswith('rounded-b-') or c.startswith('rounded-l-') or c.startswith('rounded-r-')):
                continue
            if c.startswith('hover:-translate-y-'):
                continue
            if c.startswith('dark:shadow'):
                continue
            
            if c not in new_classes:
                new_classes.append(c)
                
        return 'class="' + ' '.join(new_classes) + '"'

    new_content = re.sub(r'class=["\']([^"\']+)["\']', replacer, content)
    
    if new_content != content:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(new_content)
        return True
    return False

modified = 0
for root, dirs, files in os.walk('resources/views/dashboard'):
    for f in files:
        if f.endswith('.blade.php'):
            filepath = os.path.join(root, f)
            if process_file(filepath):
                modified += 1
                print(f"Refactored: {filepath}")
print(f"Modified {modified} files.")
