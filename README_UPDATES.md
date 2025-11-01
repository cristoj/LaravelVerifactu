# README Updates for Complete Compliance Branch

Add the following sections to the main README.md:

---

## 🆕 New Features - Complete Verifactu Compliance

### QR Code Generation ✅

Generate AEAT-compliant QR codes for all invoices:

```php
use Squareetlabs\VeriFactu\Services\QrCodeService;

$qrService = app(QrCodeService::class);
$qrData = $qrService->generateForInvoice($invoice);

// Returns:
// [
//     'url' => 'https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR?...',
//     'base64_image' => 'iVBORw0KGgoAAAANSUhEUgAA...',
//     'data_uri' => 'data:image/png;base64,iVBORw0KGgo...'
// ]

// Update invoice with QR data
$invoice->update([
    'qr_url' => $qrData['url'],
    'qr_code' => $qrData['base64_image']
]);
```

**QR Code Specifications:**
- ISO/IEC 18004:2015 standard
- Size: 30-40mm (300px @ 254 DPI)
- Error correction level: M (Medium)
- Automatic environment detection (test/production)

### PDF Generation with QR ✅

Generate professional PDF invoices with embedded QR codes:

```php
use Squareetlabs\VeriFactu\Services\PdfService;

$pdfService = app(PdfService::class);
$pdfPath = $pdfService->generateInvoicePdf($invoice);

// Returns: 'invoices/uuid.pdf'
// Stored in: storage/app/private/invoices/

// Download PDF
return $pdfService->downloadInvoicePdf($invoice, 'Factura-001.pdf');
```

**PDF Features:**
- ✅ QR code at beginning (before content)
- ✅ "QR tributario:" label
- ✅ "VERI*FACTU" phrase
- ✅ Complete tax breakdown
- ✅ Multiple recipients support
- ✅ Professional layout
- ✅ Compliant with Real Decreto 1007/2023

### Invoice Chaining ✅

Automatic blockchain-like invoice chaining for integrity:

```php
// Invoices are automatically chained
$invoice = Invoice::create([/* ... */]);

// Current invoice stores:
// - previous_invoice_id (foreign key)
// - previous_hash (SHA-256 of previous invoice)

// Verify chain integrity
$previousInvoice = $invoice->previousInvoice; // Relationship ready to implement
```

### Complete Workflow Example

```php
use Squareetlabs\VeriFactu\Services\QrCodeService;
use Squareetlabs\VeriFactu\Services\PdfService;
use Squareetlabs\VeriFactu\Models\Invoice;
use Illuminate\Support\Facades\DB;

DB::transaction(function () use ($data) {
    // 1. Create invoice (hash generated automatically)
    $invoice = Invoice::create($data);

    // 2. Add breakdowns
    $invoice->breakdowns()->createMany($data['breakdowns']);

    // 3. Add recipients (optional)
    if (isset($data['recipients'])) {
        $invoice->recipients()->createMany($data['recipients']);
    }

    // 4. Generate QR code
    $qrService = app(QrCodeService::class);
    $qrData = $qrService->generateForInvoice($invoice);

    $invoice->update([
        'qr_url' => $qrData['url'],
        'qr_code' => $qrData['base64_image']
    ]);

    // 5. Generate PDF with QR embedded
    $pdfService = app(PdfService::class);
    $pdfPath = $pdfService->generateInvoicePdf($invoice);

    $invoice->update([
        'pdf_path' => $pdfPath,
        'status' => 'issued',
        'issued_at' => now()
    ]);

    return $invoice;
});
```

---

## ⚙️ Enhanced Configuration

The configuration file now includes comprehensive options:

