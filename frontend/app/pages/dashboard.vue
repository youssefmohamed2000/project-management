<template>
  <div class="relative min-h-full">
    <Navbar />

    <main>
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <NuxtPage />
      </div>
    </main>

    <Notification />
  </div>
</template>

<script setup>
definePageMeta({
  middleware: ["auth"],
})
</script>
