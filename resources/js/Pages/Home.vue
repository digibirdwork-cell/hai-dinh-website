<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <!-- Hero Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
      <div class="text-center">
        <h1 class="text-5xl sm:text-6xl font-serif font-light text-slate-900 mb-6">
          Hải Đình
        </h1>
        <p class="text-xl text-slate-600 font-light mb-8 max-w-2xl mx-auto">
          Một không gian yên tĩnh để chia sẻ những suy tư qua chữ viết. Nhật ký, tản văn, review, và những câu chuyện ngắn.
        </p>
        <blockquote class="text-lg text-slate-700 italic font-light border-l-4 border-blue-200 pl-6 py-4 my-8 max-w-xl mx-auto">
          "Viết là cách để tìm thấy bản thân trong những từ ngữ"
        </blockquote>
      </div>
    </section>

    <!-- Latest Posts Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
      <h2 class="text-4xl font-serif font-light text-slate-900 mb-12">Bài viết mới nhất</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div v-for="post in latestPosts" :key="post.id" class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
          <div v-if="post.cover_image" class="h-48 bg-slate-200 overflow-hidden">
            <img :src="post.cover_image" :alt="post.title" class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <p class="text-sm text-blue-600 font-medium mb-2">{{ post.category.name }}</p>
            <h3 class="text-2xl font-serif font-light text-slate-900 mb-3">{{ post.title }}</h3>
            <p class="text-slate-600 text-sm mb-4 line-clamp-3">{{ post.excerpt }}</p>
            <router-link :to="`/blog/${post.slug}`" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
              Đọc tiếp →
            </router-link>
          </div>
        </div>
      </div>
      <div class="text-center mt-12">
        <router-link to="/blog" class="inline-block px-8 py-3 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition-colors">
          Xem tất cả bài viết
        </router-link>
      </div>
    </section>

    <!-- Featured Books Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto bg-slate-50 rounded-lg">
      <h2 class="text-4xl font-serif font-light text-slate-900 mb-12">Những cuốn sách nổi bật</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div v-for="book in featuredBooks" :key="book.id" class="flex gap-6">
          <div v-if="book.cover_image" class="w-32 h-48 bg-slate-300 rounded-lg overflow-hidden flex-shrink-0">
            <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
          </div>
          <div class="flex-1">
            <h3 class="text-2xl font-serif font-light text-slate-900 mb-2">{{ book.title }}</h3>
            <p class="text-slate-600 text-sm mb-4">{{ book.publisher }}</p>
            <p class="text-slate-700 text-sm mb-4 line-clamp-3">{{ book.description }}</p>
            <div class="flex gap-4">
              <a v-if="book.purchase_link" :href="book.purchase_link" target="_blank" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                Mua sách
              </a>
              <a v-if="book.ebook_link" :href="book.ebook_link" target="_blank" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                E-book
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-12">
        <router-link to="/books" class="inline-block px-8 py-3 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition-colors">
          Xem tất cả sách
        </router-link>
      </div>
    </section>

    <!-- Coffee Support Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
      <div class="text-center">
        <h2 class="text-4xl font-serif font-light text-slate-900 mb-6">Tách cà phê nhỏ</h2>
        <p class="text-slate-600 mb-8 max-w-2xl mx-auto">
          Nếu bạn thích những gì tôi viết, hãy ủng hộ tôi bằng một tách cà phê. Điều này giúp tôi tiếp tục sáng tạo.
        </p>
        <button class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
          Ủng hộ tôi
        </button>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const latestPosts = ref([]);
const featuredBooks = ref([]);

onMounted(async () => {
  try {
    const postsResponse = await axios.get('/api/v1/posts/latest');
    latestPosts.value = postsResponse.data;

    const booksResponse = await axios.get('/api/v1/books/featured');
    featuredBooks.value = booksResponse.data;
  } catch (error) {
    console.error('Error fetching data:', error);
  }
});
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
