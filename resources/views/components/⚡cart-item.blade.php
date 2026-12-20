<?php

use Livewire\Component;

new class extends Component
{
    public $cart;

    public $cartItem;

    public function mount($cart, $cartItem): void
    {
        $this->cart = $cart;
        $this->cartItem = $cartItem;
    }
};
?>

<tr
    class="border-b border-gray-100 last:border-b-0"
    x-data="{ qty: {{ (int) $cartItem->quantity }}, unitPrice: {{ (float) $cartItem->unit_price }} }"
>
    <td class="p-4 whitespace-nowrap first:pl-6">
        <div class="flex items-center gap-3">
            <div class="size-16 shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-50">
                <img 
                    alt="{{ $cartItem->product?->name ?? 'Off Beat Shelf' }}" 
                    class="h-full w-full object-cover"
                    src="{{ 
                            $cartItem->product?->feature_image ? 
                                asset($cartItem->product->feature_image) 
                                : asset('theme/images/cart/single-vendor/product-2.webp') 
                        }}" 
                />
            </div>
            <div class="space-y-1">
                <h3>
                    <a 
                        class="text-gray-primary hover:text-primary-main text-base font-medium transition-colors"
                        href="#"
                    >
                        {{ $cartItem->productVariant?->variant_name }}
                    </a>
                </h3>
                <div class="flex items-center gap-1">
                    <svg fill="none" height="15" viewbox="0 0 15 15" width="15"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                            fill="#FFC107"></path>
                    </svg>
                    <svg fill="none" height="15" viewbox="0 0 15 15" width="15"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                            fill="#FFC107"></path>
                    </svg>
                    <svg fill="none" height="15" viewbox="0 0 15 15" width="15"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                            fill="#FFC107"></path>
                    </svg>
                    <svg fill="none" height="15" viewbox="0 0 15 15" width="15"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                            fill="#FFC107"></path>
                    </svg>
                    <svg fill="none" height="14" viewbox="0 0 15 15" width="14"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6427 14.2531C11.5228 14.2536 11.4045 14.2253 11.2977 14.1706L7.47274 12.1681L3.64774 14.1706C3.39434 14.3038 3.08719 14.2812 2.85606 14.1122C2.62494 13.9433 2.51017 13.6575 2.56024 13.3756L3.31024 9.15308L0.220242 6.15308C0.0237838 5.95703 -0.0483451 5.66852 0.0327416 5.40308C0.121425 5.13115 0.357059 4.93333 0.640242 4.89308L4.91524 4.27058L6.79774 0.423083C6.92306 0.16434 7.18525 0 7.47274 0C7.76023 0 8.02243 0.16434 8.14774 0.423083L10.0527 4.26308L14.3277 4.88558C14.6109 4.92583 14.8466 5.12365 14.9352 5.39558C15.0163 5.66102 14.9442 5.94953 14.7477 6.14558L11.6577 9.14558L12.4077 13.3681C12.4624 13.6552 12.3453 13.9479 12.1077 14.1181C11.9719 14.2133 11.8084 14.2607 11.6427 14.2531Z"
                            fill="#919EAB"></path>
                    </svg>
                    <span class="text-gray-secondary pl-1 text-xs">(189)</span>
                </div>
            </div>
        </div>
    </td>
    <td class="p-4 whitespace-nowrap">
        <div class="flex items-center gap-2">
            <span class="text-gray-primary font-medium">{{ 'Rs. ' .number_format((float) $cartItem->unit_price, 2) }}</span>
            <span class="text-gray-tertiary text-sm line-through">$22.50</span>
        </div>
    </td>
    <!-- Quantity -->
    <td class="p-4 whitespace-nowrap">
        <div class="border-gray-tertiary/32 flex w-28 items-center justify-between gap-3 rounded-lg border bg-white px-3 py-2"
        >
            <button 
                :disabled="qty <= 1" 
                class="hover:text-primary-main text-gray-500 transition-colors disabled:pointer-events-none disabled:opacity-30"
                @click="if (qty > 1) qty--"
            >
                <svg fill="none" height="18" viewbox="0 0 20 20" width="18"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.3335 10L6.66683 10" stroke="currentColor" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="1.5"></path>
                    <path
                        d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                        stroke="currentColor" stroke-width="1.5"></path>
                </svg>
            </button>
            <span class="text-gray-primary text-base font-semibold" x-text="qty">{{ $cartItem->quantity }}</span>
            <button 
                @click="qty++" 
                class="hover:text-primary-main text-gray-500 transition-colors"
            >
                <svg fill="none" height="18" viewbox="0 0 20 20" width="18"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.99984 6.66797V13.3346M13.3332 10.0013L6.6665 10.0013" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                    <path
                        d="M18.3332 9.9987C18.3332 5.39632 14.6022 1.66536 9.99984 1.66536C5.39746 1.66536 1.6665 5.39632 1.6665 9.9987C1.6665 14.6011 5.39746 18.332 9.99984 18.332C14.6022 18.332 18.3332 14.6011 18.3332 9.9987Z"
                        stroke="currentColor" stroke-width="1.5"></path>
                </svg>
            </button>
        </div>
    </td>
    <td class="p-4 whitespace-nowrap">
        <span
            class="text-gray-primary text-base font-medium"
            x-text="'Rs. ' + (unitPrice * qty).toFixed(2)"
        >{{ 'Rs. ' . number_format($cartItem->total_price, 2) }}</span>
    </td>
    <td class="p-4 whitespace-nowrap last:pr-6">
        <button class="hover:text-error-dark text-gray-900 transition-colors">
            <svg fill="none" height="20" viewbox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
                <path d="M19 5L5 19M5 5L19 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="1.5"></path>
            </svg>
        </button>
    </td>
</tr>
