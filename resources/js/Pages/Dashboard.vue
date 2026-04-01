<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

defineProps({
  totalProducts: Number,
  totalSuppliers: Number,
  lowStocks: Array
})
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">
          📊 Dashboard
        </h2>
        <div class="text-sm text-gray-500">
          {{ new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
        </div>
      </div>
    </template>

    <div class="p-6 space-y-8">

      <!-- STATS CARDS -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Total Products -->
        <div class="flex justify-between items-center p-6 bg-blue-50 rounded-2xl shadow">
          <div class="flex items-center space-x-4">
            <div class="p-3 bg-blue-100 rounded-lg">
              <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-gray-600 font-medium">Total Products</h3>
              <p class="text-sm text-gray-400">Active inventory items</p>
            </div>
          </div>
          <span class="text-4xl font-bold text-blue-600">{{ totalProducts }}</span>
        </div>

        <!-- Total Suppliers -->
        <div class="flex justify-between items-center p-6 bg-green-50 rounded-2xl shadow">
          <div class="flex items-center space-x-4">
            <div class="p-3 bg-green-100 rounded-lg">
              <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-gray-600 font-medium">Total Suppliers</h3>
              <p class="text-sm text-gray-400">Active vendor partners</p>
            </div>
          </div>
          <span class="text-4xl font-bold text-green-600">{{ totalSuppliers }}</span>
        </div>

      </div>

      <!-- LOW STOCK TABLE -->
      <div class="bg-white rounded-2xl shadow border border-gray-100">

        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200 bg-red-50">
          <div>
            <h3 class="text-red-700 font-bold">Low Stock Alert</h3>
            <p class="text-red-600 text-sm">Items below minimum threshold</p>
          </div>
          <span class="px-3 py-1 bg-red-200 text-red-800 rounded-full text-sm font-semibold">
            {{ lowStocks.length }} Items
          </span>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-xs font-semibold text-gray-600 uppercase">Product</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-600 uppercase">Stock</th>
                <th class="px-6 py-3 text-xs font-semibold text-gray-600 uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="item in lowStocks" :key="item.id">
                <td class="px-6 py-3">{{ item.product?.name }}</td>
                <td class="px-6 py-3">{{ item.quantity }} units</td>
                <td class="px-6 py-3">
                  <span class="inline-flex items-center px-2 py-0.5 bg-red-100 text-red-800 rounded-full text-xs animate-pulse">
                    Critical Stock
                  </span>
                </td>
              </tr>
              <tr v-if="lowStocks.length === 0">
                <td colspan="3" class="px-6 py-6 text-center text-gray-500">
                  All stocks are healthy
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>