<template>
  <Head title="Edit Product" />

  <div class="max-w-2xl p-6 mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Edit Product</h1>
      <div class="flex space-x-2">
        <Link :href="route('dashboard')" class="px-4 py-2 text-white bg-gray-500 rounded hover:bg-gray-600">
          Dashboard
        </Link>
        <Link :href="route('admin.products.index')" class="text-gray-600 hover:text-gray-900">
          Back
        </Link>
      </div>
    </div>

    <form @submit.prevent="submit" class="space-y-6">
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Name</label>
        <input v-model="form.name" type="text" required
               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Description</label>
        <textarea v-model="form.description" rows="3"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Price</label>
        <input v-model="form.price" type="number" step="0.01" required
               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        <div v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</div>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Supplier</label>
        <select v-model="form.supplier_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
          <option value="">Select Supplier</option>
          <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
            {{ supplier.name }}
          </option>
        </select>
        <div v-if="form.errors.supplier_id" class="mt-1 text-sm text-red-600">{{ form.errors.supplier_id }}</div>
      </div>

      <div class="flex space-x-3">
        <button type="submit" :disabled="form.processing"
                class="px-4 py-2 text-white bg-green-500 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-50">
          {{ form.processing ? 'Updating...' : 'Update Product' }}
        </button>
        <Link :href="route('admin.products.index')" class="px-4 py-2 text-gray-600 border rounded-md hover:text-gray-900">
          Cancel
        </Link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
  product: Object,
  suppliers: Array,
})

const form = useForm({
  name: props.product.name,
  description: props.product.description,
  price: props.product.price,
  supplier_id: props.product.supplier_id,
})

const submit = () => {
  form.put(route('admin.products.update', props.product.id))
}
</script>

