#!/bin/bash

# ============================================
# LAMP Stack Automation Script
# Author: gollashiny
# Description: Automates full LAMP stack setup
# on Ubuntu 22.04 / 24.04 on AWS EC2
# ============================================

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Log function
log() {
    echo -e "${CYAN}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# ============================================
# STEP 1 — System Update
# ============================================
log "Starting LAMP Stack Installation..."
echo ""
log "STEP 1 — Updating system packages..."
sudo apt update -y && sudo apt upgrade -y
success "System updated successfully!"
echo ""

# ============================================
# STEP 2 — Install Apache
# ============================================
log "STEP 2 — Installing Apache Web Server..."
sudo apt install apache2 -y
sudo systemctl start apache2
sudo systemctl enable apache2
success "Apache installed and running!"
echo ""

# ============================================
# STEP 3 — Install MySQL
# ============================================
log "STEP 3 — Installing MySQL Database Server..."
sudo apt install mysql-server -y
sudo systemctl start mysql
sudo systemctl enable mysql
success "MySQL installed and running!"
echo ""

# ============================================
# STEP 4 — Install PHP
# ============================================
log "STEP 4 — Installing PHP and modules..."
sudo apt install php libapache2-mod-php php-mysql -y
sudo systemctl restart apache2
success "PHP installed successfully!"
echo ""

# ============================================
# STEP 5 — Set Up MySQL Database
# ============================================
log "STEP 5 — Setting up MySQL database..."
sudo mysql -e "CREATE DATABASE IF NOT EXISTS devops_project;"
sudo mysql -e "CREATE USER IF NOT EXISTS 'devopsuser'@'localhost' IDENTIFIED BY 'DevOps@2024';"
sudo mysql -e "GRANT ALL PRIVILEGES ON devops_project.* TO 'devopsuser'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
sudo mysql -e "USE devops_project; CREATE TABLE IF NOT EXISTS server_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    component VARCHAR(50),
    version VARCHAR(50),
    status VARCHAR(20),
    installed_date DATE
);"
sudo mysql -e "USE devops_project; INSERT IGNORE INTO server_info (component, version, status, installed_date) VALUES
('Linux', 'Ubuntu 24.04', 'Running', CURDATE()),
('Apache', '2.4', 'Running', CURDATE()),
('MySQL', '8.0', 'Running', CURDATE()),
('PHP', '8.1', 'Running', CURDATE());"
success "Database setup complete!"
echo ""

# ============================================
# STEP 6 — Verify All Services
# ============================================
log "STEP 6 — Verifying all services are running..."
echo ""

# Check Apache
if systemctl is-active --quiet apache2; then
    success "Apache is RUNNING"
else
    error "Apache is NOT running"
fi

# Check MySQL
if systemctl is-active --quiet mysql; then
    success "MySQL is RUNNING"
else
    error "MySQL is NOT running"
fi

# Check PHP
PHP_VERSION=$(php -v 2>/dev/null | head -n 1)
if [ -n "$PHP_VERSION" ]; then
    success "PHP is INSTALLED — $PHP_VERSION"
else
    error "PHP is NOT installed"
fi

echo ""

# ============================================
# STEP 7 — Final Summary
# ============================================
echo ""
echo -e "${GREEN}============================================${NC}"
echo -e "${GREEN}   LAMP STACK INSTALLATION COMPLETE!       ${NC}"
echo -e "${GREEN}============================================${NC}"
echo ""
echo -e "${CYAN}Server IP:${NC}     $(curl -s ifconfig.me)"
echo -e "${CYAN}Apache:${NC}        Running on Port 80"
echo -e "${CYAN}MySQL:${NC}         Running on Port 3306"
echo -e "${CYAN}PHP Version:${NC}   $(php -r 'echo PHP_VERSION;')"
echo -e "${CYAN}Database:${NC}      devops_project"
echo -e "${CYAN}DB User:${NC}       devopsuser"
echo ""
echo -e "${YELLOW}Visit your server: http://$(curl -s ifconfig.me)${NC}"
echo ""
