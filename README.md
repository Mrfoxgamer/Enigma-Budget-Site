# Enigma Event Budget Maker

VOOR INTERN GBRUIK ONLY

Korte omschrijving
- Webapp om studentenevents (Enigma) te registreren, categoriseren en analyseren.
- Track inkomsten, uitgaven en het jaarlijkse EHB-budget om toekomstige budgetten te voorspellen.

Belangrijkste features
- Events aanmaken met line-items (kosten / inkomsten).
- Statussen: Draft, Awaiting Review, Accepted, Denied, Passed.
- Dashboard: periodiek EHB-budget, uitgavenoverzicht en winst/verlies grafieken (week / 1m / 3m / 6m / 1y).
- Overzichtspagina: filter/sort op type, locatie, verkochte items, winst/verlies, schooljaar (Toont alleen Passed).
- Draft/Idea board voor voorstellen en uitwerking.
- Admin: user CRUD, set EHB-budget per periode, view user-events.
- Auth en role-based toegang (admin / user).

Pagina's (kort)
- Dashboard: jaard-budget per periode, resterend budget, charts.
- Events overview: lijst met Passed events met filters.
- Event creation: form met naam, type, locatie, items (multi), per-item cost/income, totaal, EHB-spend.
- Drafts/Ideas: lijst met open ideeën; create-draft bewaart status = Draft.
- Login / Admin: gebruikersbeheer en budgetbeheer per periode.

Data model (hoog niveau)
- Event: id, name, description, status, type, location, schoolYear, items[], totalCost, totalIncome, profitLoss, ehbSpend, createdBy, period
- Item: name, cost, income
- User: id, name, email, role (admin/user)
- BudgetPeriod: id, label, totalBudget, spent

Tech stack (gewenst)
- Backend / app: PHP (Laravel aanbevolen)
- Database: MariaDB
- Containers: Docker + docker-compose (app, webserver, mariadb)
- Auth: Laravel auth (session/JWT)

Snelstart (Docker)
- Bestand: docker-compose.yml (voorbeeld hieronder)
- Stappen:
  1. git clone ...
  2. cp .env.example .env en configureer DB_HOST=mariadb, DB_DATABASE, DB_USERNAME, DB_PASSWORD
  3. docker compose up -d --build
  4. docker compose exec app composer install
  5. docker compose exec app php artisan key:generate
  6. docker compose exec app php artisan migrate --seed
  7. Open http://localhost (of geconfigureerde poort)

Voorbeeld docker-compose (basis)
- zie docker-compose.yml in repo voor exacte configuratie.

Contributing
- Branch-per-feature, open PRs, maak issues voor features/bugs.

License
- Voeg LICENSE toe.

Aleen bedoeld voor intern gebruik  en geen oficieele documentatie