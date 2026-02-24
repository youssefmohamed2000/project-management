<template>
  <TicketLayout>
    <form class="flex flex-col gap-3" @submit.prevent="addTicket">
      <FormInput
        v-model="ticket.title"
        name="title"
        placeholder="Ticket Title"
        :errorMessage="errorBag?.title"
      />
      <FormTextarea
        v-model="ticket.description"
        name="description"
        placeholder="Ticket Description"
        :errorMessage="errorBag?.description"
      />
      <BaseButton
        type="submit"
        variant="primary"
        class="w-fit ml-auto"
        :loading="isSubmitting"
      >
        Add
      </BaseButton>
    </form>
  </TicketLayout>
</template>

<script setup>
import { ensureCsrfToken } from "@/utils/csrf"

const props = defineProps({
  board: {
    type: Object,
    required: true,
  },
})

const ticket = reactive({
  title: "",
  description: "",
  board_id: props?.board?.id,
  rank: props?.board?.tickets?.length + 1,
})
const isSubmitting = ref(false)

const config = useRuntimeConfig()
const API_URL = config.public.API_URL
const token = useCookie("token")?.value
const { errorBag, extractValidationErrors, clearErrorBag } = useCustomError()
const emit = defineEmits(["add"])

const addTicket = async () => {
  try {
    isSubmitting.value = true
    clearErrorBag()

    await ensureCsrfToken()

    const response = await $fetch(`${API_URL}/tickets`, {
      method: "POST",
      credentials: "include",
      headers: {
        Accept: "application/json",
        "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        Authorization: `Bearer ${token}`,
      },
      body: ticket,
    })

    emit("add", response.data)
  } catch (error) {
    extractValidationErrors(error)

    if (error.statusCode !== 422) {
      console.error("Error creating ticket:", error)
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>
