<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({ supplier: Object })

const form = useForm({
  name: props.supplier.name,
  email: props.supplier.email,
  phone: props.supplier.phone
})

function submit() {
  form.put(`/suppliers/${props.supplier.id}`)
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Edit Supplier" />

    <div class="p-6 max-w-xl mx-auto">
      <h1 class="text-2xl font-bold mb-6">Edit Supplier</h1>

      <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-lg shadow-md">
        <!-- Name -->
        <div>
          <label class="block text-sm font-medium mb-1">Supplier Name</label>
          <input v-model="form.name" placeholder="Enter supplier name"
                 class="w-full border p-2 rounded shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
            {{ form.errors.name }}
          </div>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium mb-1">Email</label>
          <input v-model="form.email" type="email" placeholder="Enter supplier email"
                 class="w-full border p-2 rounded shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none" />
          <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">
            {{ form.errors.email }}
          </div>
        </div>

        <!-- Phone -->
        <div>
          <label class="block text-sm font-medium mb-1">Phone</label>
          <input v-model="form.phone" placeholder="Enter supplier phone"
                 class="w-full border p-2 rounded shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none" />
          <div v-if="form.errors.phone" class="text-red-500 text-sm mt-1">
            {{ form.errors.phone }}
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow transition">
          Update Supplier
        </button>
      </form>
    </div>
  </AuthenticatedLayout>
</template>