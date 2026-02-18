# Instrucțiuni Import Bază de Date - Petru Renov

## Fișierele SQL din Proiect

În proiectul tău există **2 fișiere SQL** importante:

### 1. **database.sql** (Fișier Principal - FOLOSEȘTE ACEST FIȘIER PRIMUL!)
📍 **Locație:** `database.sql` (rădăcina proiectului)
📝 **Conține:**
- Structura completă a bazei de date
- Tabelul `servicii` (pentru servicii)
- Tabelul `testimoniale` (pentru testimoniale)
- Tabelul `mesaje_contact` (pentru mesaje)
- Tabelul `users` (pentru autentificare)
- Toate celelalte tabele necesare
- Date inițiale (3 servicii, testimoniale, setări)

### 2. **admin/database/migrations.sql** (Fișier Suplimentar - OPȚIONAL)
📍 **Locație:** `admin/database/migrations.sql`
📝 **Conține:**
- Tabele pentru panoul admin (blog, media library, admin_users)
- Este un adaos pentru extensii viitoare
- NU conține tabelul `servicii`

## 🚀 Pași de Import (IMPORTANT!)

### Pasul 1: Deschide phpMyAdmin

1. Pornește XAMPP Control Panel
2. Asigură-te că MySQL este pornit (buton "Start")
3. Click pe butonul "Admin" lângă MySQL SAU
4. Accesează în browser: `http://localhost/phpmyadmin`

### Pasul 2: Creează Baza de Date

1. Click pe tab-ul "Databases" (sus)
2. În câmpul "Create database" scrie: `petru_renov_db`
3. Alege "utf8mb4_unicode_ci" din dropdown-ul "Collation"
4. Click "Create"

### Pasul 3: Importă Fișierul Principal

1. Click pe baza de date `petru_renov_db` (în lista din stânga)
2. Click pe tab-ul "Import" (sus)
3. Click "Choose File"
4. Navighează la: `d:/xamppp/htdocs/database.sql`
5. Click "Go" (jos)
6. Așteaptă mesajul: "Import has been successfully finished"

### Pasul 4: Verifică Importul

După import, ar trebui să vezi aceste tabele:
- ✅ servicii
- ✅ servicii_caracteristici
- ✅ testimoniale
- ✅ mesaje_contact
- ✅ users
- ✅ setari_site
- ✅ despre_companie
- ✅ echipa
- ✅ proces_lucru

### Pasul 5 (OPȚIONAL): Importă Tabele Admin

Dacă vrei să folosești și blogul:

1. Rămâi în baza `petru_renov_db`
2. Click pe tab-ul "Import"
3. Alege fișierul: `d:/xamppp/htdocs/admin/database/migrations.sql`
4. Click "Go"

Acesta va adăuga:
- ✅ admin_users (utilizatori admin cu roluri)
- ✅ blog_posts
- ✅ blog_categories
- ✅ blog_tags
- ✅ media_library

## 🔐 Credențiale de Autentificare

După import, vei avea aceste conturi:

### Cont Principal (users)
- **Username:** admin
- **Password:** admin123
- **Folosit pentru:** Login general

### Cont Admin Panel (admin_users) - dacă ai importat migrations.sql
- **Username:** admin
- **Email:** admin@petrurenov.com
- **Password:** admin123
- **Folosit pentru:** Panoul admin extins

⚠️ **IMPORTANT:** Schimbă aceste parole după primul login!

## 🔧 Configurare Conexiune

Verifică că fișierul `config/database.php` conține:

```php
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'petru_renov_db');  // ← Numele bazei de date
define('DB_USER', 'root');            // ← Username MySQL
define('DB_PASS', '');                // ← Parolă MySQL (gol pentru XAMPP)
define('DB_CHARSET', 'utf8mb4');
```

## ✅ Verificare Rapidă

După import, verifică dacă totul funcționează:

1. **Test conexiune:** Accesează `http://localhost/admin/servicios/test-insert.php`
2. Ar trebui să vezi:
   ```
   ✓ Conexiune reușită
   ✓ Tabelul servicii există
   ✓ Inserare reușită
   ```

## ❌ Probleme Comune

### Eroare: "Table 'petru_renov_db.servicii' doesn't exist"
**Soluție:** Nu ai importat `database.sql`. Urmează Pasul 3 de mai sus.

### Eroare: "Access denied for user 'root'@'localhost'"
**Soluție:** Verifică `config/database.php` - username/password greșite.

### Eroare: "Unknown database 'petru_renov_db'"
**Soluție:** Nu ai creat baza de date. Urmează Pasul 2 de mai sus.

### Import eșuează cu eroare SQL
**Soluție:** 
1. Șterge toate tabelele din baza de date
2. Importă din nou `database.sql`
3. Dacă persistă, începe cu o bază nouă goală

## 📋 Rezumat

**Pentru funcționarea normală a site-ului:**
1. Importă DOAR: `database.sql` ✅

**Pentru blog și panoul admin extins:**
1. Importă: `database.sql` APOI `admin/database/migrations.sql` ✅

---

**Dacă ai importat deja tabele și vrei să începi de la zero:**
1. În phpMyAdmin, selectează `petru_renov_db`
2. Click "Operations" → "Drop the database" (jos)
3. Confirmă
4. Urmează pașii de mai sus din nou

---

📅 **Ultima actualizare:** 2026-02-16  
📝 **Versiune:** 1.0
