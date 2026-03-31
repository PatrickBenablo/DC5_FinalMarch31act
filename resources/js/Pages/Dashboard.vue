<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  suppliers: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard - Products by Supplier
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Link :href="route('admin.products.index')" class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium text-white bg-blue-500 border border-transparent rounded-md hover:bg-blue-600">
                    Manage All Products
                </Link>

                <div v-if="suppliers.length" class="space-y-6">
                    <div v-for="supplier in suppliers" :key="supplier.id" class="p-6 bg-white border border-gray-200 rounded-lg shadow">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ supplier.name }}
                                <span class="ml-2 text-sm text-gray-500">({{ supplier.products.length }} products)</span>
                            </h3>
                            <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">
                                {{ supplier.email }}
                            </span>
                        </div>

                        <div v-if="supplier.products.length" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div v-for="product in supplier.products" :key="product.id" class="p-4 border rounded-lg bg-gray-50 hover:bg-gray-100">
                                <h4 class="font-medium text-gray-900 truncate">{{ product.name }}</h4>
                                <p class="text-sm text-gray-600 line-clamp-1">{{ product.description }}</p>
                                <div class="mt-2 text-lg font-bold text-green-600">${{ product.price }}</div>
                                <div class="mt-1 text-sm">
                                    <span :class="product.inventory ? 'text-green-600' : 'text-red-600'">
                                        Stock: {{ product.inventory ? product.inventory.quantity : 0 }}
                                    </span>
                                </div>
                                <Link :href="`/admin/products/${product.id}`" class="inline-block mt-2 text-xs text-blue-600 hover:text-blue-800">
                                    View →
                                </Link>
                            </div>
                        </div>
                        <p v-else class="py-8 text-center text-gray-500">No products from this supplier</p>
                    </div>
                </div>
                <div v-else class="p-12 text-center text-gray-500 bg-white rounded-lg shadow">
                    <p>No suppliers or products yet.</p>
                    <p class="mt-2">Run <code>php artisan migrate:fresh --seed</code> to populate data.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

