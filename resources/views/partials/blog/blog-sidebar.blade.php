<div class="space-y-6">
<!-- Search -->
<div>
<form action="#">
<div class="relative">
<span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2">
<svg fill="none" height="24" viewbox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M17.5 17.5L22 22" stroke="#212529" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
<path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="#212529" stroke-linejoin="round" stroke-width="1.5"></path>
</svg>
</span>
<input class="focus:border-primary-main border-gray-tertiary/32 w-full rounded-lg border px-3.5 py-3 pl-11 ring-0 transition-all focus:outline-none" placeholder="Search" type="text"/>
</div>
</form>
</div>
<!-- Categories -->
<div class="border-gray-tertiary/24 overflow-hidden rounded-xl border">
<div class="flex items-center justify-between rounded-t-xl bg-gray-200 px-6 py-4">
<h3 class="text-gray-primary text-xl font-bold">Categories</h3>
<button class="text-gray-primary text-base underline">Reset</button>
</div>
<div class="p-6">
<ul class="max-h-[270px] space-y-5 overflow-y-auto">
<li>
<label class="flex cursor-pointer items-center justify-between gap-2" x-data="{ checked: false }">
<div class="flex items-center gap-2">
<!-- Checkbox -->
<div class="relative flex size-5 items-center justify-center">
<input class="sr-only" type="checkbox" x-model="checked"/>
<span :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'" class="flex size-5 items-center justify-center rounded transition-all duration-200">
<svg class="text-white" fill="none" height="12" viewbox="0 0 12 12" width="12" x-show="checked" xmlns="http://www.w3.org/2000/svg">
<path d="M2 6L4.8 9L10 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
</svg>
</span>
</div>
<span class="text-gray-primary mt-0.5 text-base">Thermometers</span>
</div>
<span class="text-gray-secondary text-base">(29)</span>
</label>
</li>
<li>
<label class="flex cursor-pointer items-center justify-between gap-2" x-data="{ checked: false }">
<div class="flex items-center gap-2">
<!-- Checkbox -->
<div class="relative flex size-5 items-center justify-center">
<input class="sr-only" type="checkbox" x-model="checked"/>
<span :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'" class="flex size-5 items-center justify-center rounded transition-all duration-200">
<svg class="text-white" fill="none" height="12" viewbox="0 0 12 12" width="12" x-show="checked" xmlns="http://www.w3.org/2000/svg">
<path d="M2 6L4.8 9L10 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
</svg>
</span>
</div>
<span class="text-gray-primary mt-0.5 text-base">Oximeters</span>
</div>
<span class="text-gray-secondary text-base">(5)</span>
</label>
</li>
<li>
<label class="flex cursor-pointer items-center justify-between gap-2" x-data="{ checked: false }">
<div class="flex items-center gap-2">
<!-- Checkbox -->
<div class="relative flex size-5 items-center justify-center">
<input class="sr-only" type="checkbox" x-model="checked"/>
<span :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'" class="flex size-5 items-center justify-center rounded transition-all duration-200">
<svg class="text-white" fill="none" height="12" viewbox="0 0 12 12" width="12" x-show="checked" xmlns="http://www.w3.org/2000/svg">
<path d="M2 6L4.8 9L10 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
</svg>
</span>
</div>
<span class="text-gray-primary mt-0.5 text-base">BP Monitors</span>
</div>
<span class="text-gray-secondary text-base">(1)</span>
</label>
</li>
<li>
<label class="flex cursor-pointer items-center justify-between gap-2" x-data="{ checked: false }">
<div class="flex items-center gap-2">
<!-- Checkbox -->
<div class="relative flex size-5 items-center justify-center">
<input class="sr-only" type="checkbox" x-model="checked"/>
<span :class="checked
            ? 'border-2 border-primary-main bg-primary-main'
            : 'border-2 border-action-active bg-white'" class="flex size-5 items-center justify-center rounded transition-all duration-200">
