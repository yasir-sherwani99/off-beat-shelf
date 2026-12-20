<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <!-- Address -->
    <div class="wow animate__fadeInUp rounded-2xl border border-gray-300 bg-white" data-wow-delay="0.1s">
        <div class="border-b border-gray-300 px-6 py-4">
            <h3 class="text-gray-primary text-lg font-bold">
                Shipment Address
            </h3>
        </div>
        <div class="p-6">
            <form @submit.prevent="" x-data="{ shipmentType: 'flat-rate', addressType: 'home' }">
                <div class="space-y-4 sm:space-y-6">
                    <!-- Row 1: First Name & Last Name -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="first_name" placeholder=" " type="text" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="first_name">
                                First Name
                            </label>
                        </div>
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="last_name" placeholder=" " type="text" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="last_name">
                                Last Name
                            </label>
                        </div>
                    </div>
                    <!-- Row 2: Phone Number & Email Address -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="phone" placeholder=" " type="tel" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="phone">
                                Phone Number
                            </label>
                        </div>
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="email" placeholder=" " type="email" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="email">
                                Email Address ( Optional)
                            </label>
                        </div>
                    </div>
                    <!-- Row 3: Country / Region, City, State, ZIP Code -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4">
                        <!-- Country / Region Custom Select -->
                        <div class="relative w-full" x-data="{ open: false, selected: 'Country / Region' }">
                            <button
                                :class="selected !== 'Country / Region' ? 'text-gray-primary' : 'text-gray-secondary'"
                                @click="open = !open" @click.away="open = false"
                                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                                type="button">
                                <span x-text="selected"></span>
                                <svg :class="open ? 'rotate-180' : ''"
                                    class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
                                    fill="none" height="24" viewbox="0 0 24 24" width="24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5"></path>
                                </svg>
                            </button>
                            <div class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                                style="display: none" x-show="open" x-transition="">
                                <button
                                    :class="selected === 'United States' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'United States'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    United States
                                </button>
                                <button
                                    :class="selected === 'United Kingdom' ?
                                        'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'United Kingdom'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    United Kingdom
                                </button>
                                <button
                                    :class="selected === 'Canada' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'Canada'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    Canada
                                </button>
                                <button
                                    :class="selected === 'Australia' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'Australia'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    Australia
                                </button>
                            </div>
                        </div>
                        <!-- City Input -->
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="city" placeholder=" " type="text" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="city">
                                City
                            </label>
                        </div>
                        <!-- State Custom Select -->
                        <div class="relative w-full" x-data="{ open: false, selected: 'State' }">
                            <button :class="selected !== 'State' ? 'text-gray-primary' : 'text-gray-secondary'"
                                @click="open = !open" @click.away="open = false"
                                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 flex h-12 w-full items-center justify-between rounded-lg border bg-white px-3.5 py-2 text-base font-normal transition-all duration-200 focus:ring-4 focus:outline-none"
                                type="button">
                                <span x-text="selected"></span>
                                <svg :class="open ? 'rotate-180' : ''"
                                    class="text-gray-secondary size-5 shrink-0 transition-transform duration-200"
                                    fill="none" height="24" viewbox="0 0 24 24" width="24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6 9L11.2929 14.2929C11.6262 14.6262 11.7929 14.7929 12 14.7929C12.2071 14.7929 12.3738 14.6262 12.7071 14.2929L18 9"
                                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5"></path>
                                </svg>
                            </button>
                            <div class="border-gray-tertiary/24 shadow-light absolute left-0 z-30 mt-1 w-full rounded-lg border bg-white p-1"
                                style="display: none" x-show="open" x-transition="">
                                <button
                                    :class="selected === 'New York' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'New York'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    New York
                                </button>
                                <button
                                    :class="selected === 'California' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'California'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    California
                                </button>
                                <button
                                    :class="selected === 'Texas' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'Texas'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    Texas
                                </button>
                                <button
                                    :class="selected === 'Florida' ? 'bg-primary-main/5 text-primary-main font-semibold' :
                                        'text-gray-primary font-medium'"
                                    @click="selected = 'Florida'; open = false"
                                    class="w-full rounded-md px-3.5 py-2.5 text-left text-base transition-colors hover:bg-gray-100"
                                    type="button">
                                    Florida
                                </button>
                            </div>
                        </div>
                        <!-- ZIP Code Input -->
                        <div class="relative w-full">
                            <input autocomplete="off"
                                class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                id="zip" placeholder=" " type="text" />
                            <label
                                class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-1/2 left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                                for="zip">
                                ZIP Code
                            </label>
                        </div>
                    </div>
                    <!-- Row 4: Apartments, suit, unit, etc ( Optional) -->
                    <div class="relative w-full">
                        <textarea autocomplete="off"
                            class="peer focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-32 w-full resize-none rounded-lg border p-3.5 text-base focus:ring-4 focus:outline-none"
                            id="apartments" placeholder=" " rows="3"></textarea>
                        <label
                            class="peer-focus:text-primary-main peer-not-placeholder-shown:text-primary-main text-gray-secondary absolute top-[28px] left-[14px] -translate-y-1/2 bg-white px-1 text-base transition-all duration-300 peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:left-1/2 peer-not-placeholder-shown:-translate-x-1/2 peer-not-placeholder-shown:-translate-y-1/2 peer-not-placeholder-shown:text-base peer-focus:top-0 peer-focus:left-3.5 peer-focus:-translate-y-1/2 peer-focus:text-base"
                            for="apartments">
                            Apartments, suit, unit, etc ( Optional)
                        </label>
                    </div>
                </div>
                <div class="divide-gray-tertiary/24 divide-y">
                    <!-- Section: Delivery Time -->
                    <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                            Delivery Time
                        </h4>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <!-- Checkbox 1 -->
                            <label class="flex cursor-pointer items-center gap-2.5 select-none">
                                <input class="peer sr-only" type="checkbox" />
                                <div
                                    class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white">
                                    <svg class="size-3.5 fill-current" viewbox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-gray-secondary text-base">08:00 AM - 11:00 AM</span>
                            </label>
                            <!-- Checkbox 2 -->
                            <label class="flex cursor-pointer items-center gap-2.5 select-none">
                                <input class="peer sr-only" type="checkbox" />
                                <div
                                    class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white">
                                    <svg class="size-3.5 fill-current" viewbox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-gray-secondary text-base">11:00 AM - 02:00 PM</span>
                            </label>
                            <!-- Checkbox 3 -->
                            <label class="flex cursor-pointer items-center gap-2.5 select-none">
                                <input class="peer sr-only" type="checkbox" />
                                <div
                                    class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white">
                                    <svg class="size-3.5 fill-current" viewbox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-gray-secondary text-base">02:00 PM - 04:00 PM</span>
                            </label>
                            <!-- Checkbox 4 -->
                            <label class="flex cursor-pointer items-center gap-2.5 select-none">
                                <input class="peer sr-only" type="checkbox" />
                                <div
                                    class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white">
                                    <svg class="size-3.5 fill-current" viewbox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-gray-secondary text-base">04:00 PM - 06:00 PM</span>
                            </label>
                        </div>
                    </div>
                    <!-- Section: Shipment Type -->
                    <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                            Shipment Type
                        </h4>
                        <div class="flex flex-wrap items-center gap-6">
                            <!-- Shipment Option 1 -->
                            <label @click="shipmentType = 'flat-rate'"
                                class="flex cursor-pointer items-center gap-2 select-none">
                                <input class="sr-only" name="shipment-type" type="radio" value="flat-rate"
                                    x-model="shipmentType" />
                                <div :class="shipmentType === 'flat-rate' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="shipmentType === 'flat-rate' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                                <span class="text-gray-secondary text-base">Flat Rate Shipment</span>
                            </label>
                            <!-- Shipment Option 2 -->
                            <label @click="shipmentType = 'free'"
                                class="flex cursor-pointer items-center gap-2 select-none">
                                <input class="sr-only" name="shipment-type" type="radio" value="free"
                                    x-model="shipmentType" />
                                <div :class="shipmentType === 'free' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="shipmentType === 'free' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                                <span class="text-gray-secondary text-base">Free Shipment</span>
                            </label>
                        </div>
                    </div>
                    <!-- Section: Address Type -->
                    <div class="space-y-2 py-4 sm:py-6">
                        <h4 class="text-primary-main text-base font-medium">
                            Address Type
                        </h4>
                        <div class="flex flex-wrap items-center gap-6">
                            <!-- Address Option 1 -->
                            <label @click="addressType = 'home'"
                                class="flex cursor-pointer items-center gap-2 select-none">
                                <input class="sr-only" name="address-type" type="radio" value="home"
                                    x-model="addressType" />
                                <div :class="addressType === 'home' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="addressType === 'home' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                                <span class="text-gray-secondary text-base">Home Address</span>
                            </label>
                            <!-- Address Option 2 -->
                            <label @click="addressType = 'office'"
                                class="flex cursor-pointer items-center gap-2 select-none">
                                <input class="sr-only" name="address-type" type="radio" value="office"
                                    x-model="addressType" />
                                <div :class="addressType === 'office' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="addressType === 'office' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                                <span class="text-gray-secondary text-base">Office Address</span>
                            </label>
                            <!-- Address Option 3 -->
                            <label @click="addressType = 'others'"
                                class="flex cursor-pointer items-center gap-2 select-none">
                                <input class="sr-only" name="address-type" type="radio" value="others"
                                    x-model="addressType" />
                                <div :class="addressType === 'others' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="addressType === 'others' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                                <span class="text-gray-secondary text-base">Others</span>
                            </label>
                        </div>
                    </div>
                    <!-- Action Buttons Row -->
                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                        <button
                            class="text-gray-primary border-gray-tertiary/32 flex h-12 items-center justify-center rounded-lg border bg-white px-6 text-base font-medium transition-all duration-200 hover:bg-gray-50"
                            type="button">
                            Cancel
                        </button>
                        <button
                            class="bg-primary-main hover:bg-primary-main-dark text-success-light h-12 rounded-lg px-10 py-3 text-base font-medium transition-all duration-200"
                            type="submit">
                            Save
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Payment -->
    <div class="wow animate__fadeInUp rounded-2xl border border-gray-300 bg-white" data-wow-delay="0.2s">
        <div class="border-b border-gray-300 px-6 py-4">
            <h3 class="text-gray-primary text-lg font-bold">Payment</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4" x-data="{ activeMethod: 'credit-card' }">
                <!-- Option 1: Bank Transfer -->
                @if(count($paymentMethods) > 0)
                    @foreach ($paymentMethods as $method)
                        <div :class="activeMethod === 'bank' ? 'border-primary-main bg-white' :
                            'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                            @click="activeMethod = 'bank'"
                            class="cursor-pointer rounded-lg border p-4 transition-all duration-200">
                            <div class="flex items-center gap-2">
                                <div class="relative flex items-center justify-center">
                                    <input class="sr-only" name="payment-method" type="radio" value="bank"
                                        x-model="activeMethod" />
                                    <div :class="activeMethod === 'bank' ? 'border-primary-main' : 'border-action-active'"
                                        class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                        <div :class="activeMethod === 'bank' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                            class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                    </div>
                                </div>
                                <span class="text-gray-primary text-base font-normal">{{ $method->name }}</span>
                            </div>
                        </div>     
                    @endforeach
                @else
                    <div class="text-gray-secondary text-base font-normal">No payment methods available.</div>
                @endif
                <!-- Option 2: Cash On Delivery -->
                <div :class="activeMethod === 'cod' ? 'border-primary-main bg-white' :
                    'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                    @click="activeMethod = 'cod'"
                    class="cursor-pointer rounded-lg border p-4 transition-all duration-200">
                    <div class="flex items-center gap-2">
                        <div class="relative flex items-center justify-center">
                            <input class="sr-only" name="payment-method" type="radio" value="cod"
                                x-model="activeMethod" />
                            <div :class="activeMethod === 'cod' ? 'border-primary-main' : 'border-action-active'"
                                class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                <div :class="activeMethod === 'cod' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                    class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                            </div>
                        </div>
                        <span class="text-gray-primary text-base font-normal">Cash On Delivery</span>
                    </div>
                </div>
                <!-- Option 3: Credit Card -->
                <div :class="activeMethod === 'credit-card' ? 'border-primary-main bg-white' :
                    'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                    @click="activeMethod = 'credit-card'"
                    class="cursor-pointer rounded-lg border p-4 transition-all duration-200">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <div class="relative flex items-center justify-center">
                                <input class="sr-only" name="payment-method" type="radio" value="credit-card"
                                    x-model="activeMethod" />
                                <div :class="activeMethod === 'credit-card' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="activeMethod === 'credit-card' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                            </div>
                            <span class="text-gray-primary text-base font-normal">Credit Card</span>
                        </div>
                        <!-- Visa logo placeholder -->
                        <div class="flex shrink-0 items-center gap-2">
                            <!-- Image placeholder matching user requirement -->
                            <img alt="Visa" class="hidden h-4 w-auto object-contain"
                                onload="this.classList.remove('hidden'); this.nextElementSibling.classList.add('hidden');"
                                src="{{ asset('theme/images/checkout/checkout-2/visa.svg') }}" />
                            <div
                                class="flex h-7 items-center justify-center rounded border border-blue-100 bg-blue-50 px-3 select-none">
                                <span class="text-xs font-black tracking-wider text-blue-800 italic">VISA</span>
                            </div>
                        </div>
                    </div>
                    <!-- Expanded Form Block -->
                    <div @click.stop="" class="mt-5 cursor-default space-y-4 border-t border-gray-100 pt-4"
                        x-show="activeMethod === 'credit-card'" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:enter-start="opacity-0 -translate-y-2">
                        <!-- Card Number -->
                        <div class="w-full">
                            <input autocomplete="off"
                                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                placeholder="Card Number" type="text" />
                        </div>
                        <!-- Expiration Date & CVV -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="w-full">
                                <input autocomplete="off"
                                    class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                    placeholder="Expiration Date (MM/YY)" type="text" />
                            </div>
                            <div class="w-full">
                                <!-- Using text instead of password to completely prevent browser autofill issues -->
                                <input autocomplete="off"
                                    class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                    maxlength="4" placeholder="Security Code" type="text" />
                            </div>
                        </div>
                        <!-- Card Holder Name -->
                        <div class="w-full">
                            <input autocomplete="off"
                                class="focus:border-primary-main focus:ring-primary-main/10 border-gray-tertiary/32 h-12 w-full rounded-lg border px-3.5 text-base focus:ring-4 focus:outline-none"
                                placeholder="Card on Name" type="text" />
                        </div>
                        <!-- Save Card Checkbox -->
                        <div class="pt-1">
                            <label class="flex cursor-pointer items-center gap-2.5 select-none">
                                <input class="peer sr-only" type="checkbox" />
                                <div
                                    class="border-action-active peer-checked:bg-primary-main peer-checked:border-primary-main flex size-4 shrink-0 items-center justify-center rounded border-2 bg-white text-transparent transition-all duration-200 peer-checked:text-white">
                                    <svg class="size-3.5 fill-current" viewbox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path clip-rule="evenodd"
                                            d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-gray-secondary text-base">Save Credit Details</span>
                            </label>
                        </div>
                    </div>
                </div>
                <!-- Option 4: PayPal -->
                <div :class="activeMethod === 'paypal' ? 'border-primary-main bg-white' :
                    'border-gray-tertiary/32 hover:border-gray-400 bg-white'"
                    @click="activeMethod = 'paypal'"
                    class="cursor-pointer rounded-lg border p-4 transition-all duration-200">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <div class="relative flex items-center justify-center">
                                <input class="sr-only" name="payment-method" type="radio" value="paypal"
                                    x-model="activeMethod" />
                                <div :class="activeMethod === 'paypal' ? 'border-primary-main' : 'border-action-active'"
                                    class="flex size-4 items-center justify-center rounded-full border-2 bg-white transition-all duration-200">
                                    <div :class="activeMethod === 'paypal' ? 'scale-100 opacity-100' : 'scale-0 opacity-0'"
                                        class="bg-primary-main size-2 rounded-full transition-all duration-200"></div>
                                </div>
                            </div>
                            <span class="text-gray-primary text-base font-normal">PayPal</span>
                        </div>
                        <!-- PayPal logo placeholder -->
                        <div class="flex shrink-0 items-center gap-2">
                            <!-- Image placeholder matching user requirement -->
                            <img alt="PayPal" class="hidden h-5 w-auto object-contain"
                                onload="this.classList.remove('hidden'); this.nextElementSibling.classList.add('hidden');"
                                src="{{ asset('theme/images/checkout/checkout-2/paypal.svg') }}" />
                            <div
                                class="flex h-7 items-center justify-center rounded border border-blue-100 bg-blue-50 px-3 select-none">
                                <span class="text-xs font-black tracking-wider text-blue-900 italic">PayPal</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
