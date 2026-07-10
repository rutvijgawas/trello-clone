<template>

    <DashboardLayout>

        <div>

            <div class="flex justify-between items-center mb-8">

                <div>

                    <h1 class="text-3xl font-bold">
                        {{ board?.title }}
                    </h1>

                    <p class="text-gray-400 mt-1">
                        {{ board?.description }}
                    </p>

                </div>

            <button
                @click="showListModal = true"
                class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-xl"
            >
                Add List
            </button>

            </div>

            <!-- Lists -->
            <div class="flex gap-6 overflow-x-auto pb-4">

                <div
                    v-for="list in lists"
                    :key="list.id"
                    class="w-80 bg-gray-900 rounded-2xl border border-gray-800 p-4 flex-shrink-0"
                >

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">
                            {{ list.title }}
                        </h3>

                        <button
                            @click="deleteList(list.id)"
                            class="text-red-400 text-sm"
                        >
                            ×
                        </button>

                    </div>

                  <div class="space-y-3">
                        <div
                            v-for="task in list.tasks"
                            :key="task.id"
                            class="bg-gray-800 rounded-xl p-4 border border-gray-700"
                        >

                            <div class="flex justify-between items-start mb-2">

                                <h4 class="font-medium">
                                    {{ task.title }}
                                </h4>

                                <button
                                    @click="deleteTask(task.id, list.id)"
                                    class="text-red-400 text-sm"
                                >
                                    ×
                                </button>

                            </div>

                            <p
                                v-if="task.description"
                                class="text-gray-400 text-sm mb-3"
                            >
                                {{ task.description }}
                            </p>

                            <div class="flex justify-between items-center text-xs">

                                <span
                                    class="px-2 py-1 rounded-lg bg-blue-600"
                                >
                                    {{ task.priority }}
                                </span>

                                <span class="text-gray-500">
                                    {{ task.due_date || 'No date' }}
                                </span>

                            </div>

                        </div>

                    </div>
                    <div class="mt-4">
                        <button
                            type="button"
                            @click="openTaskModal(list.id)"
                            class="mt-4 w-full bg-gray-800 hover:bg-gray-700 rounded-xl py-2 text-sm"
                        >
                            + Add Task
                        </button>

                    </div>
                </div>

            </div>

        </div>

        <!-- Create List Modal -->
<div
    v-if="showListModal"
    class="fixed inset-0 bg-black/50 flex items-center justify-center"
>

    <div class="bg-gray-900 p-6 rounded-2xl w-full max-w-md border border-gray-800">

        <h2 class="text-2xl font-bold mb-6">
            Create List
        </h2>

        <form
            @submit.prevent="createList"
            class="space-y-5"
        >

            <div>

                <label class="block mb-2 text-sm">
                    List Title
                </label>

                <input
                    v-model="listForm.title"
                    type="text"
                    placeholder="Todo"
                    class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
                >

            </div>

            <div class="flex justify-end gap-3">

                            <button
                                type="button"
                                @click="showListModal = false"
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


            <Modal :show="showTaskModal">

    <h2 class="text-2xl font-bold mb-6">
        Create Task
    </h2>

    <form
        @submit.prevent="createTask"
        class="space-y-4"
    >

        <input
            v-model="taskForm.title"
            placeholder="Task title"
            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
        >

        <textarea
            v-model="taskForm.description"
            placeholder="Description"
            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
        ></textarea>

        <select
            v-model="taskForm.priority"
            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
        >
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <input
            type="date"
            v-model="taskForm.due_date"
            class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700"
        >

        <div class="flex justify-end gap-3">

            <button
                type="button"
                @click="showTaskModal = false"
                class="px-4 py-2 bg-gray-700 rounded-xl"
            >
                Cancel
            </button>

            <button
                class="px-5 py-2 bg-blue-600 rounded-xl"
            >
                Create Task
            </button>

        </div>

    </form>

</Modal>

    </DashboardLayout>

</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'


import DashboardLayout from '../layouts/DashboardLayout.vue'
import api from '../services/api'
import Modal from '../components/Modal.vue'

const route = useRoute()

const board = ref(null)

const lists = ref([])

const showListModal = ref(false)

const listForm = ref({
    title: '',
})

const fetchBoard = async () => {

    try {

        const response = await api.get(`/boards/${route.params.id}`)

        board.value = response.data.board

        lists.value = response.data.lists

    } catch (error) {

        console.log(error)
    }
}



const deleteTask = async (taskId, listId) => {

    try {

        await api.delete(`/tasks/${taskId}`)

        const list = lists.value.find(l => l.id === listId)

        list.tasks = list.tasks.filter(task => task.id !== taskId)

    } catch (error) {

        console.log(error)
    }
}

const createList = async () => {

    try {

        const response = await api.post('/lists', {
            board_id: board.value.id,
            title: listForm.value.title,
        })

        lists.value.push({
            ...response.data,
            tasks: [],
        })

        listForm.value.title = ''

        showListModal.value = false

    } catch (error) {

        console.log(error)
    }
}

const deleteList = async (id) => {

    try {

        await api.delete(`/lists/${id}`)

        lists.value = lists.value.filter(list => list.id !== id)

    } catch (error) {

        console.log(error)
    }
}

const showTaskModal = ref(false)

const selectedListId = ref(null)

const taskForm = ref({
    title: '',
    description: '',
    priority: 'medium',
    due_date: '',
})

const openTaskModal = (listId) => {
    selectedListId.value = listId
    showTaskModal.value = true
}


const createTask = async () => {

    try {

        const response = await api.post('/tasks', {
            board_list_id: selectedListId.value,
            ...taskForm.value,
        })

        const list = lists.value.find(
            l => l.id === selectedListId.value
        )

        if (list) {
            list.tasks ??= []
            list.tasks.push(response.data)
        }

        taskForm.value = {
            title: '',
            description: '',
            priority: 'medium',
            due_date: '',
        }

        showTaskModal.value = false

    } catch (error) {

        console.log(error)
    }
}

onMounted(() => {
    fetchBoard()
})
</script>
