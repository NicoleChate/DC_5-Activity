<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ products: Array })
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Products" />

    <div class="p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">📦 Products</h1>
        <Link href="/products/create"
              class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
          + Add Product
        </Link>
      </div>

      <!-- Table -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-3">Name</th>
              <th class="p-3">Price</th>
              <th class="p-3">Supplier</th>
              <th class="p-3">Stock</th>
              <th class="p-3">Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="p in products" :key="p.id" class="border-t hover:bg-gray-50 transition">
              <!-- Name -->
              <td class="p-3">{{ p.name }}</td>

              <!-- Price -->
              <td class="p-3 font-semibold text-green-600">
                ₱{{ p.price.toLocaleString() }}
              </td>

              <!-- Supplier -->
              <td class="p-3">
                {{ p.supplier?.name || 'No supplier' }}
              </td>

              <!-- Stock -->
              <td class="p-3 font-semibold"
                  :class="{
                    'text-green-600': (p.inventory?.quantity ?? 0) >= 11,
                    'text-red-600': (p.inventory?.quantity ?? 0) <= 10
                  }">
                {{ p.inventory?.quantity ?? 0 }}
              </td>

              <!-- Actions -->
              <td class="p-3 flex gap-2">
                <Link :href="`/products/${p.id}/edit`"
                      class="px-3 py-1 rounded bg-green-600 text-white text-sm hover:bg-green-700 transition">
                  Edit
                </Link>

                <Link :href="`/products/${p.id}`"
                      method="delete"
                      as="button"
                      @click="e => { if(!confirm('Are you sure you want to delete this product?')) e.preventDefault() }"
                      class="px-3 py-1 rounded bg-red-600 text-white text-sm hover:bg-red-700 transition">
                  Delete
                </Link>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="products.length === 0" class="p-4 text-center text-gray-500">
          No products found.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>