<svg class="text-white" fill="none" height="12" viewbox="0 0 12 12" width="12" x-show="checked" xmlns="http://www.w3.org/2000/svg">
<path d="M2 6L4.8 9L10 3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
</svg>
</span>
</div>
<span class="text-gray-primary mt-0.5 text-base">Personal Care</span>
</div>
<span class="text-gray-secondary text-base">(1)</span>
</label>
</li>
</ul>
</div>
</div>
<!-- Tags -->
<div class="border-gray-tertiary/24 overflow-hidden rounded-xl border">
<div class="rounded-t-xl bg-gray-200 px-6 py-4">
<h3 class="text-gray-primary text-xl font-bold">Popular tags</h3>
</div>
<ul class="flex flex-wrap gap-4 p-6">
<li>
<a class="border-gray-tertiary/32 hover:text-primary-main text-gray-primary inline-flex items-center justify-center rounded-full border px-3 py-1.5 text-sm transition-all" href="top-banner-with-1-col.html">
          BestSellers
        </a>
</li>
<li>
<a class="border-gray-tertiary/32 hover:text-primary-main text-gray-primary inline-flex items-center justify-center rounded-full border px-3 py-1.5 text-sm transition-all" href="top-banner-with-1-col.html">
          Trends
        </a>
</li>
<li>
<a class="border-gray-tertiary/32 hover:text-primary-main text-gray-primary inline-flex items-center justify-center rounded-full border px-3 py-1.5 text-sm transition-all" href="top-banner-with-1-col.html">
          Trending Now
        </a>
</li>
<li>
<a class="border-gray-tertiary/32 hover:text-primary-main text-gray-primary inline-flex items-center justify-center rounded-full border px-3 py-1.5 text-sm transition-all" href="top-banner-with-1-col.html">
          New Arrival
        </a>
</li>
</ul>
</div>
<!-- Recent Post -->
<div class="border-gray-tertiary/24 rounded-xl border">
<div class="rounded-t-xl bg-gray-200 px-6 py-4">
<h3 class="text-gray-primary text-xl font-bold">Recent Posts</h3>
</div>
<ul class="p-4">
<li class="flex items-center gap-3 py-4 first:pt-0 last:pb-0">
<div>
<a class="size-22" href="blog-details.html">
<img alt="" class="h-full w-full rounded-lg" src="./images/blog/recent-post/recent-post-1.webp"/>
</a>
</div>
<div class="flex-1 space-y-2">
<h3>
<a class="text-gray-primary hover:text-primary-main line-clamp-1 text-sm leading-5.5 font-medium" href="blog-details.html">
              The Future of Industrial Design
            </a>
</h3>
<a class="text-success-dark-main bg-success-dark/16 inline-flex h-5 items-center justify-center rounded px-2 py-1 text-center text-xs" href="top-banner-with-1-col.html">
            Category Name
          </a>
<div class="flex items-center gap-2">
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<path d="M12 1.33594V2.66927M4 1.33594V2.66927" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.99668 8.67188H8.00267M7.99668 11.3385H8.00267M10.6604 8.67188H10.6663M5.33301 8.67188H5.33899M5.33301 11.3385H5.33899" stroke="#495057" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.33333"></path>
<path d="M2.33301 5.33594H13.6663" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M1.6665 8.16216C1.6665 5.25729 1.6665 3.80486 2.50125 2.90243C3.336 2 4.6795 2 7.3665 2H8.63317C11.3202 2 12.6637 2 13.4984 2.90243C14.3332 3.80486 14.3332 5.25729 14.3332 8.16216V8.5045C14.3332 11.4094 14.3332 12.8618 13.4984 13.7642C12.6637 14.6667 11.3202 14.6667 8.63317 14.6667H7.3665C4.6795 14.6667 3.336 14.6667 2.50125 13.7642C1.6665 12.8618 1.6665 11.4094 1.6665 8.5045V8.16216Z" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M2 5.33594H14" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>09 Feb 2020</span>
</div>
<span class="bg-gray-tertiary/24 h-4 w-px"></span>
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_37919_95727)">
<path d="M13.3335 6.0026C12.8034 3.34564 10.342 1.33594 7.38633 1.33594C4.04382 1.33594 1.3335 3.90608 1.3335 7.07597C1.3335 8.59899 1.95896 9.98286 2.9792 11.0098C3.20382 11.2359 3.3538 11.5448 3.29327 11.8628C3.19338 12.3827 2.967 12.8676 2.63553 13.2717C3.50765 13.4325 4.41447 13.2877 5.19217 12.8778C5.46709 12.7328 5.60454 12.6604 5.70154 12.6457C5.76944 12.6354 5.85789 12.645 6.00016 12.6694" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.3335 10.8437C7.3335 12.7809 8.97535 14.3515 11.0002 14.3515C11.2382 14.3518 11.4756 14.3298 11.7095 14.2859C11.8778 14.2543 11.962 14.2385 12.0208 14.2475C12.0795 14.2564 12.1628 14.3007 12.3293 14.3893C12.8004 14.6398 13.3498 14.7283 13.8781 14.63C13.6773 14.3831 13.5402 14.0867 13.4796 13.769C13.443 13.5747 13.5338 13.3859 13.6699 13.2477C14.2879 12.6202 14.6668 11.7745 14.6668 10.8437C14.6668 8.90658 13.025 7.33594 11.0002 7.33594C8.97535 7.33594 7.3335 8.90658 7.3335 10.8437Z" stroke="#495057" stroke-linejoin="round"></path>
</g>
<defs>
<clippath id="clip0_37919_95727">
<rect fill="white" height="16" rx="5.33333" width="16"></rect>
</clippath>
</defs>
</svg>
<span>(10)</span>
</div>
</div>
</div>
</li>
<li class="flex items-center gap-3 py-4 first:pt-0 last:pb-0">
<div>
<a class="size-22" href="blog-details.html">
<img alt="" class="h-full w-full rounded-lg" src="./images/blog/recent-post/recent-post-2.webp"/>
</a>
</div>
<div class="flex-1 space-y-2">
<h3>
<a class="text-gray-primary hover:text-primary-main line-clamp-1 text-sm leading-5.5 font-medium" href="blog-details.html">
              The Future of Industrial Design
            </a>
