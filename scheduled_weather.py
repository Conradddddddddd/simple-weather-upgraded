import subprocess
import sys
import datetime
import os

# Set your desired city and receiver email here
CITY = "Tagum City,PH"
EMAIL_RECEIVER = "raymondnapinas12@gmail.com"

log_path = os.path.join(os.path.dirname(__file__), "scheduler_log.txt")

with open(log_path, "a") as log:
    log.write(f"\n[{datetime.datetime.now()}] Running automation...\n")
    try:
        result = subprocess.run([
            sys.executable, "C:\\xampp\\htdocs\\pythonprajik\\integration.py", CITY, EMAIL_RECEIVER
        ], capture_output=True, text=True)
        log.write(result.stdout)
        log.write(result.stderr)
    except Exception as e:
        log.write(f"Error: {e}\n")