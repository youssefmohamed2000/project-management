<template>
  <button
    :class="['layout', variant, loading ? 'cursor-not-allowed opacity-60' : '']"
    v-bind="$attrs"
    :disabled="loading"
  >
    <svg
      v-if="loading"
      class="mr-2 h-4 w-4 animate-spin text-white"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle
        class="opacity-25"
        cx="12"
        cy="12"
        r="10"
        stroke="currentColor"
        stroke-width="4"
      />
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
      />
    </svg>
    <slot></slot>
  </button>
</template>

<script setup>
defineProps({
  loading: {
    type: Boolean,
    default: false,
  },
  variant: {
    type: String,
    // default: "primary",
    validator: (value) =>
      ["primary", "secondary", "danger", "success", "bordered"].includes(value),
  },
})
</script>

<style scoped>
.layout {
  @apply flex /*w-full*/ items-center rounded-md px-3 py-1.5 text-sm/6 font-semibold shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 ease-in-out duration-150 transition-all;
}

.primary {
  @apply bg-indigo-600 text-white hover:bg-indigo-500 focus-visible:outline-indigo-600;
}

.secondary {
  @apply bg-gray-600 text-white hover:bg-gray-500 focus-visible:outline-gray-600;
}

.danger {
  @apply bg-red-600 text-white hover:bg-red-500 focus-visible:outline-red-600;
}

.success {
  @apply bg-green-600 text-white hover:bg-green-500 focus-visible:outline-green-600;
}

.bordered {
  @apply bg-white text-indigo-800 border border-indigo-500  hover:bg-gray-100 focus-visible:outline-indigo-600;
}
</style>
