<template>
    <div
        v-if="show"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
    >
        <div
            class="bg-gray-900 border border-gray-800 rounded-2xl p-6 w-full max-w-lg"
        >
            <slot />
        </div>
    </div>
</template>

<script setup>
defineProps({
    show: Boolean,
})
</script>