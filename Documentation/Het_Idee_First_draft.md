# De Enigma event budget maker app



### Het doel van de deze app/site:

\-bewaaren en catagoriseren van verschillende events

\-bewaren hoeveel uitgave/inkomste voor elke event

\-bewaren wat waar werd verkocht een waarom dat het event zo succesvol was

\-Een budget opstellen voor toekomstige events op basis van vorige events en hoeveel winst/verlies die maaakte , het doel zijn een budget waarje van denkt dat het event met een budget van x euro nog winst zal maken.


### Statussen:
---

Alle events op de site hebben een status, hie is een oplijsting van de verschillende status en de betekenis ervan.

Passed   | een event dat al gepaseerd is 
Accepted | Een idee dat werd uitgewerkt door een bestuurslid en dat wer ge accepteerd werd / een budget kreeg van de Quastor
Denied


Awaiting Review
Draft    | Een idee aangemaakt door een bestuurslid  dat ze nog aan het uitwerken zijn




### Pagina's:

#### Een algemeen dashboard pagina:

in het groot boven aan  wil ik het scherm in twee kollomen delen, Het jaarlijks budget, enigma krijgt elk jaar een budget van de ehb, ik wil dat de admin dit budget kan invullen in een admin dashboard per periode(dus bv schooljaar25-26 of schooljaar26-27) en in de linker tabel hoeveel de events van dezelfde periode al hebben gebruikt van dit budget.

daar zie je simple  diagrammen: winst/profit van events in de afgelopen Week/1 maand/3maand/ 6 maand/ 1 Jaar

#### een overzicht pagina:

een overzicht van alle toegevoegde events  van het verleden waar je ook kan filteren /sort op type?, waar was het event?, wat werd er verkocht? hoeveel winst /verlies, in welk schooljaar was het event ?
deze pagina toont aleen events met de status: Passed 



#### Event Creation pagina: 

Een pagina met een form om niewe events toe te voegen , die form moet de volgende zaken bevatten: naam event, idea van, type event (drop down , met extra knop om categorie te adden) , Locatie  (drop down , met extra knop om categorie te adden), wat werd er verkocht (multiple choice , met extra knop om categorie te adden), een dan een veld voor winst en verlies totaal, een ook een veld met hoeveel er werd uitgeven van het ehb budget, maar ook per categorie velden van wat het kosten en wat het heeft bunnen gehaald bv 

   X           | kosten | inkomsten | winst/verlies |
Frituur snacks |   20   |     30    |     + 10      |  



#### Draft/idea pagina:

deze pagina is eigenlijk een combinatie van De overzicht pagina en de event creation page.
op deze pagina zie je een oplijsting van alle open idea voor idean naam|description | Budget |mastermind behind idea

dan heb je natuuurlijk ook een knop naar create a draft , die heft alle zelfde Velden als de event creation page enkel als je op save drukt word de status van het event  gezet op status: draft


#### Login 
De website is ook secured met een login , er is een admin acount, die kan alle users beheren (CRUD) en bekijken welke events zij hebben toegevoegt / budget voor hebben uitgerekent.


#### admin dashboard:

section 1: user beheer , lijst van alle users met filter / search options
section 2: Het Ehb budget , een section waar de admin het ehb budget kan Set voor de periode (requires extra admin credentials check)
Section 3: 



