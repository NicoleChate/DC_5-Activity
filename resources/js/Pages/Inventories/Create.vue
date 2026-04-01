<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

defineProps({ products: Array })

const form = useForm({
  product_id: '',
  quantity: '',
  location: ''
})

function submit() {
  form.post('/inventories')
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Create Inventory" />

    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-6">Add Inventory</h1>

      <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-lg shadow-md">

        <!-- Product Select -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
          <select v-model="form.product_id"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
            <option value="">Select Product</option>
            <option v-for="p in products" :key="p.id" :value="p.id">
              {{ p.name }}
            </option>
          </select>
        </div>

        <!-- Quantity -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
          <input v-model="form.quantity" type="number" min="0"
                 placeholder="Enter quantity"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition" />
        </div>

        <!-- Location -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
          <input v-model="form.location"
                 placeholder="Enter location"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition" />
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-purple-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-purple-700 transition shadow-sm hover:shadow-md">
          Save Inventory
        </button>

      </form>
    </div>
  </AuthenticatedLayout>
</template>