<p align="center">
  <img src="public/img/task-bayan-no-bg-icon.png" width="120" alt="TaskBayan Logo" />
</p>

<h1 align="center">TaskBayan</h1>

<p align="center">
  <strong>Modern Freelancing & Task Platform</strong>
</p>

<p align="center">
  Connecting customers and skilled freelancers with intelligent task recommendations, AI-powered content moderation, real-time messaging, and interactive workplace management.
</p>

---

## 🛠️ Technology Stack

<p align="center">
  <img src="https://skills.syvixor.com/api/icons?i=laravel,livewire,tailwindcss,postgresql&perline=12&radius=40" alt="Tech Stack" />
</p>

- **Backend**: Laravel 13
- **Reactivity & Frontend**: Livewire 4 & Livewire Flux UI
- **Styling**: Tailwind CSS
- **Database**: PostgreSQL 15+
- **Real-Time Broadcasting**: Laravel Reverb (WebSockets)
- **AI Moderation Engine**: Laravel AI SDK powered by Google Gemini API
- **Authentication**: Laravel Fortify & Socialite (Google & Facebook OAuth)

---

## ✨ Features & Architecture

### 🏢 Client Portal
- **Task Creation & Validation**: Post tasks with title, category, budget range, duration, and optional attachments.
- **AI Moderation & Email Notifications**: Automatic background task validation via `ModerateTaskWithAiJob`. Sends automated email notifications (`TaskApprovedMail` / `TaskRejectedMail`) upon approval or rejection.
- **Task Applications Review**: Inspect freelancer proposals, bid amounts, proposed timelines, and hire freelancers.
- **Work Deliverables Management Hub**: Dedicated client deliverables portal (`/client/deliverables`) to review submitted work files, live demo links, approve work, or issue revision requests with detailed feedback.

### 💼 Freelancer Workspace
- **Smart Task Feed & Recommendation**: Freelancer Dashboard features an intelligent task recommendation system based on weighted interaction history:
  - **View**: `1.0` | **Click**: `2.5` | **Save**: `3.0` | **Apply**: `5.0` | **Share**: `1.5`
- **Proposal Bidding**: Submit applications with proposed pricing, duration, and cover letters.
- **Active Jobs Workspace**: Track ongoing jobs, submit deliverables (file attachments and live URL links), or request deadline extensions.
- **Real-Time Client Messaging**: Instant WebSocket chat powered by Laravel Reverb.

### ⚙️ Clean Service & Repository Architecture
The application strictly enforces a clean two-tier backend design pattern:
- **Service Layer (`App\Services`)**: Encapsulates all core business logic, task approvals, submission processing, and extension requests.
- **Repository Layer (`App\Repositories`)**: Encapsulates Eloquent database queries, status filtering, and data retrieval.

---

## 🖼️ Application Gallery

| | |
|:---:|:---:|
| <img src="public/img/gallery/image-1.png" width="100%" alt="TaskBayan Screen 1" /> | <img src="public/img/gallery/image-2.png" width="100%" alt="TaskBayan Screen 2" /> |
| <img src="public/img/gallery/image-3.png" width="100%" alt="TaskBayan Screen 3" /> | <img src="public/img/gallery/image-4.png" width="100%" alt="TaskBayan Screen 4" /> |
| <img src="public/img/gallery/image-5.png" width="100%" alt="TaskBayan Screen 5" /> | <img src="public/img/gallery/image-6.png" width="100%" alt="TaskBayan Screen 6" /> |
| <img src="public/img/gallery/image-7.png" width="100%" alt="TaskBayan Screen 7" /> | <img src="public/img/gallery/image-8.png" width="100%" alt="TaskBayan Screen 8" /> |

---

## 🚀 Installation & Setup

### 1. Clone Repository & Setup
```bash
git clone https://github.com/your-username/task-bayan.git
cd task-bayan
```

### 2. Run Automated Environment Setup
Run the automated project setup script:
```bash
composer run setup
```

### 3. Configure Environment Variables
Copy `.env.example` to `.env` and fill in required keys:
```env
APP_NAME=TaskBayan
APP_URL=http://localhost:8000

# Database Configuration (PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=task_bayan
DB_USERNAME=postgres
DB_PASSWORD=your_password

# WebSockets Configuration (Laravel Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=your_reverb_app_id
REVERB_APP_KEY=your_reverb_app_key
REVERB_APP_SECRET=your_reverb_app_secret
REVERB_HOST="127.0.0.1"
REVERB_PORT=8080
REVERB_SCHEME=http

# AI Content Moderation (Google Gemini API)
GEMINI_API_KEY=your_google_gemini_api_key

# OAuth Credentials (Google & Facebook)
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_CALLBACK_REDIRECT=http://localhost:8000/oauth/google/callback

FB_CLIENT_ID=your_facebook_client_id
FB_CLIENT_SECRET=your_facebook_client_secret
FB_CALLBACK_REDIRECT=http://localhost:8000/oauth/facebook/callback
```

### 4. Install Laravel Reverb WebSockets
```bash
php artisan reverb:install
```

### 5. Start Development Environment
Launch all development services (Laravel Server, Queue Listener, WebSockets Reverb, and Vite compiler) concurrently:
```bash
composer run dev
```

---

## 📜 License

This project is licensed under the [MIT License](LICENSE).
