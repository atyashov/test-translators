<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const items = ref([]);
const loading = ref(true);
const error = ref(null);

const fetchItems = async () => {
  try {
    const response = await axios.get('http://localhost:20080/translators/table'); // Пример API
    items.value = response.data;
  } catch (err) {
    error.value = 'Ошибка при загрузке данных: ' + err.message;
  } finally {
    loading.value = false;
  }
};

onMounted(fetchItems);
</script>

<template>
  <div>
    <h1>Переводчики</h1>
    <div v-if="loading">Загрузка...</div>
    <div v-else-if="error">{{ error }}</div>
    <div  v-else class="items">
        <div v-for="item in items" :key="item.id" class="item">
          <div class="row">
            <strong>Имя: </strong>{{ item.name }}
          </div>
          <div class="row">
            <strong>Контакт: </strong>{{ item.contact }}
          </div>
          <div class="row">
            <strong>Работает по выходным?: </strong>{{ item.is_weekend_worker ? "Да" : "Нет" }}
          </div>
          <div class="row">
            <strong>Свободен?: </strong>{{ item.isBusy ? "Нет" : "Да" }}
          </div>
        </div>
    </div>
  </div>
</template>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
.items {
  display: flex;
  flex-flow: row wrap;
}
.items .item {
  display: flex;
  flex-direction: column;
  box-shadow: 0 0 4px #a8a3a3;
  width: calc(25% - 10px);
  margin: 5px;
  padding: 10px;
  border-radius: 4px;
}
.items .item .row {
  padding: 5px;
  border-bottom: 1px solid #a8a3a3;
}
</style>
