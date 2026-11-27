# SOLID en PHP natif

Même flux que la démo FastAPI (commande, tarification, paiement, notification), refondu en PHP 8.2+ sans framework ni Composer.

## Structure (domaine au centre, détails techniques autour)

- `src/Domain` : `Money`, `Item`, `Order`, `SavedOrder` et la tarification (`Pricing`, `DiscountPolicy`). Aucune dépendance vers le reste.
- `src/Application` : `OrderService` (cas d'usage) et `Port/` (les interfaces qu'il utilise).
- `src/Infrastructure` : adaptateurs (dépôt JSON, paiements, notifications).
- `src/Http` : routeur et contrôleur, qui convertissent JSON et domaine.
- `src/Bootstrap/Container.php` : seul endroit qui connaît les classes concrètes.

| Principe | Où le voir |
|---|---|
| SRP | `OrderService` orchestre ; `Pricing`, dépôt, paiement, notification ont chacun leur classe |
| OCP | nouvelle remise = nouvelle classe `DiscountPolicy` + une ligne dans `Container` |
| LSP | `CashOnDelivery` n'implémente pas `RefundablePayment` |
| ISP | `OrderWriter` et `OrderReader` séparés, un même dépôt les implémente |
| DIP | `OrderService` ne dépend que d'interfaces ; `Container` assemble |

## Lancer (PowerShell, depuis ce dossier)

```powershell
php tests/run.php
php -S localhost:8000 -t public public/index.php
```

Dans un second terminal :

```powershell
Invoke-RestMethod -Method Post -Uri "http://localhost:8000/orders?customer_type=member" -ContentType "application/json" -Body '{"email":"alex@example.com","lines":[{"name":"Clavier","unit_price_cents":8000,"quantity":1},{"name":"Souris","unit_price_cents":2500,"quantity":1}]}'
Invoke-RestMethod http://localhost:8000/orders/1
```

Résultat attendu : sous-total 105.00, remise membre 5.25, total `99.75`. Les montants sont en centimes (entiers) pour éviter les erreurs d'arrondi. Les paiements sont simulés ; les commandes sont écrites dans `storage/orders.json`.
