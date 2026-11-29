<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(561) 555-4202',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@aurecline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(561) 555-4202',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'routes@aurecline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(561) 555-4202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Aurecline Private Routes',
            'company_phone' => '(561) 555-4202',
            'company_email' => 'hello@aurecline.example',
            'whatsapp' => '15615554202',
            'service_area' => 'Palm Beach, South Florida & U.S. UHNW travel corridors',
            'tax_rate' => '7.0',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'AC-BRIEF', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Privacy Match Desk', 'sku' => 'AC-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 2100, 'stock_qty' => 999],
            ['name' => 'Private Itinerary', 'sku' => 'AC-ROUTE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Discrete Packet Routing', 'sku' => 'AC-DISC', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Estate Lodging Desk', 'sku' => 'AC-EST', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Privacy Care Pack', 'sku' => 'AC-PACK', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Private Advisor Add-On', 'sku' => 'AC-ADV', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'AC-SUP', 'category' => 'service', 'unit_cost' => 7, 'unit_price' => 410, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(561) 555-4302', 'company' => null, 'city' => 'Palm Beach', 'state' => 'FL', 'zip' => '33480', 'address' => '340 Royal Poinciana Way'],
            ['name' => 'Evan Brooks', 'email' => 'evan@jupiteruhnw.example', 'phone' => '(561) 555-4311', 'company' => 'Jupiter UHNW Collective', 'city' => 'Jupiter', 'state' => 'FL', 'zip' => '33477', 'address' => '100 Ocean Dr'],
            ['name' => 'Maya Quinn', 'email' => 'ops@manalapanserve.example', 'phone' => '(561) 555-4398', 'company' => 'Manalapan Serve Collective', 'city' => 'Manalapan', 'state' => 'FL', 'zip' => '33462', 'address' => '200 Ocean Blvd'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(561) 555-4287', 'company' => null, 'city' => 'Boca Raton', 'state' => 'FL', 'zip' => '33432', 'address' => '222 E Palmetto Park Rd'],
            ['name' => 'Avery Ng', 'email' => 'avery@aureclinenet.example', 'phone' => '(561) 555-4276', 'company' => 'Aurecline Network', 'city' => 'Palm Beach', 'state' => 'FL', 'zip' => '33480', 'address' => '300 Worth Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 7, 'quoted_amount' => 1200],
            ['customer' => 1, 'title' => 'Privacy - Jupiter UHNW', 'service_type' => 'privacy', 'status' => 'in_progress', 'sq_ft' => 9, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Route - Manalapan Serve', 'service_type' => 'route', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 850],
            ['customer' => 3, 'title' => 'Discrete - Park', 'service_type' => 'discrete', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 340, 'final_amount' => 340],
            ['customer' => 4, 'title' => 'Lodging - Aurecline Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 520, 'final_amount' => 520],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Aurecline ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.0/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Privacy - Jupiter UHNW'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'privacy',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Privacy Windows on Day One',
                'excerpt' => 'A vague privacy list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1549294413-26f195200c16?auto=format&fit=crop&w=1200&q=80',
                'body' => "Aurecline keeps discrete holds and kit counts on one Palm Beach board.",
            ],
            [
                'title' => 'Private Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a UHNW travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Route jobs attach arrival notes before tickets lock.",
            ],
            [
                'title' => 'Discrete Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose credential counts.',
                'cover' => 'https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=1200&q=80',
                'body' => "Discrete jobs publish credits per trip.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Privacy protocol cancelled after route days locked', 'body' => "Open the privacy desk, hold route days, then update the trip with alternate protocols."],
            ['category' => 'issues', 'title' => 'Discrete packet short mid-route', 'body' => "Pull the discrete board, reissue packet notes, then confirm with the estate desk."],
            ['category' => 'guides', 'title' => 'First UHNW travel intake checklist', 'body' => "1. List privacy level and parties.
2. Note protocol preferences.
3. Share arrival windows.
4. Flag discrete budget band."],
            ['category' => 'guides', 'title' => 'From intake to last discreet arrival', 'body' => "Intake.
Privacy match.
Private itinerary.
Discrete packet.
Estate lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add principals.
2. Create private routes.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
