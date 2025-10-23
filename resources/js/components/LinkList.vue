<template>
  <div class="list-container">
    <h2>🔍 Список ссылок</h2>
    
    <!-- Простые фильтры -->
    <div class="filters">
      <input 
        v-model="searchQuery" 
        @input="loadLinks" 
        placeholder="Поиск..." 
        class="search-input"
      >
      <button @click="loadLinks" class="btn-refresh">🔄 Обновить</button>
    </div>

    <!-- Статус загрузки -->
    <div v-if="loading" class="loading">🔄 Загрузка ссылок...</div>
    
    <!-- Пустой список -->
    <div v-else-if="links.length === 0" class="empty">
      📝 Ссылок пока нет. Добавь первую через форму выше!
    </div>

    <!-- Список ссылок -->
    <div v-else class="links-list">
      <div 
        v-for="link in links" 
        :key="link.id" 
        :class="['link-item', { suspicious: link.is_suspicious }]"
      >
        <div class="link-header">
          <span class="anchor">{{ link.anchor }}</span>
          <span :class="['rel-badge', link.rel]">
            {{ link.rel }}
          </span>
          <span v-if="link.is_suspicious" class="suspicious-badge">⚠️ ПОДОЗРИТЕЛЬНО</span>
        </div>
        
        <div class="link-details">
          <p><strong>Донор:</strong> {{ link.donor?.domain || 'Неизвестно' }}</p>
          <p><strong>URL донора:</strong> {{ link.donor_url }}</p>
          <p><strong>Целевая страница:</strong> {{ link.target_url }}</p>
          <p v-if="link.note"><strong>Комментарий:</strong> {{ link.note }}</p>
          <p class="link-date">Добавлено: {{ formatDate(link.created_at) }}</p>
        </div>
      </div>
    </div>

    <!-- Отладочная информация -->
    <div class="debug-info" v-if="links.length > 0">
      <small>Найдено ссылок: {{ links.length }}</small>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const links = ref([]);
const loading = ref(true);
const searchQuery = ref('');

// Функция для загрузки ссылок
async function loadLinks() {
  console.log('🔄 Загружаем ссылки...');
  loading.value = true;
  
  try {
    const params = new URLSearchParams();
    if (searchQuery.value) params.set('q', searchQuery.value);

    const response = await fetch(`/api/links?${params}`);
    console.log('📡 Ответ API:', response.status);
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const data = await response.json();
    console.log('📊 Данные:', data);
    
    // Обрабатываем пагинацию Laravel
    links.value = data.data || data;
    
  } catch (error) {
    console.error('❌ Ошибка загрузки:', error);
    alert('❌ Ошибка при загрузке ссылок: ' + error.message);
  } finally {
    loading.value = false;
  }
}

// Функция для форматирования даты
function formatDate(dateString) {
  return new Date(dateString).toLocaleString('ru-RU');
}

// Загружаем ссылки при загрузке компонента
onMounted(() => {
  console.log('🚀 Компонент загружен, начинаем загрузку данных...');
  loadLinks();
  
  // Слушаем событие обновления списка
  window.addEventListener('links:refresh', loadLinks);
});
</script>

<style scoped>
.list-container {
  margin-top: 30px;
}

.filters {
  background: white;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  display: flex;
  gap: 15px;
  align-items: center;
}

.search-input {
  flex: 1;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 5px;
  font-size: 16px;
}

.btn-refresh {
  background: #27ae60;
  color: white;
  padding: 10px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 14px;
}

.btn-refresh:hover {
  background: #219653;
}

.loading, .empty {
  text-align: center;
  padding: 40px;
  font-size: 18px;
  color: #666;
  background: white;
  border-radius: 10px;
}

.links-list {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.link-item {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  border-left: 5px solid #3498db;
}

.link-item.suspicious {
  border-left-color: #e74c3c;
  background: #fff5f5;
}

.link-header {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 15px;
  flex-wrap: wrap;
}

.anchor {
  font-weight: bold;
  font-size: 18px;
  color: #2c3e50;
}

.rel-badge {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: bold;
  text-transform: uppercase;
}

.rel-badge.follow { background: #d4edda; color: #155724; }
.rel-badge.nofollow { background: #e2e3e5; color: #383d41; }
.rel-badge.sponsored { background: #fff3cd; color: #856404; }
.rel-badge.ugc { background: #cce7ff; color: #004085; }

.suspicious-badge {
  background: #e74c3c;
  color: white;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: bold;
}

.link-details p {
  margin: 5px 0;
  color: #555;
}

.link-date {
  font-size: 12px;
  color: #888;
  margin-top: 10px !important;
}

.debug-info {
  margin-top: 10px;
  text-align: center;
  color: #888;
  font-size: 12px;
}
</style>