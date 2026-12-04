<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import FlashBanner from '@/Components/FlashBanner.vue';
import PwaInstallButton from '@/Components/PwaInstallButton.vue';

const showingNavigationDropdown = ref(false);
const mobileManajemenOpen = ref(false);

const page = usePage();
const user = computed(() => page.props.auth?.user);
const bookmarks = computed(() => page.props.bookmarks || []);

const isCurrent = (pattern) => {
    try {
        return route().current(pattern);
    } catch {
        return false;
    }
};
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <Link :href="route('dashboard')">
                                <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800" />
                            </Link>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                            <NavLink :href="route('dashboard')" :active="isCurrent('dashboard')">
                                Dashboard
                            </NavLink>

                            <!-- Tugas Dropdown -->
                            <div class="hidden sm:flex sm:items-center sm:ms-6">
                                <Dropdown align="left" width="48">
                                    <template #trigger>
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                        >
                                            <span>Tugas</span>
                                            <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </template>

                                    <template #content>
                                        <template v-if="bookmarks.length > 0">
                                            <div class="border-t border-gray-100 my-1"></div>
                                            <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">
                                                Filter Tersimpan
                                            </div>
                                            <DropdownLink
                                                v-for="bookmark in bookmarks"
                                                :key="bookmark.id"
                                                :href="route('tasks.index', bookmark.filters || {})"
                                            >
                                                {{ bookmark.name }}
                                            </DropdownLink>
                                            <div class="border-t border-gray-100 my-1"></div>
                                        </template>

                                        <DropdownLink :href="route('tasks.index', { filter_mytask: 1 })">
                                            Tugas Saya
                                        </DropdownLink>
                                        <DropdownLink :href="route('tasks.index')">
                                            Tugas Semua
                                        </DropdownLink>
                                        <DropdownLink :href="route('todos.index')">
                                            ToDo List
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>

                            <!-- TimeSheet Dropdown -->
                            <div class="hidden sm:flex sm:items-center sm:ms-6">
                                <Dropdown align="left" width="48">
                                    <template #trigger>
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                        >
                                            <span>TimeSheet</span>
                                            <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </template>

                                    <template #content>
                                        <DropdownLink :href="route('timesheets.mine')">
                                            Timesheet Saya
                                        </DropdownLink>
                                        <DropdownLink :href="route('timesheets.index')">
                                            Timesheet Karyawan
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>

                            <NavLink :href="route('karyawans')" :active="isCurrent('karyawans*')">
                                Karyawan
                            </NavLink>

                            <!-- Manajemen Dropdown -->
                            <div class="hidden sm:flex sm:items-center sm:ms-6">
                                <Dropdown align="left" width="48">
                                    <template #trigger>
                                        <button
                                            type="button"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                        >
                                            <span>Manajemen</span>
                                            <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </template>

                                    <template #content>
                                        <DropdownLink :href="route('masterapps.index')">
                                            Aplikasi
                                        </DropdownLink>
                                        <DropdownLink :href="route('head-statuses.index')">
                                            Head Taks
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>

                            <NavLink :href="route('activity-logs.index')" :active="isCurrent('activity-logs.index')">
                                Activity Log
                            </NavLink>
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:gap-3 sm:ms-6" v-if="user">
                        <PwaInstallButton />
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                >
                                    <span>{{ user.name }}</span>
                                    <svg class="ms-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </template>

                            <template #content>
                                <DropdownLink :href="route('profile.edit')">
                                    Profile
                                </DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">
                                    Log Out
                                </DropdownLink>
                            </template>
                        </Dropdown>
                    </div>

                    <!-- Hamburger -->
                    <div class="-me-2 flex items-center sm:hidden">
                        <button
                            type="button"
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <ResponsiveNavLink :href="route('dashboard')" :active="isCurrent('dashboard')">
                        Dashboard
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('tasks.index')" :active="isCurrent('tasks.*')">
                        Tugas
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('todos.index')" :active="isCurrent('todos.index')">
                        ToDo List
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('timesheets.mine')" :active="isCurrent('timesheets.mine')">
                        Timesheet Saya
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('timesheets.index')" :active="isCurrent('timesheets.index')">
                        Timesheet Karyawan
                    </ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('karyawans')" :active="isCurrent('karyawans*')">
                        Karyawan
                    </ResponsiveNavLink>

                    <ResponsiveNavLink @click="mobileManajemenOpen = !mobileManajemenOpen">
                        <div class="flex items-center justify-between">
                            <span>Manajemen</span>
                            <svg
                                class="fill-current h-4 w-4 transform transition-transform duration-200"
                                :class="{ 'rotate-180': mobileManajemenOpen }"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                            >
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </ResponsiveNavLink>
                    <div v-show="mobileManajemenOpen" class="ml-4 space-y-1">
                        <ResponsiveNavLink :href="route('masterapps.index')">
                            Aplikasi
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('head-statuses.index')">
                            Head Taks
                        </ResponsiveNavLink>
                    </div>

                    <ResponsiveNavLink :href="route('activity-logs.index')" :active="isCurrent('activity-logs.index')">
                        Activity Log
                    </ResponsiveNavLink>
                </div>

                <!-- Responsive Settings Options -->
                <div v-if="user" class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">{{ user.name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ user.email }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <ResponsiveNavLink :href="route('profile.edit')">
                            Profile
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">
                            Log Out
                        </ResponsiveNavLink>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <header v-if="$slots.header" class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Flash Banner -->
        <FlashBanner />

        <!-- Page Content -->
        <main>
            <slot />
        </main>
    </div>
</template>
