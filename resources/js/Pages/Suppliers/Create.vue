<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  phone: ''
})

function submit() {
  form.post('/suppliers')
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Create Supplier" />

    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-6">Add Supplier</h1>

      <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-lg shadow-md">
        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
          <input v-model="form.name"
                 placeholder="Enter supplier name"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input v-model="form.email" type="email"
                 placeholder="Enter supplier email"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition" />
          <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
            {{ form.errors.email }}
          </div>
        </div>

        <!-- Phone -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
          <input v-model="form.phone" type="tel"
                 placeholder="Enter supplier phone"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition" />
          <div v-if="form.errors.phone" class="text-red-500 text-sm mt-1">
            {{ form.errors.phone }}
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-green-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition shadow-sm hover:shadow-md">
          Save Supplier
        </button>
      </form>
    </div>
  </AuthenticatedLayout>
</template>