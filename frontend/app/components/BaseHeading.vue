<template>
  <component :is="as" :class="`font-bold tracking-tight text-gray-900 ${as}`">
    <slot></slot>
  </component>
</template>

<script setup>
defineProps({
  as: {
    type: String,
    default: "h2",
    validator: (value) => ["h1", "h2", "h3", "h4", "h5", "h6"].includes(value),
  },
})
</script>

<style scoped>
.h1 {
  @apply text-4xl;
}

.h2 {
  @apply text-2xl;
}

.h3 {
  @apply text-xl;
}

.h4 {
  @apply text-lg;
}

.h5 {
  @apply text-base;
}

.h6 {
  @apply text-sm;
}
</style>
