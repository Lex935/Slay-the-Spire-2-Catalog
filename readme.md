# Slay the Spire 2 Catalog Website

## 📖 Projectomschrijving

Dit project is een webapplicatie gebaseerd op *Slay the Spire 2*. De applicatie haalt data op uit een externe API en slaat deze op in een eigen database.

De website is bedoeld voor spelers die:

* kaarten en relics willen bekijken voordat ze deze unlocken
* builds willen plannen
* hun voortgang willen bijhouden

Normaal zie je pas in de game wat kaarten doen. Deze applicatie maakt het mogelijk om dit vooraf te bekijken en strategischer keuzes te maken.

---

## ⚙️ Functionaliteiten

* Account aanmaken en inloggen
* Data importeren via een API (cards & relics)
* Overzicht van alle kaarten
* Overzicht van alle relics
* Zoeken op naam
* Filteren op rarity
* Kaarten en relics markeren als "unlocked"
* Persoonlijke unlocked pagina per gebruiker
* Gebruik van JOIN queries voor gekoppelde data
* Import knop op de homepagina (zonder pagina refresh)

---

## 🛠️ Gebruikte technieken

* HTML
* CSS
* PHP (PDO)
* MySQL (via XAMPP)
* JavaScript (fetch API)
* cURL (voor API requests)

Er is geen framework gebruikt.

---

## 💻 Installatie-instructies

### 1. Vereisten

* XAMPP (Apache + MySQL)

---

### 2. Project installeren

### 2. Project installeren

1. Plaats de projectmap in jouw Apache DocumentRoot, bijvoorbeeld:

   ```
   C:\nexed\apache\mijn-first-backend-project\
   ```

2. Start Apache en MySQL via XAMPP

3. Ga naar:

   ```
   http://localhost/mijn-first-backend-project/De_oplevering
   ```



### 3. Database instellen

1. Open **phpMyAdmin**
2. Importeer het bestand:

   ```
   first_backend_project.sql
   ```

Dit bestand maakt automatisch:

* database: `first_backend_project`
* tabellen: `cards`, `relics`, `users`, `user_unlocked`

---

### 4. Database gebruiker instellen

Maak een MySQL gebruiker aan met:

* Gebruikersnaam: `bit_academy`
* Wachtwoord: `bit_academy`
* Host: `127.0.0.1`

⚠️ Dit moet exact overeenkomen met `connection.php`:

```php
$host = '127.0.0.1';
$db = 'first_backend_project';
$user = 'bit_academy';
$pass = 'bit_academy';
```

---

### 5. Data importeren (BELANGRIJK)

Na het opstarten van de website:

1. Log in
2. Ga naar de homepagina
3. Klik op:
   **"Import Cards & Relics"**

Dit script:

* haalt data op van de API
* slaat kaarten en relics op in de database
* toont hoeveel items zijn geïmporteerd

---

### 6. Applicatie gebruiken

1. Registreer een account
2. Log in
3. Importeer de data (via de knop)
4. Bekijk kaarten en relics
5. Gebruik filters en zoekfunctie
6. Klik op **Unlock** om items toe te voegen
7. Bekijk je voortgang op de unlocked pagina

---

## 🗂️ Belangrijke bestanden

* `connection.php` → database connectie
* `import_api.php` → haalt data op van API
* `cards.php` → overzicht kaarten + unlock systeem
* `relics.php` → overzicht relics + unlock systeem
* `unlocked.php` → persoonlijke voortgang
* `login.php` → inloggen
* `register.php` → account aanmaken
* `index.php` → homepagina + import knop

---

## ✨ Extra

* API-integratie met automatische import
* Dynamische filtering en zoekfunctie
* Gebruikersspecifieke data via database relaties
* Asynchrone import via JavaScript (fetch)

---

## ⚠️ Bekende issues

* Wachtwoorden worden opgeslagen als plaintext (niet veilig)
* Geen input validatie bij registratie
* Geen bescherming tegen duplicate usernames
* Styling is basic

---

## 📌 Toekomstige verbeteringen

* Password hashing (bijv. `password_hash`)
* Betere UI/UX
* Meer filters (type, cost, character)
* Favorieten systeem
* Pagination (voor grote datasets)
