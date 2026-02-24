<template>
  <TicketLayout>
    <BaseHeading as="h6">{{ ticket?.title }}</BaseHeading>
  </TicketLayout>
</template>

<script setup>
const props = defineProps({
  ticket: {
    type: Object,
    required: true,
  },
})
</script>
