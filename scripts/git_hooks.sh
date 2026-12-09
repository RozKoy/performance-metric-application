#!/bin/sh

# Git Hooks Installation

REPO_ROOT=$(git rev-parse --show-toplevel 2>/dev/null)

if [ -z "$REPO_ROOT" ]; then
    echo "Error: This script must be run inside a Git repository."
    exit 1
fi

cd "$REPO_ROOT" || exit 1

HOOKS_DIR="$REPO_ROOT/.github/hooks"
GIT_HOOKS_DIR="$REPO_ROOT/.git/hooks"

if [ ! -d "$HOOKS_DIR" ]; then
    echo "Error: .github/hooks directory does not exist."
    exit 1
fi

mkdir -p "$GIT_HOOKS_DIR"

for hook in "$HOOKS_DIR"/*; do
    [ -f "$hook" ] || continue

    hook_name=$(basename "$hook")

    ln -sf "../../.github/hooks/$hook_name" "$GIT_HOOKS_DIR/$hook_name"

    echo "Installed: $hook_name"
done

echo "Git hooks installation complete!"