```php
// config/verifactu.php
return [
    'enabled' => env('VERIFACTU_ENABLED', true),

    // Environment: 'test' or 'production'
    'environment' => env('VERIFACTU_ENV', 'test'),

    'issuer' => [
        'name' => env('VERIFACTU_ISSUER_NAME', ''),
        'vat' => env('VERIFACTU_ISSUER_VAT', ''),
        'country' => env('VERIFACTU_ISSUER_COUNTRY', 'ES'),
        'address' => env('VERIFACTU_ISSUER_ADDRESS', ''),
    ],

    'system' => [
        'name' => env('VERIFACTU_SYSTEM_NAME', 'LaravelVerifactu'),
        'id_sif' => env('VERIFACTU_SYSTEM_ID_SIF', '01'),
        'version' => env('VERIFACTU_SYSTEM_VERSION', '1.0'),
        'installation_number' => env('VERIFACTU_INSTALLATION_NUMBER', '001'),
    ],

    'certificate' => [
        'path' => env('VERIFACTU_CERT_PATH', storage_path('app/private/cert.pem')),
        'password' => env('VERIFACTU_CERT_PASSWORD'),
    ],

    'options' => [
        'auto_send_to_aeat' => env('VERIFACTU_AUTO_SEND', false),
        'auto_generate_pdf' => env('VERIFACTU_AUTO_GENERATE_PDF', true),
        'auto_generate_qr' => env('VERIFACTU_AUTO_GENERATE_QR', true),
    ],
];
```

### .env Configuration

```env
VERIFACTU_ENABLED=true
VERIFACTU_ENV=test

VERIFACTU_ISSUER_NAME="Your Company S.L."
VERIFACTU_ISSUER_VAT="B12345678"
VERIFACTU_ISSUER_COUNTRY=ES
VERIFACTU_ISSUER_ADDRESS="Calle Principal 123, Madrid"

VERIFACTU_SYSTEM_NAME=LaravelVerifactu
VERIFACTU_SYSTEM_ID_SIF=01
VERIFACTU_SYSTEM_VERSION=1.0
VERIFACTU_INSTALLATION_NUMBER=001

VERIFACTU_CERT_PATH=/path/to/cert.pem
VERIFACTU_CERT_PASSWORD=your-cert-password

VERIFACTU_AUTO_SEND=false
VERIFACTU_AUTO_GENERATE_PDF=true
VERIFACTU_AUTO_GENERATE_QR=true
```

---

## 📦 New Dependencies

This enhancement adds two required dependencies:

```bash
composer require endroid/qr-code barryvdh/laravel-dompdf
```

- **endroid/qr-code**: ISO/IEC 18004:2015 compliant QR code generation
- **barryvdh/laravel-dompdf**: PDF generation with HTML templates

---

## 🗄️ Database Schema Updates

New migration adds the following fields to `invoices` table:

| Field | Type | Description |
|-------|------|-------------|
| `previous_invoice_id` | bigint (FK) | Links to previous invoice for chaining |
| `previous_hash` | varchar(64) | SHA-256 hash of previous invoice |
| `qr_url` | text | AEAT validation URL |
| `qr_code` | text | Base64 encoded QR image |
| `pdf_path` | varchar(255) | Storage path to PDF file |
| `signature` | text | Digital signature (infrastructure ready) |
| `aeat_estado_csv` | varchar(20) | AEAT response status code |
| `aeat_response` | json | Complete AEAT SOAP response |

Run migration after updating:

```bash
php artisan migrate
```

---

## 🎨 Customizing PDF Template

The PDF template can be customized by publishing views:

```bash
php artisan vendor:publish --tag=verifactu-views
```

This publishes templates to:
```
resources/views/vendor/verifactu/pdf/invoice.blade.php
```

Edit the template to match your branding, add logos, change colors, etc.

---

## 🧪 Testing

### QR Code Testing

```php
use Tests\TestCase;
use Squareetlabs\VeriFactu\Services\QrCodeService;
use Squareetlabs\VeriFactu\Models\Invoice;

class QrCodeTest extends TestCase
{
    public function test_generates_valid_qr_code()
    {
        $invoice = Invoice::factory()->create();
        $qrService = app(QrCodeService::class);

        $result = $qrService->generateForInvoice($invoice);

        $this->assertArrayHasKey('url', $result);
        $this->assertArrayHasKey('base64_image', $result);
        $this->assertStringContainsString('ValidarQR', $result['url']);
    }
}
```

