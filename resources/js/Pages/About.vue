<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white">
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
      <h1 class="text-5xl font-serif font-light text-slate-900 mb-12">Về tác giả</h1>

      <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed">
        <h2 class="text-3xl font-serif font-light text-slate-900 mt-8 mb-4">Hải Đình là ai?</h2>
        <p class="mb-6">
          Hải Đình là một tác giả, nhà viết lách với niềm đam mê sâu sắc đối với những câu chuyện và suy tư về cuộc sống. 
          Với bút danh này, tôi chia sẻ những nhật ký viết lách, tản văn, review sách, và những truyện ngắn đầy cảm xúc.
        </p>

        <h2 class="text-3xl font-serif font-light text-slate-900 mt-8 mb-4">Hành trình viết</h2>
        <p class="mb-6">
          Hành trình viết của tôi bắt đầu từ những suy tư nhỏ, những cảm xúc mà tôi muốn ghi lại. 
          Dần dần, viết trở thành một phần không thể thiếu trong cuộc sống của tôi - một cách để tìm hiểu bản thân, 
          để kết nối với những người có cùng chí hướng.
        </p>
        <p class="mb-6">
          Mỗi bài viết là một hành trình khám phá, một cách để lắng nghe tiếng nói bên trong. 
          Tôi tin rằng viết không chỉ là để chia sẻ, mà còn là để học hỏi từ những người đọc, 
          từ những phản hồi và suy tư mà các bạn gửi đến.
        </p>

        <h2 class="text-3xl font-serif font-light text-slate-900 mt-8 mb-4">Ý nghĩa của bút danh "Hải Đình"</h2>
        <p class="mb-6">
          Bút danh "Hải Đình" mang trong nó hai yếu tố tự nhiên mà tôi yêu thích: biển (Hải) và đỉnh (Đình). 
          Biển đại diện cho sự rộng lớn, vô tận, những sâu thẳm chưa được khám phá. 
          Đỉnh đại diện cho sự cao vọng, những mục tiêu mà chúng ta hướng tới.
        </p>
        <p class="mb-6">
          Kết hợp lại, "Hải Đình" là biểu tượng của một tâm hồn luôn tìm kiếm, luôn khao khát hiểu biết, 
          và luôn cố gắng để đạt tới những điều cao hơn. Đó cũng là tinh thần của tôi trong mỗi bài viết.
        </p>

        <h2 class="text-3xl font-serif font-light text-slate-900 mt-8 mb-4">Những cuốn sách đã xuất bản</h2>
        <p class="mb-6">
          Tôi đã xuất bản một số cuốn sách, mỗi cuốn là kết quả của những năm tháng suy tư, viết lại, 
          và hoàn thiện. Bạn có thể tìm thấy thông tin chi tiết về các cuốn sách này trong trang "Sách" của website.
        </p>
      </div>

      <div class="mt-16 p-8 bg-blue-50 rounded-lg border-l-4 border-blue-200">
        <h3 class="text-2xl font-serif font-light text-slate-900 mb-4">Liên hệ & Hợp tác</h3>
        <p class="text-slate-700 mb-4">
          Nếu bạn có bất kỳ câu hỏi, đề xuất, hoặc muốn hợp tác với tôi, 
          vui lòng liên hệ qua trang "Liên hệ" hoặc gửi email trực tiếp.
        </p>
        <router-link to="/contact" class="inline-block px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
          Gửi tin nhắn
        </router-link>
      </div>
    </section>
  </div>
</template>

<script setup>
</script>

<style scoped>
.prose {
  color: #475569;
}

.prose h2 {
  color: #1e293b;
  margin-top: 2rem;
  margin-bottom: 1rem;
}

.prose p {
  margin-bottom: 1.5rem;
  line-height: 1.8;
}
</style>
