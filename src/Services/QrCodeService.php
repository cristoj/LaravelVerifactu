<?php

declare(strict_types=1);

namespace Squareetlabs\VeriFactu\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Squareetlabs\VeriFactu\Models\Invoice;

class QrCodeService
{
    /**
     * Generate QR code for an invoice according to AEAT specifications
     *
     * QR Code must comply with:
     * - ISO/IEC 18004:2015 standard
     * - Size: 30-40mm (300px @ 254 DPI)
     * - Error correction level: M (Medium)
     * - White space around: 2mm minimum (6mm recommended)
     *
     * @param Invoice $invoice
     * @return array{url: string, base64_image: string, data_uri: string}
     */
    public function generateForInvoice(Invoice $invoice): array
    {
        $url = $this->buildValidationUrl($invoice);

        $result = Builder::create()
            ->writer(new PngWriter())
            ->writerOptions([])
            ->data($url)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::Medium)
            ->size(300) // 30mm @ 254 DPI
            ->margin(20) // ~2mm white space
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin)
            ->build();

        return [
            'url' => $url,
            'base64_image' => base64_encode($result->getString()),
            'data_uri' => $result->getDataUri(),
        ];
    }

    /**
     * Build AEAT validation URL for QR code
     *
     * Test environment:
     * https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR
     *
     * Production environment:
     * https://www2.agenciatributaria.gob.es/wlpl/TIKE-CONT/ValidarQR
     *
     * @param Invoice $invoice
     * @return string
     */
    protected function buildValidationUrl(Invoice $invoice): string
    {
        $baseUrl = $this->getBaseUrl();

        $params = [
            'nif' => $invoice->issuer_tax_id,
            'numserie' => $invoice->number,
            'fecha' => $invoice->date->format('d-m-Y'), // DD-MM-YYYY format required by AEAT
            'importe' => number_format($invoice->total, 2, '.', ''), // Format: NNNNNN.DD
        ];

        return $baseUrl . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Get base URL depending on environment configuration
     *
     * @return string
     */
    protected function getBaseUrl(): string
    {
        $environment = config('verifactu.environment', 'test');

        return $environment === 'production'
            ? 'https://www2.agenciatributaria.gob.es/wlpl/TIKE-CONT/ValidarQR'
            : 'https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR';
    }

    /**
     * Generate QR code as PNG file and save to storage
     *
     * @param Invoice $invoice
     * @param string $storagePath
     * @return string Path to saved file
     */
    public function generateAndSave(Invoice $invoice, string $storagePath): string
    {
        $qrData = $this->generateForInvoice($invoice);

        $filename = 'qr-' . $invoice->uuid . '.png';
        $fullPath = $storagePath . '/' . $filename;

        file_put_contents($fullPath, base64_decode($qrData['base64_image']));

        return $fullPath;
    }
}
