<?php

declare(strict_types=1);

namespace Squareetlabs\VeriFactu\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Squareetlabs\VeriFactu\Models\Invoice;

class PdfService
{
    public function __construct(
        protected QrCodeService $qrCodeService
    ) {}

    /**
     * Generate PDF invoice according to Verifactu specifications
     *
     * Requirements:
     * - QR code must appear at the beginning, before invoice content
     * - Must include "QR tributario:" label
     * - Must include "VERI*FACTU" phrase or "Factura verificable en la sede electrónica de la AEAT"
     *
     * @param Invoice $invoice
     * @return string Path to generated PDF file
     */
    public function generateInvoicePdf(Invoice $invoice): string
    {
        // Ensure QR code is generated
        if (!$invoice->qr_code) {
            $qrData = $this->qrCodeService->generateForInvoice($invoice);
            $invoice->update([
                'qr_url' => $qrData['url'],
                'qr_code' => $qrData['base64_image']
            ]);
        }

        // Load invoice with relationships
        $invoice->load(['breakdowns', 'recipients']);

        // Generate HTML from Blade template
        $html = view('verifactu::pdf.invoice', [
            'invoice' => $invoice,
            'qrDataUri' => 'data:image/png;base64,' . $invoice->qr_code,
        ])->render();

        // Generate PDF
        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        // Determine storage path
        $filename = 'invoices/' . $invoice->uuid . '.pdf';

        // Save to storage (private disk)
        Storage::disk('local')->put($filename, $pdf->output());

        return $filename;
    }

    /**
     * Download PDF invoice
     *
     * @param Invoice $invoice
     * @param string|null $filename Optional custom filename
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadInvoicePdf(Invoice $invoice, ?string $filename = null): mixed
    {
        if (!$invoice->pdf_path) {
            throw new \RuntimeException('PDF not generated for this invoice');
        }

        $downloadName = $filename ?? 'Factura-' . $invoice->number . '.pdf';

        return Storage::disk('local')->download($invoice->pdf_path, $downloadName);
    }

    /**
     * Get PDF content as string
     *
     * @param Invoice $invoice
     * @return string
     */
    public function getPdfContent(Invoice $invoice): string
    {
        if (!$invoice->pdf_path) {
            throw new \RuntimeException('PDF not generated for this invoice');
        }

        return Storage::disk('local')->get($invoice->pdf_path);
    }

    /**
     * Check if PDF exists in storage
     *
     * @param Invoice $invoice
     * @return bool
     */
    public function pdfExists(Invoice $invoice): bool
    {
        if (!$invoice->pdf_path) {
            return false;
        }

        return Storage::disk('local')->exists($invoice->pdf_path);
    }

    /**
     * Regenerate PDF for an existing invoice
     *
     * @param Invoice $invoice
     * @return string New path to PDF file
     */
    public function regeneratePdf(Invoice $invoice): string
    {
        // Delete old PDF if exists
        if ($invoice->pdf_path && Storage::disk('local')->exists($invoice->pdf_path)) {
            Storage::disk('local')->delete($invoice->pdf_path);
        }

        // Generate new PDF
        return $this->generateInvoicePdf($invoice);
    }
}
