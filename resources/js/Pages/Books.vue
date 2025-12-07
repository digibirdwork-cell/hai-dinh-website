<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
      <h1 class="text-5xl font-serif font-light text-slate-900 mb-12">Những cuốn sách của tôi</h1>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div v-for="book in books" :key="book.id" class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
          <!-- Book Cover -->
          <div v-if="book.cover_image" class="h-64 bg-slate-200 overflow-hidden">
            <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
          </div>
          <div v-else class="h-64 bg-gradient-to-br from-slate-300 to-slate-400 flex items-center justify-center">
            <span class="text-slate-600 text-center px-4">Không có hình ảnh</span>
          </div>

          <!-- Book Info -->
          <div class="p-6">
            <h3 class="text-2xl font-serif font-light text-slate-900 mb-2">{{ book.title }}</h3>
            <p class="text-sm text-slate-600 mb-4">{{ book.publisher }}</p>
            <p class="text-slate-700 text-sm mb-6 line-clamp-4">{{ book.description }}</p>

            <!-- Links -->
            <div class="flex gap-3 flex-wrap">
              <a
                v-if="book.purchase_link"
                :href="book.purchase_link"
                target="_blank"
                rel="noopener noreferrer"
                class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-sm font-medium"
              >
                Mua sách
              </a>
              <a
                v-if="book.ebook_link"
                :href="book.ebook_link"
                target="_blank"
                rel="noopener noreferrer"
                class="flex-1 text-center px-4 py-2 bg-slate-200 text-slate-900 rounded hover:bg-slate-300 transition-colors text-sm font-medium"
              >
                E-book
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="books.length === 0" class="text-center py-12">
        <p class="text-slate-600 text-lg">Chưa có sách nào được xuất bản.</p>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const books = ref([]);

const fetchBooks = async () => {
  try {
    const response = await axios.get('/api/v1/books');
    books.value = response.data;
  } catch (error) {
    console.error('Error fetching books:', error);
  }
};

onMounted(() => {
  fetchBooks();
});
</script>

<style scoped>
.line-clamp-4 {
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
