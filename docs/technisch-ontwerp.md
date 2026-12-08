# Technisch Ontwerp

> **Deeloplevering 1 (einde week 2).** Houd dit document actueel: bij elke wijziging in tabellen,
> routes of rollen werk je het bij in dezelfde Pull Request.

**Team:** <!-- teamnaam en leden -->
**Projectcase:** <!-- Yume Ramen / Music Magnet Magazine / GLR Modellenbureau / GLR Crowdfunding -->

## 1. Architectuur in het kort

<!-- Eén alinea: welke onderdelen zijn er en hoe praten ze met elkaar?
Bijv. browser → public/*.php → src/ (logica) → MySQL (PDO). -->

## 2. ERD (database)

Het ERD moet overeenkomen met `database/schema.sql`. Vervang het voorbeeld door jullie eigen model.

```mermaid
erDiagram
    model {
        int id PK
        int docent_id FK

        varchar(50) naam
        varchar(100) wachtwoord

        int studentnummer uk
        varchar(50) foto_naam
        text beschrijving
        text filter

        varchar(9) rol

        boolean goedgekeurd
        boolean beschikbaar
    }
    docent {
        int id PK
        varchar(50) naam
        varchar(100) wachtwoord
        varchar(100) email uk


        varchar(9) rol
    }
    fotograaf{
        int id PK
        varchar(50) naam
        varchar(100) wachtwoord
        varchar(100) email uk
        varchar(50) bedrijf

        varchar(9) rol
    }



    docent ||--o{ model : "docent van het model"
```

### Toelichting op de keuzes

<!-- Waarom deze tabellen/relaties? Welke gegevens zijn persoonsgegevens (AVG) en hoe zijn die beveiligd? -->

## 3. Bestands- en paginastructuur

```
public/
  index.php
  assets/css/style.css
  assets/js/app.js
src/
  config/database.php
```

## 4. Rollen en rechten

| Rol       | Mag                               | Mag niet                       |
|-----------|-----------------------------------|--------------------------------|
| leraar    | qr code maken, modelen goedkeuren |                                |
| model     | aanmelden als model               | qrcode maken, model goedkeuren |
| fotograaf | vragen naar modellen              | aanmelden als model , qr code maken, modelen goedkeuren          |

## 5. Goedgekeurde scope-afwijkingen

| Datum | Afwijking van het projectplan | Reden | Goedgekeurd door |
| --- | --- | --- | --- |
|  |  |  |  |

## 6. Wijzigingslog

| Datum | Wijziging | PR |
| --- | --- | --- |
|  |  |  |
