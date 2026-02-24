export async function ensureCsrfToken() {
  const csrfCookie = useCookie("XSRF-TOKEN")?.value

  if (!csrfCookie) {
    await $fetch(
      `http://localhost/project-management/public/sanctum/csrf-cookie`,
      {
        credentials: "include",
      }
    )
  }
}