</h3>
<a class="text-success-dark-main bg-success-dark/16 inline-flex h-5 items-center justify-center rounded px-2 py-1 text-center text-xs" href="top-banner-with-1-col.html">
            Category Name
          </a>
<div class="flex items-center gap-2">
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<path d="M12 1.33594V2.66927M4 1.33594V2.66927" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.99668 8.67188H8.00267M7.99668 11.3385H8.00267M10.6604 8.67188H10.6663M5.33301 8.67188H5.33899M5.33301 11.3385H5.33899" stroke="#495057" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.33333"></path>
<path d="M2.33301 5.33594H13.6663" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M1.6665 8.16216C1.6665 5.25729 1.6665 3.80486 2.50125 2.90243C3.336 2 4.6795 2 7.3665 2H8.63317C11.3202 2 12.6637 2 13.4984 2.90243C14.3332 3.80486 14.3332 5.25729 14.3332 8.16216V8.5045C14.3332 11.4094 14.3332 12.8618 13.4984 13.7642C12.6637 14.6667 11.3202 14.6667 8.63317 14.6667H7.3665C4.6795 14.6667 3.336 14.6667 2.50125 13.7642C1.6665 12.8618 1.6665 11.4094 1.6665 8.5045V8.16216Z" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M2 5.33594H14" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>09 Feb 2020</span>
</div>
<span class="bg-gray-tertiary/24 h-4 w-px"></span>
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_37919_95727)">
<path d="M13.3335 6.0026C12.8034 3.34564 10.342 1.33594 7.38633 1.33594C4.04382 1.33594 1.3335 3.90608 1.3335 7.07597C1.3335 8.59899 1.95896 9.98286 2.9792 11.0098C3.20382 11.2359 3.3538 11.5448 3.29327 11.8628C3.19338 12.3827 2.967 12.8676 2.63553 13.2717C3.50765 13.4325 4.41447 13.2877 5.19217 12.8778C5.46709 12.7328 5.60454 12.6604 5.70154 12.6457C5.76944 12.6354 5.85789 12.645 6.00016 12.6694" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.3335 10.8437C7.3335 12.7809 8.97535 14.3515 11.0002 14.3515C11.2382 14.3518 11.4756 14.3298 11.7095 14.2859C11.8778 14.2543 11.962 14.2385 12.0208 14.2475C12.0795 14.2564 12.1628 14.3007 12.3293 14.3893C12.8004 14.6398 13.3498 14.7283 13.8781 14.63C13.6773 14.3831 13.5402 14.0867 13.4796 13.769C13.443 13.5747 13.5338 13.3859 13.6699 13.2477C14.2879 12.6202 14.6668 11.7745 14.6668 10.8437C14.6668 8.90658 13.025 7.33594 11.0002 7.33594C8.97535 7.33594 7.3335 8.90658 7.3335 10.8437Z" stroke="#495057" stroke-linejoin="round"></path>
</g>
<defs>
<clippath id="clip0_37919_95727">
<rect fill="white" height="16" rx="5.33333" width="16"></rect>
</clippath>
</defs>
</svg>
<span>(10)</span>
</div>
</div>
</div>
</li>
<li class="flex items-center gap-3 py-4 first:pt-0 last:pb-0">
<div>
<a class="size-22" href="blog-details.html">
<img alt="" class="h-full w-full rounded-lg" src="./images/blog/recent-post/recent-post-3.webp"/>
</a>
</div>
<div class="flex-1 space-y-2">
<h3>
<a class="text-gray-primary hover:text-primary-main line-clamp-1 text-sm leading-5.5 font-medium" href="blog-details.html">
              The Future of Industrial Design
            </a>
