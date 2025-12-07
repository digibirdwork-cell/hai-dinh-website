# Hải Đình Website - Laravel + Vue

This is the source code for the personal website of the pen name "Hải Đình," built using **Laravel 10+** for the backend (API & Admin) and **Vue 3 + Vite** (Inertia.js) for the frontend.

## 🚀 Hướng dẫn cài đặt Local

### Yêu cầu hệ thống

*   PHP >= 8.1
*   Composer
*   Node.js & npm (hoặc yarn/pnpm)
*   MySQL (hoặc sử dụng SQLite cho local development)

### Các bước cài đặt

1.  **Clone Repository:**
    \`\`\`bash
    git clone <repository-url> hai-dinh-website
    cd hai-dinh-website
    \`\`\`

2.  **Cài đặt Dependencies Backend (Laravel):**
    \`\`\`bash
    composer install
    \`\`\`

3.  **Cài đặt Dependencies Frontend (Vue/Vite):**
    \`\`\`bash
    npm install
    \`\`\`

4.  **Cấu hình Môi trường:**
    Tạo file \`.env\` từ \`.env.example\` và cấu hình database.
    \`\`\`bash
    cp .env.example .env
    php artisan key:generate
    \`\`\`

    **Lưu ý:** Mặc định project đang sử dụng **SQLite** cho môi trường local. Nếu muốn dùng MySQL, bạn cần thay đổi các dòng sau trong file \`.env\`:
    \`\`\`dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=haidinh_db
    DB_USERNAME=root
    DB_PASSWORD=
    \`\`\`

5.  **Migrate Database và Seed Data:**
    \`\`\`bash
    php artisan migrate:fresh --seed
    \`\`\`

6.  **Chạy Frontend:**
    Chạy Vite để build và phục vụ tài nguyên frontend.
    \`\`\`bash
    npm run dev
    \`\`\`

7.  **Chạy Backend Server:**
    \`\`\`bash
    php artisan serve
    \`\`\`

Website sẽ chạy tại \`http://127.0.0.1:8000\`.

## ⚙️ Cấu trúc thư mục

Project được xây dựng theo cấu trúc Laravel tiêu chuẩn, với các thành phần chính:

| Thư mục | Mô tả |
| :--- | :--- |
| \`app/Http/Controllers/Api\` | Chứa các API Controller cho frontend. |
| \`app/Filament/Resources\` | Chứa các Resource cho Admin Panel (CRUD). |
| \`database/migrations\` | Chứa các file định nghĩa cấu trúc database. |
| \`database/factories\` | Chứa các Factory để tạo dữ liệu mẫu. |
| \`database/seeders\` | Chứa các Seeder để điền dữ liệu mẫu vào database. |
| \`resources/js/Pages\` | Chứa các Vue Component (Inertia Pages) cho giao diện người dùng. |
| \`routes/api.php\` | Định nghĩa các API Routes công khai. |
| \`routes/web.php\` | Định nghĩa các Web Routes (Inertia Routes) cho frontend. |

## 🔑 Tài khoản Admin Mặc định

Bạn có thể truy cập trang quản trị tại \`/adminadmin\` (do Filament tạo ra) và đăng nhập với tài khoản sau:

*   **Email:** \`admin@haidinh.local\`
*   **Mật khẩu:** \`123456\`
