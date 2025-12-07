<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
      <h1 class="text-5xl font-serif font-light text-slate-900 mb-12">Liên hệ</h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Contact Form -->
        <div>
          <h2 class="text-2xl font-serif font-light text-slate-900 mb-6">Gửi tin nhắn</h2>
          <form @submit.prevent="submitForm" class="space-y-6">
            <div>
              <label for="name" class="block text-sm font-medium text-slate-900 mb-2">Họ tên</label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Nhập tên của bạn"
              >
              <p v-if="errors.name" class="text-red-600 text-sm mt-1">{{ errors.name[0] }}</p>
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-slate-900 mb-2">Email</label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                required
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Nhập email của bạn"
              >
              <p v-if="errors.email" class="text-red-600 text-sm mt-1">{{ errors.email[0] }}</p>
            </div>

            <div>
              <label for="content" class="block text-sm font-medium text-slate-900 mb-2">Nội dung</label>
              <textarea
                id="content"
                v-model="form.content"
                required
                rows="6"
                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Nhập nội dung tin nhắn của bạn"
              ></textarea>
              <p v-if="errors.content" class="text-red-600 text-sm mt-1">{{ errors.content[0] }}</p>
            </div>

            <button
              type="submit"
              :disabled="isSubmitting"
              class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:bg-slate-400 font-medium"
            >
              {{ isSubmitting ? 'Đang gửi...' : 'Gửi tin nhắn' }}
            </button>

            <div v-if="successMessage" class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
              {{ successMessage }}
            </div>
          </form>
        </div>

        <!-- Contact Info -->
        <div>
          <h2 class="text-2xl font-serif font-light text-slate-900 mb-6">Thông tin liên hệ</h2>
          <div class="space-y-8">
            <div>
              <h3 class="text-lg font-medium text-slate-900 mb-2">Email</h3>
              <p class="text-slate-600">
                <a href="mailto:contact@haidinh.local" class="text-blue-600 hover:text-blue-700">
                  contact@haidinh.local
                </a>
              </p>
            </div>

            <div>
              <h3 class="text-lg font-medium text-slate-900 mb-2">Hợp tác & Bản quyền</h3>
              <p class="text-slate-600 mb-3">
                Nếu bạn quan tâm đến hợp tác, xuất bản, hoặc có các câu hỏi về bản quyền, 
                vui lòng liên hệ qua email hoặc biểu mẫu liên hệ bên cạnh.
              </p>
            </div>

            <div>
              <h3 class="text-lg font-medium text-slate-900 mb-2">Tách cà phê nhỏ</h3>
              <p class="text-slate-600 mb-3">
                Nếu bạn thích những gì tôi viết, hãy ủng hộ tôi bằng một tách cà phê. 
                Điều này giúp tôi tiếp tục sáng tạo.
              </p>
              <button class="px-6 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition-colors">
                Ủng hộ tôi
              </button>
            </div>

            <div class="border-t border-slate-200 pt-8">
              <h3 class="text-lg font-medium text-slate-900 mb-2">Thông báo bản quyền</h3>
              <p class="text-slate-600 text-sm">
                Tất cả nội dung trên website này, bao gồm bài viết, hình ảnh, và các tài liệu khác, 
                đều được bảo vệ bởi luật bản quyền. Vui lòng không sao chép hoặc sử dụng mà không có sự cho phép.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const form = ref({
  name: '',
  email: '',
  content: '',
});

const errors = ref({});
const isSubmitting = ref(false);
const successMessage = ref('');

const submitForm = async () => {
  isSubmitting.value = true;
  errors.value = {};
  successMessage.value = '';

  try {
    await axios.post('/api/v1/contact', form.value);
    successMessage.value = 'Cảm ơn bạn! Tin nhắn của bạn đã được gửi thành công.';
    form.value = { name: '', email: '', content: '' };
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors;
    } else {
      console.error('Error submitting form:', error);
    }
  } finally {
    isSubmitting.value = false;
  }
};
</script>

<style scoped>
</style>
