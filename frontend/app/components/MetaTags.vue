<template>
  <Head>
    <Title>{{ title }}</Title>
    <Meta name="description" :content="description"></Meta>
    <Meta property="og:title" :content="title"></Meta>
    <Meta property="og:description" :content="description"></Meta>
    <Meta property="og:image" :content="image"></Meta>
    <Meta property="og:url" :content="url"></Meta>
    <Meta property="og:type" content="website"></Meta>
    <Meta name="twitter:card" content="summary_large_image"></Meta>
    <Meta name="twitter:title" :content="title"></Meta>
    <Meta name="twitter:description" :content="description"></Meta>
    <Meta name="twitter:image" :content="image"></Meta>
  </Head>
</template>

<script setup>
defineProps({
  title: String,
  description: String,
  image: {
    type: String,
    default: "../../public/favicon.ico",
  },
  url: {
    type: String,
    default: "http://localhost:3000",
  },
})
</script>
