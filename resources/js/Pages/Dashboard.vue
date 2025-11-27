<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Bar } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

const props = defineProps({
    stats: Object
});

const chartData = {
    labels: props.stats.rioni_labels || [],
    datasets: [{ 
        data: props.stats.famiglie_count || [], 
        label: 'Famiglie per Rione', 
        backgroundColor: '#3b82f6' 
    }]
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Statistiche Territoriali</h3>
                    <div class="h-64" v-if="props.stats.rioni_labels && props.stats.rioni_labels.length > 0">
                        <Bar :data="chartData" :options="chartOptions" />
                    </div>
                    <div v-else class="text-gray-500">
                        Nessun dato disponibile per i grafici.
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
