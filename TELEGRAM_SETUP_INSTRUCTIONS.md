# 📱 Telegram Integration Setup Instructions

## Overview
This application sends contact form messages to both:
1. **Database** - Admin panel at `/admin/mensajes/lista.php`
2. **Telegram** - Direct notifications to your Telegram chat

---

## 🔧 Setup Instructions

### Step 1: Create a Telegram Bot

1. Open Telegram and search for [@BotFather](https://t.me/BotFather)
2. Start a chat with BotFather
3. Send the command: `/newbot`
4. Follow the prompts:
   - Give your bot a **name** (e.g., "Petru Renov Contact Bot")
   - Give your bot a **username** (must end in 'bot', e.g., "petru_renov_bot")
5. BotFather will give you a **BOT TOKEN** - save this! It looks like:
   ```
   123456789:ABCdefGHIjklMNOpqrsTUVwxyz
   ```

### Step 2: Get Your Chat ID

**Option A - Using Your Bot:**
1. Start a chat with your newly created bot (search for the username you created)
2. Send any message to your bot (e.g., "Hello")
3. Open this URL in your browser (replace `YOUR_BOT_TOKEN` with the token from Step 1):
   ```
   https://api.telegram.org/botYOUR_BOT_TOKEN/getUpdates
   ```
4. Look for the `"chat":{"id":` field in the JSON response
5. Your **CHAT_ID** is the number you see there (e.g., `123456789`)

**Option B - Using a Group:**
1. Create a new Telegram group
2. Add your bot to the group
3. Send a message in the group
4. Visit the URL from Option A (step 3)
5. Look for `"chat":{"id":` - for groups, it will be a negative number (e.g., `-987654321`)

### Step 3: Configure the Application

1. Open the file: `config/telegram.php`
2. Replace the placeholder values:
   ```php
   define('TELEGRAM_BOT_TOKEN', 'YOUR_BOT_TOKEN_HERE');
   define('TELEGRAM_CHAT_ID', 'YOUR_CHAT_ID_HERE');
   define('TELEGRAM_ENABLED', true); // Change to true!
   ```
   
   Example:
   ```php
   define('TELEGRAM_BOT_TOKEN', '123456789:ABCdefGHIjklMNOpqrsTUVwxyz');
   define('TELEGRAM_CHAT_ID', '123456789');
   define('TELEGRAM_ENABLED', true);
   ```

3. Save the file

---

## ✅ Testing

### Test the Contact Forms:

1. **Popup Form** - Wait 10 seconds after loading any page
2. **Contact Page** - Visit `/contact.php`

Fill out either form and submit. You should receive:
- ✅ Message saved in admin panel (`/admin/mensajes/lista.php`)
- ✅ Telegram notification with the message details

### Check if it's working:

1. Go to your admin panel at `/admin/mensajes/lista.php`
2. Check your Telegram chat/group for the notification

---

## 🎯 Features

### Popup Contact Form
- Appears **10 seconds** after page load
- Shows only **once per session**
- Can be closed by:
  - Clicking the X button
  - Clicking outside the popup
  - Pressing ESC key
- Automatically closes after successful submission

### Contact Form Integration
- Both forms (popup and contact page) send to:
  - Database (visible in admin panel)
  - Telegram (instant notification)
- Messages include:
  - Full name
  - Email
  - Phone number (optional)
  - Service requested
  - Message content
  - Date and time

---

## 📊 Message Format in Telegram

Messages will appear in Telegram like this:

```
🔔 Mesaj Nou de Contact - Petru Renov

👤 Nume: John Doe
📧 Email: john@example.com
📱 Telefon: +32 123 456 789
🔧 Serviciu: Rénovation complète

💬 Mesaj:
I would like to get a quote for a complete renovation of my apartment.

⏰ Data: 17/02/2026 15:30:45
```

---

## 🔍 Troubleshooting

### Messages not appearing in Telegram?

1. **Check if Telegram is enabled:**
   - Open `config/telegram.php`
   - Make sure `TELEGRAM_ENABLED` is set to `true`

2. **Verify credentials:**
   - Confirm your `TELEGRAM_BOT_TOKEN` is correct
   - Confirm your `TELEGRAM_CHAT_ID` is correct
   
3. **Test the bot manually:**
   - Visit: `https://api.telegram.org/bot<YOUR_BOT_TOKEN>/getMe`
   - You should see `"ok":true` in the response

4. **Check server logs:**
   - Look at your PHP error logs
   - The handler logs warnings if Telegram sending fails

### Messages still saving to database?

Yes! Even if Telegram fails, messages will **always** be saved to the database and visible in the admin panel. Telegram is an additional feature.

---

## 🔒 Security Notes

1. **Never commit your `config/telegram.php` file with real credentials to Git**
2. Keep your BOT_TOKEN secret
3. The `config/telegram.php` file should be added to `.gitignore`
4. Only authorized admins should have access to these credentials

---

## 📞 Support

If you need help setting up Telegram integration:
- Check the error logs in your server
- Verify all credentials are correct
- Test the bot using the BotFather commands
- Messages will still work without Telegram (database only)

---

**Created for Petru Renov Website**
*Contact form with Telegram notifications*
