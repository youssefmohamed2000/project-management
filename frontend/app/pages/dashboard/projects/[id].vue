<template>
  <MetaTags :title="project?.title" :description="project?.description" />

  <div class="flex items-center justify-between">
    <div class="flex flex-col gap-2">
      <BaseHeading class="text-left">{{ project?.title }}</BaseHeading>
      <p>{{ project?.description }}</p>
    </div>
    <BaseButton variant="primary" class="w-fit" @click="showStaticBoard = true">
      Add Board
    </BaseButton>
  </div>

  <div class="w-full overflow-x-auto flex pt-24 pb-8 gap-7">
    <BoardStatic
      v-if="showStaticBoard"
      :project="project"
      @addBoard="handleAddBoard"
    ></BoardStatic>

    <BoardDynamic
      v-for="board in project.boards"
      :key="board?.id"
      :board="board"
    />
  </div>
</template>

<script setup>
const route = useRoute()
const config = useRuntimeConfig()
const API_URL = config.public.API_URL
const token = useCookie("token")?.value
const project = ref({})
const showStaticBoard = ref(false)

const handleAddBoard = (board) => {
  showStaticBoard.value = false
  project.value.boards.push(board)
}

onMounted(async () => {
  try {
    const response = await $fetch(`${API_URL}/projects/${route.params.id}`, {
      method: "GET",
      headers: {
        Accept: "application/json",
        Authorization: `Bearer ${token}`,
      },
    })
    project.value = response.data
  } catch (error) {
    console.error("Error fetching project:", error)
  }
})
</script>
