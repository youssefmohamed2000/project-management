export default function useAuth() {
  const config = useRuntimeConfig()
  const API_URL = config.public.API_URL
  const user = useState("auth-user", () => null)
  const { errorBag, extractValidationErrors, clearErrorBag } = useCustomError()
  const { show } = useNotification()

  const login = async (userData) => {
    await ensureCsrfToken()
    clearErrorBag()

    try {
      const response = await $fetch(`${API_URL}/login`, {
        method: "POST",
        credentials: "include",
        headers: {
          Accept: "application/json",
          "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        },
        body: userData,
      })

      user.value = { ...response.data, token: response.token }

      await $fetch("api/set-cookie", {
        method: "POST",
        body: {
          token: user.value.token,
        },
      })

      navigateTo("/dashboard")
    } catch (error) {
      extractValidationErrors(error)

      if (error.statusCode !== 422) {
        show("error", "something went wrong")
      }
    }
  }

  const register = async (userData) => {
    await ensureCsrfToken()
    clearErrorBag()

    try {
      const response = await $fetch(`${API_URL}/register`, {
        method: "POST",
        credentials: "include",
        headers: {
          Accept: "application/json",
          "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        },
        body: userData,
      })

      user.value = { ...response.data, token: response.token }
    } catch (error) {
      extractValidationErrors(error)

      if (error.statusCode !== 422) {
        show("error", "something went wrong")
      }
    }
  }

  const logout = async () => {
    const token = useCookie("token")?.value

    try {
      await ensureCsrfToken()

      await $fetch(`${API_URL}/logout`, {
        method: "POST",
        credentials: "include",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
          Authorization: `Bearer ${token}`,
        },
      })

      user.value = null

      await $fetch("api/logout", {
        method: "POST",
      })

      navigateTo("/login")
    } catch (error) {
      show("error", "Failed to log out")
      console.error("Error during logout:", error)
      return
    }
  }

  const me = async () => {
    if (user.value?.token) return

    try {
      await ensureCsrfToken()

      const response = await $fetch(`${API_URL}/me`, {
        headers: {
          Accept: "application/json",
          "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
          Authorization: `Bearer ${useCookie("token")?.value}`,
        },
      })

      user.value = { ...user.value, ...response.data }
    } catch (error) {
      if (error.statusCode === 401) {
        logout()
      } else {
        show("error", "something went wrong")
      }
    }
  }

  return {
    user,
    errorBag,
    login,
    register,
    logout,
    me,
  }
}
