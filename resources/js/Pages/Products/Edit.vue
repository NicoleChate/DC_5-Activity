<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({
  product: Object,
  suppliers: Array
})

const form = useForm({
  name: props.product.name,
  price: props.product.price,
  supplier_id: props.product.supplier_id
})

function submit() {
  form.put(`/products/${props.product.id}`)
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Product" />

    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-6">Edit Products</h1>

      <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-lg shadow-md">
        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
          <input v-model="form.name"
                 placeholder="Enter product name"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- Price -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
          <input v-model="form.price" type="number" min="0"
                 placeholder="Enter price"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
          <div v-if="form.errors.price" class="text-red-500 text-sm mt-1">
            {{ form.errors.price }}
          </div>
        </div>

        <!-- Supplier -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
          <select v-model="form.supplier_id"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="">Select Supplier</option>
            <option v-for="s in suppliers" :key="s.id" :value="s.id">
              {{ s.name }}
            </option>
          </select>
          <div v-if="form.errors.supplier_id" class="text-red-500 text-sm mt-1">
            {{ form.errors.supplier_id }}
          </div>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition shadow-sm hover:shadow-md">
          Update Product
        </button>
      </form>
    </div>
  </AuthenticatedLayout>
</template>