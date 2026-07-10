<template>

    <header class="h-20 border-b border-gray-800 bg-gray-900 flex items-center justify-between px-6">

        <!-- Left -->
        <div>

            <h2 class="text-xl font-semibold">
                Workspace
            </h2>

        </div>

        <!-- Right -->
        <div class="flex items-center gap-4">

            <div class="text-sm text-gray-400">
                Welcome Back
            </div>

            <!-- Avatar -->
            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold">
                R
            </div>

            <!-- Logout -->
            <button
                @click="logout"
                class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-sm"
            >
                Logout
            </button>

        </div>

    </header>

</template>

<script setup>
import { useRouter } from 'vue-router'
import api from '../services/api'

const router = useRouter()

const logout = async () => {

    try {

        await api.post('/logout')

    } catch (error) {

        console.log(error)
    }

    localStorage.removeItem('token')

    router.push('/login')
}
</script>