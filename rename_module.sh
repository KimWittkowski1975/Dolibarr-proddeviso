#!/bin/bash
# Rename script for ProdDevISO module from template

cd /usr/share/dolibarr/htdocs/custom/proddeviso

# Rename files
find . -depth -name "*MyModule*" -type f | while read file; do
    newname=$(echo "$file" | sed 's/MyModule/ProdDevISO/g')
    mv "$file" "$newname"
done

find . -depth -name "*mymodule*" -type f | while read file; do
    newname=$(echo "$file" | sed 's/mymodule/proddeviso/g')
    mv "$file" "$newname"
done

find . -depth -name "*MyObject*" -type f | while read file; do
    newname=$(echo "$file" | sed 's/MyObject/DevProject/g')
    mv "$file" "$newname"
done

find . -depth -name "*myobject*" -type f | while read file; do
    newname=$(echo "$file" | sed 's/myobject/dev_project/g')
    mv "$file" "$newname"
done

# Rename directories
find . -depth -name "*mymodule*" -type d | while read dir; do
    newname=$(echo "$dir" | sed 's/mymodule/proddeviso/g')
    mv "$dir" "$newname"
done

# Replace content in files
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/MyModule/ProdDevISO/g' {} \;
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/mymodule/proddeviso/g' {} \;
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/MyObject/DevProject/g' {} \;
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/myobject/dev_project/g' {} \;
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/MYMODULE/PRODDEVISO/g' {} \;
find . -type f \( -name "*.php" -o -name "*.sql" -o -name "*.md" -o -name "*.lang" \) -exec sed -i 's/MYOBJECT/DEVPROJECT/g' {} \;

echo "Rename complete!"
