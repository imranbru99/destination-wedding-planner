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
                'phone' => '(843) 555-0743',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@vowsailweddings.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0743',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'planning@vowsailweddings.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0743',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vowsail Destination Weddings',
            'company_phone' => '(843) 555-0743',
            'company_email' => 'hello@vowsailweddings.example',
            'whatsapp' => '18435550743',
            'service_area' => 'Charleston Lowcountry & select coastal destination venues',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Destination Planning', 'sku' => 'VW-FULL', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 8500, 'stock_qty' => 999],
            ['name' => 'Venue Selection Retainer', 'sku' => 'VW-VENUE', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Guest Travel Desk', 'sku' => 'VW-GUEST', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 2200, 'stock_qty' => 999],
            ['name' => 'Day-Of Coordination', 'sku' => 'VW-DAY', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Rehearsal Dinner Desk', 'sku' => 'VW-REH', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Ceremony Cue Package', 'sku' => 'VW-CUE', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Welcome Bag Kit', 'sku' => 'VW-BAG', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 120],
            ['name' => 'Vendor Payment Tracking', 'sku' => 'VW-VEND', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 650, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Reed', 'email' => 'hannah@example.com', 'phone' => '(843) 555-3601', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '18 Broad St'],
            ['name' => 'Marcus & Lea Ortiz', 'email' => 'ortiz@example.com', 'phone' => '(843) 555-3610', 'company' => null, 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '920 Houston Northcutt Blvd'],
            ['name' => 'Claire Bennett', 'email' => 'claire@lowcountryevents.example', 'phone' => '(843) 555-3699', 'company' => 'Lowcountry Events Co', 'city' => 'Summerville', 'state' => 'SC', 'zip' => '29483', 'address' => '100 S Main St'],
            ['name' => 'Jordan Blake', 'email' => 'jordan.blake@example.com', 'phone' => '(843) 555-3188', 'company' => null, 'city' => 'Isle of Palms', 'state' => 'SC', 'zip' => '29451', 'address' => '1 Palm Blvd'],
            ['name' => 'Priya & Sam Kapoor', 'email' => 'kapoor@example.com', 'phone' => '(843) 555-3177', 'company' => null, 'city' => 'Daniel Island', 'state' => 'SC', 'zip' => '29492', 'address' => '250 Seven Farms Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Waterfront venue — Reed wedding', 'service_type' => 'venue', 'status' => 'scheduled', 'sq_ft' => 110, 'quoted_amount' => 9800],
            ['customer' => 1, 'title' => 'Guest travel desk — Ortiz', 'service_type' => 'guest', 'status' => 'in_progress', 'sq_ft' => 95, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Full planning — Lowcountry Events referral', 'service_type' => 'dayof', 'status' => 'quoted', 'sq_ft' => 140, 'quoted_amount' => 12500],
            ['customer' => 3, 'title' => 'Rehearsal dinner — Blake', 'service_type' => 'rehearsal', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 1200, 'final_amount' => 1200],
            ['customer' => 4, 'title' => 'Day-of + vendors — Kapoor', 'service_type' => 'vendor', 'status' => 'invoiced', 'sq_ft' => 120, 'quoted_amount' => 11200, 'final_amount' => 11200],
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
                    'notes' => 'Seeded demo job for Vowsail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Venue walkthrough — Reed'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'venue',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Guest roster review — Ortiz'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'guest',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Destination Guests Need a Travel Desk',
                'excerpt' => 'Room blocks fail when confirmation IDs live in email.',
                'cover' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'body' => "Vowsail keeps hotel holds and shuttle windows on the Charleston wedding job.",
            ],
            [
                'title' => 'Rain Plans That Are Not Wishful Thinking',
                'excerpt' => 'Lowcountry weather needs documented backups.',
                'cover' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ceremony cue sheets include covered alternatives before deposits clear.",
            ],
            [
                'title' => 'Day-Of Runbooks Couples Can Ignore',
                'excerpt' => 'The best compliment is that you were not the switchboard.',
                'cover' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our coordinators update vendors from the ERP so you can be present.",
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
            ['category' => 'issues', 'title' => 'Guest hotel block releasing early', 'body' => "1. Check hold expiration on the wedding job.
2. Call hotel with confirmation ID.
3. Message remaining guests.
4. Update roster status."],
            ['category' => 'issues', 'title' => 'Florist delivery delayed day-of', 'body' => "Use vendor WhatsApp from the runbook, shift photo timeline, and log ETA on the day-of board."],
            ['category' => 'guides', 'title' => 'First planning session checklist', 'body' => "1. Guest count range.
2. Budget bands.
3. Venue shortlist.
4. Travel desk needs."],
            ['category' => 'guides', 'title' => 'From venue hold to day-of', 'body' => "Hold.
Deposits.
Guest desk.
Rehearsal.
Day-of runbook.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add couples.
2. Create wedding jobs.
3. Schedule walkthroughs.
4. Track welcome bags.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: weddings, inventory, invoices, scheduling.
Staff: day-of status updates."],
            ['category' => 'troubleshoot', 'title' => 'Welcome bag stock shows zero', 'body' => "Check open weddings still holding kits. Release completed events. Adjust after physical count."],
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
