#!/usr/bin/env bash
set -e
source .env
echo "Uploading mu-plugins/techno-enhancements.php..."
curl -sk --ssl-reqd --ftp-create-dirs \
  -u "$FTP_USER:$FTP_PASS" \
  -T mu-plugins/techno-enhancements.php \
  "$FTP_HOST/public_html/wp-content/mu-plugins/techno-enhancements.php"
echo "Purging LiteSpeed Cache..."
curl -s "https://www.technoservicesengineering.com/?ts_purge=tsec2026"
echo ""
echo "Verifying live pages..."
for slug in "about-us" "renewable-energy-products" "industrial" "infrastructure"; do
  code=$(curl -s -o /dev/null -w "%{http_code}" "https://www.technoservicesengineering.com/$slug/")
  echo "  /$slug/ -> HTTP $code"
done
