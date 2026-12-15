#!/usr/bin/env bash
# Genera dist/power-athletes.zip: el tema listo para subir en
# Apariencia › Temas › Añadir nuevo › Subir tema.
set -euo pipefail
cd "$(dirname "$0")/../.."
(cd power-athletes && npm run build)
mkdir -p power-athletes/dist
rm -f power-athletes/dist/power-athletes.zip
zip -qr power-athletes/dist/power-athletes.zip power-athletes \
  -x 'power-athletes/node_modules/*' 'power-athletes/dist/*' 'power-athletes/src/*' 'power-athletes/tools/*' \
     'power-athletes/package.json' 'power-athletes/package-lock.json' 'power-athletes/webpack.config.js' 'power-athletes/.gitignore'
echo "power-athletes/dist/power-athletes.zip listo"
