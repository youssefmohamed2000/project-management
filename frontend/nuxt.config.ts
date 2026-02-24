export default defineNuxtConfig({
  compatibilityDate: "2025-07-15",
  devtools: { enabled: true },

  runtimeConfig: {
    public: {
      API_URL: process.env.API_URL,
    },
  },

  modules: ["@nuxtjs/tailwindcss"],
  tailwindcss: {},
})
