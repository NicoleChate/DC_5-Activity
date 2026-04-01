<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({ suppliers: Array })
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Suppliers" />

    <div class="p-6">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">🏢 Suppliers</h1>
        <Link href="/suppliers/create"
              class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
          + Add Supplier
        </Link>
      </div>

      <!-- Suppliers Table -->
      <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
          <thead class="bg-gray-100">
            <tr>
              <th class="p-3">Name</th>
              <th class="p-3">Email</th>
              <th class="p-3">Phone</th>
              <th class="p-3 text-center">Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="s in suppliers" :key="s.id" class="border-t hover:bg-gray-50 transition">
              <td class="p-3">{{ s.name }}</td>
              <td class="p-3">{{ s.email }}</td>
              <td class="p-3">{{ s.phone }}</td>

              <!-- Actions -->
              <td class="p-3 flex justify-center gap-2">
                <!-- Edit Button -->
                <Link :href="`/suppliers/${s.id}/edit`"
                      class="px-3 py-1 rounded bg-green-600 text-white text-sm hover:bg-green-700 transition">
                  Edit
                </Link>

                <!-- Delete Button -->
                <Link :href="`/suppliers/${s.id}`"
                      method="delete"
                      as="button"
                      @click="e => { if(!confirm('Are you sure you want to delete this supplier?')) e.preventDefault() }"
                      class="px-3 py-1 rounded bg-red-600 text-white text-sm hover:bg-red-700 transition">
                  Delete
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="suppliers.length === 0" class="p-4 text-center text-gray-500">
          No suppliers found.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>