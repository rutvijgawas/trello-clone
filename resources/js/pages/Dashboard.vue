<template>

    <DashboardLayout>

        <div>

            <h1 class="text-3xl font-bold mb-6">
                Dashboard
            </h1>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">

                    <h3 class="text-gray-400 mb-2">
                        Total Boards
                    </h3>

                    <p class="text-3xl font-bold">
                        12
                    </p>

                </div>

                <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">

                    <h3 class="text-gray-400 mb-2">
                        Active Tasks
                    </h3>

                    <p class="text-3xl font-bold">
                        48
                    </p>

                </div>

                <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800">

                    <h3 class="text-gray-400 mb-2">
                        Team Members
                    </h3>

                    <p class="text-3xl font-bold">
                        8
                    </p>

                </div>

            </div>

        </div>

    </DashboardLayout>

</template>

<script setup>
import DashboardLayout from '../layouts/DashboardLayout.vue'
</script>