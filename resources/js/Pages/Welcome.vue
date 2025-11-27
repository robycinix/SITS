<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Welcome" />
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
        <h1 class="text-4xl font-bold text-blue-600 mb-8">S.I.T.S.</h1>
        <p class="text-xl text-gray-600 mb-8">Sistema Informativo Territoriale Sociale</p>
        
        <div v-if="canLogin" class="space-x-4">
            <Link :href="route('login')" class="text-gray-700 underline">Log in</Link>
            <Link v-if="canRegister" :href="route('register')" class="text-gray-700 underline">Register</Link>
        </div>
    </div>
</template>
