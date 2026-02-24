<template>
  <BoardLayout>
    <form @submit.prevent="createBoard">
      <div class="flex items-start gap-1">
        <div class="w-full">
          <FormInput
            v-model="boardForm.title"
            placeholder="Board Title"
            class="-mt-2 flex-1"
            name="title"
            :errorMessage="errorBag?.title"
          />
        </div>
        <BaseButton variant="primary" type="submit">Add</BaseButton>
      </div>
    </form>
  </BoardLayout>
</template>

<script setup>
import { ensureCsrfToken } from "@/utils/csrf"

const props = defineProps({
  project: {
    type: Object,
    required: true,
  },
})

const { errorBag, extractValidationErrors, clearErrorBag } = useCustomError()
const boardForm = reactive({
  title: null,
  project_id: props.project?.id,
})
const emit = defineEmits(["addBoard"])

const createBoard = async () => {
  const config = useRuntimeConfig()
  const API_URL = config.public.API_URL
  const token = useCookie("token")?.value

  // boardForm.project_id = props.project.id

  clearErrorBag()

  try {
    await ensureCsrfToken()

    const response = await $fetch(`${API_URL}/boards`, {
      method: "POST",
      credentials: "include",
      headers: {
        Accept: "application/json",
        "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        Authorization: `Bearer ${token}`,
      },
      body: boardForm,
    })

    emit("addBoard", response.data)

    boardForm.title = null
  } catch (error) {
    extractValidationErrors(error)

    if (error.statusCode !== 422) {
      console.error("Error creating project:", error)
    }
  }
}
</script>
