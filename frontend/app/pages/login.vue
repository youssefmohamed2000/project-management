<template>
  <MetaTags title="Login" description="login to your account" />

  <AuthForm type="login" />

  <Notification />
</template>

<script setup>
definePageMeta({
  middleware: ["guest"],
})
</script>
