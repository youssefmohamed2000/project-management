<template>
  <div class="mt-2">
    <textarea
      v-bind="$attrs"
      class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-md focus:border-blue-400 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-40"
      :class="class"
      v-model="model"
    >
    </textarea>
    <p v-if="errorMessage" class="mt-2 text-sm text-red-600 dark:text-red-500">
      {{ errorMessage }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  class: {
    type: String,
    default: "",
  },
  errorMessage: {
    type: String,
    default: "",
  },
})

const model = defineModel()
</script>
