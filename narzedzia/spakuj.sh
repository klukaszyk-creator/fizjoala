#!/usr/bin/env bash
# Pakuje motyw do pliku fizjoala.zip, gotowego do wgrania w Wygląd → Motywy → Dodaj nowy.
set -euo pipefail
cd "$(dirname "$0")/../motyw"
rm -f ../fizjoala.zip
zip -rq ../fizjoala.zip fizjoala -x '*.DS_Store'
echo "Gotowe: $(cd .. && pwd)/fizjoala.zip"
