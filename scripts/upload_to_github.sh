#!/bin/bash

REPOSITORY_URL="${1:-git@github.com:alikhuffash/unix2026-restaurant-synonym.git}"

if [ ! -d .git ]; then
    git init
    git branch -m main
fi

git add .
git commit -m "Initial restaurant synonym project"
git remote remove origin 2>/dev/null || true
git remote add origin "$REPOSITORY_URL"
git push -u origin main

echo "Project uploaded successfully."
