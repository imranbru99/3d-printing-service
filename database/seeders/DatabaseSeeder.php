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
                'phone' => '(512) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@layerforge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'builds@layerforge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Layerforge Additive',
            'company_phone' => '(512) 555-0168',
            'company_email' => 'hello@layerforge.example',
            'whatsapp' => '15125550168',
            'service_area' => 'Austin, Round Rock, Cedar Park, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PLA+ Filament Spool', 'sku' => 'ADD-PLA-1K', 'category' => 'filament', 'unit_cost' => 18, 'unit_price' => 32, 'stock_qty' => 80],
            ['name' => 'PETG Filament Spool', 'sku' => 'ADD-PETG-1K', 'category' => 'filament', 'unit_cost' => 22, 'unit_price' => 38, 'stock_qty' => 60],
            ['name' => 'Engineering Nylon Spool', 'sku' => 'ADD-NYL-1K', 'category' => 'filament', 'unit_cost' => 45, 'unit_price' => 78, 'stock_qty' => 24],
            ['name' => 'SLA Resin Liter', 'sku' => 'ADD-RES-1L', 'category' => 'resin', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 30],
            ['name' => 'Bead Blast Media', 'sku' => 'ADD-BLAST', 'category' => 'finish', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Insert Kit (M3)', 'sku' => 'ADD-INS-M3', 'category' => 'hardware', 'unit_cost' => 12, 'unit_price' => 24, 'stock_qty' => 40],
            ['name' => 'FDM Machine Hour', 'sku' => 'SVC-FDM-HR', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'SLA Build Plate Day', 'sku' => 'SVC-SLA-DAY', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 220, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Ellis', 'email' => 'jordan@hillcountryhw.example', 'phone' => '(512) 555-2201', 'company' => 'Hill Country Hardware', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1800 E 5th St'],
            ['name' => 'Samira Patel', 'email' => 'samira@roundrockmed.example', 'phone' => '(512) 555-2210', 'company' => 'Round Rock Med Devices', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris@cedarparkrobotics.example', 'phone' => '(512) 555-2299', 'company' => 'Cedar Park Robotics', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 Discovery Blvd'],
            ['name' => 'Alex Rivera', 'email' => 'alex.rivera@example.com', 'phone' => '(512) 555-2288', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Lamar Blvd'],
            ['name' => 'Morgan Lee', 'email' => 'morgan@sanmarcostech.example', 'phone' => '(512) 555-2277', 'company' => 'San Marcos Tech Lab', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '601 University Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Enclosure FDM batch — Hill Country', 'service_type' => 'fdm', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 1860],
            ['customer' => 1, 'title' => 'SLA housing prototypes — Med', 'service_type' => 'sla', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 2400],
            ['customer' => 2, 'title' => 'SLS clip short run', 'service_type' => 'sls', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 3200],
            ['customer' => 3, 'title' => 'Finish & dye — consumer kit', 'service_type' => 'finish', 'status' => 'completed', 'sq_ft' => 60, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Bridge production — brackets', 'service_type' => 'bridge', 'status' => 'invoiced', 'sq_ft' => 500, 'quoted_amount' => 5400, 'final_amount' => 5400],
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
                    'notes' => 'Seeded demo job for Layerforge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'DFM review — Hill Country'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Med housings'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Orientation Beats Guessing Wall Thickness',
                'excerpt' => 'Strength follows print direction.',
                'cover' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80',
                'body' => "Layerforge logs orientation on every job so reprints match the first release.",
            ],
            [
                'title' => 'When Bridge Production Makes Sense',
                'excerpt' => 'Tooling lag should not kill a launch.',
                'cover' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80',
                'body' => "Short SLS or FDM lots keep customers shipping while molds catch up.",
            ],
            [
                'title' => 'Material Lots Belong on the Invoice Trail',
                'excerpt' => 'Mystery filament creates mystery failures.',
                'cover' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stock SKUs in ERP so QA can trace a bad batch.",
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
            ['category' => 'issues', 'title' => 'Warped FDM base corners', 'body' => "1. Check bed adhesion and enclosure temp.
2. Review orientation.
3. Adjust brim/raft.
4. Note material lot on the job."],
            ['category' => 'issues', 'title' => 'SLA sticky residue after cure', 'body' => "Extend IPA wash, refresh dirty solvent, re-cure, and document finish grade."],
            ['category' => 'guides', 'title' => 'Prep files for Layerforge', 'body' => "1. Export watertight STL/STEP.
2. Note critical dims.
3. Share material preference.
4. Flag cosmetic faces."],
            ['category' => 'guides', 'title' => 'From quote to ship', 'body' => "Upload.
DFM.
Quote.
Build.
Finish.
QC.
Ship.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a print job.
3. Schedule DFM or pickup.
4. Track filament and resin.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: build notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero PLA but shelf is full', 'body' => "Receive stock, return unused spools on completed jobs, adjust after count."],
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