</h3>
<a class="text-success-dark-main bg-success-dark/16 inline-flex h-5 items-center justify-center rounded px-2 py-1 text-center text-xs" href="top-banner-with-1-col.html">
            Category Name
          </a>
<div class="flex items-center gap-2">
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<path d="M12 1.33594V2.66927M4 1.33594V2.66927" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.99668 8.67188H8.00267M7.99668 11.3385H8.00267M10.6604 8.67188H10.6663M5.33301 8.67188H5.33899M5.33301 11.3385H5.33899" stroke="#495057" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.33333"></path>
<path d="M2.33301 5.33594H13.6663" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M1.6665 8.16216C1.6665 5.25729 1.6665 3.80486 2.50125 2.90243C3.336 2 4.6795 2 7.3665 2H8.63317C11.3202 2 12.6637 2 13.4984 2.90243C14.3332 3.80486 14.3332 5.25729 14.3332 8.16216V8.5045C14.3332 11.4094 14.3332 12.8618 13.4984 13.7642C12.6637 14.6667 11.3202 14.6667 8.63317 14.6667H7.3665C4.6795 14.6667 3.336 14.6667 2.50125 13.7642C1.6665 12.8618 1.6665 11.4094 1.6665 8.5045V8.16216Z" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M2 5.33594H14" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span>09 Feb 2020</span>
</div>
<span class="bg-gray-tertiary/24 h-4 w-px"></span>
<div class="text-gray-secondary flex items-center gap-2 text-xs">
<svg fill="none" height="16" viewbox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_37919_95727)">
<path d="M13.3335 6.0026C12.8034 3.34564 10.342 1.33594 7.38633 1.33594C4.04382 1.33594 1.3335 3.90608 1.3335 7.07597C1.3335 8.59899 1.95896 9.98286 2.9792 11.0098C3.20382 11.2359 3.3538 11.5448 3.29327 11.8628C3.19338 12.3827 2.967 12.8676 2.63553 13.2717C3.50765 13.4325 4.41447 13.2877 5.19217 12.8778C5.46709 12.7328 5.60454 12.6604 5.70154 12.6457C5.76944 12.6354 5.85789 12.645 6.00016 12.6694" stroke="#495057" stroke-linecap="round" stroke-linejoin="round"></path>
<path d="M7.3335 10.8437C7.3335 12.7809 8.97535 14.3515 11.0002 14.3515C11.2382 14.3518 11.4756 14.3298 11.7095 14.2859C11.8778 14.2543 11.962 14.2385 12.0208 14.2475C12.0795 14.2564 12.1628 14.3007 12.3293 14.3893C12.8004 14.6398 13.3498 14.7283 13.8781 14.63C13.6773 14.3831 13.5402 14.0867 13.4796 13.769C13.443 13.5747 13.5338 13.3859 13.6699 13.2477C14.2879 12.6202 14.6668 11.7745 14.6668 10.8437C14.6668 8.90658 13.025 7.33594 11.0002 7.33594C8.97535 7.33594 7.3335 8.90658 7.3335 10.8437Z" stroke="#495057" stroke-linejoin="round"></path>
</g>
<defs>
<clippath id="clip0_37919_95727">
<rect fill="white" height="16" rx="5.33333" width="16"></rect>
</clippath>
</defs>
</svg>
<span>(10)</span>
</div>
</div>
</div>
</li>
</ul>
</div>
</div>
