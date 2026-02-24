export default defineNuxtRouteMiddleware(async (to, from) => {
  const key = import.meta.server ? "token" : "XSRF-TOKEN"
  const token = useCookie(key)

  if (token.value) return navigateTo("/dashboard")
})
