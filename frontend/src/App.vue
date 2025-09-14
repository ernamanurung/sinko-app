<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import Navigation from './components/Navigation.vue'

const route = useRoute()

const showNavigation = computed(() => {
  return route.path !== '/login'
})
</script>

<template>
  <div class="app">
    <Navigation v-if="showNavigation" />
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<style scoped>
.app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f8f9fa;
}

.main-content {
  flex: 1;
  background: transparent;
}
</style>
