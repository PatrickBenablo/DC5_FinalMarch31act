<template>
  <Head title="Product Details" />

  <div class="max-w-2xl p-6 mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Product Details</h1>
      <div class="flex space-x-2">
        <Link :href="route('dashboard')" class="px-4 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">
          Dashboard
        </Link>
        <Link :href="route('admin.products.index')" class="text-gray-600 hover:text-gray-900">
          Back
        </Link>
        <Link :href="route('admin.products.edit', product.id)" class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
          Edit
        </Link>
      </div>
    </div>

    <div class="p-6 bg-white rounded-lg shadow">
      <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div>
          <h3 class="mb-4 text-lg font-semibold text-gray-900">Product Info</h3>
          <p class="text-gray-900"><strong>Name:</strong> {{ product.name }}</p>
          <p class="text-gray-900"><strong>Description:</strong> {{ product.description || 'N/A' }}</p>
          <p class="mt-4 text-2xl font-bold text-blue-600">${{ product.price }}</p>
        </div>
        <div>
          <h3 class="mb-4 text-lg font-semibold text-gray-900">Supplier & Stock</h3>
          <p class="text-gray-900"><strong>Supplier:</strong> {{ product.supplier.name }}</p>
          <p class="text-gray-900"><strong>Email:</strong> {{ product.supplier.email }}</p>
          <div v-if="product.inventory" class="p-4 mt-4 rounded bg-green-50">
            <p class="text-green-800"><strong>Stock:</strong> {{ product.inventory.quantity }}</p>
          </div>
          <div v-else class="p-4 mt-4 rounded bg-yellow-50">
            <p class="text-yellow-800"><strong>Stock:</strong> 0</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
  product: Object,
})
</script>

