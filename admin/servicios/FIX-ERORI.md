# Rezolvarea Erorilor la Salvarea Serviciilor

## Problema

Când încercați să adăugați un serviciu nou, apare o eroare generică care nu oferă detalii despre ce anume nu funcționează.

## Modificări Efectuate

### 1. Îmbunătățirea Mesajelor de Eroare

**Fișier: `admin/servicios/adauga.php`**
- ✅ Modificat mesajul de eroare pentru a afișa detalii despre problema exactă
- ✅ Eroarea PDO acum se afișează utilizatorului pentru debugging mai ușor

**Fișier: `admin/servicios/editeaza.php`**
- ✅ Modificat mesajul de eroare similar pentru editare
- ✅ Eroarea PDO acum se afișează utilizatorului

### 2. Script de Diagnosticare

**Fișier nou: `admin/servicios/test-insert.php`**

Am creat un script de testare care verifică:
- ✅ Conexiunea la baza de date
- ✅ Structura tabelului `servicii`
- ✅ Capacitatea de inserare (cu test real)
- ✅ Permisiunile pe directorul de upload
- ✅ Setările PHP pentru upload de fișiere

## Cum să Folosești

### Pasul 1: Rulează Scriptul de Test

1. Accesează în browser: `http://your-domain/admin/servicios/test-insert.php`
2. Verifică rezultatele testelor
3. Scriptul va identifica exact ce nu funcționează

### Pasul 2: În funcție de rezultatele testului:

#### A. Dacă apare eroare la conexiune
```
✗ Conexiune eșuată
```
**Soluție:** Verifică setările din `config/database.php`

#### B. Dacă structura tabelului lipsește
```
✗ Eroare la verificare structură
```
**Soluție:** Rulează fișierul `database.sql` în phpMyAdmin

#### C. Dacă directorul upload nu este writable
```
✗ Directorul NU este writable
```
**Soluție Windows (XAMPP):**
1. Navighează la `assets/images/upload/services/`
2. Click dreapta pe folder → Properties
3. Debifare "Read-only" dacă este bifat
4. Click Apply

**Soluție Linux/Mac:**
```bash
chmod -R 775 assets/images/upload/services/
```

#### D. Dacă inserarea eșuează cu eroare specifică
Acum vei vedea mesajul exact de eroare de la MySQL, de exemplu:
- `Column 'xxx' cannot be null` - înseamnă că lipsește un câmp obligatoriu
- `Duplicate entry for key 'slug'` - slug-ul există deja
- Etc.

### Pasul 3: Încearcă Din Nou

După ce scriptul de test afișează toate verificările cu ✓ (succes), încearcă din nou să adaugi un serviciu.

## Cauze Comune ale Erorilor

### 1. Baza de Date
- ❌ Tabelul `servicii` nu există → Rulează `database.sql`
- ❌ Conexiune eșuată → Verifică `config/database.php`
- ❌ Permisiuni insuficiente → Acordă permisiuni utilizatorului MySQL

### 2. Directorul de Upload
- ❌ Nu există → Se va crea automat
- ❌ Nu este writable → Schimbă permisiunile (vezi mai sus)

### 3. Câmpuri Lipsă sau Incorecte
- ❌ Slug duplicat → Schimbă slug-ul pentru a fi unic
- ❌ Titlu gol → Completează titlul obligatoriu

### 4. Limitări PHP
- ❌ Fișier imagine prea mare → Verifică `upload_max_filesize` în php.ini
- ❌ POST prea mare → Verifică `post_max_size` în php.ini

## Exemple de Erori și Soluții

### Eroare: "Duplicate entry 'renovacion-completa' for key 'slug'"
**Cauză:** Slug-ul există deja în baza de date  
**Soluție:** Folosește un slug diferit (ex: `renovacion-completa-2`)

### Eroare: "Column 'titlu_es' cannot be null"
**Cauză:** Câmpul titlu este gol  
**Soluție:** Completează câmpul "Titlu (Franceză)"

### Eroare: "Table 'servicii' doesn't exist"
**Cauză:** Baza de date nu este configurată corect  
**Soluție:** Rulează fișierul `database.sql` în phpMyAdmin

### Eroare: "Access denied for user..."
**Cauză:** Credențiale greșite în `config/database.php`  
**Soluție:** Verifică username, password și numele bazei de date

## Verificare Rapidă

**Checklist înainte de a adăuga un serviciu:**

- [ ] Serverul MySQL rulează (XAMPP Control Panel → MySQL → Started)
- [ ] Baza de date există și conține tabelul `servicii`
- [ ] Credențialele din `config/database.php` sunt corecte
- [ ] Directorul `assets/images/upload/services/` există și este writable
- [ ] Câmpul "Titlu" este completat
- [ ] Slug-ul este unic (sau gol pentru auto-generare)

## Contact și Suport

Dacă problema persistă după aceste verificări:

1. Rulează `test-insert.php` și salvează rezultatele
2. Verifică fișierul de log al Apache/PHP pentru erori suplimentare
3. Verifică consola browser-ului (F12 → Console) pentru erori JavaScript

---

**Data ultimei actualizări:** 2026-02-16  
**Versiune:** 1.0
