<template>
  <Head title="Products" />

  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Products</h1>
      <div class="flex space-x-2">
        <Link :href="route('dashboard')" class="px-4 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">
          Dashboard
        </Link>
        <Link :href="route('admin.products.create')" class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
          New Product
        </Link>
      </div>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-md">
      <ul role="list" class="divide-y divide-gray-200">
        <li v-for="product in products.data" :key="product.id" class="px-6 py-4 hover:bg-gray-50">
          <div class="flex justify-between">
            <div>
              <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
              <div class="mt-1 text-sm text-gray-600">{{ product.supplier.name }}</div>
              <div class="mt-1 text-sm text-gray-500">${{ product.price }}</div>
            </div>
            <div class="flex space-x-2">
              <Link :href="`/admin/products/${product.id}`" class="text-indigo-600 hover:text-indigo-900">View</Link>
              <Link :href="`/admin/products/${product.id}/edit`" class="text-indigo-600 hover:text-indigo-900">Edit</Link>
              <button @click="destroy(product)" class="text-red-600 hover:text-red-900">Delete</button>
            </div>
          </div>
          <div v-if="product.inventory" class="mt-2 text-sm text-gray-500">
            Stock: {{ product.inventory.quantity }}
          </div>
        </li>
      </ul>
    </div>

    <!-- Pagination -->
    <div v-if="products.links" class="flex justify-center mt-6">
      <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm">
        <a v-for="(link, key) in products.links" :key="key"
           :class="['px-3 py-2 rounded', link.active ? 'bg-blue-500 text-white' : 'text-gray-500 bg-white hover:bg-gray-50 border']">
          {{ link.label }}
        </a>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'

defineProps({
  products: Object,
})

const destroy = (product) => {
  if (confirm('Are you sure?')) {
    router.delete(route('admin.products.destroy', product.id))
  }
}
</script>