### PDF Generation Testing

```php
use Tests\TestCase;
use Squareetlabs\VeriFactu\Services\PdfService;
use Squareetlabs\VeriFactu\Models\Invoice;
use Illuminate\Support\Facades\Storage;

class PdfTest extends TestCase
{
    public function test_generates_pdf_with_qr()
    {
        Storage::fake('local');

        $invoice = Invoice::factory()->create([
            'qr_code' => 'base64-encoded-qr-image'
        ]);

        $pdfService = app(PdfService::class);
        $pdfPath = $pdfService->generateInvoicePdf($invoice);

        Storage::disk('local')->assertExists($pdfPath);
    }
}
```

---

## 📋 Compliance Checklist

| Requirement | Status | Implementation |
|-------------|--------|----------------|
| ✅ QR Code (ISO/IEC 18004:2015) | Complete | QrCodeService |
| ✅ QR Size (30-40mm) | Complete | 300px @ 254 DPI |
| ✅ QR Position (before content) | Complete | PDF template |
| ✅ "QR tributario:" label | Complete | PDF template |
| ✅ "VERI*FACTU" phrase | Complete | PDF template |
| ✅ SHA-256 hashing | Complete | Base package |
| ✅ Invoice chaining | Complete | Migration + foreign key |
| ✅ Tax breakdown detail | Complete | Base package |
| ⚠️ Digital signature | Infrastructure | Fields ready |
| ⚠️ AEAT response tracking | Infrastructure | Fields ready |
| ❌ RegistroAnulacion | Pending | Future release |
| ❌ Event log (Eventos) | Pending | Future release |

**Legend:**
- ✅ Complete and ready to use
- ⚠️ Infrastructure ready, implementation pending
- ❌ Not yet implemented

---

## 🚀 Migration from Base Package

If you're already using the base package:

1. **Update to latest version**:
```bash
composer update squareetlabs/laravel-verifactu
```

2. **Install new dependencies**:
```bash
composer require endroid/qr-code barryvdh/laravel-dompdf
```

3. **Run new migration**:
```bash
php artisan migrate
```

4. **Publish updated config** (optional, preserves your changes):
```bash
php artisan vendor:publish --tag=verifactu-config
```

5. **Update your code** to use new services:
```php
// Before
$invoice = Invoice::create($data);

// After (complete workflow)
$invoice = Invoice::create($data);

$qrService = app(QrCodeService::class);
$qrData = $qrService->generateForInvoice($invoice);
$invoice->update(['qr_url' => $qrData['url'], 'qr_code' => $qrData['base64_image']]);

$pdfService = app(PdfService::class);
$pdfPath = $pdfService->generateInvoicePdf($invoice);
$invoice->update(['pdf_path' => $pdfPath]);
```

---

## ❓ FAQ

**Q: Is this backward compatible?**
A: Yes, all changes are additive. Existing functionality remains unchanged.

**Q: Do I need a qualified certificate now?**
A: Certificate infrastructure is ready but not enforced. You'll need it for digital signatures (coming soon) and AEAT submissions.

**Q: Can I customize the PDF template?**
A: Yes, publish views with `php artisan vendor:publish --tag=verifactu-views` and edit the Blade template.

**Q: Does the QR code work in production?**
A: Set `VERIFACTU_ENV=production` in .env to use production AEAT URLs.

**Q: What about performance with many invoices?**
A: Consider using queues for PDF generation. Example coming in documentation.

---

## 🔗 Resources

- [AEAT Verifactu Documentation](https://www.agenciatributaria.es/AEAT.internet/verifactu.html)
- [Real Decreto 1007/2023](https://www.boe.es/buscar/doc.php?id=BOE-A-2023-25870)
- [ISO/IEC 18004:2015 (QR Code Standard)](https://www.iso.org/standard/62021.html)

---

## 🤝 Contributing

This feature branch is ready for pull request to the main repository. Contributions are welcome:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

---

## 📄 License

MIT License - Same as base package
