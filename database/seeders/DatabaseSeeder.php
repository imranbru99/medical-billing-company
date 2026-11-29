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
                'phone' => '(919) 555-0415',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ledgerwell.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-0415',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'billing@ledgerwell.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-0415',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ledgerwell Medical Billing',
            'company_phone' => '(919) 555-0415',
            'company_email' => 'hello@ledgerwell.example',
            'whatsapp' => '19195550415',
            'service_area' => 'Raleigh, Durham, Cary & Wake County practices (remote US clients welcome)',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'RCM Monthly Retainer (small)', 'sku' => 'RCM-RET-S', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'RCM Monthly Retainer (mid)', 'sku' => 'RCM-RET-M', 'category' => 'service', 'unit_cost' => 1400, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Denial Recovery Project', 'sku' => 'DEN-PROJ-1', 'category' => 'service', 'unit_cost' => 600, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Coding Review Block (10 hrs)', 'sku' => 'COD-10H', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'Patient Statement Cycle', 'sku' => 'STMT-CYC-1', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Credentialing Coordination', 'sku' => 'CRED-1', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Onboarding Implementation', 'sku' => 'ONB-IMP-1', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 2500, 'stock_qty' => 999],
            ['name' => 'Monthly Performance Packet', 'sku' => 'RPT-MON-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Elena Vargas', 'email' => 'elena@oakridgefp.example', 'phone' => '(919) 555-3301', 'company' => 'Oak Ridge Family Practice', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27609', 'address' => '4200 Six Forks'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@durhamortho.example', 'phone' => '(919) 555-3310', 'company' => 'Durham Ortho Group', 'city' => 'Durham', 'state' => 'NC', 'zip' => '27707', 'address' => '3500 Chapel Hill'],
            ['name' => 'Sofia Patel', 'email' => 'sofia@caryderm.example', 'phone' => '(919) 555-3399', 'company' => 'Cary Dermatology', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27513', 'address' => '100 Weston Pkwy'],
            ['name' => 'James Whitaker', 'email' => 'james@wakepeds.example', 'phone' => '(919) 555-3188', 'company' => 'Wake Pediatrics', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27615', 'address' => '8400 Falls of Neuse'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@triangleent.example', 'phone' => '(919) 555-3177', 'company' => 'Triangle ENT', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27607', 'address' => '3000 New Bern'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Onboarding — Oak Ridge FP', 'service_type' => 'onboard', 'status' => 'scheduled', 'sq_ft' => 1200, 'quoted_amount' => 2500],
            ['customer' => 1, 'title' => 'Claims mgmt — Durham Ortho', 'service_type' => 'claims', 'status' => 'in_progress', 'sq_ft' => 4800, 'quoted_amount' => 3200],
            ['customer' => 2, 'title' => 'Coding block — Cary Derm', 'service_type' => 'coding', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 950],
            ['customer' => 3, 'title' => 'Denial recovery — Wake Peds', 'service_type' => 'denial', 'status' => 'completed', 'sq_ft' => 900, 'quoted_amount' => 4100, 'final_amount' => 4100],
            ['customer' => 4, 'title' => 'Monthly report — Triangle ENT', 'service_type' => 'report', 'status' => 'invoiced', 'sq_ft' => 2100, 'quoted_amount' => 0, 'final_amount' => 1800],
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
                    'notes' => 'Seeded demo job for Ledgerwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Onboarding kickoff — Oak Ridge'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'kickoff',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Denial review — Wake Peds'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Clean Claim Rate Is Not the Whole Story',
                'excerpt' => 'First-pass success still needs denial discipline.',
                'cover' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ledgerwell tracks both clean claims and aged denial owners so cash is not theoretical.",
            ],
            [
                'title' => 'Onboarding Checklists That Prevent Month-Two Chaos',
                'excerpt' => 'Fee schedules and payer portals first.',
                'cover' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80',
                'body' => "We refuse to go live until charge capture gaps are written down.",
            ],
            [
                'title' => 'Patient Statements Without Blame Tone',
                'excerpt' => 'Balances need clarity, not shame.',
                'cover' => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Statement cycles stay scheduled and branded for each practice.",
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
            ['category' => 'issues', 'title' => 'Denial spike after payer update', 'body' => "Tag the payer rule change, create a denial project, and assign resubmit owners."],
            ['category' => 'issues', 'title' => 'Client says deposits do not match report', 'body' => "Reconcile ERA posting dates vs bank deposits on the client project file."],
            ['category' => 'guides', 'title' => 'Practice checklist before RCM onboarding', 'body' => "Provide fee schedule. Payer enrollment list. Clearinghouse access. Sample superbills."],
            ['category' => 'guides', 'title' => 'From onboarding to steady-state RCM', 'body' => "Kickoff.
Mapping.
Go-live.
Weekly worklists.
Monthly report."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add client practices.
2. Create an RCM project.
3. Schedule kickoffs and reviews.
4. Track service retainers.
5. Invoice clients and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: client projects, worklists, invoices.
Staff: claim notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Retainer invoice missing for active client', 'body' => "Confirm project status is invoiced/active and generate the monthly retainer invoice."],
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
