# Women in FinTech – Laravel Project

Aceasta este o aplicatie web dezvoltata folosind framework-ul Laravel, realizata in cadrul unui proiect de echipa.
Aplicatia implementeaza operatii CRUD, relatii intre entitati, validare server-side si o interfata web responsive folosind Bootstrap.

---

## Tehnologii folosite
- PHP 8.x
- Laravel 12
- MySQL
- Bootstrap
- Vite
- Node.js & npm
- Composer

---

## Clonarea proiectului

```bash
git clone https://github.com/Sergiu25/women-fintech-project.git
cd women-fintech-project
```
---

## Instalarea dependintelor

### Dependinte PHP (Laravel)
```bash
composer install
```
### Dependinte Node (Bootstrap, Vite)
```bash
npm install
```
---

## Configurarea mediului (.env)

### Crearea fisierului .env
```bash
cp .env.example .env
```
### Generarea cheii aplicatiei
```bash
php artisan key:generate
```
### Configurarea bazei de date in .env

```bash 
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=women_fintech
DB_USERNAME=root
DB_PASSWORD=

Asigurati-va ca baza de date women_fintech exista in MySQL.
```
---

## Rularea migratiilor

```bash
php artisan migrate
```
Aceasta comanda creeaza tabelele necesare in baza de date.

---

## Pornirea aplicatiei (IMPORTANT)

Aplicatia necesita doua procese rulate in paralel, in doua terminale diferite.

### Terminal 1 – Server Laravel (PHP)
```bash
php artisan serve
```
Aplicatia va fi accesibila la:
http://127.0.0.1:8000

### Terminal 2 – Vite (asset-uri front-end)
```bash
npm run dev
```
Fara acest proces, Bootstrap si stilizarea NU vor functiona corect.

---

## Functionalitati principale
- CRUD complet pentru Members
- Cautare, filtrare si paginare
- Export CSV pentru lista de membri
- Success Stories (relatie One-to-Many cu Members)
- Events (entitate separata)
- Validare server-side
- Interfata Bootstrap responsive

---

## Structura importanta a proiectului
- routes/web.php – definirea rutelor
- app/Http/Controllers – logica aplicatiei
- app/Models – modelele Eloquent
- resources/views – interfata Blade
- database/migrations – structura bazei de date

---

## Observatii
- Fisierul .env NU este inclus in repository si trebuie creat local
- Folderele vendor/ si node_modules/ se genereaza local
- Aplicatia porneste direct pe pagina /members

---

## Troubleshooting

Daca apar erori, rulati:
```bash
php artisan optimize:clear
composer dump-autoload
```
Apoi reporniti serverele:
- php artisan serve
- npm run dev

---

Aplicația este o aplicație web dezvoltată în PHP, folosind framework-ul Laravel, care rulează local într-un mediu de dezvoltare compus din mai multe procese distincte: un server PHP, un proces Node.js pentru asset-uri și un server MySQL pentru persistența datelor. Aplicația este server-side rendered, ceea ce înseamnă că HTML-ul final este generat pe server și trimis browserului ca răspuns complet.

________________________________________

## Pornirea aplicației (execuție efectivă)

Pentru ca aplicația să funcționeze corect în mediul de dezvoltare, sunt necesare două procese active, rulate în paralel.

### 1. Pornirea serverului Laravel (PHP)

Aplicația back-end este pornită cu comanda:
```bash
php artisan serve
```

Această comandă pornește un server PHP built-in care ascultă, de regulă, pe `127.0.0.1:8000`. Acest server este responsabil exclusiv de:
- primirea request-urilor HTTP,
- rularea codului PHP,
- interacțiunea cu baza de date,
- generarea răspunsurilor HTML.

Fără acest proces, aplicația Laravel nu poate răspunde la cereri din browser.

________________________________________

### 2. Pornirea procesului Vite (Node.js)

Într-un alt terminal, se pornește procesul de build al asset-urilor:
```bash
npm run dev
```

Această comandă pornește Vite, un server Node.js separat, care:
- compilează CSS-ul și JavaScript-ul din `resources/`,
- servește fișierele compilate către browser,
- monitorizează modificările și reîncarcă automat asset-urile.

Este important de înțeles că:
- Vite nu rulează logica aplicației,
- Vite nu interacționează cu baza de date,
- Vite există doar pentru front-end.

Laravel și Vite sunt două procese diferite, care comunică doar indirect prin browser.

________________________________________

## Entry point și bootstrap-ul Laravel

Când browserul accesează `http://127.0.0.1:8000`, request-ul HTTP ajunge la fișierul:
```
public/index.php
```

Acesta este singurul punct de intrare în aplicația Laravel. De aici începe execuția efectivă a codului PHP.

