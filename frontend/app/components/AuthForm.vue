<template>
  <div
    class="flex min-h-full flex-1 flex-col justify-center px-6 py-12 lg:px-8"
  >
    <div class="sm:mx-auto sm:w-full sm:max-w-sm">
      <img
        class="mx-auto h-10 w-auto"
        src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600"
        alt="Your Company"
      />
      <BaseHeading as="h2" class="text-center" >
        <span v-if="type === 'login'">Sign in to your account</span>
        <span v-else-if="type === 'register'">Create an account</span>
      </BaseHeading>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
      <form class="space-y-6" method="POST" @submit.prevent="handleForm">
        <div v-if="type === 'register'">
          <FormLabel for="name">Name</FormLabel>
          <FormInput
            type="name"
            name="name"
            id="name"
            autocomplete="name"
            required
            v-model="userData.name"
            :errorMessage="errorBag?.name"
          >
          </FormInput>
        </div>

        <div>
          <FormLabel for="email">Email address</FormLabel>
          <FormInput
            type="email"
            name="email"
            id="email"
            autocomplete="email"
            required
            v-model="userData.email"
            :errorMessage="errorBag?.email"
          >
          </FormInput>
        </div>

        <div>
          <FormLabel for="password">Password</FormLabel>
          <FormInput
            type="password"
            name="password"
            id="password"
            autocomplete="current-password"
            required
            v-model="userData.password"
            :errorMessage="errorBag?.password"
          >
          </FormInput>
        </div>

        <div v-if="type === 'register'">
          <FormLabel for="password_confirmation">Confirm Password</FormLabel>
          <FormInput
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            autocomplete="current-password"
            required
            v-model="userData.password_confirmation"
            :errorMessage="errorBag?.password_confirmation"
          >
          </FormInput>
        </div>

        <div v-if="type === 'login'" class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <FormInput
              type="checkbox"
              name="remember"
              id="remember"
              class="-mt-2 bg-white ring-white focus:ring-white focus:ring-0"
              v-model="userData.remember"
            >
            </FormInput>
            <FormLabel for="remember">Remember me</FormLabel>
          </div>

          <div class="text-sm">
            <a
              href="#"
              class="font-semibold text-indigo-600 hover:text-indigo-500"
              >Forgot password?</a
            >
          </div>
        </div>

        <div>
          <BaseButton
            :loading="loading"
            variant="primary"
            class="w-full justify-center"
          >
            {{ type === "login" ? "Login" : "Register" }}
          </BaseButton>
        </div>
      </form>

      <p class="mt-10 text-center text-sm/6 text-gray-500">
        <span v-if="type === 'login'">
          Not a member?
          {{ " " }}
          <NuxtLink
            to="/register"
            class="font-semibold text-indigo-600 hover:text-indigo-500"
          >
            create an account
          </NuxtLink>
        </span>
        <span v-if="type === 'register'">
          Already a member?
          {{ " " }}
          <NuxtLink
            to="/login"
            class="font-semibold text-indigo-600 hover:text-indigo-500"
          >
            login
          </NuxtLink>
        </span>
      </p>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  type: {
    type: String,
    validator: (value) => ["login", "register"].includes(value),
  },
})

const userData = reactive({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
})

const { login, register, errorBag } = useAuth()

const loading = ref(false)

const handleForm = async () => {
  loading.value = true

  if (props.type === "login") await login(userData)
  else if (props.type === "register") await register(userData)

  loading.value = false
}
</script>
