<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ inventories: Array })
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Inventory" />

    <div class="p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📊 Inventory</h1>
        <Link href="/inventories/create"
              class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
          + Add Inventory
        </Link>
      </div>

      <!-- Inventory Table -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left table-auto">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-4 py-3">Product</th>
              <th class="px-4 py-3 text-center">Quantity</th>
              <th class="px-4 py-3">Location</th>
              <th class="px-4 py-3 text-center">Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="i in inventories" :key="i.id"
                class="border-t hover:bg-gray-50 transition">
              
              <!-- Product -->
              <td class="px-4 py-3">{{ i.product?.name }}</td>

              <!-- Quantity -->
              <td class="px-4 py-3 text-center font-semibold"
                  :class="{
                    'text-red-600': i.quantity <= 10,
                    'text-green-600': i.quantity >= 11
                  }">
                {{ i.quantity }}
              </td>

              <!-- Location -->
              <td class="px-4 py-3">{{ i.location }}</td>

              <!-- Actions -->
              <td class="px-4 py-3 flex justify-center gap-2">
                <Link :href="`/inventories/${i.id}/edit`"
                      class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition">
                  Edit
                </Link>
                <Link :href="`/inventories/${i.id}`"
                      method="delete"
                      as="button"
                      @click="e => { if(!confirm('Are you sure you want to delete this inventory?')) e.preventDefault() }"
                      class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition">
                  Delete
                </Link>
              </td>

            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="inventories.length === 0" class="p-4 text-center text-gray-500">
          No inventory found.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>