<template>
    <div class="min-h-screen flex bg-gray-950 text-white">

        <!-- Left Section -->
        <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-blue-600 to-indigo-800 items-center justify-center p-10">

            <div>
                <h1 class="text-5xl font-bold mb-6">
                    Trello Clone
                </h1>

                <p class="text-lg text-blue-100 leading-relaxed">
                    Manage your projects, tasks and teams with a modern productivity platform.
                </p>
            </div>

        </div>

        <!-- Right Section -->
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-900 p-8">

            <slot />

        </div>

    </div>
</template>