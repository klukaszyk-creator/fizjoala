#!/usr/bin/env bash
# FizjoAla · przygotowanie reela do odtwarzania na stronie.
# Użycie: ./narzedzia/przygotuj-reel.sh plik_zrodlowy.mp4 reel-historia
#   → site/video/reel-historia.mp4 (H.264, 720×1280, szybki start w przeglądarce)
# Potem w site/index.html dodaj do linku reela: data-video="/video/reel-historia.mp4"
set -euo pipefail
src="$1"; name="$2"
out="$(dirname "$0")/../site/video/${name}.mp4"
mkdir -p "$(dirname "$out")"
ffmpeg -y -loglevel error -i "$src" \
  -vf "scale=720:1280:force_original_aspect_ratio=increase,crop=720:1280,fps=30" \
  -c:v libx264 -profile:v high -preset slow -crf 26 -pix_fmt yuv420p \
  -c:a aac -b:a 96k -ac 2 -movflags +faststart "$out"
ls -lh "$out"
