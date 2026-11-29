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
                'phone' => '(303) 555-0227',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@giggleridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0227',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'talent@giggleridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0227',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Giggleridge Clowns',
            'company_phone' => '(303) 555-0227',
            'company_email' => 'hello@giggleridge.example',
            'whatsapp' => '13035550227',
            'service_area' => 'Denver, Aurora, Boulder, Littleton & Front Range',
            'tax_rate' => '8.81',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Standard Balloon Kit', 'sku' => 'CL-BALLOON-STD', 'category' => 'inventory', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Deluxe Balloon Kit', 'sku' => 'CL-BALLOON-DLX', 'category' => 'inventory', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Clown Costume Set A', 'sku' => 'CL-COST-A', 'category' => 'inventory', 'unit_cost' => 90, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Prop Bag Birthday', 'sku' => 'CL-PROP-BDAY', 'category' => 'inventory', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Birthday Show Package', 'sku' => 'SVC-BDAY', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Balloon Station Hour', 'sku' => 'SVC-BALLOON-HR', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Festival Walk Block', 'sku' => 'SVC-WALK', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'School Assembly', 'sku' => 'SVC-SCHOOL', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 275, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Brooks', 'email' => 'elena@parkhillparents.example', 'phone' => '(303) 555-4401', 'company' => 'Park Hill Parents Club', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80207', 'address' => '2200 Dahlia St'],
            ['name' => 'Omar Castillo', 'email' => 'omar@aurorafestivals.example', 'phone' => '(303) 555-4410', 'company' => 'Aurora Summer Festivals', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '9800 E Colfax Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@boulderptas.example', 'phone' => '(303) 555-4422', 'company' => 'Boulder Elementary PTA', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1400 Mapleton Ave'],
            ['name' => 'Jake Morales', 'email' => 'jake@littletonrec.example', 'phone' => '(303) 555-4433', 'company' => 'Littleton Rec Dept', 'city' => 'Littleton', 'state' => 'CO', 'zip' => '80120', 'address' => '5800 S Windermere St'],
            ['name' => 'Sara Kim', 'email' => 'sara@denvergarden.example', 'phone' => '(303) 555-4444', 'company' => 'Denver Garden Club', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '3330 Brighton Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday show — Park Hill', 'service_type' => 'birthday', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 225],
            ['customer' => 1, 'title' => 'Festival walk — Aurora', 'service_type' => 'walkaround', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 540],
            ['customer' => 2, 'title' => 'School assembly — Boulder', 'service_type' => 'school', 'status' => 'quoted', 'sq_ft' => 250, 'quoted_amount' => 275],
            ['customer' => 3, 'title' => 'Balloon station — Littleton', 'service_type' => 'balloon', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 285, 'final_amount' => 285],
            ['customer' => 4, 'title' => 'Corporate family day — Garden Club', 'service_type' => 'corporate', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Giggleridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.81/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2) : 0,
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
            ['title' => 'Load-out check — Park Hill birthday'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Show call — Aurora festival'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'show',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Time a Birthday Clown Set',
                'excerpt' => 'Run-sheets beat winging it.',
                'cover' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Giggleridge maps arrival, games, balloons, and load-out so parents know when the fun starts and ends.",
            ],
            [
                'title' => 'Balloon Kits Without Empty Bags Mid-Party',
                'excerpt' => 'Stock counts matter.',
                'cover' => 'https://images.unsplash.com/photo-1464349153735-7db4519d7a5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every station leaves with counted balloons and a refill bag logged to the booking.",
            ],
            [
                'title' => 'Festival Walk-Arounds That Respect Breaks',
                'excerpt' => 'Roaming needs a map.',
                'cover' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule photo zones and water breaks before call time — not after the first heat wave.",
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
            ['category' => 'issues', 'title' => 'Clown arrived without balloon pump', 'body' => "1. Check kit checklist on the job.
2. Dispatch spare pump from warehouse.
3. Log CAPA against costume set.
4. Confirm next booking kit before load-out."],
            ['category' => 'issues', 'title' => 'Child allergy note missed', 'body' => "Pause food-adjacent bits, review guest notes, update the project, and notify parent contact."],
            ['category' => 'guides', 'title' => 'Prep checklist before a birthday show', 'body' => "1. Confirm address and parking.
2. Pull costume and prop bag.
3. Count balloon kit.
4. Print run-sheet."],
            ['category' => 'guides', 'title' => 'From quote to show day', 'body' => "Quote.
Deposit.
Kit assign.
Travel window.
Show.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add party contacts.
2. Create a show booking.
3. Schedule prep and call times.
4. Track kits and costumes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: kit notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Weekend kit inventory shows zero', 'body' => "Return kits from completed jobs. Adjust after physical count. Check open balloon stations."],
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
