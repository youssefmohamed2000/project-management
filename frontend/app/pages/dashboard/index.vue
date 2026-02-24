<script setup>
definePageMeta({
  title: "Dashboard",
  description: "project description",
})

const { user, me } = useAuth()

onMounted(async () => {
  if (!user.value) await me()
})
</script>

<template>
  <div>this is {{ user?.email }}</div>
</template>
