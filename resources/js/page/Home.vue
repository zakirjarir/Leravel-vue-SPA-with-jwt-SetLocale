<template>
    <div class="home">
        <h1>Welcome to Laravel Vue SPA</h1>
        <p>This is a single-page application built with Laravel 12 and Vue.js 3</p>

        <div class="mt-4">
            <button @click="fetchData" class="btn btn-primary">Fetch Data from API</button>

            <div v-if="data" class="mt-3">
                <h3>API Response:</h3>
                <pre>{{ data }}</pre>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const data = ref(null);

const fetchData = async () => {
    try {
        const response = await axios.get('/api/data');
        data.value = response.data;
    } catch (error) {
        console.error('Error fetching data:', error);
    }
};
</script>
