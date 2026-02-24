export default defineNuxtRouteMiddleware(async (to, from) => {
  // const key = import.meta.server ? "token" : "XSRF-TOKEN"
  // const token = useCookie(key)

  const token = useCookie("token")

  if (!token.value) return navigateTo("/login")
})
