#  📩 WebForm Telegram Bridge

A simple, secure, and modern contact form that sends submissions (text + images) directly to your Telegram account.

## 🚀 Features
- **Instant Notifications:** Receive website messages on your phone immediately.

- **AJAX Driven:** Submits without refreshing the page for a smooth user experience.
- **Secure Backend:** Keeps your Telegram Bot Token hidden from the client-side.

## 🛠️ Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript (Fetch API)
- **Backend:** PHP (cURL)
- **API:** Telegram Bot API

## 📋 Setup Instructions

### 1. Telegram Setup
1. Create a bot via [@BotFather](https://t.me/botfather) to get your **API Token**.
2. Get your unique **Chat ID** from [@userinfobot](https://t.me/userinfobot).
3. Start a chat with your bot.

### 2. Installation
1. Clone this repository to your local server (XAMPP/WAMP) or hosting.
2. Create a `config.php` file in the root directory:
   ```php
   <?php
   $botToken = "YOUR_BOT_TOKEN";
   $chatId = "YOUR_CHAT_ID";