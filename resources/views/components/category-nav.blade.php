@props(['activeCategory' => null])

<div class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex space-x-8 space-x-reverse overflow-x-auto py-4">
            <a href="{{ route('store.products') }}"
                class="whitespace-nowrap px-3 py-2 text-sm font-medium {{ !$activeCategory ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                جميع المنتجات
            </a>
            <a href="{{ route('store.products', ['category' => 'coffee']) }}"
                class="whitespace-nowrap px-3 py-2 text-sm font-medium {{ $activeCategory === 'coffee' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                القهوة
            </a>
            <a href="{{ route('store.products', ['category' => 'honey']) }}"
                class="whitespace-nowrap px-3 py-2 text-sm font-medium {{ $activeCategory === 'honey' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                العسل
            </a>
            <a href="{{ route('store.products', ['category' => 'agricultural']) }}"
                class="whitespace-nowrap px-3 py-2 text-sm font-medium {{ $activeCategory === 'agricultural' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                المنتجات الزراعية
            </a>
        </div>
    </div>
</div>
