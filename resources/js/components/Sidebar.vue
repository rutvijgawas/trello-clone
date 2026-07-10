<template>

    <aside class="w-72 bg-gray-900 border-r border-gray-800 flex flex-col">

        <!-- Logo -->
        <div class="p-6 border-b border-gray-800">

            <h1 class="text-2xl font-bold text-blue-500">
                Trello Clone
            </h1>

        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2">

            <router-link
                to="/dashboard"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 transition"
                active-class="bg-blue-600"
            >
                Dashboard
            </router-link>

            <router-link
                to="/boards"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-800 transition"
                active-class="bg-blue-600"
            >
                Boards
            </router-link>

        </nav>

    </aside>

</template>