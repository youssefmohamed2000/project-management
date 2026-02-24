<template>
  <div class="flex items-center justify-between">
    <BaseHeading>Your Projects</BaseHeading>
    <BaseButton @click="openAddPopup = true" variant="primary" class="w-fit">
      Add Project
    </BaseButton>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <ProjectCard
      v-for="project in projects"
      :key="project.id"
      :project="project"
      @deleteProject="deleteProject"
    />
  </div>

  <ProjectAddPopup
    v-model:isOpen="openAddPopup"
    v-model:errorBag="errorBag"
    :isSubmitting="isSubmitting"
    @handleSubmit="createProject"
  />
</template>

<script setup>
import { ensureCsrfToken } from "@/utils/csrf"

definePageMeta({
  title: "Projects",
  description: "project description",
})

const config = useRuntimeConfig()
const API_URL = config.public.API_URL
const token = useCookie("token")?.value
const openAddPopup = ref(false)

const projects = ref([])
const { errorBag, extractValidationErrors, clearErrorBag } = useCustomError()
const isSubmitting = ref(false)

const loadProjects = async () => {
  try {
    const response = await $fetch(`${API_URL}/projects`, {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    projects.value = response?.data
  } catch (error) {
    console.error("Error fetching projects:", error)
  }
}

const createProject = async (projectData) => {
  try {
    await ensureCsrfToken()

    isSubmitting.value = true
    clearErrorBag()

    await $fetch(`${API_URL}/projects`, {
      method: "POST",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        Authorization: `Bearer ${token}`,
      },
      body: projectData,
    })

    openAddPopup.value = false

    await loadProjects()
  } catch (error) {
    extractValidationErrors(error)

    if (error.statusCode !== 422) {
      console.error("Error creating project:", error)
    }
  } finally {
    isSubmitting.value = false
  }
}

const deleteProject = async (projectId) => {
  try {
    await ensureCsrfToken()

    await $fetch(`${API_URL}/projects/${projectId}`, {
      method: "DELETE",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        Authorization: `Bearer ${token}`,
      },
    })

    // Optionally, you can show a success message or toast here
  } catch (error) {
    console.error("Error deleting project:", error)
  } finally {
    await loadProjects()
  }
}

onMounted(async () => {
  await loadProjects()
})
</script>