În acest fișier:
1. este încărcat autoloader-ul Composer (`vendor/autoload.php`),
2. este creat obiectul `Illuminate\Foundation\Application`,
3. sunt înregistrate serviciile de bază (container, config, logging),
4. request-ul este capturat și trimis către kernel-ul HTTP.

________________________________________

## Kernel, middleware și pipeline-ul de request

Kernel-ul HTTP este responsabil de aplicarea middleware-urilor. Middleware-urile sunt executate într-un pipeline și pot:
- valida sesiuni,
- verifica token-uri CSRF,
- modifica request-ul sau response-ul,
- opri execuția dacă anumite condiții nu sunt îndeplinite.

Abia după ce pipeline-ul de middleware este parcurs complet, request-ul ajunge în sistemul de routing.

________________________________________

## Routing și rezolvarea controllerelor

Laravel caută ruta potrivită în `routes/web.php`. Fiecare rută este asociată unei metode dintr-un controller.

De exemplu:
- ruta `/members` este asociată metodei `index()` din `MemberController`.

Laravel nu instanțiază controllerul manual. El folosește Service Container-ul, un mecanism de inversare a controlului care:
- creează instanța controllerului,
- injectează automat dependențele,
- gestionează ciclul de viață al obiectelor.

________________________________________

## Route Model Binding și rezolvarea automată a entităților

Atunci când o metodă de controller primește ca parametru un model, de exemplu:
```php
public function create(Member $member)
```

Laravel:
1. extrage valoarea din URL (`{member}`),
2. execută automat un query `SELECT` pe tabelul `members`,
3. dacă rezultatul există, injectează instanța `Member`,
4. dacă nu există, returnează automat un răspuns 404.

Acest mecanism elimină codul repetitiv și reduce riscul de erori.

________________________________________

## ORM-ul Eloquent și execuția SQL

Modelele sunt implementate cu Eloquent ORM. Acesta funcționează ca un strat de abstractizare peste SQL.

Important de înțeles:
- metodele precum `Member::query()` sau `->where()` nu execută SQL imediat,
- SQL-ul este generat și executat doar când datele sunt efectiv necesare.

La execuție:
1. Eloquent construiește query-ul,
2. îl trimite către driverul MySQL,
3. MySQL execută query-ul,
4. rezultatul este mapat în obiecte PHP.

________________________________________

## Migrații și integritatea datelor

Migrațiile definesc schema bazei de date într-un mod controlat. Ele sunt rulate o singură dată și țin evidența modificărilor prin tabelul `migrations`.

Constrângerile de tip foreign key sunt aplicate la nivel de MySQL, nu în PHP. Astfel:
- integritatea relațiilor este garantată de SGBD,
- aplicația nu trebuie să verifice manual consistența datelor.

________________________________________

## Validarea request-urilor

Validarea se execută înainte de orice operație pe bază de date. Dacă validarea eșuează:
- execuția metodei controllerului este oprită,
- datele nu sunt salvate,
- utilizatorul este redirecționat,
- erorile sunt injectate automat în view.

Acest mecanism protejează aplicația împotriva datelor invalide sau malițioase.

________________________________________

## Blade, compilare și caching

View-urile Blade sunt compilate în fișiere PHP cache-uite. La primul request, Blade:
- parsează template-ul,
- generează PHP,
- salvează rezultatul în cache.

La request-urile următoare, Laravel folosește versiunea compilată, ceea ce crește performanța.

________________________________________

## Asset-uri și comunicarea cu Vite

CSS-ul și JavaScript-ul nu sunt servite de Laravel. Browserul le descarcă direct de la serverul Vite. Laravel doar include referințele corecte în HTML prin directiva `@vite`.

Această separare face aplicația mai scalabilă și mai ușor de optimizat.

________________________________________

## Export CSV și streaming

Exportul CSV folosește un stream de date. Fișierul nu este creat pe disc. Datele sunt scrise direct în fluxul de output, ceea ce:
- reduce consumul de memorie,
- permite exporturi rapide,
- este sigur pentru fișiere mari.

________________________________________

## Execuție distribuită pe componente
- Browser: trimite request-uri și afișează HTML
- Laravel (PHP): procesează logica și generează HTML
- MySQL: persistă datele
- Node.js / Vite: gestionează asset-urile

Fiecare componentă rulează în propriul proces și are o responsabilitate clară.

________________________________________

## Concluzie tehnică finală

Aplicația funcționează ca un pipeline complet, determinist și predictibil, în care fiecare request parcurge aceleași etape bine definite. Din punct de vedere tehnic, proiectul demonstrează o înțelegere solidă a:
- lifecycle-ului unui request web,
- separării responsabilităților,
- execuției multi-proces,
- ORM-ului și validării server-side,
- integrării corecte front-end / back-end.

