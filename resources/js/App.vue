<template>
  <div class="container">
    <h1>🏹 Охотник за Ссылками</h1>
    <p>Добро пожаловать в твой командный центр! Здесь ты можешь добавлять и отслеживать все ссылки твоего королевства.</p>
    
    <LinkForm />
    <hr>
    <LinkList />
  </div>
</template>

<script setup>
import LinkForm from './components/LinkForm.vue';
import LinkList from './components/LinkList.vue';
</script>

<style>
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  font-family: system-ui, -apple-system, sans-serif;
}

h1 {
  color: #2c3e50;
  border-bottom: 3px solid #3498db;
  padding-bottom: 10px;
}
</style>