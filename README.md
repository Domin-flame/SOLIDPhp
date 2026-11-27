# Boutique de commandes — démo SOLID en PHP

Petite application de commande en PHP natif (PHP 8.2+), sans framework ni Composer. Elle comprend une interface web en HTML/CSS/JavaScript, une API PHP et une architecture organisée autour des principes SOLID.

## Fonctionnalités

- Créer une commande avec une adresse e-mail, des articles et des frais de livraison.
- Choisir un profil : client classique, membre (5 % de remise) ou offre événement (10 %).
- Retrouver une commande avec son numéro.
- Enregistrer les commandes et les notifications dans des fichiers JSON et log.
- Simuler l’autorisation du paiement ; aucun paiement réel n’est effectué.

## Architecture

| Dossier ou fichier | Rôle |
|---|---|
| `public/app.html` | Interface responsive ; valide les champs, envoie les requêtes à l’API et affiche le résultat. |
| `public/index.php` | Point d’entrée HTTP : sert l’interface sur `/` et déclare les routes de l’API. |
| `src/Http/` | Routeur et contrôleur : associent les routes aux actions et convertissent les données JSON en objets métier. |
| `src/Domain/` | Modèle métier indépendant de HTTP et du stockage : commandes, articles, montants et règles de remise. |
| `src/Application/` | Cas d’usage (`OrderService`) et contrats (`Port/`) utilisés par le service. |
| `src/Infrastructure/` | Adaptateurs concrets : dépôt JSON, paiement simulé et notification dans un fichier log. |
| `src/Bootstrap/Container.php` | Assemble les contrats et leurs implémentations concrètes. |
| `tests/run.php` | Tests du calcul, des remises, des paiements et du dépôt JSON. |

### Flux d’une commande

1. Le navigateur charge `public/app.html` depuis le serveur PHP.
2. À la validation, l’interface envoie un `POST /orders` avec le profil choisi et les données de la commande.
3. Le routeur passe la requête au contrôleur, qui construit les objets du domaine.
4. `OrderService` calcule le total, enregistre la commande, simule le paiement et consigne la notification.
5. L’API renvoie le numéro et le total ; l’interface affiche le résultat. La route `GET /orders/{id}` permet de relire une commande.

### Principes SOLID

| Principe | Exemple dans le projet |
|---|---|
| **SRP** — responsabilité unique | `OrderService` orchestre le cas d’usage ; tarification, stockage, paiement et notification ont des classes distinctes. |
| **OCP** — ouvert/fermé | Les remises implémentent `DiscountPolicy`. Une nouvelle règle peut être ajoutée sans réécrire le calcul du total ; elle doit aussi être associée à un profil dans `Container`. |
| **LSP** — substitution de Liskov | Les moyens de paiement partagent `PaymentAuthorizer`. Le paiement à la livraison n’implémente pas `RefundablePayment`, car il ne permet pas de remboursement. |
| **ISP** — ségrégation des interfaces | La lecture et l’écriture sont séparées dans `OrderReader` et `OrderWriter`. |
| **DIP** — inversion des dépendances | `OrderService` dépend des interfaces ; `Container` fournit les implémentations concrètes. |

## FCFA et montants internes

L’interface saisit et affiche des montants entiers en FCFA. Pour rester compatible avec le modèle actuel, elle multiplie les montants par 100 avant de les envoyer à l’API. Le domaine et les noms de champs de l’API utilisent encore des centimes (`Money`, `unit_price_cents`, `delivery_fee_cents`) ; les tests du domaine travaillent donc directement dans cette unité interne.

Cette conversion est une adaptation de l’interface, pas une refonte complète du modèle monétaire. Les montants envoyés directement à l’API doivent être fournis en centimes internes.

## Lancer l’application

Depuis la racine du projet, démarrez le serveur PHP :

```powershell
php -S 127.0.0.1:8765 -t public public/index.php
```

Gardez ce terminal ouvert et ouvrez **http://127.0.0.1:8765/** dans votre navigateur. L’interface ne peut pas enregistrer de commandes si `app.html` est ouvert directement en `file://`, car il faut que l’API PHP soit active. Si le port 8765 est déjà utilisé, choisissez-en un autre et adaptez l’adresse dans le navigateur.

## Tester

Dans un autre terminal, depuis la racine du projet :

```powershell
php tests/run.php
```

## API

- `POST /orders?customer_type=standard|member|event` crée une commande.
- `GET /orders/{id}` renvoie une commande enregistrée.

Exemple PowerShell (les champs `*_cents` sont exprimés dans l’unité interne en centimes) :

```powershell
$body = '{"email":"alex@example.com","lines":[{"name":"Clavier","unit_price_cents":800000,"quantity":1},{"name":"Souris","unit_price_cents":250000,"quantity":1}],"delivery_fee_cents":0}'
$order = Invoke-RestMethod -Method Post -Uri "http://127.0.0.1:8765/orders?customer_type=member" -ContentType "application/json" -Body $body
$order
Invoke-RestMethod "http://127.0.0.1:8765/orders/$($order.id)"
```

Dans cet exemple, les articles valent 8 000 et 2 500 FCFA ; la remise membre donne un total affiché de 9 975 FCFA.

Les commandes sont enregistrées dans `storage/orders.json` et les notifications dans `storage/notifications.log`. Ces fichiers sont générés à l’exécution et ignorés par Git.
