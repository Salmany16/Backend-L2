# Testrapport - BE-opdracht 03 en 04

- **Tester:** YousufzaiS
- **Klas:** IO-SD-2509AB
- **Datum:** 04-12-2026
- **Testomgeving:** Laravel testomgeving met MySQL-database `jamin_test`
- **Gerichte BE-opdracht 04-uitvoer:** 10 tests geslaagd, 50 assertions.

## 1. Resultaten BE-opdracht 03

| Test ID | Omschrijving | Werkelijk resultaat | Status |
| :--- | :--- | :--- | :---: |
| **TG-01** | Homepage-link "Wijzigen Leveranciers" | Link is zichtbaar en verwijst naar het wijzigingsoverzicht. | PASS |
| **TG-02** | Wijzigoverzicht met server-side paginering | Maximaal vier leveranciers per pagina; alle zeven leveranciers zijn bereikbaar. | PASS |
| **TG-03** | Detailscherm Astra Sweets | Leveranciers- en adresgegevens worden getoond. | PASS |
| **TG-04** | Scenario 01: Astra Sweets wijzigen | Mobiel en straatnaam worden opgeslagen; succesmelding en redirect zijn aanwezig. | PASS |
| **TG-05** | Scenario 02: dubbel mobiel nummer | Database weigert de dubbele waarde; foutmelding wordt getoond en gegevens blijven ongewijzigd. | PASS |
| **TG-06** | Unit Test 1: leveranciersaantal | `getCount()` retourneert integer `7` uit het stored-procedure-resultaat. | PASS |
| **TG-07** | Unit Test 2: ontbrekende leverancier | `getDetailsEnAdres(99)` retourneert `null` bij een leeg resultaat. | PASS |
| **TG-08** | Validatie verplichte velden | Ontbrekende en ongeldige invoer geeft veldfouten. | PASS |
| **TG-09** | Server-side paginering van overzichten | Geteste overzichten tonen maximaal vier records per pagina. | PASS |

## 2. Resultaten BE-opdracht 04

| Test ID | Omschrijving | Werkelijk resultaat | Status |
| :--- | :--- | :--- | :---: |
| **TG-10** | Homepage-link "Overzicht Allergenen" | Link opent het beveiligde allergenenoverzicht. | PASS |
| **TG-11** | Scenario 01: standaardoverzicht | Unieke producten met allergenen staan alfabetisch; vier records per pagina. | PASS |
| **TG-12** | Scenario 01: Lactose-filter | Alleen Honingdrop, Kruis Drop en Zoute Ruitjes worden getoond. | PASS |
| **TG-13** | Scenario 02: leverancier van Kruis Drop | De Bron, contactpersoon, mobiel en adres worden getoond. | PASS |
| **TG-14** | Scenario 03: Drop Ninja's zonder adres | Hom Ken Food en contactgegevens worden getoond met de melding dat adresgegevens ontbreken. | PASS |
| **TG-15** | Ongeldige filterwaarde | Ongeldig allergeen-ID wordt afgewezen voordat de overzichtsquery wordt uitgevoerd. | PASS |
| **TG-16** | Toegangscontrole | Een bezoeker zonder login wordt naar de inlogpagina doorgestuurd. | PASS |
| **TG-17** | Unit Test 1: gefilterde paginaquery | Stored procedure ontvangt de verwachte filter-, offset- en limit-waarden. | PASS |
| **TG-18** | Unit Test 2: totaal aantal producten | `getOverzichtCount(null)` cast de procedure-uitkomst `"8"` naar integer `8`. | PASS |

## 3. Geautomatiseerde uitvoering

Gerichte controle:

```text
10 tests passed (50 assertions)
```

De uitvoering bevatte 8 allergenenfeaturetests en 2 allergenenunit-tests. Alle tests voor de BE-opdracht 04-scenarios zijn geslaagd na het starten van WAMP/MariaDB.

## 4. Nog handmatig uit te voeren

De schermen zijn via featuretests gevalideerd; een handmatige browsercontrole is niet opgenomen. Een losse screenshot van de unit-testuitvoer en de maximaal 120 seconden durende opdrachtvideo zijn nog niet aan het project toegevoegd. Neem de video zelf in de browser op en toon de drie scenario's en de create-script-tabellen met relaties en data.
