#!/bin/sh
set -e

COMMIT_MSG="${1:-auto}"

git add .
git commit -m "$COMMIT_MSG"
git push

echo "Deployment completed successfully"