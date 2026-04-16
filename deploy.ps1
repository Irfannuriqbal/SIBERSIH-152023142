# SIBERSIH Deployment Helper for New EC2 Instance
# This script deploys the app to the new EC2 instance using the sibersihkey.pem

$KeyPath = "C:\Users\irfan\Downloads\sibersihkey.pem"
$EC2_HOST = "ec2-3-107-48-41.ap-southeast-2.compute.amazonaws.com"
$EC2_USER = "ubuntu"

Write-Host "=== SIBERSIH Deployment to New EC2 ===" -ForegroundColor Cyan

if (-not (Test-Path $KeyPath)) {
    Write-Host "ERROR: Key file not found at $KeyPath" -ForegroundColor Red
    exit 1
}

Write-Host "Key file: $KeyPath" -ForegroundColor Green
Write-Host "EC2 Host: $EC2_HOST" -ForegroundColor Green
Write-Host "EC2 User: $EC2_USER" -ForegroundColor Green

# Read deployment script
$DeployScript = Get-Content (Join-Path (Split-Path $MyInvocation.MyCommand.Path) "deploy-manual.sh") -Raw

Write-Host "`nStarting deployment..." -ForegroundColor Cyan

# Execute via SSH
# Note: This assumes bash is available on EC2 (Ubuntu default)
$DeployScript | ssh -i $KeyPath -o StrictHostKeyChecking=accept-new $EC2_USER@$EC2_HOST bash -s

Write-Host "`nDeployment script sent to EC2!" -ForegroundColor Green
