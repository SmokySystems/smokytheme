#!/usr/bin/env bash
# Builds smokytheme.zip from the committed files.
set -euo pipefail
cd "$(dirname "$0")/.."
npm run build --silent
git archive --format=zip --prefix=smokytheme/ -o smokytheme.zip HEAD
echo "smokytheme.zip created"
