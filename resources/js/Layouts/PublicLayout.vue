<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import PwaInstallButton from '@/Components/PwaInstallButton.vue';
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-4">
                        <Link href="/" class="flex items-center gap-2">
                            <ApplicationLogo class="block h-8 w-auto fill-current text-gray-800" />
                            <span class="font-semibold text-gray-800">Lembar Kerja</span>
                        </Link>
                        <Link
                            :href="route('public.tasks.index')"
                            class="text-sm font-medium text-gray-600 hover:text-gray-900"
                        >
                            Daftar Tugas Publik
                        </Link>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <PwaInstallButton />
                        <Link :href="route('login')" class="font-medium text-indigo-600 hover:text-indigo-800">
                            Masuk
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <header v-if="$slots.header" class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>
