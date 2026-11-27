#!/usr/bin/env sh
set -eu

if [ -z "${SONAR_TOKEN:-}" ]; then
    echo "Erreur : définissez la variable d'environnement SONAR_TOKEN."
    exit 1
fi

sonar-scanner -Dsonar.token="$SONAR_TOKEN"
