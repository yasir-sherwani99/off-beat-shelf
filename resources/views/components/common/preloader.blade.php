<!-- Preloader -->
<div 
  x-data="{ showPreloader: true }" 
  x-init="window.addEventListener('load', () => { setTimeout(() => showPreloader = false, 300) })"
  x-show="showPreloader" 
  x-transition:leave="transition ease-in duration-300" 
  x-transition:leave-start="opacity-100" 
  x-transition:leave-end="opacity-0" 
  class="fixed inset-0 z-[9999] flex items-center justify-center bg-white"
>
  <div class="inline-block size-12 animate-spin rounded-full border-4 border-gray-200 border-t-primary-main"></div>
</div>
