# Class Diagram - Magazijn Jamin (BE-opdracht 03 en 04)

**Opdracht:** BE-opdracht 03 en 04
**Auteur:** YousufzaiS  
**Klas:** IO-SD-2509AB  
**Onderdeel:** Wijzigen Leverancier en Overzicht Allergenen

---

## 1. Mermaid Klassendiagram

```mermaid
classDiagram
    direction TB

    class Leverancier {
        +int Id
        +int ContactId
        +string Naam
        +string ContactPersoon
        +string LeverancierNummer
        +string Mobiel
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getOverzicht() array$
        +getGeleverdeProducten(int leverancierId) array$
        +getById(int id) object$
        +getOverzichtPagina(int offset, int limit) array$
        +getOverzichtPaginering(int offset, int limit) array$
        +getCount() int$
        +getGeleverdeProductenPaginering(int leverancierId, int offset, int limit) array$
        +getGeleverdeProductenCount(int leverancierId) int$
        +getDetailsEnAdres(int leverancierId) object$
        +updateEnContact(int leverancierId, string naam, string contactPersoon, string leverancierNummer, string mobiel, string straatnaam, int huisnummer, string postcode, string stad) void$
        +slaLeveringOp(int leverancierId, int productId, int aantal, string datumEerstVolgende) void$
    }

    class Contact {
        +int Id
        +string Straat
        +int Huisnummer
        +string Postcode
        +string Stad
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
    }

    class Product {
        +int Id
        +string Naam
        +string Barcode
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getMagazijnOverzicht() array$
        +getMagazijnOverzichtPaginering(int offset, int limit) array$
        +getMagazijnOverzichtCount() int$
        +getById(int id) object$
        +magazijn() HasOne
    }

    class Magazijn {
        +int Id
        +int ProductId
        +float VerpakkingsEenheid
        +int AantalAanwezig
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +product() BelongsTo
    }

    class Allergeen {
        +int Id
        +string Naam
        +string Omschrijving
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getAllergenenVoorProduct(int productId) array$
        +getAllergenenVoorProductPaginering(int productId, int offset, int limit) array$
        +getAllergenenVoorProductCount(int productId) int$
        +getActieveAllergenen() array$
        +getOverzichtPaginering(?int allergeenId, int offset, int limit) array$
        +getOverzichtCount(?int allergeenId) int$
    }

    class Levering {
        +int Id
        +int LeverancierId
        +int ProductId
        +Date DatumLevering
        +int Aantal
        +Date DatumEerstVolgendeLevering
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getLeveringDetails(int productId) array$
        +getLeveringDetailsPaginering(int productId, int offset, int limit) array$
        +getLeveringDetailsCount(int productId) int$
        +getProductLeveringDetails(int leverancierId, int productId) object$
        +voegLeveringToe(int leverancierId, int productId, int aantal, string datumEerstvolgende) void$
    }

    class LeverancierController {
        +index() View
        +showProducten(int leverancierId) View
        +showLeveringForm(int leverancierId, int productId) View
        +slaLeveringOp(Request request, int leverancierId, int productId) RedirectResponse
        +indexWijzigen() View
        +showDetails(int leverancierId) View
        +edit(int leverancierId) View
        +update(Request request, int leverancierId) View
    }

    class AllergeenController {
        +index(Request request) View
        +showLeverancier(int leverancierId) View
        +show(Request request, int productId) View
    }

    class Controller {
        #paginateStoredProcedureResults(array items, int total, Request request) LengthAwarePaginator
        #paginationOffset(Request request) int
    }

    Leverancier "1" --> "0..1" Contact : heeft adres
    Product "1" --> "0..1" Magazijn : heeft voorraad
    Leverancier "1" --> "*" Levering : levert
    Product "1" --> "*" Levering : geleverd via
    Product "*" --> "*" Allergeen : bevat
    LeverancierController ..> Leverancier : gebruikt via Stored Procedures
    LeverancierController ..> Contact : beheert
    AllergeenController ..> Allergeen : filtert en toont producten via Stored Procedures
    AllergeenController ..> Leverancier : toont leveranciersgegevens
    Controller <|-- LeverancierController
    Controller <|-- AllergeenController
```

---

## 2. Toelichting Architectuur (MVC & OOP)

1. **Model Laag (OOP)**:
   - Alle modellen vertegenwoordigen de entiteiten in de database.
   - Databasequery's voor de opdrachtfunctionaliteit worden afgehandeld via **MySQL Stored Procedures** en PDO-bindingen.
2. **Controller Laag**:
   - `LeverancierController` fungeert als de dirigent tussen HTTP verzoeken en de modellen.
   - Valideert formulierinvoer en geeft bewerkte data door aan de views.
3. **View Laag (Blade)**:
   - Leveranciers-, magazijn-, allergenen- en leverantieoverzichten gebruiken server-side paginering met maximaal vier records per pagina.
   - `allergenen.index` filtert allergenenproducten op een gekozen allergeen en toont de producten alfabetisch.
   - `allergenen.leverancier` toont leverancier- en adresgegevens, of een melding wanneer een leverancier geen adres heeft.
   - `leverancier.wijzigen-overzicht`: Wireframe-02 toont maximaal vier leveranciers per pagina, met navigatie naar de volgende pagina.
   - `leverancier.details`: Wireframe-03 toont detailkaart met leveranciers- en contactgegevens.
   - `leverancier.wijzigen-form`: Wireframe-04 tweekoloms bewerkingsformulier met 3-seconden redirect na succesvolle opslag of een databasefout.
