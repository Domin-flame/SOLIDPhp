<?php
declare(strict_types=1);

use App\Application\OrderService;
use App\Application\Port\{OrderWriter, PaymentAuthorizer, RefundablePayment};
use App\Bootstrap\Container;
use App\Domain\{Item, Money, Order, SavedOrder};
use App\Domain\Pricing\{MemberDiscount, NoDiscount, Pricing};
use App\Infrastructure\{CardGateway, CashOnDelivery, JsonFileOrderRepository, NullNotifier};

require __DIR__ . '/../autoload.php';

final class FakeRepo implements OrderWriter
{
    public function add(Order $order, Money $total): SavedOrder { return new SavedOrder(1, $order, $total); }
}

final class FakeGateway implements PaymentAuthorizer
{
    public array $paid = [];
    public function authorize(Money $amount): string { $this->paid[] = $amount->cents; return 'fake'; }
}

function orderOf(int $priceCents, int $qty, int $feeCents = 0): Order
{
    return new Order('a@b.cm', [new Item('Clavier', new Money($priceCents), $qty)], new Money($feeCents));
}

function service(FakeGateway $gw, $policy = new NoDiscount()): OrderService
{
    return new OrderService(new FakeRepo(), $gw, new Pricing($policy), new NullNotifier());
}

function assertSame(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('attendu ' . var_export($expected, true) . ', obtenu ' . var_export($actual, true));
    }
}

$failed = 0;
function check(string $name, callable $fn): void
{
    global $failed;
    try { $fn(); echo "[ok]     $name\n"; }
    catch (Throwable $e) { $failed++; echo "[ÉCHEC] $name : {$e->getMessage()}\n"; }
}

check('place() encaisse le total sans base ni réseau', function () {
    $gw = new FakeGateway();
    service($gw)->place(orderOf(4000, 2));
    assertSame([8000], $gw->paid);
});

check('remise membre : 5 % sans toucher au service', function () {
    $gw = new FakeGateway();
    service($gw, new MemberDiscount())->place(orderOf(10000, 1));
    assertSame([9500], $gw->paid);
});

check('les frais de livraison sont ajoutés', function () {
    $gw = new FakeGateway();
    service($gw)->place(orderOf(4000, 2, 500));
    assertSame([8500], $gw->paid);
});

check('LSP : le paiement à la livraison ne promet pas de remboursement', function () {
    assertSame(false, new CashOnDelivery() instanceof RefundablePayment);
    assertSame(true, new CardGateway() instanceof RefundablePayment);
});

check('le dépôt JSON relit une commande depuis un autre objet', function () {
    $file = sys_get_temp_dir() . '/solid_php_' . uniqid() . '.json';
    $saved = (new JsonFileOrderRepository($file))->add(orderOf(4000, 2), new Money(8000));
    $read = (new JsonFileOrderRepository($file))->get($saved->id);
    unlink($file);
    assertSame(8000, $read?->total->cents);
});

check('un type de client inconnu est refusé', function () {
    try { (new Container(sys_get_temp_dir()))->orderService('vip'); }
    catch (InvalidArgumentException) { return; }
    throw new RuntimeException('aucune exception levée');
});

echo $failed === 0 ? "\nTous les tests passent.\n" : "\n$failed test(s) en échec.\n";
exit($failed === 0 ? 0 : 1);
