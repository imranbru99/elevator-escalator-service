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
                'phone' => '(206) 555-0137',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shaftline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0137',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@shaftline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0137',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shaftline Elevator Co',
            'company_phone' => '(206) 555-0137',
            'company_email' => 'hello@shaftline.example',
            'whatsapp' => '12065550137',
            'service_area' => 'Seattle, Bellevue, Tacoma, Everett & Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Door Roller Pack', 'sku' => 'ELV-ROLL-10', 'category' => 'doors', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 35],
            ['name' => 'Door Operator Belt', 'sku' => 'ELV-BELT-1', 'category' => 'doors', 'unit_cost' => 28, 'unit_price' => 68, 'stock_qty' => 40],
            ['name' => 'Hydraulic Oil 5gal', 'sku' => 'ELV-OIL-5', 'category' => 'hydro', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 22],
            ['name' => 'Hall Station Button Kit', 'sku' => 'ELV-BTN-KIT', 'category' => 'fixtures', 'unit_cost' => 65, 'unit_price' => 145, 'stock_qty' => 18],
            ['name' => 'Comb Plate Set', 'sku' => 'ESC-COMB-1', 'category' => 'escalator', 'unit_cost' => 90, 'unit_price' => 210, 'stock_qty' => 12],
            ['name' => 'Handrail Cleaner Case', 'sku' => 'ESC-CLEAN-C', 'category' => 'escalator', 'unit_cost' => 32, 'unit_price' => 78, 'stock_qty' => 20],
            ['name' => 'Mechanic Labor Hour', 'sku' => 'SVC-ELV-HR', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Callback After-Hours', 'sku' => 'SVC-ELV-AH', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 285, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Kara Nguyen', 'email' => 'kara@pikeplacemgt.example', 'phone' => '(206) 555-6601', 'company' => 'Pike Place Mgmt', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '85 Pike St'],
            ['name' => 'Luis Ortega', 'email' => 'luis@bellevuetowers.example', 'phone' => '(425) 555-6610', 'company' => 'Bellevue Towers HOA', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '10800 NE 8th St'],
            ['name' => 'Amy Cho', 'email' => 'amy@tacomamedical.example', 'phone' => '(253) 555-6699', 'company' => 'Tacoma Medical Plaza', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '315 Martin Luther King Jr Way'],
            ['name' => 'Drew Ellis', 'email' => 'drew.ellis@example.com', 'phone' => '(425) 555-6688', 'company' => null, 'city' => 'Everett', 'state' => 'WA', 'zip' => '98201', 'address' => '2720 Colby Ave'],
            ['name' => 'Sofia Berg', 'email' => 'sofia@soundretail.example', 'phone' => '(206) 555-6677', 'company' => 'Sound Retail Group', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98134', 'address' => '1750 1st Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'PM route — Pike Place bank', 'service_type' => 'pm', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Door operator — Bellevue Towers', 'service_type' => 'door', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 4800],
            ['customer' => 2, 'title' => 'Hydro mod — Tacoma Medical', 'service_type' => 'hydro_mod', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 92000],
            ['customer' => 3, 'title' => 'Callback restore — Ellis', 'service_type' => 'callback', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 680, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Escalator comb plates — Sound Retail', 'service_type' => 'escalator', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 3600, 'final_amount' => 3600],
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
                    'notes' => 'Seeded demo job for Shaftline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'PM — Pike Place'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pm',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Door repair — Bellevue'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'repair',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Callbacks Should Teach the Next PM',
                'excerpt' => 'Notes beat memory.',
                'cover' => 'https://images.unsplash.com/photo-1565008576549-57569a49371d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shaftline attaches outage causes to the unit so PM targets real wear.",
            ],
            [
                'title' => 'Modernization Without Mystery Downtime',
                'excerpt' => 'Milestones for owners.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish car-out windows before controllers land on site.",
            ],
            [
                'title' => 'Escalator Combs Are Inventory',
                'excerpt' => 'Stock before retail peaks.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Comb plates and cleaners sit in ERP so malls are not waiting on freight.",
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
            ['category' => 'issues', 'title' => 'Door reopen loop on a floor', 'body' => "1. Secure the car.
2. Inspect rollers and clutch.
3. Adjust or replace.
4. Log floor and parts on the ticket."],
            ['category' => 'issues', 'title' => 'Hydraulic slowdown in cold weather', 'body' => "Check oil temp and viscosity notes, schedule valve tune, update PM."],
            ['category' => 'guides', 'title' => 'Property manager prep for PM day', 'body' => "1. Provide machine room access.
2. Share recent callbacks.
3. Clear storage from pits.
4. Confirm fire service tests if required."],
            ['category' => 'guides', 'title' => 'From callback to restore', 'body' => "Dispatch.
Diagnose.
Parts.
Restore.
Notes.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an elevator job.
3. Schedule PM.
4. Track door and hydro parts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero door rollers', 'body' => "Return kits on completed repairs. Adjust after count. Check open door jobs holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
