#!/bin/bash

set -e

THEME_NAME="hotlines-child"
BUILD_DIR="build"

echo "Cleaning previous build..."
rm -rf "$BUILD_DIR"
mkdir -p "$BUILD_DIR"

echo "Creating package structure..."
rsync -av \
  --exclude='.git' \
  --exclude='.github' \
  --exclude='.gitignore' \
  --exclude='.DS_Store' \
  --exclude='node_modules' \
  --exclude='build' \
  --exclude='.vscode' \
  --exclude='.idea' \
  ./ "$BUILD_DIR/$THEME_NAME"

echo "Creating zip..."
cd "$BUILD_DIR"
zip -r "${THEME_NAME}.zip" "$THEME_NAME"

echo ""
echo "Build complete:"
echo "$BUILD_DIR/${THEME_NAME}.zip"
