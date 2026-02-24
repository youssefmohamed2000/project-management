<template>
  <div
    class="relative w-full max-w-md px-8 py-4 mt-16 bg-gray-200 rounded-lg shadow-lg"
  >
    <div class="absolute top-0 right-0 flex justify-end px-4 pt-4">
      <button
        @click.stop="toggleDropdown"
        class="absolute top-3 right-6 inline-block text-gray-500 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg text-sm p-1.5"
        type="button"
      >
        <span class="sr-only">Open dropdown</span>
        <svg
          class="w-5 h-5"
          aria-hidden="true"
          xmlns="http://www.w3.org/2000/svg"
          fill="currentColor"
          viewBox="0 0 16 3"
        >
          <path
            d="M2 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm6.041 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM14 0a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"
          />
        </svg>
      </button>

      <!-- Dropdown menu -->
      <div
        ref="dropdownRef"
        v-show="isDropdownOpen"
        class="absolute top-10 right-2 z-10 text-base list-none bg-gray-100 divide-y divide-gray-100 rounded-lg shadow-sm w-[100px]"
      >
        <ul class="py-2">
          <li>
            <a
              href="#"
              class="flex items-center gap-1 px-4 py-2 text-sm text-blue-700 hover:bg-gray-100"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-4"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"
                />
              </svg>

              Edit
            </a>
          </li>
          <li>
            <span
              @click="$emit('deleteProject', project.id)"
              class="px-4 py-2 text-sm text-red-600 hover:bg-gray-100 flex items-center gap-1 cursor-pointer "
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-4"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                />
              </svg>
              Delete
            </span>
          </li>
        </ul>
      </div>
    </div>

    <h2 class="mt-2 text-2xl font-semibold text-gray-800 md:mt-0">
      {{ project?.title }}
    </h2>

    <p class="mt-2 text-sm text-gray-600">
      {{ project?.description }}
    </p>

    <div class="flex justify-end mt-4">
      <NuxtLink
        :to="`/dashboard/projects/${project?.id}`"
        class="text-lg font-medium text-indigo-600"
        tabindex="0"
        role="link"
      >
        Open Board
      </NuxtLink>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  project: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(["deleteProject"])

const isDropdownOpen = ref(false)
const dropdownRef = ref(null)

const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value
}

const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    isDropdownOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener("click", handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener("click", handleClickOutside)
})
</script>
