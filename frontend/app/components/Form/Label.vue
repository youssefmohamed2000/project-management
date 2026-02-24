<template>
  <label
    v-bind="$attrs"
    class="block text-sm/6 font-medium text-gray-900"
    :class="class"
  >
    <slot></slot>
  </label>
</template>

<script setup>
defineProps({
  class: {
    type: String,
    default: "",
  },
})
</script>
