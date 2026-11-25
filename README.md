# Spanlock Modular — Modular Construction Company Website + ERP + AI

Production-ready Laravel 13 + Filament 3 platform for **Spanlock Modular**, a Charlotte–Piedmont modular construction company. Includes a public marketing site, full ERP admin, AI chatbot/generators, and a seeded knowledge base.

## ✨ Features
- 🏗️ Public landing site with hero, services, about, dashboard preview, and contact
- 🛠️ Service detail pages for multifamily modules, classrooms, clinics, and commercial shells
- 📚 Blog / knowledge base with seeded Piedmont modular construction content
- 💬 Floating WhatsApp button + public AI chatbot (FAQ demo mode or live API)
- 🧾 Filament ERP: customers, modular jobs, inventory, invoices, payments, appointments
- 👥 Roles: Admin, Manager, Staff (Spatie Permission + role column)
- 📊 Reports dashboard with stats widgets and charts
- ⚙️ Company settings page + AI content / automation / troubleshooting assistants
- 🌱 Realistic demo seeders for North Carolina SME operations

## 🧰 Tech Stack
- Laravel 13
- Filament 3
- Livewire + Alpine.js + Tailwind CSS
- MySQL or SQLite (demo)
- OpenAI / Gemini config keys (optional; graceful FAQ fallback)

## 🚀 Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # if using SQLite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Admin panel: `http://localhost:8000/admin`  
Public site: `http://localhost:8000`

**Demo login:** `admin@example.com` / `password`

## 🖼️ Screenshots / Visual Dashboard
![Spanlock modular building exterior](https://images.unsplash.com/photo-1487958449943-2429e8be8625?auto=format&fit=crop&w=1200&q=80)

![Module set with crane](https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1200&q=80)

![Modular commercial interior](https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80)

## 🌐 Live Demo
Placeholder — deploy to your preferred host (Forge, Vapor, shared PHP) and link here.

## 🔍 SEO-optimized repo description suggestion
`Spanlock Modular — Laravel 13 + Filament 3 modular construction company website, ERP, AI chatbot, and knowledge base for Charlotte SMEs.`

---

## 🤝 Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| 🌐 Primary Portfolio | imrandev.bd | Visit Site ↗ |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages ↗ |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | Connect ↗ |
| 🐙 GitHub Profile | github.com/imranbru99 | Follow ↗ |
| 💬 WhatsApp Direct | +880 1576-918420 | Chat Now ↗ |
| 📧 Direct Email | me@imrandev.bd | Send Email ↗ |
| 🐦 X (Twitter) | @imrandev_bd | Follow ↗ |
| 📺 YouTube Tech | @ImranDevBD | Subscribe ↗ |

