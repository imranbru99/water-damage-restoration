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
                'phone' => '(713) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tidevaultrestoration.com'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@tidevaultrestoration.com'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'TideVault Restoration',
            'company_phone' => '(713) 555-0147',
            'company_email' => 'hello@tidevaultrestoration.com',
            'whatsapp' => '17135550147',
            'service_area' => 'Houston, Harris County & Gulf Coast suburbs',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'LGR Dehumidifier (day)', 'sku' => 'DRY-LGR-1', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 95, 'stock_qty' => 24],
            ['name' => 'Air Mover (day)', 'sku' => 'DRY-AM-1', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 35, 'stock_qty' => 80],
            ['name' => 'Truck-Mount Extraction Visit', 'sku' => 'EXT-TM-1', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Portable Extraction Visit', 'sku' => 'EXT-PT-1', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Antimicrobial Application (room)', 'sku' => 'SAN-AM-1', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Moisture Meter Log Pack', 'sku' => 'DOC-MM-1', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Containment Plastic (roll)', 'sku' => 'SUP-PL-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 40],
            ['name' => 'Content Pack-Out Bin (day)', 'sku' => 'CNT-BIN-1', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Chen', 'email' => 'ava@example.com', 'phone' => '(713) 555-3301', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77006', 'address' => '2100 Westheimer Rd'],
            ['name' => 'Noah Briggs', 'email' => 'noah@gulfcoastbuilds.com', 'phone' => '(713) 555-3310', 'company' => 'Gulf Coast Builds', 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '1400 Highway 6'],
            ['name' => 'Priya Raman', 'email' => 'ops@bayouflats.com', 'phone' => '(713) 555-3399', 'company' => 'Bayou Flats PM', 'city' => 'Katy', 'state' => 'TX', 'zip' => '77494', 'address' => '500 Franz Rd'],
            ['name' => 'Evan Soto', 'email' => 'evan.soto@example.com', 'phone' => '(713) 555-3188', 'company' => null, 'city' => 'Pasadena', 'state' => 'TX', 'zip' => '77506', 'address' => '710 Main St'],
            ['name' => 'Grace Kim', 'email' => 'grace@oakandpine.org', 'phone' => '(713) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77024', 'address' => '9600 Memorial Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Burst pipe — upstairs bath', 'service_type' => 'extraction', 'status' => 'scheduled', 'sq_ft' => 420, 'quoted_amount' => 2850],
            ['customer' => 1, 'title' => 'Storm flood — first floor dry-out', 'service_type' => 'flood', 'status' => 'in_progress', 'sq_ft' => 1800, 'quoted_amount' => 12400],
            ['customer' => 2, 'title' => 'Unit 4B sewage backup', 'service_type' => 'sewage', 'status' => 'quoted', 'sq_ft' => 900, 'quoted_amount' => 6400],
            ['customer' => 3, 'title' => 'Supply line leak — kitchen', 'service_type' => 'drying', 'status' => 'completed', 'sq_ft' => 280, 'quoted_amount' => 1650, 'final_amount' => 1580],
            ['customer' => 4, 'title' => 'Listing prep — content pack-out', 'service_type' => 'contents', 'status' => 'invoiced', 'sq_ft' => 2100, 'quoted_amount' => 8900, 'final_amount' => 8725],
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
                    'notes' => 'Seeded demo water loss for TideVault ERP. sq_ft is affected area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0825, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0825, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0825, 2) : 0,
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
            ['title' => 'Extraction — Chen bath leak'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'extraction',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Dry monitor — Gulf Coast Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'monitoring',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What To Do in the First Hour After a Pipe Burst',
                'excerpt' => 'Shutoffs, safety, photos, and when to call a Houston extraction crew before moisture spreads.',
                'cover' => 'https://images.unsplash.com/photo-1543877087-ebf71fde2be1?auto=format&fit=crop&w=1400&q=80',
                'body' => "Stop the water source if you can reach the shutoff safely. Keep people and pets out of standing water near outlets. Photograph every wet room for insurance, then call TideVault for extraction and moisture mapping.\n\nWaiting overnight in Houston humidity often turns a small leak into a cavity mold problem.",
            ],
            [
                'title' => 'How Long Does Structural Drying Take?',
                'excerpt' => 'Most residential losses dry in a few days with LGR equipment — readings, not calendars, decide when to pull gear.',
                'cover' => 'https://images.unsplash.com/photo-1581578017093-cd30b1d4c6db?auto=format&fit=crop&w=1400&q=80',
                'body' => "Drying time depends on materials, category of water, and outdoor humidity. TideVault logs pin and pinless readings daily and adjusts air movers and LGR dehumidifiers until assemblies hit dry standard for Gulf Coast conditions.",
            ],
            [
                'title' => 'Category 3 Water: Why Sewage Backups Need Pros',
                'excerpt' => 'Black water jobs need PPE, containment, and careful disposal — household mopping is not enough.',
                'cover' => 'https://images.unsplash.com/photo-1584622781867-64310d961c4e?auto=format&fit=crop&w=1400&q=80',
                'body' => "Sewage and contaminated backups are Category 3. Porous materials often cannot be restored. TideVault isolates the zone, extracts waste water, removes unsalvageable finishes, applies antimicrobial treatment, then starts structural drying with documentation for the claim.",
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
            ['category' => 'issues', 'title' => 'Musty odor after fans were removed', 'body' => "1. Re-check wall cavities and subfloors with a moisture meter.\n2. Confirm outdoor humidity vs indoor grain depression.\n3. Look for hidden wet insulation.\n4. Resume drying or open cavities if readings climb."],
            ['category' => 'issues', 'title' => 'Adjuster asks for drying documentation', 'body' => "Export daily moisture logs, equipment counts, psychrometric charts, and photos from the job record. TideVault stores these notes on the project so invoices match the mitigation file."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before the crew arrives', 'body' => "Clear paths to wet rooms. Move dry valuables up. Secure pets. Note gate codes. Have insurance policy numbers ready. Photograph damage before extraction if safe."],
            ['category' => 'guides', 'title' => 'Structural drying timeline from extract to dry standard', 'body' => "Hour 0–4: Extract standing water.\nDay 0: Set containment, air movers, LGRs.\nDays 1–4: Daily readings and equipment moves.\nFinal day: Confirm dry standard, demobilize, invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers.\n2. Create a loss/job with sq ft and quote.\n3. Schedule extraction and monitoring visits.\n4. Track dehumidifier inventory.\n5. Invoice and record payments.\n6. Use AI Studio for blog drafts.\n7. Update Settings for phone, WhatsApp, tax."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Equipment stock shows zero but gear is on trucks', 'body' => "Check open jobs still holding rented days. Return gear on completed projects. Adjust stock_qty on Products after physical count."],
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
