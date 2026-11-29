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
                'phone' => '(505) 555-0715',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sagefoldrv.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(505) 555-0715',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@sagefoldrv.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(505) 555-0715',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sagefold RV Park',
            'company_phone' => '(505) 555-0715',
            'company_email' => 'hello@sagefoldrv.example',
            'whatsapp' => '15055550715',
            'service_area' => 'Santa Fe, Eldorado, Tesuque & north-central New Mexico travelers',
            'tax_rate' => '8.44',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Hookup Night', 'sku' => 'RV-FH', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 68, 'stock_qty' => 999],
            ['name' => 'Tent Pad Night', 'sku' => 'RV-TENT', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Cabin Night', 'sku' => 'RV-CAB', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Monthly Pad', 'sku' => 'RV-MON', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Dump Station Ticket', 'sku' => 'RV-DUMP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Propane Exchange Credit', 'sku' => 'SUP-PROP', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Laundry Card', 'sku' => 'SUP-LAUN', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 80],
            ['name' => 'Amenity Bundle', 'sku' => 'RV-AMEN', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 39, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Walt Mercer', 'email' => 'walt@example.com', 'phone' => '(505) 555-8501', 'company' => null, 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87507', 'address' => '3500 Cerrillos Rd'],
            ['name' => 'Denise Park', 'email' => 'denise@eldoradoloop.example', 'phone' => '(505) 555-8510', 'company' => 'Eldorado Loop Club', 'city' => 'Eldorado', 'state' => 'NM', 'zip' => '87508', 'address' => '1 Avenida Eldorado'],
            ['name' => 'Hugo Ramos', 'email' => 'ops@tesuquetrails.org', 'phone' => '(505) 555-8599', 'company' => 'Tesuque Trails Co', 'city' => 'Tesuque', 'state' => 'NM', 'zip' => '87574', 'address' => '100 Bishop\'s Lodge'],
            ['name' => 'Clara Nguyen', 'email' => 'clara.nguyen@example.com', 'phone' => '(505) 555-8588', 'company' => null, 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87505', 'address' => '200 W San Francisco'],
            ['name' => 'Ben Ortiz', 'email' => 'ben@highdesertcaravan.example', 'phone' => '(505) 555-8577', 'company' => 'High Desert Caravan', 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87501', 'address' => '100 E Palace Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full hookup — Mercer 3 nights', 'service_type' => 'hookup', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 204],
            ['customer' => 1, 'title' => 'Monthly pad — Eldorado Loop Club', 'service_type' => 'monthly', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 720],
            ['customer' => 2, 'title' => 'Cabin — Tesuque Trails guests', 'service_type' => 'cabin', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 258],
            ['customer' => 3, 'title' => 'Tent pad — Nguyen weekend', 'service_type' => 'tent', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 70, 'final_amount' => 68],
            ['customer' => 4, 'title' => 'Amenity bundle — High Desert Caravan', 'service_type' => 'amenity', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 195, 'final_amount' => 195],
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
                    'notes' => 'Seeded demo job for Sagefold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.44/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.44/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.44/100), 2) : 0,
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
            ['title' => 'Check-in — Walt Mercer'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'checkin',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cabin turnover — Tesuque Trails'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'turnover',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Site Maps Beat Flashlight Arrivals',
                'excerpt' => 'Pad notes belong on the reservation.',
                'cover' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sagefold includes amp service and pull-through guidance so Santa Fe dusk check-ins stay calm.",
            ],
            [
                'title' => 'Cabin Turnovers Close Before Keys Issue',
                'excerpt' => 'Housekeeping is part of the stay product.',
                'cover' => 'https://images.unsplash.com/photo-1517825546450-f6ebd6e6f5d0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We close tickets on the same record that issues the next guest key.",
            ],
            [
                'title' => 'Monthly Pads Need Utility Clarity',
                'excerpt' => 'Long stays hate surprise electric bills.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Monthly reservations document amp service and mail-hold preferences up front.",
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
            ['category' => 'issues', 'title' => 'Pedestal breaker trips on arrival', 'body' => "1. Verify amp rating on reservation.
2. Reset with dock/host present.
3. Offer alternate pad if needed.
4. Log maintenance ticket."],
            ['category' => 'issues', 'title' => 'Cabin not cleaned at check-in', 'body' => "Hold keys, reopen housekeeping ticket, and reassign if turnover cannot finish on time."],
            ['category' => 'guides', 'title' => 'Prep for RV check-in at Sagefold', 'body' => "1. Note your LOA and toad.
2. Arrive in daylight when possible.
3. Have confirmation and ID ready.
4. Ask for dump hours if needed."],
            ['category' => 'guides', 'title' => 'From reservation to departure', 'body' => "Reserve.
Assign pad.
Check-in.
Stay.
Dump if needed.
Checkout invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create stay jobs.
3. Schedule check-ins.
4. Track propane and laundry.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: site status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Occupancy disagrees with site map', 'body' => "Reconcile checked-in vs reserved pads, clear no-shows, and recount pull-throughs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
