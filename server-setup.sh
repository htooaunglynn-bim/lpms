#!/usr/bin/env bash
# =============================================================
# server-setup.sh
# Run ONCE on a fresh Ubuntu 24.04 server as a sudo-capable user.
# =============================================================
set -euo pipefail

DEPLOY_USER="deployer"
APP_PATH="/var/www/laravel-app"

echo "==> Updating system..."
sudo apt update && sudo apt upgrade -y

echo "==> Installing Docker..."
sudo apt install -y ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg \
  | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
sudo chmod a+r /etc/apt/keyrings/docker.gpg

echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] \
  https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" \
  | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

echo "==> Creating deploy user: $DEPLOY_USER..."
if ! id "$DEPLOY_USER" &>/dev/null; then
  sudo adduser --disabled-password --gecos "" "$DEPLOY_USER"
fi
sudo usermod -aG docker "$DEPLOY_USER"

echo "==> Setting up SSH for deploy user..."
sudo mkdir -p /home/$DEPLOY_USER/.ssh
# Paste your GitLab runner's PUBLIC key below (or add it manually)
# sudo echo "ssh-rsa AAAA..." >> /home/$DEPLOY_USER/.ssh/authorized_keys
sudo chown -R $DEPLOY_USER:$DEPLOY_USER /home/$DEPLOY_USER/.ssh
sudo chmod 700 /home/$DEPLOY_USER/.ssh
sudo chmod 600 /home/$DEPLOY_USER/.ssh/authorized_keys 2>/dev/null || true

echo "==> Creating app directory..."
sudo mkdir -p $APP_PATH
sudo chown $DEPLOY_USER:$DEPLOY_USER $APP_PATH

echo "==> Creating persistent storage directories..."
sudo -u $DEPLOY_USER mkdir -p $APP_PATH/storage/app/public
sudo -u $DEPLOY_USER mkdir -p $APP_PATH/storage/logs
sudo -u $DEPLOY_USER mkdir -p $APP_PATH/storage/framework/{sessions,views,cache}
sudo -u $DEPLOY_USER mkdir -p $APP_PATH/docker/mysql

echo "==> Configuring firewall (UFW)..."
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw --force enable

echo "==> Installing fail2ban..."
sudo apt install -y fail2ban
sudo systemctl enable --now fail2ban

echo ""
echo "======================================================"
echo "Server setup complete."
echo ""
echo "Next steps:"
echo "  1. Add your GitLab runner's PUBLIC key to:"
echo "     /home/$DEPLOY_USER/.ssh/authorized_keys"
echo ""
echo "  2. Copy your .env file to:"
echo "     $APP_PATH/.env"
echo "     (Use .env.production.example as a template)"
echo ""
echo "  3. Copy docker-compose.prod.yml and docker/mysql/my.cnf"
echo "     to $APP_PATH/"
echo ""
echo "  4. Set GitLab CI/CD variables:"
echo "     SSH_PRIVATE_KEY, DEPLOY_HOST, DEPLOY_USER,"
echo "     DEPLOY_PATH ($APP_PATH), APP_DOMAIN"
echo ""
echo "  5. Push to main — the pipeline does the rest."
echo "======================================================"
