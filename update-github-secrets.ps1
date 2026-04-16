# GitHub Secrets Update Guide
# ===========================

# You need to update these secrets in your GitHub repository:
# Repository URL: https://github.com/Irfannuriqbal/sibersih-1520322142

# Steps:
# 1. Go to: Settings → Secrets and variables → Actions
# 2. Update or create these secrets:

SECRET_EC2_HOST="ec2-3-107-48-41.ap-southeast-2.compute.amazonaws.com"
SECRET_EC2_USER="ubuntu"

# For SSH_PRIVATE_KEY, copy the entire content of sibersihkey.pem:
# -----BEGIN RSA PRIVATE KEY-----
# ... (entire content) ...
# -----END RSA PRIVATE KEY-----

Write-Host "=== GitHub Secrets to Update ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "EC2_HOST:" -ForegroundColor Yellow
Write-Host $SECRET_EC2_HOST
Write-Host ""
Write-Host "EC2_USER:" -ForegroundColor Yellow
Write-Host $SECRET_EC2_USER
Write-Host ""
Write-Host "SSH_PRIVATE_KEY:" -ForegroundColor Yellow
Write-Host "Copy the content of: c:\Users\irfan\Downloads\sibersihkey.pem"
Write-Host ""

# Display the key content
Write-Host "--- SSH Key Content (for pasting into GitHub) ---" -ForegroundColor Cyan
Get-Content "c:\Users\irfan\Downloads\sibersihkey.pem"
Write-Host "--- End of SSH Key ---" -ForegroundColor Cyan
