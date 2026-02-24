<template>
  <MetaTags title="Register" description="register a new account" />

  <AuthForm type="register" />

  <Notification />
</template>

<script setup>
definePageMeta({
  middleware: ["guest"],
})
</script>
