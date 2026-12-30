#!/usr/bin/env bash
set -euo pipefail
source .env

if command -v php >/dev/null 2>&1; then
  for file in mu-plugins/*.php; do php -l "$file" >/dev/null || exit 1; done
fi

for file in mu-plugins/*.php; do
  fname=$(basename "$file")
  echo "Uploading $file..."
  curl -sk --ftp-ssl-reqd --ftp-pasv --ftp-create-dirs \
    -u "$FTP_USER:$FTP_PASS" \
    -T "$file" \
    "$FTP_HOST/public_html/wp-content/mu-plugins/$fname"
done

if [ -n "${TS_AGENT_SECRET:-}" ]; then
  echo "Purging LiteSpeed Cache & syncing integrity baseline via HMAC..."
  node -e '
const crypto = require("crypto");
const secret = (process.env.TS_AGENT_SECRET || "").trim();
const route = "/ts-agent/v1/cache/purge";
const ts = Math.floor(Date.now() / 1000).toString();
const body = "{}";
const sig = crypto.createHmac("sha256", secret).update(`${ts}\nPOST\n${route}\n${body}`).digest("hex");
fetch("https://www.technoservicesengineering.com/wp-json" + route, {
  method: "POST",
  headers: { "Content-Type": "application/json", "X-TS-Timestamp": ts, "X-TS-Signature": sig },
  body,
}).then(async (r) => {
  console.log("HMAC Purge HTTP", r.status, await r.text());
  if (!r.ok) process.exit(1);
});
'
else
  echo "[NOTE] Add TS_AGENT_SECRET=... to .env to trigger HMAC cache purge + SHA-256 baseline sync from deploy.sh."
fi

echo "Verifying Application & Core pages..."
for slug in "pumping" "intake" "slurry" "mine-de-watering" "hydropneumatic-systems" "hvac-pumps" \
            "treatment" "wtp" "ro" "etp-stp" "renewable-energy-products" \
            "power-transmission" "ht-motor" "lt-motor" "automation" \
            "infrastructure" "about-us" "careers" "gallery"; do
  code=$(curl -s -o /dev/null -w "%{http_code}" "https://www.technoservicesengineering.com/$slug/")
  echo "  /$slug/ -> HTTP $code"
done
