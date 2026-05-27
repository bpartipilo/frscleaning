#!/bin/bash
# ============================================================
# FRS Cleaning - DigitalOcean Droplet Setup Script
# Run as root on a fresh Ubuntu 24.04 droplet:
#   curl -sSL https://raw.githubusercontent.com/bpartipilo/frscleaning/main/deploy.sh | bash
#   -- or --
#   scp deploy.sh root@YOUR_IP:~ && ssh root@YOUR_IP 'bash deploy.sh'
# ============================================================

set -euo pipefail

echo "=========================================="
echo " FRS Cleaning - Server Setup"
echo "=========================================="

# ------------------------------------------
# 1. System Updates
# ------------------------------------------
echo "[1/7] Updating system packages..."
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get upgrade -y
apt-get install -y \
    ca-certificates \
    curl \
    gnupg \
    lsb-release \
    git \
    ufw \
    fail2ban

# ------------------------------------------
# 2. Create Swap (1 GB - helps on 1 GB RAM)
# ------------------------------------------
echo "[2/7] Configuring swap space..."
if [ ! -f /swapfile ]; then
    fallocate -l 1G /swapfile
    chmod 600 /swapfile
    mkswap /swapfile
    swapon /swapfile
    echo '/swapfile none swap sw 0 0' >> /etc/fstab
    # Optimize swap usage
    sysctl vm.swappiness=10
    echo 'vm.swappiness=10' >> /etc/sysctl.conf
    echo "  Swap created and enabled."
else
    echo "  Swap already exists, skipping."
fi

# ------------------------------------------
# 3. Install Docker
# ------------------------------------------
echo "[3/7] Installing Docker..."
if ! command -v docker &> /dev/null; then
    install -m 0755 -d /etc/apt/keyrings
    curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
    chmod a+r /etc/apt/keyrings/docker.asc

    echo \
      "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu \
      $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | \
      tee /etc/apt/sources.list.d/docker.list > /dev/null

    apt-get update -y
    apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
    systemctl enable docker
    systemctl start docker
    echo "  Docker installed successfully."
else
    echo "  Docker already installed, skipping."
fi

# ------------------------------------------
# 4. Configure Firewall (UFW)
# ------------------------------------------
echo "[4/7] Configuring firewall..."
ufw default deny incoming
ufw default allow outgoing
ufw allow 22/tcp     # SSH
ufw allow 80/tcp     # HTTP
ufw allow 443/tcp    # HTTPS (for future SSL)
ufw allow 8080/tcp   # WordPress (temporary, until reverse proxy)
ufw allow 8081/tcp   # phpMyAdmin (temporary)
ufw --force enable
echo "  Firewall configured."

# ------------------------------------------
# 5. Configure Fail2Ban (SSH protection)
# ------------------------------------------
echo "[5/7] Configuring fail2ban..."
systemctl enable fail2ban
systemctl start fail2ban
echo "  Fail2ban enabled."

# ------------------------------------------
# 6. Clone Repository & Configure
# ------------------------------------------
echo "[6/7] Cloning FRS Cleaning repository..."
APP_DIR="/opt/frscleaning"

if [ -d "$APP_DIR" ]; then
    echo "  Directory exists, pulling latest..."
    cd "$APP_DIR"
    git pull origin main
else
    git clone https://github.com/bpartipilo/frscleaning.git "$APP_DIR"
    cd "$APP_DIR"
fi

# Create .env file if it doesn't exist
if [ ! -f "$APP_DIR/.env" ]; then
    # Generate random passwords
    DB_ROOT_PASS=$(openssl rand -base64 24 | tr -dc 'a-zA-Z0-9' | head -c 24)
    DB_PASS=$(openssl rand -base64 24 | tr -dc 'a-zA-Z0-9' | head -c 24)

    cat > "$APP_DIR/.env" << EOF
MYSQL_ROOT_PASSWORD=${DB_ROOT_PASS}
MYSQL_DATABASE=frs_cleaning_wp
MYSQL_USER=frs_cleaning
MYSQL_PASSWORD=${DB_PASS}
EOF

    chmod 600 "$APP_DIR/.env"
    echo "  .env created with secure random passwords."
else
    echo "  .env already exists, skipping."
fi

# ------------------------------------------
# 7. Launch Docker Containers
# ------------------------------------------
echo "[7/7] Starting Docker containers..."
cd "$APP_DIR"
docker compose pull
docker compose up -d

# ------------------------------------------
# Done!
# ------------------------------------------
DROPLET_IP=$(curl -s http://169.254.169.254/metadata/v1/interfaces/public/0/ipv4/address 2>/dev/null || hostname -I | awk '{print $1}')

echo ""
echo "=========================================="
echo " FRS Cleaning - Setup Complete!"
echo "=========================================="
echo ""
echo " WordPress:   http://${DROPLET_IP}:8080"
echo " phpMyAdmin:  http://${DROPLET_IP}:8081"
echo ""
echo " Next steps:"
echo "   1. Visit http://${DROPLET_IP}:8080 to run WordPress setup"
echo "   2. Save Permalinks: Settings > Permalinks > Save Changes"
echo "   3. (Optional) Point a domain and add SSL with Let's Encrypt"
echo ""
echo " DB passwords saved in: ${APP_DIR}/.env"
echo "=========================================="
