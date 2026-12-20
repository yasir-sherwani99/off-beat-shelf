<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Cash on Delivery',
                'slug' => 'cash-on-delivery',
                'code' => 'COD',
                'description' => 'Pay cash when your order is delivered.',
                'logo' => 'payment-methods/cod.png',
                'type' => 'manual',
                'configuration' => null,
                'is_test_mode' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Bank Transfer',
                'slug' => 'bank-transfer',
                'code' => 'BANK_TRANSFER',
                'description' => 'Transfer payment directly to our bank account.',
                'logo' => 'payment-methods/bank-transfer.png',
                'type' => 'manual',
                'configuration' => null,
                'is_test_mode' => false,
                'is_active' => true,
            ],
            [
                'name' => 'JazzCash',
                'slug' => 'jazzcash',
                'code' => 'JAZZCASH',
                'description' => 'Pay securely using your JazzCash account.',
                'logo' => 'payment-methods/jazzcash.png',
                'type' => 'gateway',
                'configuration' => null,
                'is_test_mode' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Easypaisa',
                'slug' => 'easypaisa',
                'code' => 'EASYPAISA',
                'description' => 'Pay securely using your Easypaisa account.',
                'logo' => 'payment-methods/easypaisa.png',
                'type' => 'gateway',
                'configuration' => null,
                'is_test_mode' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Debit / Credit Card',
                'slug' => 'debit-credit-card',
                'code' => 'CARD',
                'description' => 'Pay using your debit or credit card.',
                'logo' => 'payment-methods/card.png',
                'type' => 'gateway',
                'configuration' => null,
                'is_test_mode' => true,
                'is_active' => true,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['slug' => $method['slug']],
                $method,
            );
        }
    }
}
