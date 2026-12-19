<?php

namespace Tests\Feature;

use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StandaloneInvoiceCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_standalone_invoice_totals_quantities_and_payments_are_calculated_correctly(): void
    {
        Storage::fake('local');

        $created = $this->postJson('/api/standalone-invoices', [
            'client_name' => 'Client calcul',
            'client_phone' => '0340000000',
            'customer_type' => 'particulier',
            'document_type' => 'facture',
            'actor_role' => 'admin',
        ])->assertCreated();

        $invoiceId = $created->json('invoice.id');

        $this->postJson("/api/standalone-invoices/{$invoiceId}/items", [
            'description' => 'Petit déjeuner',
            'amount_ariary' => 12500,
            'quantity' => 2,
            'actor_role' => 'admin',
        ])->assertOk()->assertJsonPath('invoice.total_amount_ariary', 25000);

        $this->postJson("/api/standalone-invoices/{$invoiceId}/items", [
            'description' => 'Transfert',
            'amount_ariary' => 7500,
            'quantity' => 1,
            'actor_role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('invoice.total_amount_ariary', 32500)
            ->assertJsonPath('invoice.paid_amount_ariary', 0)
            ->assertJsonPath('invoice.balance_amount_ariary', 32500);

        $this->postJson("/api/invoices/{$invoiceId}/payments", [
            'amount_ariary' => 10000,
            'payment_method' => 'Espèces',
            'processed_by_role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('invoice.total_amount_ariary', 32500)
            ->assertJsonPath('invoice.paid_amount_ariary', 10000)
            ->assertJsonPath('invoice.balance_amount_ariary', 22500);

        $this->postJson("/api/invoices/{$invoiceId}/payments", [
            'amount_ariary' => 22500,
            'payment_method' => 'Espèces',
            'processed_by_role' => 'admin',
        ])->assertOk()
            ->assertJsonPath('invoice.paid_amount_ariary', 32500)
            ->assertJsonPath('invoice.balance_amount_ariary', 0);

        $this->assertSame(32500, (int) Invoice::findOrFail($invoiceId)->total_amount_ariary);
    }
}
