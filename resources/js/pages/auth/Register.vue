<template>

    <AuthLayout>

        <div class="w-full max-w-md">

            <h2 class="text-3xl font-bold mb-2">
                Create Account
            </h2>

            <p class="text-gray-400 mb-8">
                Register to get started
            </p>

            <form     @submit.prevent="register" class="space-y-5">

                <div>
                    <label class="block mb-2 text-sm text-gray-300">
                        Name
                    </label>

                    <input
                    v-model="form.name"
                        type="text"
                        class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter name"
                    >
                </div>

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
                    {{ loading ? 'Creating Account...' : 'Register' }}
                </button>

            </form>

            <p class="mt-6 text-gray-400 text-sm">
                Already have an account?

                <router-link
                    to="/login"
                    class="text-blue-400 hover:text-blue-300"
                >
                    Login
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
    name: '',
    email: '',
    password: '',
})

const loading = ref(false)

const errorMessage = ref('')

const register = async () => {

    loading.value = true

    errorMessage.value = ''

    try {

        const response = await api.post('/register', form.value)

        localStorage.setItem('token', response.data.token)

        router.push('/dashboard')

    } catch (error) {

        errorMessage.value = error.response?.data?.message || 'Registration failed'

    } finally {

        loading.value = false
    }
}
</script>