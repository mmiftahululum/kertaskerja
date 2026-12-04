<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const deferredPrompt = ref(null);
const canInstall = ref(false);

const onBeforeInstallPrompt = (e) => {
    e.preventDefault();
    deferredPrompt.value = e;
    canInstall.value = true;
};

const onAppInstalled = () => {
    canInstall.value = false;
    deferredPrompt.value = null;
};

onMounted(() => {
    if (window.__pwaDeferredPrompt) {
        deferredPrompt.value = window.__pwaDeferredPrompt;
        canInstall.value = true;
    }
    window.addEventListener('beforeinstallprompt', onBeforeInstallPrompt);
    window.addEventListener('appinstalled', onAppInstalled);
});

onUnmounted(() => {
    window.removeEventListener('beforeinstallprompt', onBeforeInstallPrompt);
    window.removeEventListener('appinstalled', onAppInstalled);
});

const install = async () => {
    if (!deferredPrompt.value) return;
    deferredPrompt.value.prompt();
    await deferredPrompt.value.userChoice;
    deferredPrompt.value = null;
    window.__pwaDeferredPrompt = null;
    canInstall.value = false;
};
</script>

<template>
    <button
        v-if="canInstall"
        type="button"
        @click="install"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"
            />
        </svg>
        <span>Install App</span>
    </button>
</template>
