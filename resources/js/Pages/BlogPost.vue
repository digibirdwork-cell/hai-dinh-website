<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <section v-if="post" class="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
      <!-- Back Link -->
      <router-link to="/blog" class="text-blue-600 hover:text-blue-700 text-sm font-medium mb-8 inline-block">
        ← Quay lại Blog
      </router-link>

      <!-- Post Header -->
      <div class="mb-12">
        <p class="text-sm text-blue-600 font-medium mb-3">{{ post.category.name }}</p>
        <h1 class="text-5xl font-serif font-light text-slate-900 mb-4">{{ post.title }}</h1>
        <p class="text-slate-600 text-sm">{{ formatDate(post.published_at) }}</p>
      </div>

      <!-- Cover Image -->
      <div v-if="post.cover_image" class="mb-12 rounded-lg overflow-hidden">
        <img :src="post.cover_image" :alt="post.title" class="w-full h-auto">
      </div>

      <!-- Content -->
      <div class="prose prose-sm max-w-none mb-12">
        <div v-html="parseContent(post.content)" class="text-slate-700 leading-relaxed"></div>
      </div>

      <!-- Author Info -->
      <div class="border-t border-slate-200 pt-8 mt-12">
        <h3 class="text-xl font-serif font-light text-slate-900 mb-4">Về tác giả</h3>
        <p class="text-slate-700 mb-4">
          Hải Đình là một tác giả, nhà viết lách với niềm đam mê sâu sắc đối với những câu chuyện và suy tư về cuộc sống.
        </p>
        <router-link to="/about" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
          Tìm hiểu thêm →
        </router-link>
      </div>

      <!-- Related Posts -->
      <div v-if="relatedPosts.length > 0" class="mt-16 pt-12 border-t border-slate-200">
        <h3 class="text-2xl font-serif font-light text-slate-900 mb-8">Bài viết liên quan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div v-for="relatedPost in relatedPosts" :key="relatedPost.id" class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
            <div class="p-6">
              <p class="text-sm text-blue-600 font-medium mb-2">{{ relatedPost.category.name }}</p>
              <h4 class="text-xl font-serif font-light text-slate-900 mb-3">{{ relatedPost.title }}</h4>
              <p class="text-slate-600 text-sm mb-4 line-clamp-2">{{ relatedPost.excerpt }}</p>
              <router-link :to="`/blog/${relatedPost.slug}`" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                Đọc tiếp →
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Loading State -->
    <div v-else class="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
      <p class="text-center text-slate-600">Đang tải...</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

import axios from 'axios';

const props = defineProps({
  slug: String,
});

const post = ref(null);
const relatedPosts = ref([]);

const fetchPost = async () => {
  try {
    const response = await axios.get(`/api/v1/posts/${props.slug}`);
    post.value = response.data;

    // Fetch related posts from the same category
    if (post.value.category_id) {
      const relatedResponse = await axios.get('/api/v1/posts', {
        params: {
          category_slug: post.value.category.slug,
          limit: 2,
        },
      });
      relatedPosts.value = relatedResponse.data.data.filter(p => p.id !== post.value.id).slice(0, 2);
    }
  } catch (error) {
    console.error('Error fetching post:', error);
  }
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const parseContent = (content) => {
  // Simple markdown-like parsing (in production, use a proper markdown parser)
  return content
    .replace(/\n\n/g, '</p><p>')
    .replace(/^/, '<p>')
    .replace(/$/, '</p>');
};

onMounted(() => {
  fetchPost();
});
</script>

<style scoped>
.prose {
  color: #475569;
}

.prose p {
  margin-bottom: 1.5rem;
  line-height: 1.8;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
