<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $invoice->number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
        }
        .container {
            padding: 20px;
        }
        .header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            font-size: 24pt;
            margin-bottom: 5px;
        }
        .header .invoice-meta {
            font-size: 10pt;
            color: #666;
        }
        .qr-section {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f5f5f5;
            border: 1px solid #ddd;
        }
        .qr-section p {
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 10px;
        }
        .qr-section img {
            width: 40mm;
            height: 40mm;
        }
        .qr-section .verifactu-text {
            font-size: 9pt;
            margin-top: 10px;
            color: #666;
        }
        .parties {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .party {
            display: table-cell;
            width: 50%;
            padding: 15px;
            vertical-align: top;
        }
        .party.issuer {
            background: #f9f9f9;
        }
        .party h3 {
            font-size: 12pt;
            margin-bottom: 10px;
            color: #0066cc;
        }
        .party p {
            margin-bottom: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #0066cc;
            color: white;
            font-weight: bold;
        }
        .items-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .items-table .number {
            text-align: right;
        }
        .totals {
            margin-top: 30px;
            float: right;
            width: 300px;
        }
        .totals table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .totals .label {
            text-align: left;
            font-weight: normal;
        }
        .totals .value {
            text-align: right;
        }
        .totals .total-row {
            font-weight: bold;
            font-size: 14pt;
            background: #0066cc;
            color: white;
        }
        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 9pt;
            color: #666;
            text-align: center;
        }
        .metadata {
            margin-top: 30px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            font-size: 9pt;
        }
        .metadata h4 {
            margin-bottom: 10px;
        }
        .metadata p {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>FACTURA</h1>
            <div class="invoice-meta">
                <strong>Número:</strong> {{ $invoice->number }}<br>
                <strong>Fecha:</strong> {{ $invoice->date->format('d/m/Y') }}<br>
                <strong>Tipo:</strong> {{ $invoice->type->value }}
                @if($invoice->status)
                    | <strong>Estado:</strong> {{ ucfirst($invoice->status) }}
                @endif
            </div>
        </div>

        {{-- QR Code Section (MUST BE FIRST, BEFORE CONTENT) --}}
        <div class="qr-section">
            <p>QR tributario:</p>
            @if($qrDataUri)
                <img src="{{ $qrDataUri }}" alt="QR Code">
            @endif
            <p class="verifactu-text">
                <strong>VERI*FACTU</strong><br>
                Factura verificable en la sede electrónica de la AEAT
            </p>
        </div>

        {{-- Parties (Issuer and Customer) --}}
        <div class="parties">
            <div class="party issuer">
                <h3>EMISOR</h3>
                <p><strong>{{ $invoice->issuer_name }}</strong></p>
                <p>NIF: {{ $invoice->issuer_tax_id }}</p>
                @if($invoice->issuer_country && $invoice->issuer_country !== 'ES')
                    <p>País: {{ $invoice->issuer_country }}</p>
                @endif
            </div>
            <div class="party customer">
                <h3>CLIENTE</h3>
                <p><strong>{{ $invoice->customer_name }}</strong></p>
                <p>NIF: {{ $invoice->customer_tax_id }}</p>
                @if($invoice->customer_country && $invoice->customer_country !== 'ES')
                    <p>País: {{ $invoice->customer_country }}</p>
                @endif
            </div>
        </div>

        {{-- Additional Recipients --}}
        @if($invoice->recipients && $invoice->recipients->count() > 0)
            <div style="margin-bottom: 20px;">
                <h3 style="font-size: 12pt; margin-bottom: 10px;">Destinatarios Adicionales</h3>
                @foreach($invoice->recipients as $recipient)
                    <p style="margin-bottom: 5px;">
                        {{ $recipient->name }} ({{ $recipient->tax_id }})
                        @if($recipient->email)
                            - {{ $recipient->email }}
                        @endif
                    </p>
                @endforeach
            </div>
        @endif

        {{-- Description --}}
        @if($invoice->description)
            <div style="margin-bottom: 20px; padding: 10px; background: #f9f9f9;">
                <strong>Descripción:</strong><br>
                {{ $invoice->description }}
            </div>
        @endif

        {{-- Tax Breakdown --}}
        @if($invoice->breakdowns && $invoice->breakdowns->count() > 0)
            <h3 style="font-size: 12pt; margin-bottom: 10px;">Desglose Fiscal</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Régimen</th>
                        <th class="number">Base Imponible</th>
                        <th class="number">% IVA</th>
                        <th class="number">Cuota IVA</th>
                        @if($invoice->breakdowns->where('equivalence_surcharge_rate', '>', 0)->count() > 0)
                            <th class="number">% Recargo</th>
                            <th class="number">Cuota Recargo</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->breakdowns as $breakdown)
                        <tr>
                            <td>{{ $breakdown->tax_type->value }}</td>
                            <td>{{ $breakdown->regime_type->value }}</td>
                            <td class="number">{{ number_format($breakdown->base_amount, 2, ',', '.') }} €</td>
                            <td class="number">{{ number_format($breakdown->tax_rate, 2) }}%</td>
                            <td class="number">{{ number_format($breakdown->tax_amount, 2, ',', '.') }} €</td>
                            @if($invoice->breakdowns->where('equivalence_surcharge_rate', '>', 0)->count() > 0)
                                <td class="number">
                                    @if($breakdown->equivalence_surcharge_rate)
                                        {{ number_format($breakdown->equivalence_surcharge_rate, 2) }}%
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="number">
                                    @if($breakdown->equivalence_surcharge_amount)
                                        {{ number_format($breakdown->equivalence_surcharge_amount, 2, ',', '.') }} €
                                    @else
                                        -
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- Totals --}}
        <div class="totals">
            <table>
                <tr>
                    <td class="label">Base Imponible:</td>
                    <td class="value">{{ number_format($invoice->amount, 2, ',', '.') }} €</td>
                </tr>
                <tr>
                    <td class="label">IVA:</td>
                    <td class="value">{{ number_format($invoice->tax, 2, ',', '.') }} €</td>
                </tr>
                <tr class="total-row">
                    <td class="label">TOTAL:</td>
                    <td class="value">{{ number_format($invoice->total, 2, ',', '.') }} €</td>
                </tr>
            </table>
        </div>

        {{-- Metadata --}}
        <div class="metadata">
            <h4>Información Técnica</h4>
            <p><strong>UUID:</strong> {{ $invoice->uuid }}</p>
            @if($invoice->hash)
                <p><strong>Hash:</strong> {{ substr($invoice->hash, 0, 32) }}...</p>
            @endif
            @if($invoice->external_reference)
                <p><strong>Referencia:</strong> {{ $invoice->external_reference }}</p>
            @endif
            @if($invoice->issued_at)
                <p><strong>Fecha de emisión:</strong> {{ $invoice->issued_at->format('d/m/Y H:i:s') }}</p>
            @endif
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>
                Este documento ha sido generado conforme al Real Decreto 1007/2023<br>
                sobre requisitos de los sistemas informáticos de facturación (Verifactu)
            </p>
        </div>
    </div>
</body>
</html>
