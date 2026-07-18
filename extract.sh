#!/bin/bash

set -e

OUTPUT="laravel_full_dump.txt"
SEPARATOR="#################################"

# Clear output file
> "$OUTPUT"

# Important Laravel directories
DIRS=(
    "app/Models"
    "app/Http/Controllers"
    "app/Http/Requests"
    "app/Http/Resources"
    "app/Enums"
    "app/Services"
    "app/Policies"
    "app/Observers"
    "app/Providers"

    "database/factories"
    "database/migrations"
    "database/seeders"

    "routes"

    "tests"

    "resources/views"

    "config"
)

# Important root files
ROOT_FILES=(
    "composer.json"
    "composer.lock"
    "package.json"
    "package-lock.json"
    "pnpm-lock.yaml"
    "yarn.lock"

    "phpunit.xml"

    "vite.config.js"
    "vite.config.ts"

    "tailwind.config.js"
    "tailwind.config.ts"

    "postcss.config.js"

    "eslint.config.js"
    ".eslintrc.json"

    "tsconfig.json"

    ".env.example"
    "artisan"
)

echo "Starting Laravel extraction..."

extract_file() {
    local FILE="$1"

    echo "$SEPARATOR" >> "$OUTPUT"
    echo "FILE: $FILE" >> "$OUTPUT"
    echo "$SEPARATOR" >> "$OUTPUT"
    echo >> "$OUTPUT"

    cat "$FILE" >> "$OUTPUT"

    echo >> "$OUTPUT"
    echo >> "$OUTPUT"
}

# Extract directories
for DIR in "${DIRS[@]}"; do
    if [ -d "$DIR" ]; then
        echo "Scanning $DIR..."

        while IFS= read -r FILE; do
            extract_file "$FILE"
        done < <(find "$DIR" -type f | sort)
    fi
done

# Extract important root files
for FILE in "${ROOT_FILES[@]}"; do
    if [ -f "$FILE" ]; then
        echo "Adding $FILE..."
        extract_file "$FILE"
    fi
done

echo
echo "=========================================="
echo "Laravel extraction completed successfully!"
echo "Output file:"
echo "  $(pwd)/$OUTPUT"
echo "=========================================="