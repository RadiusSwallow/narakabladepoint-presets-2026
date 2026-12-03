#!/bin/sh
set -eu
python -m venv .venv
. .venv/bin/activate
pip install -e .
echo installed narakabladepoint-presets-2026
# page-mydu-51231a
