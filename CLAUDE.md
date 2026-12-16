# Food Delivery (Laravel 11)

Platformă de livrare mâncare cu 3 tipuri de utilizatori: **Admin**, **Client** (= restaurant) și **User** (= cumpărător).
Proiect în curs de refactorizare: logica se mută din controllere în Services.

## Stack
- PHP 8.2, Laravel 11, Blade (fără SPA), Vite + Tailwind (doar pentru auth Breeze)
- Pachete: spatie/laravel-permission (roluri și permisiuni pentru admin), stripe/stripe-php (plată),
  barryvdh/laravel-dompdf (facturi PDF), maatwebsite/excel (import/export permisiuni),
  intervention/image, haruncpi/laravel-id-generator
- DB implicit: sqlite (`.env.example`)

## Comenzi
```
php artisan serve
npm run dev        # sau npm run build
php artisan test   # există doar testele Breeze (tests/Feature/Auth, ProfileTest)
```

## Arhitectură
`Controller` → `Interface` → `Service` → `Model` → view Blade

- Services: `app/Services/*Service.php`; fiecare implementează `app/Interfaces/I*Service.php`.
- Controllerele injectează **doar interfața** (`ICouponService`), niciodată clasa concretă și nu fac query-uri direct pe modele.
- Bind-urile sunt în `app/Providers/AppServiceProvider.php`, în array-ul `$bindings`. Un service nou are nevoie de interfață și de o linie acolo.
- Frontend: `CartService` (coș și cupon, în sesiune), `OrderService` (cash și Stripe), `RestaurantService` (detalii și filtre), `WishlistService`, `ReviewService`.
- Validare: Form Requests în `app/Http/Requests/` (ex.: `CouponRequest`, `CheckoutRequest`, `AdminManageRequest`). Controllerul trimite `$request->validated()` la service. Nu se folosește `$request->validate()` în controller.
- Upload imagini: trait-ul `app/Traits/HandlesImageUpload.php` (`uploadImage($file, 'upload/x/')`, `deleteImage($path)`),
  care salvează în `public/upload/{admin_images,banner,category,client_images,gallery,menu,product,user_images}`.
- Tiparul de referință pentru cod refactorizat: `Client/CouponController` + `CouponService` (marcat „refact testat” în rute).
- Numele metodelor din controllere sunt în PascalCase (`AllCoupon`, `StoreCoupon`). Păstrează convenția.

## Zone, guard-uri, middleware
Guard-uri (`config/auth.php`): `web` → User, `admin` → Admin, `client` → Client. Aliasurile de middleware sunt în `bootstrap/app.php`.

| Zonă | Middleware | Controllere | View-uri | Layout |
|---|---|---|---|---|
| Admin | `admin` (+ `permission:x.y` pe unele rute) | `Http/Controllers/AdminController`, `Admin/*` | `resources/views/admin/backend/*` | `admin/body/*` |
| Client (restaurant) | `client` + `status` (contul trebuie aprobat: `status == 1`) | `ClientController`, `Client/*` | `resources/views/client/backend/*` | `client/body/*` |
| User | `auth` (Breeze) | `UserController`, `Frontend/*` | `resources/views/frontend/*` | `frontend/layouts`, `frontend/dashboard` |

- Toate rutele sunt în `routes/web.php` (cele de auth User în `routes/auth.php`). Rutele publice (coș, checkout, filtre, detalii restaurant) sunt la final.
- `CheckPermission` verifică `Auth::guard('admin')->user()->can($permission)` și întoarce JSON 403.
- Rolurile și permisiunile se administrează din `Admin/RoleController` și `Admin/PermissionController`.

## Modele și relații
- `Client` (restaurant) hasMany `Product`; `Menu` hasMany `Product`; `Category` hasMany `Product`
- `Product` și `Menu` belongTo `Client` (prin `client_id`); `Product` belongsTo și `Menu`, `City`, `Category`
- `Order` belongsTo `User`, hasMany `OrderItem` (relația se numește `OrderItem`); `OrderItem` belongsTo `Product`, `Order`
- `Review` belongsTo `Client`, `User`; `Wishlist` belongsTo `Client`
- `Coupon`, `Gallery` au `client_id` și sunt filtrate după `Auth::guard('client')->id()`
- `Banner`, `City` sunt administrate de admin

## Fluxuri importante
- **Coș**: în sesiune (`session('cart')`), în `Frontend/CartController`, inclusiv aplicarea cuponului.
- **Comandă**: `Frontend/OrderController` (`CashOrder`, `StripeOrder`) și notificarea `Notifications/OrderComplete`.
- **Status comandă (admin)**: `ManageOrderController`: pending → confirm → processing → delivered.
- **Rapoarte**: `ReportController` (admin) și `ClientReportController` (pe dată, lună, an).
- **Aprobare restaurant**: `AdminRestaurantController` (pending/approve, `client/changeStatus`).

## Probleme cunoscute (nu le „repara” fără să fie cerut)
- Rute duplicate în `web.php` (`add.category` apare de 2 ori, `pending.order` de 2 ori); comentariul „PROBLEMA UPDATE” la `city.update`.
- Multe rute de delete și schimbare de status sunt GET.
- Migrările nu corespund bazei reale: lipsesc `menus.client_id`, `menus.status` și `permissions.group_name`, pe care codul le folosește.
- `/changeStatus` (statusul produsului) e o rută publică, în afara middleware-ului `client`.
- Update și delete pe produse, meniuri, galerie și cupoane nu verifică dacă înregistrarea aparține clientului logat.

## Unde nu trebuie căutat
`vendor/`, `node_modules/`, `public/backend/assets/libs/`, `public/frontend/`, `public/upload/`, `storage/`.

## Căutare rapidă (PhpStorm MCP)
Înainte să citești fișiere întregi, folosește: `laravel_idea_get_routes`, `laravel_idea_get_eloquent_model`,
`search_symbol`, `analyze_calls`, `introspect_schema`.
