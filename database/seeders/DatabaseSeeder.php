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
                'phone' => '(512) 555-0173',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pureloafkitchen.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0173',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@pureloafkitchen.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0173',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pureloaf Kitchen',
            'company_phone' => '(512) 555-0173',
            'company_email' => 'hello@pureloafkitchen.example',
            'whatsapp' => '15125550173',
            'service_area' => 'Austin, South Lamar, Round Rock, Cedar Park & Travis County pickup',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'GF Sandwich Loaf', 'sku' => 'GF-BRD', 'category' => 'product', 'unit_cost' => 3.2, 'unit_price' => 11.0, 'stock_qty' => 140],
            ['name' => 'Cupcake Dozen', 'sku' => 'GF-CUP-DZ', 'category' => 'product', 'unit_cost' => 8.0, 'unit_price' => 36.0, 'stock_qty' => 80],
            ['name' => 'Celebration Cake (8 in)', 'sku' => 'GF-CAKE-8', 'category' => 'service', 'unit_cost' => 28.0, 'unit_price' => 78.0, 'stock_qty' => 999],
            ['name' => 'Cookie Box', 'sku' => 'GF-CK-BX', 'category' => 'product', 'unit_cost' => 6.0, 'unit_price' => 24.0, 'stock_qty' => 90],
            ['name' => 'Cafe Wholesale Tray', 'sku' => 'GF-WH', 'category' => 'service', 'unit_cost' => 22.0, 'unit_price' => 65.0, 'stock_qty' => 999],
            ['name' => 'Tasting Flight', 'sku' => 'GF-FLIGHT', 'category' => 'product', 'unit_cost' => 4.0, 'unit_price' => 16.0, 'stock_qty' => 70],
            ['name' => 'GF Flour Blend Sack', 'sku' => 'SUP-GF-FLR', 'category' => 'supplies', 'unit_cost' => 24.0, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Cupcake Box Pack', 'sku' => 'SUP-BOX', 'category' => 'supplies', 'unit_cost' => 3.0, 'unit_price' => 0, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Santos', 'email' => 'riley@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1200 S Lamar Blvd'],
            ['name' => 'Dana Cho', 'email' => 'dana@southsideCafe.example', 'phone' => '(512) 555-3310', 'company' => 'Southside Cafe', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 S Lamar Blvd'],
            ['name' => 'Omar Blake', 'email' => 'ops@roundrockeats.com', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Eats', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 Main St'],
            ['name' => 'Elena Wu', 'email' => 'elena.wu@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Cypress Creek'],
            ['name' => 'Theo Park', 'email' => 'theo@austinparties.org', 'phone' => '(512) 555-3177', 'company' => 'Austin Parties Org', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4400 Manchaca Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Sandwich loaves — Santos weekly', 'service_type' => 'bread', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 66],
            ['customer' => 1, 'title' => 'Celebration cake — Austin Parties', 'service_type' => 'cake', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 2, 'title' => 'Wholesale trays — Southside Cafe', 'service_type' => 'wholesale', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 260],
            ['customer' => 3, 'title' => 'Cupcake dozen — Wu birthday', 'service_type' => 'cupcake', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 72, 'final_amount' => 72],
            ['customer' => 4, 'title' => 'Cookie boxes — Round Rock Eats', 'service_type' => 'cookies', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Pureloaf ERP.',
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
            ['title' => 'Cake consult — Austin Parties'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'cake',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale pickup — Southside'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Dedicated Gluten-Free Really Means',
                'excerpt' => 'Shared fryers and flour dust are not a gray area.',
                'cover' => 'https://images.unsplash.com/photo-1486427944299-d1955d23b336?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pureloaf keeps wheat flour out of the building and logs blend lots on every bake ticket.",
            ],
            [
                'title' => 'Planning a GF Celebration Cake Pickup',
                'excerpt' => 'Frosting sets on a schedule — so should your party.',
                'cover' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80',
                'body' => "We confirm cake size, allergens, and pickup windows before bake day.",
            ],
            [
                'title' => 'Cafe Wholesale Without Cross-Contact Worries',
                'excerpt' => 'Lot labels travel with every tray.',
                'cover' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners see shelf-life and blend notes on wholesale invoices.",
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
            ['category' => 'issues', 'title' => 'Customer asks about shared equipment', 'body' => "Confirm dedicated kitchen policy, share allergen FAQ, and note inquiry on the customer record."],
            ['category' => 'issues', 'title' => 'Cake frosting soft at pickup', 'body' => "Check cooler time, offer chilled hold, and update bake notes for next similar order."],
            ['category' => 'guides', 'title' => 'Ordering a GF celebration cake', 'body' => "1. Share date and guest count.
2. Confirm allergens beyond gluten.
3. Pick frosting.
4. Lock pickup window."],
            ['category' => 'guides', 'title' => 'From blend to boxed loaf', 'body' => "Blend ticket.
Mix.
Bake.
Cool.
Label lot.
Box.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create bake orders.
3. Schedule pickups.
4. Track blends and boxes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter and bakery updates."],
            ['category' => 'troubleshoot', 'title' => 'GF blend sack shows zero', 'body' => "Return unused sacks from completed bakes. Adjust after delivery. Check open jobs holding supplies."],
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
