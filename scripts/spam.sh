#!/usr/bin/env bash

# Alle accounts krijgen hetzelfde wachtwoord (PASSWORD), zodat je kunt inloggen.

set -euo pipefail

# Map van dit script, zodat paden kloppen ongeacht vanuit welke map je het start.
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

# Standaard-URL uit APP_URL in .env halen, anders http://localhost:8000.
DEFAULT_URL="http://localhost"
if [ -f "$PROJECT_DIR/.env" ]; then
    env_url="$(grep -E '^APP_URL=' "$PROJECT_DIR/.env" | head -n 1 | cut -d= -f2- | tr -d '"'"'" || true)"
    [ -n "$env_url" ] && DEFAULT_URL="$env_url"
fi

BASE_URL="${BASE_URL:-$DEFAULT_URL}"
PASSWORD="${PASSWORD:-Password123!!!}"
LOG="${LOG:-$SCRIPT_DIR/created-accounts.txt}"

FIRST=(Emma Liam Sophie Noah Julia Daan Mila Sem Tess Finn Sara Luuk Anna Milan Lisa Jesse Eva Thijs Nina Bram)
LAST=(Jansen Visser Smit Bakker Meijer Bos Mulder Peters Hendriks Dekker Vos Brouwer Kok Jacobs Vermeulen Willems)

# --- Invoer vragen -----------------------------------------------------------

while true; do
    read -r -p "Hoeveel accounts wil je aanmaken? [10]: " COUNT
    COUNT="${COUNT:-10}"
    [[ "$COUNT" =~ ^[0-9]+$ ]] && [ "$COUNT" -gt 0 ] && break
    echo "  Voer een positief geheel getal in."
done

# Aantal accounts dat tegelijk wordt aangemaakt.
PARALLEL="${PARALLEL:-10}"

echo
echo "Site:        $BASE_URL"
echo "Accounts:    $COUNT"
echo "Tegelijk:    $PARALLEL"
echo "Wachtwoord:  $PASSWORD"
echo "Logbestand:  $LOG"
echo

# Controleren of de site bereikbaar is voordat we beginnen.
# Lukt dat niet, probeer dan de gebruikelijke adressen (Sail/Docker = poort 80,
# 'php artisan serve' = poort 8000).
if ! curl -s -o /dev/null --max-time 5 "$BASE_URL/register"; then
    found=""
    for alt in http://localhost http://localhost:8000 http://127.0.0.1:8000; do
        [ "$alt" = "$BASE_URL" ] && continue
        if curl -s -o /dev/null --max-time 3 "$alt/register"; then
            found="$alt"
            break
        fi
    done
    if [ -z "$found" ]; then
        echo "Kan $BASE_URL niet bereiken. Draait de site (bv. 'php artisan serve' of 'sail up')?"
        echo "Tip: geef een andere URL op met BASE_URL=http://... ./scripts/register-accounts.sh"
        exit 1
    fi
    echo "Let op: $BASE_URL is niet bereikbaar, ik gebruik $found."
    echo
    BASE_URL="$found"
fi

mkdir -p "$(dirname "$LOG")"
echo "# $(date)  —  wachtwoord: $PASSWORD" >> "$LOG"

start=$(date +%s)

RESULTS="$(mktemp)"
trap 'rm -f "$RESULTS"' EXIT

printf "%-6s %-6s %-22s %-45s %s\n" "#" "STATUS" "NAAM" "E-MAIL" "TIJD"
printf '%.0s-' {1..95}; echo

# Maakt één account aan. Schrijft OK/FOUT naar $RESULTS zodat we na afloop
# kunnen tellen (ook als dit in de achtergrond draait).
register_one() {
    local i="$1" jar token first last name email result code redirect elapsed
    jar="$(mktemp)"

    # 1. Registratiepagina ophalen -> sessiecookie + CSRF-token
    token="$(curl -s -c "$jar" -b "$jar" "$BASE_URL/register" \
        | sed -n 's/.*name="_token" value="\([^"]*\)".*/\1/p' | head -n 1)"

    if [ -z "$token" ]; then
        echo "[$i/$COUNT] FOUT   Geen CSRF-token gevonden op $BASE_URL/register."
        echo "FOUT" >> "$RESULTS"
        rm -f "$jar"
        return
    fi

    # 2. Willekeurige gegevens
    first="${FIRST[$((RANDOM % ${#FIRST[@]}))]}"
    last="${LAST[$((RANDOM % ${#LAST[@]}))]}"
    name="$first $last"
    email="$(echo "$first.$last" | tr '[:upper:]' '[:lower:]').$RANDOM$RANDOM$i@example.test"

    # 3. Formulier versturen
    result="$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' \
        -c "$jar" -b "$jar" \
        -H "Referer: $BASE_URL/register" \
        -X POST "$BASE_URL/register" \
        --data-urlencode "_token=$token" \
        --data-urlencode "name=$name" \
        --data-urlencode "email=$email" \
        --data-urlencode "password=$PASSWORD" \
        --data-urlencode "password_confirmation=$PASSWORD")"

    rm -f "$jar"

    code="${result%% *}"
    redirect="${result#* }"
    elapsed=$(( $(date +%s) - start ))

    # Succes = redirect naar home. Validatiefout = redirect terug naar /register.
    if [ "$code" = "302" ] && [[ "$redirect" != *"/register"* ]]; then
        printf "%-6s %-6s %-22s %-45s %ss\n" "[$i/$COUNT]" "OK" "$name" "$email" "$elapsed"
        echo "$name,$email" >> "$LOG"
        echo "OK" >> "$RESULTS"
    else
        printf "%-6s %-6s %-22s %-45s %ss  (HTTP %s -> %s)\n" "[$i/$COUNT]" "FOUT" "$name" "$email" "$elapsed" "$code" "$redirect"
        echo "FOUT" >> "$RESULTS"
    fi
}

for ((i = 1; i <= COUNT; i++)); do
    # Niet meer dan $PARALLEL tegelijk laten lopen.
    while [ "$(jobs -rp | wc -l)" -ge "$PARALLEL" ]; do
        sleep 0.05
    done
    RANDOM=$((RANDOM + i))   # andere willekeurige reeks per achtergrondproces
    register_one "$i" &
done
wait

ok=$(grep -c '^OK$' "$RESULTS" || true)
fail=$(grep -c '^FOUT$' "$RESULTS" || true)

echo
echo "Klaar in $(( $(date +%s) - start ))s: $ok gelukt, $fail mislukt."
echo "Aangemaakte accounts staan in $LOG"
