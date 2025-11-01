<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Encadenamiento (Invoice chaining)
            $table->unsignedBigInteger('previous_invoice_id')->nullable()->after('hash');
            $table->string('previous_hash', 64)->nullable()->after('previous_invoice_id');

            // QR Code
            $table->text('qr_url')->nullable()->after('previous_hash');
            $table->text('qr_code')->nullable()->after('qr_url')->comment('Base64 encoded QR image');

            // PDF Storage
            $table->string('pdf_path')->nullable()->after('qr_code');

            // Digital Signature
            $table->text('signature')->nullable()->after('pdf_path');

            // AEAT Response tracking
            $table->string('aeat_estado_csv', 20)->nullable()->after('signature');
            $table->json('aeat_response')->nullable()->after('aeat_estado_csv');

            // Foreign key for chaining
            $table->foreign('previous_invoice_id')
                ->references('id')
                ->on('invoices')
                ->onDelete('restrict');

            // Index for performance
            $table->index('previous_invoice_id');
            $table->index('aeat_estado_csv');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['previous_invoice_id']);
            $table->dropIndex(['previous_invoice_id']);
            $table->dropIndex(['aeat_estado_csv']);
            $table->dropColumn([
                'previous_invoice_id',
                'previous_hash',
                'qr_url',
                'qr_code',
                'pdf_path',
                'signature',
                'aeat_estado_csv',
                'aeat_response'
            ]);
        });
    }
};
