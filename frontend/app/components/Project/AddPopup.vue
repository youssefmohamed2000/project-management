<template>
  <div class="relative flex justify-center">
    <transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="translate-y-4 opacity-0 sm:translate-y-0 sm:scale-95"
      enter-to-class="translate-y-0 opacity-100 sm:scale-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="translate-y-0 opacity-100 sm:scale-100"
      leave-to-class="translate-y-4 opacity-0 sm:translate-y-0 sm:scale-95"
    >
      <div
        v-if="isOpen"
        class="fixed inset-0 z-10 overflow-y-auto"
        aria-labelledby="modal-title"
        role="dialog"
        aria-modal="true"
      >
        <div
          class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0"
        >
          <span
            class="hidden sm:inline-block sm:h-screen sm:align-middle"
            aria-hidden="true"
            >&#8203;</span
          >

          <div
            class="relative inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-gray-200 rounded-lg shadow-xl sm:my-8 sm:w-full sm:max-w-sm lg:max-w-lg xl:max-w-xl sm:p-6 sm:align-middle"
          >
            <h3
              class="text-lg font-medium leading-6 text-gray-800 capitalize"
              id="modal-title"
            >
              Create new project.
            </h3>

            <form
              class="mt-4"
              @submit.prevent="emit('handleSubmit', projectData)"
            >
              <div>
                <FormLabel>
                  Project Title
                  <span class="text-red-500">*</span>
                </FormLabel>
                <FormInput
                  type="title"
                  name="title"
                  id="title"
                  autocomplete="title"
                  v-model="projectData.title"
                  :error-message="errorBag?.title"
                >
                </FormInput>
              </div>

              <div class="mt-4">
                <FormLabel for="description"> Project Description </FormLabel>
                <FormTextarea
                  type="description"
                  name="description"
                  id="description"
                  v-model="projectData.description"
                  :error-message="errorBag?.description"
                >
                </FormTextarea>
              </div>

              <div
                class="mt-4 sm:flex sm:items-center sm:justify-between gap-16"
              >
                <BaseButton
                  variant="primary"
                  type="submit"
                  :loading="isSubmitting"
                >
                  Create
                </BaseButton>

                <BaseButton
                  @click="emit('update:isOpen', false)"
                  variant="secondary"
                  type="button"
                >
                  Cancel
                </BaseButton>
              </div>
            </form>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { FormTextarea } from "#components"

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false,
    required: true,
  },
  errorBag: {
    type: Object,
  },
  isSubmitting: {
    type: Boolean,
    default: false,
    required: false,
  },
})

const projectData = ref({
  title: "",
  description: "",
})

const emit = defineEmits(["update:isOpen", "handleSubmit", "update:errorBag"])

watch(
  () => props.isOpen,
  (newValue) => {
    if (!newValue) {
      projectData.value = { title: "", description: "" }

      emit("update:errorBag", {})
    }
  }
)
</script>
