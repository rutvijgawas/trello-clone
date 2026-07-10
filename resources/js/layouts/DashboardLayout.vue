<template>

    <div class="flex min-h-screen bg-gray-950 text-white">

        <!-- Sidebar -->
        <Sidebar />

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Navbar -->
            <Navbar />

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-y-auto">

                <slot />

            </main>

        </div>

    </div>

</template>

<script setup>
import Sidebar from '../components/Sidebar.vue'
import Navbar from '../components/Navbar.vue'
</script>