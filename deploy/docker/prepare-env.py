#!/usr/bin/env python3
"""Create private deployment secrets once. Existing .env is never replaced."""
import base64
import os
from pathlib import Path
import secrets

root = Path(__file__).resolve().parents[2]
content = (root / "deploy/production.env.example").read_text()
settings = {
    "APP_KEY": "base64:" + base64.b64encode(secrets.token_bytes(32)).decode(),
    "DB_HOST": "db",
    "DB_PASSWORD": secrets.token_hex(32),
}
for key, value in settings.items():
    content = "\n".join(key + "=" + value if line.startswith(key + "=") else line
                        for line in content.split("\n"))
content += "\nMYSQL_ROOT_PASSWORD=" + secrets.token_hex(32) + "\n"
try:
    fd = os.open(root / ".env", os.O_WRONLY | os.O_CREAT | os.O_EXCL, 0o600)
except FileExistsError:
    raise SystemExit("Existing .env preserved. Review Docker settings manually.")
with os.fdopen(fd, "w") as handle:
    handle.write(content)
print("Private .env created. Secret values were not printed.")
