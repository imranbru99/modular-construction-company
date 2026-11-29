<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Job;
use App\Models\KbArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => "Spanlock Admin",
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => "(704) 555-0193",
            ]
        );
        $admin->syncRoles(['admin']);

        $manager = User::query()->updateOrCreate(
            ['email' => "manager@spanlock.example"],
            [
                'name' => "Camille Brooks",
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => "(704) 555-0196",
            ]
        );
        $manager->syncRoles(['manager']);

        $staff = User::query()->updateOrCreate(
            ['email' => "crew@spanlock.example"],
            [
                'name' => "Andre Whitfield",
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => "(704) 555-0199",
            ]
        );
        $staff->syncRoles(['staff']);

        $settings = [
            'company_name' => "Spanlock Modular",
            'phone' => "(704) 555-0193",
            'email' => "hello@spanlockmodular.example",
            'address' => "3925 Wilkinson Blvd, Charlotte, NC 28208",
            'whatsapp' => "+17045550193",
            'service_area' => "Charlotte, Concord, Gastonia, Rock Hill SC, Huntersville, Matthews",
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $services = [
            [
                'name' => "Multifamily Module Stacks",
                'slug' => "multifamily-module-stacks",
                'tagline' => "Repeatable residential volumes, factory QA",
                'summary' => "Studio-to-two-bed modules with stacked MEP risers for apartments and workforce housing.",
                'description' => "Multifamily stacks demand repeatable QA and clean riser coordination.\nSpanlock sequences factory production with foundation and corridor work so set weeks stay on plan.\nTypical factory lead: 12–20 weeks after design lock.",
                'image_url' => "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 420000,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => "Classroom & Education Wings",
                'slug' => "classroom-education-wings",
                'tagline' => "Fast capacity without portable-feel finishes",
                'summary' => "Code-compliant classroom modules with durable interiors and quiet HVAC.",
                'description' => "Schools need speed without looking temporary. We deliver education wings with proper acoustics, exits, and finishes that last.",
                'image_url' => "https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 310000,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => "Clinic & Medical Suites",
                'slug' => "clinic-medical-suites",
                'tagline' => "Healthcare modules with clean MEP pathways",
                'summary' => "Exam and procedure-ready suites with medical gas pathways and infection-control finishes.",
                'description' => "Medical modular requires disciplined MEP and finish standards.\nSpanlock coordinates owner equipment lists early so walls and ceilings stay intact after set.",
                'image_url' => "https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 380000,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => "Light Commercial Shells",
                'slug' => "light-commercial-shells",
                'tagline' => "Retail and office volumes ready for tenant fit-out",
                'summary' => "Structural modules with storefront openings and core restrooms for small commercial sites.",
                'description' => "Commercial shells benefit from factory speed and predictable delivery.\nWe leave clear tenant improvement zones while locking structure and envelope.",
                'image_url' => "https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 275000,
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => "Hybrid Modular + Site-Built",
                'slug' => "hybrid-modular-site-built",
                'tagline' => "When cores stay cast-in-place and wings go modular",
                'summary' => "Coordination packages for elevators, stairs, and site-built cores with modular wings.",
                'description' => "Hybrid projects need shared BIM and interface details.\nSpanlock owns the modular scope and documents every connection to site-built cores.",
                'image_url' => "https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 95000,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => "Set-Day Logistics Package",
                'slug' => "set-day-logistics-package",
                'tagline' => "Crane plans, escorts, and weather seals",
                'summary' => "Route surveys, crane charts, temporary weather protection, and punch coordination.",
                'description' => "Set day is a choreography problem. We supply logistics packages so GC teams are never guessing about sequence or weather seals.",
                'image_url' => "https://images.unsplash.com/photo-1590644365607-57a0a1fb6cfa?auto=format&fit=crop&w=1200&q=80",
                'base_price' => 42000,
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        $products = [
            ['name' => "Module Corner Post Assembly", 'sku' => "SL-COR-POST", 'category' => "Structure", 'unit_cost' => 480, 'unit_price' => 720, 'stock_qty' => 36, 'unit' => "each", 'reorder_level' => 8],
            ['name' => "Inter-Module Gasket Kit", 'sku' => "SL-GSK-KIT", 'category' => "Envelope", 'unit_cost' => 95, 'unit_price' => 155, 'stock_qty' => 60, 'unit' => "kit", 'reorder_level' => 15],
            ['name' => "Corridor Ceiling Cassette", 'sku' => "SL-COR-CEIL", 'category' => "Interiors", 'unit_cost' => 210, 'unit_price' => 320, 'stock_qty' => 28, 'unit' => "each", 'reorder_level' => 7],
            ['name' => "Firestop Collar Pack", 'sku' => "SL-FS-COLLAR", 'category' => "Life Safety", 'unit_cost' => 42, 'unit_price' => 68, 'stock_qty' => 120, 'unit' => "pack", 'reorder_level' => 30],
            ['name' => "MEP Riser Stub Kit", 'sku' => "SL-MEP-RISER", 'category' => "MEP", 'unit_cost' => 310, 'unit_price' => 470, 'stock_qty' => 22, 'unit' => "kit", 'reorder_level' => 6],
            ['name' => "Temporary Weather Cap", 'sku' => "SL-WX-CAP", 'category' => "Logistics", 'unit_cost' => 175, 'unit_price' => 260, 'stock_qty' => 18, 'unit' => "each", 'reorder_level' => 5],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product);
        }

        $customers = [
            ['name' => "Riverbend Living LLC", 'email' => "ops@riverbendliving.example", 'phone' => "(704) 555-5501", 'address' => "900 S Tryon St", 'city' => "Charlotte", 'state' => "NC", 'zip' => "28202"],
            ['name' => "Piedmont Charter Schools", 'email' => "facilities@piedmontcharter.example", 'phone' => "(704) 555-5508", 'address' => "44 Education Way", 'city' => "Concord", 'state' => "NC", 'zip' => "28025"],
            ['name' => "Carolinas Care Clinics", 'email' => "projects@carolinascare.example", 'phone' => "(803) 555-5515", 'address' => "210 Health Plaza", 'city' => "Rock Hill", 'state' => "SC", 'zip' => "29730"],
            ['name' => "Northline Retail Partners", 'email' => "build@northlineretail.example", 'phone' => "(704) 555-5520", 'address' => "18 Matthews Township Pkwy", 'city' => "Matthews", 'state' => "NC", 'zip' => "28105"],
        ];
        $customerModels = [];
        foreach ($customers as $customer) {
            $customerModels[] = Customer::query()->updateOrCreate(['email' => $customer['email']], $customer);
        }

        $svcA = Service::query()->where('slug', "multifamily-module-stacks")->first();
        $svcB = Service::query()->where('slug', "classroom-education-wings")->first();

        $jobs = [
            [
                'job_number' => 'SL-2401',
                'customer_id' => $customerModels[0]->id,
                'service_id' => $svcA?->id,
                'assigned_to' => $staff->id,
                'title' => "Riverbend primary build",
                'status' => 'completed',
                'priority' => 'normal',
                'property_address' => "900 S Tryon St, Charlotte",
                'scheduled_start' => now()->subDays(90)->toDateString(),
                'scheduled_end' => now()->subDays(40)->toDateString(),
                'estimated_amount' => 92000,
                'final_amount' => 96850,
            ],
            [
                'job_number' => 'SL-2408',
                'customer_id' => $customerModels[1]->id,
                'service_id' => $svcB?->id,
                'assigned_to' => $staff->id,
                'title' => "Piedmont production job",
                'status' => 'in_progress',
                'priority' => 'high',
                'property_address' => "44 Education Way, Concord",
                'scheduled_start' => now()->subDays(14)->toDateString(),
                'scheduled_end' => now()->addDays(45)->toDateString(),
                'estimated_amount' => 215000,
                'final_amount' => null,
            ],
            [
                'job_number' => 'SL-2412',
                'customer_id' => $customerModels[2]->id,
                'service_id' => $svcA?->id,
                'assigned_to' => $manager->id,
                'title' => "Carolinas scheduled package",
                'status' => 'scheduled',
                'priority' => 'normal',
                'property_address' => "210 Health Plaza, Rock Hill",
                'scheduled_start' => now()->addDays(12)->toDateString(),
                'scheduled_end' => now()->addDays(55)->toDateString(),
                'estimated_amount' => 54000,
                'final_amount' => null,
            ],
        ];

        $jobModels = [];
        foreach ($jobs as $job) {
            $jobModels[] = Job::query()->updateOrCreate(['job_number' => $job['job_number']], $job);
        }

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2401'],
            [
                'customer_id' => $customerModels[0]->id,
                'job_id' => $jobModels[0]->id,
                'issue_date' => now()->subDays(35)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'status' => 'paid',
                'subtotal' => 96850,
                'tax' => 7748,
                'total' => 104598,
                'amount_paid' => 104598,
                'notes' => "Thank you for choosing Spanlock Modular.",
            ]
        );

        Payment::query()->updateOrCreate(
            ['reference' => 'ACH-99102'],
            [
                'invoice_id' => $invoice->id,
                'amount' => 104598,
                'paid_at' => now()->subDays(20)->toDateString(),
                'method' => 'ach',
                'notes' => 'Final milestone payment',
            ]
        );

        Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-2408'],
            [
                'customer_id' => $customerModels[1]->id,
                'job_id' => $jobModels[1]->id,
                'issue_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'status' => 'sent',
                'subtotal' => 45000,
                'tax' => 3600,
                'total' => 48600,
                'amount_paid' => 20000,
                'notes' => 'Progress draw — production milestone',
            ]
        );

        Appointment::query()->updateOrCreate(
            ['title' => "Carolinas design consult"],
            [
                'customer_id' => $customerModels[2]->id,
                'job_id' => $jobModels[2]->id,
                'assigned_to' => $manager->id,
                'type' => 'estimate',
                'status' => 'confirmed',
                'starts_at' => now()->addDays(3)->setTime(10, 0),
                'ends_at' => now()->addDays(3)->setTime(11, 30),
                'location' => "210 Health Plaza, Rock Hill",
            ]
        );

        Appointment::query()->updateOrCreate(
            ['title' => "Piedmont production walkthrough"],
            [
                'customer_id' => $customerModels[1]->id,
                'job_id' => $jobModels[1]->id,
                'assigned_to' => $staff->id,
                'type' => 'walkthrough',
                'status' => 'scheduled',
                'starts_at' => now()->addDay()->setTime(14, 0),
                'ends_at' => now()->addDay()->setTime(15, 0),
                'location' => "44 Education Way, Concord",
            ]
        );

        $posts = [
            [
                'title' => "When hybrid modular beats all-modular stacks",
                'slug' => "hybrid-vs-all-modular",
                'excerpt' => "Cores, elevators, and irregular sites usually decide — here is how Spanlock weighs the options.",
                'body' => "All-modular stacks shine on repetitive residential. Hybrids win when elevators, transfer structures, or irregular pods stay site-built.\\n\\nWe compare interface risk and schedule before recommending a path.",
                'cover_image' => "https://images.unsplash.com/photo-1487958449943-2429e8be8625?auto=format&fit=crop&w=1200&q=80",
                'category' => "planning",
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'author_id' => $admin->id,
            ],
            [
                'title' => "Carolina humidity details that protect modular joints",
                'slug' => "carolina-humidity-module-joints",
                'excerpt' => "Gaskets, vapor control, and temporary weather caps matter more than pretty elevations.",
                'body' => "Piedmont humidity punishes open module joints. Spanlock stages weather caps and gasket kits so set sequences stay dry through afternoon storms.",
                'cover_image' => "https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80",
                'category' => "envelope",
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'author_id' => $manager->id,
            ],
            [
                'title' => "What owners should expect during a modular set week",
                'slug' => "modular-set-week-expectations",
                'excerpt' => "Escorts, crane windows, and punch coordination keep stakeholders aligned.",
                'body' => "Set week is loud and choreographed. We publish logistics packages with escort times, pick radii, and weather contingencies so neighbors and inspectors are never surprised.",
                'cover_image' => "https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80",
                'category' => "tips",
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'author_id' => $admin->id,
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }

        $articles = [
            [
                'title' => "Punch lists exploding after rushed gasket sequencing",
                'slug' => "rushed-gasket-sequencing",
                'category' => "common-issues",
                'summary' => "Water and air leaks appear when modules are sealed out of order.",
                'body' => "1. Follow Spanlock gasket maps top-down.\\n2. Cap exposed modules overnight.\\n3. Photograph each joint before covering.\\n4. Hold a moisture check after first rain.\\nWe flag this whenever set schedules compress past safe weather windows.",
                'sort_order' => 1,
            ],
            [
                'title' => "Step-by-step: preparing for modular set week",
                'slug' => "prep-modular-set-week",
                'category' => "guides",
                'summary' => "What owners and GCs can do seven days out.",
                'body' => "1. Confirm crane charts and street permits.\\n2. Stage temporary weather caps.\\n3. Clear laydown zones for module arrival.\\n4. Align inspector windows with set sequence.\\n5. Brief neighbors on escort times.\\nWe handle logistics packages and joint seals.",
                'sort_order' => 2,
            ],
            [
                'title' => "Admin manual: creating a modular project in ERP",
                'slug' => "admin-manual-create-modular-project",
                'category' => "admin-manual",
                'summary' => "How staff open projects, assign set leads, and link invoices.",
                'body' => "1. Create or select the customer.\\n2. Open Projects → Create.\\n3. Assign module package and set lead.\\n4. Set status to scheduled once deposit is logged.\\n5. Add appointments for design lock, factory tour, and set week.\\n6. Invoice by factory and set milestones.",
                'sort_order' => 3,
            ],
            [
                'title' => "Troubleshooting: firestop kits show negative stock",
                'slug' => "troubleshoot-negative-firestop-stock",
                'category' => "troubleshooting",
                'summary' => "Usually a missed receiving entry or double job reservation.",
                'body' => "1. Check recent project material notes.\\n2. Confirm purchase receipts were entered.\\n3. Adjust stock with a counted physical inventory.\\n4. Raise reorder_level if crews stage extras for inspections.\\nUse AI Assistants → Troubleshooting for suggested automation rules.",
                'sort_order' => 4,
            ],
            [
                'title' => "Permit sequence for Charlotte-area modular buildings",
                'slug' => "permit-sequence-charlotte-modular",
                'category' => "guides",
                'summary' => "Third-party modular review, foundations, then site permits.",
                'body' => "Most Piedmont jurisdictions want modular design packages and third-party plant inspections alongside site foundation permits.\\nHybrid cores add structural interface reviews — schedule them early.",
                'sort_order' => 5,
            ],
            [
                'title' => "Admin manual: AI content & chatbot modes",
                'slug' => "admin-manual-ai-tools",
                'category' => "admin-manual",
                'summary' => "How demo FAQ mode and live API keys work.",
                'body' => "Public chatbot uses FAQ fallbacks when OPENAI_API_KEY and GEMINI_API_KEY are empty.\\nIn /admin → AI Assistants you can generate blog drafts, service copy, automation ideas, and troubleshooting notes.\\nNever paste customer secrets into prompts.",
                'sort_order' => 6,
            ],
        ];
        foreach ($articles as $article) {
            KbArticle::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article + ['is_published' => true]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
