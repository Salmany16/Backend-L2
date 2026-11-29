# Testrapport - BE-opdracht 03: Wijzigen Leverancier

- **Opdracht:** BE-opdracht 03
- **Tester:** YousufzaiS
- **Klas:** IO-SD-2509AB
- **Datum:** 29-11-2026
- **Geautomatiseerd resultaat:** 18 tests geslaagd (101 assertions)
- **Handmatige browsercontrole:** Nog uit te voeren

---

## 1. Testuitvoering

De gerichte geautomatiseerde tests zijn uitgevoerd tegen de geïsoleerde MySQL-testdatabase `jamin_test`, niet tegen de applicatiedatabase.

| Test ID | Omschrijving | Werkelijk resultaat | Status |
| :--- | :--- | :--- | :---: |
| **TG-01** | Link "Wijzigen Leveranciers" op homepage | Link is zichtbaar en verwijst naar het wijzigingsoverzicht. | **PASS** |
| **TG-02** | Wijzigoverzicht met maximaal 4 leveranciers | Pagina 1 bevat 4 leveranciers; pagina 2 is beschikbaar. | **PASS** |
| **TG-03** | Detailscherm Astra Sweets | Leveranciers- en adresgegevens worden getoond. | **PASS** |
| **TG-04** | Scenario 01: Astra Sweets wijzigen | Mobiel en straatnaam worden opgeslagen; succesmelding en redirect na 3 seconden zijn aanwezig. | **PASS** |
| **TG-05** | Scenario 02: De Bron met dubbel mobiel nummer | Database weigert de dubbele waarde; de exacte technische melding en redirect zijn aanwezig; De Bron blijft ongewijzigd. | **PASS** |
| **TG-06** | Unit Test 1: paginering stored procedure | De procedure levert precies 4 records voor een pagina van 4. | **PASS** |
| **TG-07** | Unit Test 2: leverancierdetails | Leveranciers- en adresvelden zijn beschikbaar. | **PASS** |
| **TG-08** | Validatie verplichte velden | Ontbrekende en ongeldige invoer geeft veldfouten. | **PASS** |
| **TG-09** | Paginering overige recordoverzichten | Leveranciers- en magazijnoverzichten tonen maximaal 4 rijen; product-, allergenen- en leveringslijsten gebruiken ook paginators. | **PASS** |

## 2. Geautomatiseerde resultaten

Uitgevoerd met:

```powershell
php artisan test --compact tests/Unit/LeverancierUnitTest.php tests/Feature/WijzigenLeverancierTest.php tests/Feature/LeverancierTest.php tests/Feature/MagazijnJaminTest.php
```

```text
18 tests passed (101 assertions)
```

## 3. Nog uit te voeren

De handmatige controle in de browser en de maximaal 60 seconden durende opdrachtvideo zijn niet uitgevoerd of aangemaakt. Voer beide scenario's achtereenvolgens in de browser uit en leg die handelingen en het create-script vast voor inlevering.
