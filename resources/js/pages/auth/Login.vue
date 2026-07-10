<template>

    <AuthLayout>

        <div class="w-full max-w-md">

            <h2 class="text-3xl font-bold mb-2">
                Welcome Back
            </h2>

            <p class="text-gray-400 mb-8">
                Login to continue
            </p>

            <form @submit.prevent="login" class="space-y-5">

                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Email
                    </label>
 
                    <input
                        v-model="form.email"
                        type="email"
                        class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter email"
                    >
                </div>

                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Password
                    </label>

                    <input
                      v-model="form.password"
                        type="password"
                        class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter password"
                    >
                </div>

                    <div
                        v-if="errorMessage"
                        class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded-lg text-sm"
                    >
                        {{ errorMessage }}
                    </div>

                <button
                    :disabled="loading"
                    class="w-full bg-blue-600 hover:bg-blue-700 transition py-3 rounded-xl font-semibold"
                >
                    {{ loading ? 'Logging in...' : 'Login' }}
                </button>

            </form>

            <p class="mt-6 text-gray-400 text-sm">
                Don't have an account?

                <router-link
                    to="/register"
                    class="text-blue-400 hover:text-blue-300"
                >
                    Register
                </router-link>
            </p>

        </div>

    </AuthLayout>

</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import AuthLayout from '../../layouts/AuthLayout.vue'
import api from '../../services/api'

const router = useRouter()

const form = ref({
    email: '',
    password: '',
})

const loading = ref(false)

const errorMessage = ref('')

const login = async () => {

    loading.value = true

    errorMessage.value = ''

    try {

        const response = await api.post('/login', form.value)

        localStorage.setItem('token', response.data.token)

        router.push('/dashboard')

    } catch (error) {

        errorMessage.value = error.response?.data?.message || 'Login failed'

    } finally {

        loading.value = false
    }
}
</script>