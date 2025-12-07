<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
      <h1 class="text-5xl font-serif font-light text-slate-900 mb-12">Blog</h1>

      <!-- Search and Filter -->
      <div class="mb-12 space-y-6">
        <!-- Search -->
        <div>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Tìm kiếm bài viết..."
            class="w-full px-6 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          >
        </div>

        <!-- Categories -->
        <div class="flex flex-wrap gap-3">
          <button
            @click="selectedCategory = null"
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium transition-colors',
              selectedCategory === null
                ? 'bg-slate-900 text-white'
                : 'bg-slate-200 text-slate-900 hover:bg-slate-300'
            ]"
          >
            Tất cả
          </button>
          <button
            v-for="category in categories"
            :key="category.id"
            @click="selectedCategory = category.slug; fetchPosts()"
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium transition-colors',
              selectedCategory === category.slug
                ? 'bg-slate-900 text-white'
                : 'bg-slate-200 text-slate-900 hover:bg-slate-300'
            ]"
          >
            {{ category.name }}
          </button>
        </div>
      </div>

      <!-- Posts Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        <div v-for="post in posts" :key="post.id" class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
          <div v-if="post.cover_image" class="h-48 bg-slate-200 overflow-hidden">
            <img :src="post.cover_image" :alt="post.title" class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <p class="text-sm text-blue-600 font-medium mb-2">{{ post.category.name }}</p>
            <p class="text-xs text-slate-500 mb-3">{{ formatDate(post.published_at) }}</p>
            <h3 class="text-2xl font-serif font-light text-slate-900 mb-3">{{ post.title }}</h3>
            <p class="text-slate-600 text-sm mb-4 line-clamp-3">{{ post.excerpt }}</p>
            <router-link :to="`/blog/${post.slug}`" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
              Đọc tiếp →
            </router-link>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="posts.length === 0" class="text-center py-12">
        <p class="text-slate-600 text-lg">Không tìm thấy bài viết nào.</p>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="flex justify-center gap-2">
        <button
          v-for="page in pagination.last_page"
          :key="page"
          @click="currentPage = page; fetchPosts()"
          :class="[
            'px-4 py-2 rounded text-sm font-medium transition-colors',
            currentPage === page
              ? 'bg-slate-900 text-white'
              : 'bg-slate-200 text-slate-900 hover:bg-slate-300'
          ]"
        >
          {{ page }}
        </button>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const searchQuery = ref('');
const selectedCategory = ref(null);
const currentPage = ref(1);
const posts = ref([]);
const categories = ref([]);
const pagination = ref({ last_page: 1 });

const fetchPosts = async () => {
  try {
    const params = {
      page: currentPage.value,
      search: searchQuery.value || undefined,
      category_slug: selectedCategory.value || undefined,
    };

    const response = await axios.get('/api/v1/posts', { params });
    posts.value = response.data.data;
    pagination.value = {
      last_page: response.data.last_page,
      current_page: response.data.current_page,
    };
  } catch (error) {
    console.error('Error fetching posts:', error);
  }
};

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/v1/categories');
    categories.value = response.data;
  } catch (error) {
    console.error('Error fetching categories:', error);
  }
};

const handleSearch = () => {
  currentPage.value = 1;
  fetchPosts();
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

onMounted(() => {
  fetchCategories();
  fetchPosts();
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
