<template>

    <DashboardLayout>

        <div class="flex justify-between items-center mb-8">

            <div>
                <h1 class="text-3xl font-bold">
                    Boards
                </h1>

                <p class="text-gray-400 mt-1">
                    Manage your project boards
                </p>
            </div>

            <button
                @click="showModal = true"
                class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-xl"
            >
                Create Board
            </button>

        </div>

        <!-- Loading -->
        <div
            v-if="loading"
            class="text-gray-400"
        >
            Loading boards...
        </div>

        <!-- Empty State -->
        <div
            v-else-if="boards.length === 0"
            class="bg-gray-900 border border-gray-800 rounded-2xl p-10 text-center"
        >

            <h3 class="text-xl font-semibold mb-2">
                No Boards Yet
            </h3>

            <p class="text-gray-400">
                Create your first board to start managing tasks.
            </p>

        </div>

        <!-- Boards -->
        <div
            v-else
            class="grid grid-cols-1 md:grid-cols-3 gap-6"
        >

            <router-link
                v-for="board in boards"
                :key="board.id"
                :to="`/boards/${board.id}`"
                class="bg-gray-900 border border-gray-800 rounded-2xl p-6 hover:border-blue-500 transition"
            >

                <div class="flex justify-between items-start">

                    <div>

                        <h3 class="text-xl font-semibold mb-2">
                            {{ board.title }}
                        </h3>

                        <p class="text-gray-400 text-sm">
                            {{ board.description || 'No description' }}
                        </p>

                    </div>

                    <button
                        @click="deleteBoard(board.id)"
                        class="text-red-400 hover:text-red-300"
                    >
                        Delete
                    </button>

                </div>

            </router-link>

        </div>

        <!-- Modal -->
        <div
            v-if="showModal"
            class="fixed inset-0 bg-black/50 flex items-center justify-center"
        >

            <div class="bg-gray-900 p-6 rounded-2xl w-full max-w-md">

                <h2 class="text-2xl font-bold mb-6">
                    Create Board
                </h2>

                <form
                    @submit.prevent="createBoard"
                    class="space-y-5"
                >

                    <div>

                        <label class="block mb-2 text-sm">
                            Title
                        </label>

                        <input
                            v-model="form.title"
                            type="text"
                            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
                        >

                    </div>

                    <div>

                        <label class="block mb-2 text-sm">
                            Description
                        </label>

                        <textarea
                            v-model="form.description"
                            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
                        ></textarea>

                    </div>

                    <div class="flex justify-end gap-3">

                        <button
                            type="button"
                            @click="showModal = false"
                            class="px-4 py-2 bg-gray-700 rounded-xl"
                        >
                            Cancel
                        </button>

                        <button
                            class="px-5 py-2 bg-blue-600 rounded-xl"
                        >
                            Create
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </DashboardLayout>

</template>

<script setup>
import { onMounted, ref } from 'vue'

import DashboardLayout from '../layouts/DashboardLayout.vue'
import api from '../services/api'

const boards = ref([])

const loading = ref(true)

const showModal = ref(false)

const form = ref({
    title: '',
    description: '',
})

const fetchBoards = async () => {

    try {

        const response = await api.get('/boards')

        boards.value = response.data

    } catch (error) {

        console.log(error)

    } finally {

        loading.value = false
    }
}

const createBoard = async () => {

    try {

        const response = await api.post('/boards', form.value)

        boards.value.unshift(response.data)

        showModal.value = false

        form.value = {
            title: '',
            description: '',
        }

    } catch (error) {

        console.log(error)
    }
}

const deleteBoard = async (id) => {

    try {

        await api.delete(`/boards/${id}`)

        boards.value = boards.value.filter(board => board.id !== id)

    } catch (error) {

        console.log(error)
    }
}

onMounted(() => {
    fetchBoards()
})
</script>