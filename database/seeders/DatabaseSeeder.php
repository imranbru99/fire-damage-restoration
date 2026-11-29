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
                'phone' => '(602) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@emberlanerecovery.com'],
            [
                'name' => 'Lena Ortiz',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@emberlanerecovery.com'],
            [
                'name' => 'Derek Quinn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Emberlane Recovery',
            'company_phone' => '(602) 555-0188',
            'company_email' => 'hello@emberlanerecovery.com',
            'whatsapp' => '16025550188',
            'service_area' => 'Phoenix, Scottsdale, Mesa & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Emergency Board-Up (opening)', 'sku' => 'FIR-BU-1', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'HEPA Air Scrubber (day)', 'sku' => 'FIR-AS-1', 'category' => 'equipment', 'unit_cost' => 22, 'unit_price' => 85, 'stock_qty' => 18],
            ['name' => 'Thermal Fog Odor Treatment (room)', 'sku' => 'FIR-OD-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Soot Cleaning Labor (hour)', 'sku' => 'FIR-CL-1', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Content Pack-Out Bin (day)', 'sku' => 'FIR-BIN-1', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 220],
            ['name' => 'Dry Cleaning Sponge Case', 'sku' => 'FIR-SP-1', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'PPE Kit (crew/day)', 'sku' => 'FIR-PPE-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 60],
            ['name' => 'Ozone / Hydroxyl Machine (day)', 'sku' => 'FIR-OZ-1', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 110, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Brooks', 'email' => 'maya@example.com', 'phone' => '(602) 555-4401', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4120 E Camelback Rd'],
            ['name' => 'Jonah Hale', 'email' => 'jonah@desertlinebuilds.com', 'phone' => '(480) 555-4410', 'company' => 'Desertline Builds', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7300 E Indian School Rd'],
            ['name' => 'Priya Nair', 'email' => 'ops@valleyflats.com', 'phone' => '(480) 555-4499', 'company' => 'Valley Flats PM', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill Ave'],
            ['name' => 'Chris Vega', 'email' => 'chris.vega@example.com', 'phone' => '(480) 555-4188', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '250 N Center St'],
            ['name' => 'Hannah Cho', 'email' => 'hannah@suncrestrealty.org', 'phone' => '(602) 555-4177', 'company' => 'Suncrest Realty', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '5080 N 40th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Kitchen grease fire — cabinets & ceiling', 'service_type' => 'soot_cleanup', 'status' => 'scheduled', 'sq_ft' => 380, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Unit fire — board-up + smoke odor', 'service_type' => 'board_up', 'status' => 'in_progress', 'sq_ft' => 1100, 'quoted_amount' => 9800],
            ['customer' => 2, 'title' => 'Corridor smoke contamination', 'service_type' => 'smoke_odor', 'status' => 'quoted', 'sq_ft' => 2400, 'quoted_amount' => 15200],
            ['customer' => 3, 'title' => 'Garage fire — structural clean', 'service_type' => 'structural', 'status' => 'completed', 'sq_ft' => 520, 'quoted_amount' => 6100, 'final_amount' => 5950],
            ['customer' => 4, 'title' => 'Listing fire — full content pack-out', 'service_type' => 'pack_out', 'status' => 'invoiced', 'sq_ft' => 1900, 'quoted_amount' => 11400, 'final_amount' => 11180],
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
                    'notes' => 'Seeded demo fire loss for Emberlane ERP. sq_ft is affected area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.086, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.086, 2) : 0,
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
            ['title' => 'Board-up — Brooks kitchen fire'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'board_up',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Odor check — Desertline Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inspection',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What To Do in the First Hours After a House Fire',
                'excerpt' => 'Safety, insurance, board-up, and why wiping soot too early can make stains permanent.',
                'cover' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1400&q=80',
                'body' => "Wait for fire officials to clear re-entry. Contact your insurer, then call Emberlane for emergency board-up and mitigation. Photograph damage if safe, and avoid wiping soot — incorrect cleaning can permanently set stains into finishes.",
            ],
            [
                'title' => 'Why Smoke Odor Survives After Surface Cleaning',
                'excerpt' => 'Odor lives in porous materials and HVAC — fragrance is not remediation.',
                'cover' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1400&q=80',
                'body' => "Smoke particles embed in drywall, fabrics, and ductwork. Emberlane combines surface cleaning, specialty treatments, and HEPA air scrubbing so rooms are actually livable again — not just sprayed with scent.",
            ],
            [
                'title' => 'Kitchen Grease Fires: Protein Soot Needs Pros',
                'excerpt' => 'Sticky yellowish residue smears easily and contaminates cabinets and ceilings fast.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1400&q=80',
                'body' => "Protein fires from cooking leave residue that requires careful chemistry. Emberlane isolates the zone, protects adjacent rooms, and cleans cabinets, ceilings, and returns with methods matched to the soot type.",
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
            ['category' => 'issues', 'title' => 'Odor returns after air scrubbers leave', 'body' => "1. Re-check HVAC returns and duct contamination.\n2. Inspect porous finishes and insulation.\n3. Confirm soft goods were cleaned or removed.\n4. Resume specialty odor treatment if needed."],
            ['category' => 'issues', 'title' => 'Adjuster asks for fire mitigation documentation', 'body' => "Export photos, inventories, board-up measurements, equipment logs, and daily notes from the job record. Emberlane stores these on the project so invoices match the mitigation file."],
            ['category' => 'guides', 'title' => 'Homeowner checklist before the crew arrives', 'body' => "Clear driveways for trucks. Secure pets. Note gate codes. Have insurance policy numbers ready. Do not wipe soot. Photograph damage if officials allow safe entry."],
            ['category' => 'guides', 'title' => 'Fire mitigation timeline from board-up to rebuild handoff', 'body' => "Hour 0–4: Secure openings.\nDay 0–1: Assess soot type, pack-out if needed.\nDays 1–5: Structural and content cleaning, odor treatment.\nFinal: Clean-to-rebuild docs and handoff."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers.\n2. Create a fire job with sq ft and quote.\n3. Schedule board-up and inspections.\n4. Track scrubbers and supplies.\n5. Invoice and record payments.\n6. Use AI Studio for blog drafts.\n7. Update Settings for phone, WhatsApp, tax."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Equipment stock shows zero but scrubbers are on trucks', 'body' => "Check open jobs still holding rented days. Return gear on completed projects. Adjust stock_qty on Products after physical count."],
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
