# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased] - Complete Verifactu Compliance

### Added

#### QR Code Generation
- **QrCodeService**: Complete QR code generation according to AEAT specifications (ISO/IEC 18004:2015)
- QR codes comply with size requirements (30-40mm, 300px @ 254 DPI)
- Error correction level M (Medium) as required
- Automatic URL encoding for AEAT validation service
- Support for test and production environments
- Base64 and Data URI output formats

#### PDF Generation
- **PdfService**: Complete PDF invoice generation with embedded QR codes
- Professional invoice template (`resources/views/pdf/invoice.blade.php`)
- QR code positioned at the beginning before invoice content
- "QR tributario:" label and "VERI*FACTU" phrase inclusion
- Compliance with Real Decreto 1007/2023 layout requirements
- Tax breakdown table with detailed information
- Support for multiple recipients
- Metadata section with technical information

#### Invoice Chaining
- New migration adds `previous_invoice_id` and `previous_hash` fields
- Blockchain-like invoice chaining for integrity and traceability
- Foreign key relationships for invoice chain validation

#### AEAT Response Tracking
- New fields: `aeat_estado_csv` and `aeat_response` (JSON)
- Track acceptance/rejection status from AEAT
- Store complete SOAP responses for audit trail

#### Digital Signature Support (Infrastructure)
- New `signature` field for storing digital signatures
- Ready for XMLDSig implementation
- Certificate configuration in config file

#### Enhanced Configuration
- **Environment support**: test vs production AEAT URLs
- **Issuer configuration**: Extended with country and address
- **System information**: IdSIF, version, installation number
- **Certificate configuration**: Path and password management
- **AEAT URLs**: Configurable endpoints for QR and SOAP services
- **Options**: Auto-send, auto-generate PDF/QR, prevention flags

### Dependencies
- Added `endroid/qr-code: ^5.0` for QR code generation
- Added `barryvdh/laravel-dompdf: ^2.0|^3.0` for PDF generation

### Changed
- **VeriFactuServiceProvider**:
  - Now registers QrCodeService and PdfService as singletons
  - Loads views from `resources/views` directory
  - Publishes views and config with tagged groups
- **config/verifactu.php**: Complete rewrite with comprehensive configuration options

### Database Schema
- Added `previous_invoice_id` (foreign key) for invoice chaining
- Added `previous_hash` (VARCHAR 64) for hash chaining
- Added `qr_url` (TEXT) for AEAT validation URL
- Added `qr_code` (TEXT) for Base64 encoded QR image
- Added `pdf_path` (VARCHAR 255) for storage path
- Added `signature` (TEXT) for digital signature
- Added `aeat_estado_csv` (VARCHAR 20) for AEAT response status
- Added `aeat_response` (JSON) for complete AEAT response
- Added indexes for performance optimization

### Documentation
- Updated README.md with new features
- Added CHANGELOG.md for version tracking
- Comprehensive inline documentation in all new classes

### Technical Details

#### QR Code Specifications
- Standard: ISO/IEC 18004:2015
- Size: 300x300 pixels (30mm @ 254 DPI)
- Margin: 20 pixels (~2mm white space)
- Error correction: Medium (M) level
- Encoding: UTF-8
- Output: PNG format

#### PDF Specifications
- Paper: A4 portrait
- QR position: Top center, before content
- Required text: "QR tributario:" and "VERI*FACTU"
- Includes: Issuer, customer, tax breakdown, totals, metadata
- Engine: DomPDF with HTML5 parser
- Storage: Private disk (storage/app/private/invoices/)

#### Invoice Chaining
- Each invoice links to previous via `previous_invoice_id` foreign key
- Each invoice stores previous invoice's hash in `previous_hash`
- First invoice has NULL values for previous fields
- Chain integrity can be validated by rehashing

### Breaking Changes
None - All changes are additive and backward compatible.

### Migration Guide

1. **Update composer.json** to include new dependencies:
```bash
composer require endroid/qr-code barryvdh/laravel-dompdf
```

2. **Publish and run new migration**:
```bash
php artisan vendor:publish --tag=verifactu-config
php artisan migrate
```

3. **Publish views** (optional, for customization):
```bash
php artisan vendor:publish --tag=verifactu-views
```

4. **Update .env** with new configuration:
```env
VERIFACTU_ENV=test
VERIFACTU_ISSUER_NAME="Your Company"
VERIFACTU_ISSUER_VAT="B12345678"
VERIFACTU_SYSTEM_ID_SIF=01
VERIFACTU_CERT_PATH=/path/to/cert.pem
VERIFACTU_CERT_PASSWORD=secret
```

5. **Use new services** in your application:
```php
use Squareetlabs\VeriFactu\Services\QrCodeService;
use Squareetlabs\VeriFactu\Services\PdfService;

$qrService = app(QrCodeService::class);
$pdfService = app(PdfService::class);

// Generate QR
$qrData = $qrService->generateForInvoice($invoice);

// Generate PDF
$pdfPath = $pdfService->generateInvoicePdf($invoice);
```

### Compliance Status

| Requirement | Status | Notes |
|-------------|--------|-------|
| QR Code Generation | ✅ Complete | ISO/IEC 18004:2015 compliant |
| PDF with QR | ✅ Complete | Layout compliant with RD 1007/2023 |
| Invoice Chaining | ✅ Complete | Blockchain-like hash chain |
| SHA-256 Hashing | ✅ Complete | Already implemented in base package |
| VERI*FACTU Phrase | ✅ Complete | Included in PDF template |
| Digital Signature | ⚠️ Infrastructure | Fields ready, XMLDSig pending |
| AEAT Response Tracking | ⚠️ Infrastructure | Fields ready, parser pending |
| RegistroAlta | ✅ Complete | Already implemented in base package |
| RegistroAnulacion | ❌ Pending | Planned for future release |

### Roadmap for Future PRs

1. **Digital Signature Implementation**
   - XMLDSig signing service
   - Qualified certificate validation
   - Signature verification

2. **AEAT Response Parser**
   - Parse Estado CSV from SOAP responses
   - Handle Correcto/AceptadoConErrores/Incorrecto
   - Automatic retry logic

3. **Cancellation Support**
   - RegistroAnulacion XML builder
   - SOAP client method for cancellations
   - UI for cancellation workflow

4. **Event Log System**
   - RegistroEvento support
   - Comprehensive audit trail
   - Compliance with AEAT requirements

5. **Enhanced Testing**
   - Unit tests for QrCodeService
   - Unit tests for PdfService
   - Integration tests with AEAT test environment
   - Browser tests for PDF generation

### Contributors
- Original package by Alberto Rial Barreiro & Jacobo Cantorna Cigarrán (Squareet Labs)
- Compliance features contributed by [Your Name/Organization]

### License
MIT License (unchanged)
