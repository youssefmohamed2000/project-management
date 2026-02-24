<template>
  <BoardLayout class="px-3 overflow-y-auto">
    <BaseHeading as="h6" class="flex justify-between items-center mb-5">
      <span>{{ board?.title }}</span>
      <span class="cursor-pointer" @click="showTicketForm = !showTicketForm">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="#22c55e"
          class="size-6"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
          />
        </svg>
      </span>
    </BaseHeading>

    <div class="flex flex-col gap-3">
      <TicketStatic
        v-if="showTicketForm"
        :board="props?.board"
        @add="handleAddTicket"
      />

      <draggable
        group="ticket"
        v-model="props.board.tickets"
        @change="handleChange"
        @start="drag = true"
        @end="drag = false"
        item-key="id"
        class="flex flex-col gap-3"
      >
        <template #item="{ element }">
          <TicketDynamic :ticket="element" />
        </template>
      </draggable>
    </div>
  </BoardLayout>
</template>

<script setup>
import draggable from "vuedraggable"

const props = defineProps({
  board: {
    type: Object,
    required: true,
  },
})

// local reactive state for tickets
const tickets = ref([...props.board.tickets])

watch(
  () => props.board.tickets,
  (newTickets) => {
    tickets.value = [...newTickets]
  },
  { deep: true }
)

const showTicketForm = ref(false)

const handleAddTicket = (ticket) => {
  tickets.value.push(ticket)
  showTicketForm.value = false
}

const handleChange = (event) => {
  const change = event?.moved || event?.added

  if (!change) return

  const { element, newIndex, oldIndex } = change

  updateTicket({
    ticketId: element.id,
    newIndex,
    oldIndex,
    boardToId: props.board.id, // Always pass board ID for clarity
  })
}

const updateTicket = (payload) => {
  let requiredTicket = tickets.value.find(
    (ticket) => ticket.id === payload.ticketId
  )

  requiredTicket = {
    ...requiredTicket,
    rank: payload.newIndex + 1,
    board_id: payload.boardToId,
  }

  console.log(requiredTicket);

  try {
    const config = useRuntimeConfig()
    const API_URL = config.public.API_URL
    const token = useCookie("token")?.value

    $fetch(`${API_URL}/tickets/${requiredTicket.id}`, {
      method: "PUT",
      credentials: "include",
      headers: {
        Accept: "application/json",
        "X-XSRF-TOKEN": useCookie("XSRF-TOKEN")?.value,
        Authorization: `Bearer ${token}`,
      },
      body: requiredTicket,
    })
  } catch (error) {
    console.error("Error updating ticket:", error)
  }
}
</script>
