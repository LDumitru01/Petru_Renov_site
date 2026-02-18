# 🚀 Ghid Deployment pe cPanel - Petru Renov

## 📋 Pregătire Pentru Upload

### Pasul 1: Configurare Path-uri

Înainte de upload, modifică în [`config/paths.php`](config/paths.php):

**Pentru localhost (dezvoltare):**
```php
define('BASE_PATH', '/petru_renov'); // ← Uncomment
```

**Pentru production (cPanel):**
```php
define('BASE_PATH', ''); // ← Lasă așa
```

---

## 📁 Structura Fișierelor pe Server

După upload, structura va fi:
```
public_html/ (sau www/)
├── index.php
├── contact.php
├── service.php
├── blog.php
├── config/
│   ├── database.php
│   ├── telegram.php
│   └── paths.php
├── includes/
├── admin/
├── assets/
└── .htaccess
```

---

## ⚙️ Configurări Necesare

### 1. Database (`config/database.php`)

```php
define('DB_HOST', 'localhost'); // Sau hostname-ul tău
define('DB_NAME', 'nume_database'); // Numele bazei tale
define('DB_USER', 'username_db'); // Username MySQL
define('DB_PASS', 'parola_db'); // Parola MySQL
```

### 2. Telegram (`config/telegram.php`)

```php
define('TELEGRAM_BOT_TOKEN', 'your-bot-token');
define('TELEGRAM_CHAT_ID', 'your-chat-id');
define('TELEGRAM_ENABLED', true);
```

### 3. Paths (`config/paths.php`)

```php
define('BASE_PATH', ''); // ← IMPORTANT: Gol pentru production!
```

---

## 🔄 Find & Replace Automat

Dacă vrei să înlocuiești toate path-urile manual, caută și înlocuiește în toate fișierele:

### 🔍 Caută:
```
/
```

### ✏️ Înlocuiește cu:
```
/
```

**Fișiere de verificat:**
- `includes/header.php` - navigation links
- `includes/footer.php` - footer links  
- `includes/contact-popup.php` - form action
- `contact.php` - form action
- `service.php` - links
- `blog.php` - links
- Toate fișierele din `services/` directory

---

## 📝 Checklist Upload cPanel

### Înainte de Upload:

- [ ] Backup local complet
- [ ] Actualizat `config/database.php` cu datele serverului
- [ ] Verificat `config/paths.php` (BASE_PATH = '')
- [ ] Configurat Telegram credentials
- [ ] Testat local că totul funcționează

### Pe cPanel:

1. **Creează Database:**
   - [ ] MySQL Database
   - [ ] MySQL User
   - [ ] Add user to database (all privileges)
   - [ ] Notează: DB_NAME, DB_USER, DB_PASS

2. **Upload Files:**
   - [ ] Comprimă proiectul în ZIP
   - [ ] Upload în File Manager
   - [ ] Extract în `public_html` (sau root)
   - [ ] Delete ZIP după extract

3. **Import Database:**
   - [ ] phpMyAdmin → Import
   - [ ] Selectează `database.sql`
   - [ ] Execute

4. **Set Permissions:**
   - [ ] `/config` → 755
   - [ ] `/assets/images/upload` → 755 (writable)
   - [ ] `/admin` → 755

5. **Test Funcționalități:**
   - [ ] Homepage loads
   - [ ] Contact form works
   - [ ] Popup appears (after 10s)
   - [ ] Telegram messages send
   - [ ] Admin panel accessible
   - [ ] WhatsApp button works

---

## 🔧 Troubleshooting Production

### Problema: Links nu funcționează

**Soluție:**
Verifică `.htaccess` în root:
```apache
RewriteEngine On
RewriteBase /

# Remove .php extension
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME}\.php -f
RewriteRule ^(.*)$ $1.php [L]
```

### Problema: Images nu se încarcă

**Soluție:**
1. Verifică permissions: `chmod 755 assets/`
2. Verifică path în cod: `<?php echo base_url('assets/images/...'); ?>`

### Problema: Database connection error

**Soluție:**
1. Verifică credentials în [`config/database.php`](config/database.php)
2. Test connection în cPanel → PHP MyAdmin
3. Verifică că userul are privileges

### Problema: Telegram nu trimite

**Soluție:**
1. Rulează: `yourdomain.com/test-telegram.php`
2. Verifică BOT_TOKEN și CHAT_ID
3. Check server logs pentru erori
4. Verifică că botul e în grupul Telegram

---

## 🌐 URLs După Deployment

**Localhost:**
- Homepage: `localhost/`
- Contact: `localhost/contact.php`
- Admin: `localhost/admin/`

**Production (exemplu: `petrurenov.com`):**
- Homepage: `petrurenov.com/`
- Contact: `petrurenov.com/contact.php`
- Admin: `petrurenov.com/admin/`

---

## 🔒 Securitate Post-Upload

### 1. Protejează fișierele config:

Adaugă în `.htaccess`:
```apache
<FilesMatch "^(database|telegram|paths)\.php$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### 2. Șterge fișiere de test:
- [ ] Delete `test-telegram.php`
- [ ] Delete `debug-*.php` files
- [ ] Delete `DEPLOYMENT_GUIDE.md` (acest fișier)

### 3. Change admin password:
- [ ] Login la `/admin`
- [ ] Schimbă parola default

---

## 📞 Support

Dacă întâmpini probleme:
1. Check error logs: cPanel → Error Log
2. Enable debug în `config/database.php`
3. Test Telegram cu `test-telegram.php`
4. Verifică permissions pe foldere

---

## ✅ Final Checklist

După deployment complet:

- [ ] Site-ul se încarcă corect
- [ ] Toate paginile funcționează
- [ ] Forms trimit mesaje
- [ ] Telegram primește notifications
- [ ] Admin panel accessible și functional
- [ ] WhatsApp button redirect corect
- [ ] Popup appears after 10 seconds
- [ ] Images se încarcă toate
- [ ] Mobile responsive works
- [ ] SSL certificate activat (HTTPS)

---

**Proiectul este gata pentru production! 🎉**

Pentru orice probleme, verifică error logs și `test-telegram.php` pentru debugging.
