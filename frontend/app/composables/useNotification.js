export default function useNotification() {
  const data = useState("notification", () => ({
    type: "",
    message: "",
    visible: false,
    duration: 3000,
  }))

  function show(newType, newMessage, customDuration = 3000) {
    data.value.type = newType
    data.value.message = newMessage
    data.value.duration = customDuration
    data.value.visible = true

    setTimeout(() => {
      data.value.visible = false
    }, data.value.duration)
  }

  return { data, show }
}
