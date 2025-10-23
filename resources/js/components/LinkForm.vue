<template>
  <div class="form-container">
    <h2>📝 Добавить новую ссылку</h2>
    <form @submit.prevent="submitForm" class="link-form">
      <div class="form-group">
        <input v-model="form.donor_domain" placeholder="Домен донора (например: github.com)" required>
      </div>
      
      <div class="form-group">
        <input v-model="form.donor_url" placeholder="URL донора (полная ссылка)" required>
      </div>
      
      <div class="form-group">
        <input v-model="form.target_url" placeholder="Целевая страница (куда ведёт ссылка)" required>
      </div>
      
      <div class="form-group">
        <input v-model="form.anchor" placeholder="Анкор (текст ссылки)" required>
      </div>
      
      <div class="form-group">
        <select v-model="form.rel" required>
          <option value="follow">follow (друг)</option>
          <option value="nofollow">nofollow (нейтральный)</option>
          <option value="sponsored">sponsored (продажный)</option>
          <option value="ugc">ugc (пользовательский)</option>
        </select>
      </div>
      
      <div class="form-group">
        <input v-model="form.note" placeholder="Комментарий (необязательно)">
      </div>
      
      <button type="submit" class="btn-primary">➕ Добавить ссылку</button>
    </form>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const form = ref({
  donor_domain: '',
  donor_url: '',
  target_url: '',
  anchor: '',
  rel: 'follow',
  note: ''
});

async function submitForm() {
  try {
    const response = await fetch('/api/links', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(form.value)
    });

    if (response.ok) {
      form.value = {
        donor_domain: '',
        donor_url: '',
        target_url: '',
        anchor: '',
        rel: 'follow',
        note: ''
      };
      
      window.dispatchEvent(new CustomEvent('links:refresh'));
      alert('✅ Ссылка успешно добавлена!');
    } else {
      alert('❌ Ошибка при добавлении ссылки');
    }
  } catch (error) {
    alert('❌ Ошибка сети: ' + error.message);
  }
}
</script>

<style scoped>
.form-container {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 30px;
}

.link-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.form-group input, .form-group select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 16px;
}

.btn-primary {
  background: #3498db;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
}

.btn-primary:hover {
  background: #2980b9;
}
</style>