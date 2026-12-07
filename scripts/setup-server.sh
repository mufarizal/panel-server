#!/usr/bin/env bash
# Setup sekali untuk Panel Server.
# Jalankan sebagai user biasa (mufarizal), BUKAN root. Dua langkah meminta password sudo.
set -euo pipefail

if [ "$(id -u)" -eq 0 ]; then
  echo "Jalankan sebagai user biasa, bukan root."
  exit 1
fi

echo "1/4  Mengaktifkan linger (service user tetap hidup walau logout)..."
sudo loginctl enable-linger "$USER"
export XDG_RUNTIME_DIR="/run/user/$(id -u)"

echo "2/4  Memperbaiki izin ~/.docker milik sendiri..."
if [ -d "$HOME/.docker" ]; then
  sudo chown -R "$USER":"$USER" "$HOME/.docker"
fi

echo "3/4  Menyimpan token tunnel Cloudflare..."
mkdir -p "$HOME/.config/panel"
read -r -s -p "Tempel token tunnel lalu tekan Enter (tidak ditampilkan): " TOKEN
echo
printf '%s' "$TOKEN" > "$HOME/.config/panel/cloudflared.token"
chmod 600 "$HOME/.config/panel/cloudflared.token"
unset TOKEN

echo "4/4  Memasang service tunnel (khusus panel, tunnel lama tidak disentuh)..."
mkdir -p "$HOME/.config/systemd/user"
cat > "$HOME/.config/systemd/user/cloudflared-panel.service" <<'EOF'
[Unit]
Description=Cloudflare Tunnel untuk Panel Server
After=network-online.target
Wants=network-online.target

[Service]
ExecStart=/usr/local/bin/cloudflared --no-autoupdate tunnel run --token-file %h/.config/panel/cloudflared.token
Restart=on-failure
RestartSec=5

[Install]
WantedBy=default.target
EOF

systemctl --user daemon-reload
systemctl --user enable --now cloudflared-panel.service
sleep 2
systemctl --user status cloudflared-panel.service --no-pager | head -8
echo "Selesai."
