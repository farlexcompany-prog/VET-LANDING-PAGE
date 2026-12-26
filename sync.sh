#!/usr/bin/env bash
set -euo pipefail

# Always run from the repository root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

if ! git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
    echo "Error: $SCRIPT_DIR is not a Git repository."
    exit 1
fi

BRANCH="$(git branch --show-current)"
if [ -z "$BRANCH" ]; then
    BRANCH="main"
fi

REMOTE="origin"
MSG="${1:-Sync: $(date '+%Y-%m-%d %H:%M:%S')}"

echo "==> Repository: $SCRIPT_DIR"
echo "==> Branch:     $BRANCH"
echo "==> Remote:     $REMOTE"

# 1. Fetch & pull latest changes from remote (if branch exists remotely)
echo "==> Checking remote updates..."
if git ls-remote --exit-code --heads "$REMOTE" "$BRANCH" >/dev/null 2>&1; then
    git pull --rebase --autostash "$REMOTE" "$BRANCH"
else
    echo "    Remote branch '$REMOTE/$BRANCH' not found yet; skipping pull."
fi

# 2. Stage, commit (if there are local changes), and push
if [ -n "$(git status --porcelain)" ]; then
    echo "==> Local changes detected:"
    git status --short
    git add -A
    git commit -m "$MSG"
    echo "==> Committed: $MSG"
else
    echo "==> No new local changes to commit."
fi

echo "==> Pushing to $REMOTE/$BRANCH..."
git push -u "$REMOTE" "$BRANCH"

echo "==> Sync complete!"
