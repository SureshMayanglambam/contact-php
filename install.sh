#!/usr/bin/env bash
# =============================================================================
# contact-php installer
# Usage: bash <(curl -s https://raw.githubusercontent.com/YOUR_USERNAME/contact-php/main/install.sh)
# =============================================================================

set -e

# ── Colours ──────────────────────────────────────────────────────────────────
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
BOLD='\033[1m'
RESET='\033[0m'

# ── Helpers ───────────────────────────────────────────────────────────────────
info()    { echo -e "${CYAN}  →${RESET} $1"; }
success() { echo -e "${GREEN}  ✔${RESET} $1"; }
warn()    { echo -e "${YELLOW}  ⚠${RESET} $1"; }
error()   { echo -e "${RED}  ✘${RESET} $1"; exit 1; }
ask()     { echo -e "${BOLD}  $1${RESET}"; }

# ── Banner ────────────────────────────────────────────────────────────────────
echo ""
echo -e "${CYAN}${BOLD}╔══════════════════════════════════════╗${RESET}"
echo -e "${CYAN}${BOLD}║       contact-php  installer         ║${RESET}"
echo -e "${CYAN}${BOLD}╚══════════════════════════════════════╝${RESET}"
echo ""

# ── Dependency check ──────────────────────────────────────────────────────────
for cmd in git curl; do
  command -v "$cmd" &>/dev/null || error "'$cmd' is required but not installed."
done

# ── Step 1 — Install destination ─────────────────────────────────────────────
echo -e "${BOLD}Step 1 of 3 — Choose install location${RESET}"
echo ""
ask "Where do you want to install the contact form?"
ask "Press Enter to use the current directory, or type a path:"
read -r INSTALL_DIR
INSTALL_DIR="${INSTALL_DIR:-.}"

# Resolve to absolute path
INSTALL_DIR="$(cd "$(dirname "$INSTALL_DIR/.")" && pwd)/$(basename "$INSTALL_DIR")"

if [ ! -d "$INSTALL_DIR" ]; then
  ask "Directory '$INSTALL_DIR' does not exist. Create it? [Y/n]"
  read -r CREATE_DIR
  if [[ "$CREATE_DIR" =~ ^[Nn]$ ]]; then
    error "Installation cancelled."
  fi
  mkdir -p "$INSTALL_DIR"
  success "Created '$INSTALL_DIR'"
fi

CONTACT_DIR="$INSTALL_DIR/contact"

if [ -d "$CONTACT_DIR" ]; then
  warn "A 'contact' folder already exists at '$INSTALL_DIR'."
  ask "Overwrite it? [y/N]"
  read -r OVERWRITE
  if [[ ! "$OVERWRITE" =~ ^[Yy]$ ]]; then
    error "Installation cancelled."
  fi
  rm -rf "$CONTACT_DIR"
fi

echo ""

# ── Step 2 — Download files ───────────────────────────────────────────────────
echo -e "${BOLD}Step 2 of 3 — Downloading files${RESET}"
echo ""

REPO_URL="https://github.com/SureshMayanglambam/contact-php"
TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT

info "Cloning from ${REPO_URL} …"
git clone --quiet --depth 1 "$REPO_URL" "$TMP_DIR/repo" \
  || error "Could not clone repository. Check your internet connection or repo URL."

# Copy only the contact folder (excluding .git, .env, .DS_Store)
rsync -a \
  --exclude='.git' \
  --exclude='.env' \
  --exclude='.DS_Store' \
  --exclude='install.sh' \
  "$TMP_DIR/repo/" \
  "$CONTACT_DIR/"

success "Files copied to '$CONTACT_DIR'"
echo ""

# ── Step 3 — SMTP configuration ───────────────────────────────────────────────
echo -e "${BOLD}Step 3 of 3 — SMTP configuration${RESET}"
echo ""
echo -e "  Fill in your SMTP credentials. They will be saved to ${CYAN}.env${RESET}"
echo -e "  (the file is git-ignored and never committed)."
echo ""

# SMTP_HOST
ask "SMTP Host  (e.g. smtp.gmail.com):"
read -r SMTP_HOST
while [ -z "$SMTP_HOST" ]; do
  warn "SMTP Host cannot be empty."
  ask "SMTP Host:"
  read -r SMTP_HOST
done

# SMTP_PORT
ask "SMTP Port  [465 = SSL  |  587 = TLS]  (default: 465):"
read -r SMTP_PORT
SMTP_PORT="${SMTP_PORT:-465}"
if ! [[ "$SMTP_PORT" =~ ^[0-9]+$ ]]; then
  warn "Invalid port — using 465."
  SMTP_PORT=465
fi

# SMTP_USER
ask "SMTP Username / Email:"
read -r SMTP_USER
while [ -z "$SMTP_USER" ]; do
  warn "SMTP Username cannot be empty."
  ask "SMTP Username / Email:"
  read -r SMTP_USER
done

# SMTP_PASS (hidden input)
ask "SMTP Password: (input hidden)"
read -rs SMTP_PASS
echo ""
while [ -z "$SMTP_PASS" ]; do
  warn "SMTP Password cannot be empty."
  ask "SMTP Password:"
  read -rs SMTP_PASS
  echo ""
done

# Write .env
ENV_FILE="$CONTACT_DIR/.env"
cat > "$ENV_FILE" <<EOF
; SMTP credentials — DO NOT COMMIT
SMTP_HOST = "$SMTP_HOST"
SMTP_USER = "$SMTP_USER"
SMTP_PASS = "$SMTP_PASS"
SMTP_PORT = $SMTP_PORT
EOF

chmod 600 "$ENV_FILE"
success ".env written and permissions set to 600"
echo ""

# ── Done ──────────────────────────────────────────────────────────────────────
echo -e "${GREEN}${BOLD}╔══════════════════════════════════════╗${RESET}"
echo -e "${GREEN}${BOLD}║   Installation complete!  🎉         ║${RESET}"
echo -e "${GREEN}${BOLD}╚══════════════════════════════════════╝${RESET}"
echo ""
echo -e "  Your contact form is ready at:"
echo -e "  ${CYAN}${BOLD}$CONTACT_DIR${RESET}"
echo ""
echo -e "  Next steps:"
echo -e "  ${BOLD}1.${RESET} Upload the ${CYAN}contact/${RESET} folder to your web server"
echo -e "  ${BOLD}2.${RESET} Visit ${CYAN}yoursite.com/contact/${RESET} to test the form"
echo -e "  ${BOLD}3.${RESET} Customise ${CYAN}contact/assets/css/style.css${RESET} for your branding"
echo ""