<?php

namespace Tests\Unit;

use App\Services\OrderService;
use App\Services\UploadService;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\Test\CIUnitTestCase;

final class OrderServiceUnitTest extends CIUnitTestCase
{
    public function testCalculateItemSubtotalReturnsExactValue(): void
    {
        $service = new OrderService();
        $this->assertSame(370000.0, $service->calculateItemSubtotal(185000.0, 2));
    }

    public function testCalculateItemSubtotalRejectsZeroOrNegativeQuantity(): void
    {
        $service = new OrderService();
        $this->expectException(\InvalidArgumentException::class);
        $service->calculateItemSubtotal(50000.0, 0);
    }

    public function testCalculateItemSubtotalRejectsNegativePrice(): void
    {
        $service = new OrderService();
        $this->expectException(\InvalidArgumentException::class);
        $service->calculateItemSubtotal(-1000.0, 1);
    }

    public function testCalculateOrderTotalsRecalculatesServerSide(): void
    {
        $service = new OrderService();
        $totals  = $service->calculateOrderTotals([
            ['price' => 150000, 'quantity' => 2],
            ['price' => 75500, 'quantity' => 1],
        ], 15000);

        $this->assertSame(375500.0, $totals['subtotal']);
        $this->assertSame(15000.0, $totals['shipping_cost']);
        $this->assertSame(390500.0, $totals['total']);
    }

    public function testOrderStatusStateTransitionsAreValidated(): void
    {
        $service = new OrderService();

        $this->assertTrue($service->canTransitionOrderStatus('pending_payment', 'waiting_verification'));
        $this->assertTrue($service->canTransitionOrderStatus('waiting_verification', 'processing'));
        $this->assertTrue($service->canTransitionOrderStatus('processing', 'shipped'));
        $this->assertTrue($service->canTransitionOrderStatus('shipped', 'completed'));

        // Transisi melompat atau mundur dari status final harus ditolak
        $this->assertFalse($service->canTransitionOrderStatus('pending_payment', 'shipped'));
        $this->assertFalse($service->canTransitionOrderStatus('pending_payment', 'completed'));
        $this->assertFalse($service->canTransitionOrderStatus('completed', 'cancelled'));
        $this->assertFalse($service->canTransitionOrderStatus('cancelled', 'processing'));
    }

    public function testResolveShippingOptions(): void
    {
        $service = new OrderService();

        $reguler = $service->resolveShippingOption('reguler');
        $ekspres = $service->resolveShippingOption('ekspres');

        $this->assertNotNull($reguler);
        $this->assertSame(15000.0, $reguler['cost']);
        $this->assertNotNull($ekspres);
        $this->assertSame(30000.0, $ekspres['cost']);
        $this->assertNull($service->resolveShippingOption('kurir_palsu'));
    }

    public function testUploadServiceRejectsPhpScriptUpload(): void
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'se_test_');
        file_put_contents($tmpFile, '<?php echo "malicious"; ?>');

        $uploaded = new UploadedFile($tmpFile, 'shell.php', 'text/x-php', filesize($tmpFile), UPLOAD_ERR_OK);
        $result   = (new UploadService())->validateImage($uploaded, true);

        @unlink($tmpFile);

        $this->assertFalse($result['ok']);
        $this->assertArrayHasKey('error', $result);
    }
}
