#!/usr/bin/env bash
set -e
source .env

for file in mu-plugins/*.php; do
  fname=$(basename "$file")
  echo "Uploading $file..."
  curl -sk --ftp-ssl --ftp-pasv --ftp-create-dirs \
    -u "$FTP_USER:$FTP_PASS" \
    -T "$file" \
    "$FTP_HOST/public_html/wp-content/mu-plugins/$fname"
done

echo "Purging LiteSpeed Cache..."
curl -s "https://www.technoservicesengineering.com/?ts_purge=tsec2026"
echo ""

echo "Verifying Application & Core pages..."
for slug in "pumping" "intake" "slurry" "mine-de-watering" "hydropneumatic-systems" "hvac-pumps" \
            "treatment" "wtp" "ro" "etp-stp" "renewable-energy-products" \
            "power-transmission" "ht-motor" "lt-motor" "automation" "energy-audits" \
            "infrastructure" "about-us"; do
  code=$(curl -s -o /dev/null -w "%{http_code}" "https://www.technoservicesengineering.com/$slug/")
  echo "  /$slug/ -> HTTP $code"
done
