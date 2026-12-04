# Testplan - BE-opdracht 03: Wijzigen Leverancier

**Opdracht:** BE-opdracht 03  
**Auteur:** YousufzaiS  
**Klas:** IO-SD-2509AB  
**Datum:** 29-11-2026
**Status:** Definitief  

---

## 1. Inleiding & Doel
Dit testplan beschrijft de testaanpak voor de functionaliteit **Wijzigen Leverancier** (User Story 01). Het doel is vaststellen of alle scenario's, wireframes en stored procedures correct functioneren conform de specificaties van BE-opdracht 03.

---

## 2. Testgevallen Matrix

| Test ID | Onderdeel | Scenario / Omschrijving | Pre-conditie | Input / Actie | Verwacht Resultaat |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TG-01** | Wireframe-01 | Link "Wijzigen Leveranciers" op homepage | Ingelogd als Manager | Navigeer naar `/dashboard` | Link "Wijzigen Leveranciers" is zichtbaar en klikbaar naar `/leverancier/wijzigen`. |
| **TG-02** | Wireframe-02 | Leveranciersoverzicht met server-side paginering | Ingelogd als Manager | Klik op "Wijzigen Leveranciers" en navigeer naar pagina 2 | Er worden maximaal 4 leveranciers per pagina getoond. De navigatie toont het huidige en totale aantal pagina's. Pen-icoon ✏️ is aanwezig in kolom 'Leverancier Details'. |
| **TG-03** | Wireframe-03 | Detailscherm Astra Sweets | Op overzichtspagina | Klik op pen-icoon ✏️ bij Astra Sweets | Pagina toont alle gegevens: Naam, Contactpersoon, Leveranciernummer, Mobiel, Straatnaam, Huisnummer, Postcode, Stad. Knoppen 'Wijzig', 'Terug' en 'Home' zijn aanwezig. |
| **TG-04** | Scenario_01 (WF-04) | Wijzigen van Mobiel en Straatnaam | Op detailscherm Astra Sweets | 1. Klik op button 'Wijzig'<br>2. Verander Mobiel in `06-39398825`<br>3. Verander Straatnaam in `Den Dolderlaan`<br>4. Klik op 'Sla Op' | 1. Melding "De wijzigingen zijn doorgevoerd" verschijnt.<br>2. Na 3 seconden volgt automatische redirect naar Leverancier Details.<br>3. Gewijzigde gegevens zijn opgeslagen in database via Stored Procedure. |
| **TG-05** | Scenario_02 | Wijziging De Bron wordt geweigerd | Scenario_01 is eerst uitgevoerd; Astra Sweets gebruikt `06-39398825` | Open De Bron, wijzig Mobiel naar `06-39398825` en klik op 'Sla Op' | Het unieke mobiele nummer veroorzaakt een databasefout. Het formulier toont "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"; na 3 seconden volgt een redirect naar De Bron-details. De gegevens van De Bron blijven ongewijzigd. |
| **TG-06** | Unit Test 1 | Het leveranciersaantal wordt als integer teruggegeven | Geen database nodig; de database-call wordt geïsoleerd | Laat `Leverancier::getCount()` een stored-procedureresultaat met `Totaal = "7"` verwerken | De methode retourneert de integer `7`. |
| **TG-07** | Unit Test 2 | Een ontbrekende leverancier geeft geen details terug | Geen database nodig; de database-call wordt geïsoleerd | Laat `Leverancier::getDetailsEnAdres(99)` een leeg stored-procedureresultaat verwerken | De methode retourneert `null`. |
| **TG-08** | Validatie | Verplichte velden | Ingelogd en op wijzigingsformulier | Maak verplichte velden leeg en klik op 'Sla Op' | Validatie toont veldfouten en voorkomt dat ongeldige gegevens worden opgeslagen. |
| **TG-09** | Overzichten | Server-side paginering van recordlijsten | Database gevuld met testdata | Open leveranciers-, magazijn-, geleverde-producten-, leverantie- en allergenenoverzichten | Lijsten met meerdere records tonen maximaal 4 records per pagina, met werkende paginanavigatie. De databasequery haalt alleen de records voor de opgevraagde pagina op. |

**Wireframe-04:** de labels staan links van de invoervelden; de knoppen hebben een witte achtergrond met een rand.

---

## BE-opdracht 04 - User Story 01: Overzicht Allergenen

### Testgevallen

| Test ID | Scenario / Omschrijving | Pre-conditie | Input / Actie | Verwacht Resultaat |
| :--- | :--- | :--- | :--- | :--- |
| **TG-10** | Wireframe-01: startlink | Ingelogd op de Manager-homepage | Klik op "Overzicht Allergenen" | Het overzicht opent via `/allergenen`. |
| **TG-11** | Scenario 01: overzicht en standaardfilter | Ingelogd | Open het allergenenoverzicht zonder filter | Alleen producten met een actief allergeen worden getoond, alfabetisch op productnaam, maximaal vier per pagina. |
| **TG-12** | Scenario 01: Lactose selecteren | Op het allergenenoverzicht | Selecteer Lactose en klik op "Maak selectie" | Alleen producten met Lactose (Honingdrop, Kruis Drop en Zoute Ruitjes) worden getoond. De omschrijving en voorraad worden getoond. |
| **TG-13** | Scenario 02: leverancier van Kruis Drop | Lactose is geselecteerd | Klik op het vraagteken bij Kruis Drop | De pagina toont De Bron, Remco Veenstra, mobiel en de adresgegevens. |
| **TG-14** | Scenario 03: leverancier zonder adres | Soja is geselecteerd | Klik op het vraagteken bij Drop Ninja's | De pagina toont Hom Ken Food, Hom Ken en het mobiele nummer, plus de melding "Er zijn geen adresgegevens bekend". |
| **TG-15** | Validatie van de filter | Ingelogd | Vraag een niet-bestaand allergeen-ID op | De selectie wordt geweigerd met een validatiefout; de databasequery wordt niet met de ongeldige filter uitgevoerd. |
| **TG-16** | Toegangscontrole | Uitgelogd | Open `/allergenen` | De bezoeker wordt naar de inlogpagina doorgestuurd. |
| **TG-17** | Unit Test 1: paginaquery | Geen database nodig; database-facade geïsoleerd | Vraag een resultatenpagina op met allergeen-ID 4, offset 4 en limiet 4 | De stored procedure ontvangt de drie gebonden waarden en de resultaten worden teruggegeven. |
| **TG-18** | Unit Test 2: totaal aantal | Geen database nodig; database-facade geïsoleerd | Vraag het totaal op zonder filter; de procedure geeft `"8"` terug | De methode retourneert het gehele getal `8`. |

### Databank- en pagineringscontrole

De testdata bevat zeven tabellen. De pagination gebruikt stored procedures met offset en limiet; de applicatie haalt niet eerst alle producten op om daarna in PHP te snijden. De maximumweergave is vier producten per pagina, ook bij het standaardoverzicht.
