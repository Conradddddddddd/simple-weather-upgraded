import requests
import smtplib
from email.mime.text import MIMEText
from datetime import datetime
import sys

# --- CONFIG ---
API_KEY = "937261feb32bfe79d4a420ee377ddc9c"
EMAIL_SENDER = "cdonut059@gmail.com"
EMAIL_PASSWORD = "nkye lbem sgdp sbhr"  # Gmail App Password
SMTP_SERVER = "smtp.gmail.com"
SMTP_PORT = 587

# --- Get arguments from PHP ---
CITY = sys.argv[1]
EMAIL_RECEIVER = sys.argv[2]

# --- FETCH WEATHER ---
url = f"http://api.openweathermap.org/data/2.5/weather?q={CITY}&appid={API_KEY}&units=metric"
response = requests.get(url)
data = response.json()

if response.status_code == 200:
    city = data["name"]
    temp = data["main"]["temp"]
    description = data["weather"][0]["description"].title()
    humidity = data["main"]["humidity"]

    # Create message
    subject = f"Weather Update - {datetime.now().strftime('%Y-%m-%d')}"
    body = (
        f"Weather in {city} today:\n"
        f"🌡 Temperature: {temp}°C\n"
        f"☁ Condition: {description}\n"
        f"💧 Humidity: {humidity}%\n"
    )

    # --- SEND EMAIL ---
    msg = MIMEText(body)
    msg["Subject"] = subject
    msg["From"] = EMAIL_SENDER
    msg["To"] = EMAIL_RECEIVER

    try:
        with smtplib.SMTP(SMTP_SERVER, SMTP_PORT) as server:
            server.starttls()
            server.login(EMAIL_SENDER, EMAIL_PASSWORD)
            server.sendmail(EMAIL_SENDER, EMAIL_RECEIVER, msg.as_string())
        print(f"Weather update sent successfully to {EMAIL_RECEIVER}")
    except Exception as e:
        print("Error sending email:", e)

else:
    print("Failed to fetch weather:", data)
