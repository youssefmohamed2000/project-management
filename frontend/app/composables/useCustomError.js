export default function useCustomError() {
  const errorBag = useState("custom-error-bag", () => ({}))

  const extractValidationErrors = (response) => {
    const errors = response?.data?.errors || {}

    if (errors) {
      for (let key in errors) {
        errorBag.value[key] = errors[key][0]
      }
    }
  }
  const clearErrorBag = () => {
    errorBag.value = {}
  }

  return {
    errorBag,
    extractValidationErrors,
    clearErrorBag,
  }
}
