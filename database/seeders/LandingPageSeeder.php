<?php

namespace Database\Seeders;

use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingPlan;
use App\Models\LandingTestimonial;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // Clean up legacy sample plan/feature titles if replaced by upgraded tier names
        LandingPlan::where('name', 'Free Trial')->delete();

        // ── Site Settings (preserve uploaded media paths if admin already set them) ──
        $settings = [
            // Branding
            ['setting_key' => 'site_name', 'setting_value' => 'ZytrixonLabs', 'setting_group' => 'branding'],
            ['setting_key' => 'site_tagline', 'setting_value' => 'Cloud Laboratory Information System (LIS) for smart POS billing, ASTM/HL7 analyzer sync, B2B partner settlements, and QR-verified reporting.', 'setting_group' => 'branding'],
            ['setting_key' => 'primary_color', 'setting_value' => '#0284c7', 'setting_group' => 'branding'],

            // Home Page
            ['setting_key' => 'hero_title', 'setting_value' => 'Precision Software for *Modern Laboratories*', 'setting_group' => 'home'],
            ['setting_key' => 'hero_subtitle', 'setting_value' => 'The complete cloud LIS built for pathology clinics, B2B collection chains, and diagnostic hubs. Automate billing, interface 200+ analyzers, and deliver QR-verified PDF reports instantly.', 'setting_group' => 'home'],
            ['setting_key' => 'hero_cta_text', 'setting_value' => 'Book a Live Demo', 'setting_group' => 'home'],
            ['setting_key' => 'hero_cta_url', 'setting_value' => '/enquiry', 'setting_group' => 'home'],
            ['setting_key' => 'home_stats_title', 'setting_value' => 'Powering 500+ NABL-Ready Labs & Diagnostic Networks', 'setting_group' => 'home'],
            ['setting_key' => 'home_stats_logos', 'setting_value' => 'METROLAB DIAGNOSTICS, QUANTUM PATHCARE, COREPATH HEALTH, APEXVUE LABS, LIFEBLOOM CLINICS, WELLCARE DIAGNOSTICS', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_1_val', 'setting_value' => '12M+', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_1_label', 'setting_value' => 'Verified PDF Reports', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_2_val', 'setting_value' => '99.9%', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_2_label', 'setting_value' => 'Cloud Platform Uptime', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_3_val', 'setting_value' => '200+', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_3_label', 'setting_value' => 'Analyzers Supported', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_4_val', 'setting_value' => '40%', 'setting_group' => 'home'],
            ['setting_key' => 'home_hero_stat_4_label', 'setting_value' => 'Faster Turnaround Time', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_title', 'setting_value' => 'Tired of Manual *Paper Friction*?', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_desc', 'setting_value' => 'Disconnected spreadsheets, manual analyzer typing, and settlement disputes cause sample bottlenecks, billing leakages, and delayed patient care.', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_old_1', 'setting_value' => 'Manual machine typing & transcription errors', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_new_1', 'setting_value' => 'Bi-directional ASTM / HL7 machine auto-sync', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_old_2', 'setting_value' => 'Spreadsheet B2B & referral commission delays', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_new_2', 'setting_value' => 'Real-time B2B wallets & instant partner payouts', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_old_3', 'setting_value' => 'Patients calling reception for report status', 'setting_group' => 'home'],
            ['setting_key' => 'home_friction_new_3', 'setting_value' => 'Automated WhatsApp & QR Patient Portal delivery', 'setting_group' => 'home'],
            ['setting_key' => 'home_features_title', 'setting_value' => 'Everything your diagnostic lab needs in one OS.', 'setting_group' => 'home'],
            ['setting_key' => 'home_features_desc', 'setting_value' => 'Purpose-built modules connecting front-desk POS billing, bench analyzers, pathologist sign-off, inventory stock, and franchise partners.', 'setting_group' => 'home'],
            ['setting_key' => 'home_steps_title', 'setting_value' => 'Four Steps to Lab Automation', 'setting_group' => 'home'],
            ['setting_key' => 'home_steps_list', 'setting_value' => 'Register & Barcode Sample, Sync Analyzer Results, Verify & E-Sign PDF, Auto-Deliver on WhatsApp', 'setting_group' => 'home'],
            ['setting_key' => 'home_connect_title', 'setting_value' => 'Seamlessly Connects With Your Lab Ecosystem', 'setting_group' => 'home'],
            ['setting_key' => 'home_connect_list', 'setting_value' => 'ASTM E1394 Analyzers, HL7 2.x Instruments, Sysmex & Mindray, Erba Biochemistry, WhatsApp API, Razorpay & UPI, Thermal Barcode Printers, Cloudflare R2 Storage', 'setting_group' => 'home'],
            ['setting_key' => 'home_testimonial_title', 'setting_value' => 'Trusted by Pathologists & Lab Directors', 'setting_group' => 'home'],
            ['setting_key' => 'home_pricing_title', 'setting_value' => 'Transparent Pricing for Every Lab Size', 'setting_group' => 'home'],
            ['setting_key' => 'home_pricing_desc', 'setting_value' => 'Start with your main lab and scale across unlimited branches, B2B collection centers, and connected analyzers with zero hidden charges.', 'setting_group' => 'home'],

            // About Page
            ['setting_key' => 'about_story_title', 'setting_value' => 'Our Clinical Mission', 'setting_group' => 'about'],
            ['setting_key' => 'about_title', 'setting_value' => 'Precision in Every *Diagnostic Pulse*', 'setting_group' => 'about'],
            ['setting_key' => 'about_story_desc', 'setting_value' => 'We build the digital nervous system behind high-throughput pathology laboratories—making sample tracking, clinical reporting, and B2B operations effortless.', 'setting_group' => 'about'],
            ['setting_key' => 'about_heritage_subtitle', 'setting_value' => 'Our Story', 'setting_group' => 'about'],
            ['setting_key' => 'about_heritage_title', 'setting_value' => 'Built by Engineers & *Veteran Pathologists*.', 'setting_group' => 'about'],
            ['setting_key' => 'about_description', 'setting_value' => 'ZytrixonLabs emerged from real diagnostic bench bottlenecks: technicians copying analyzer printouts by hand, collection centers waiting days for rate reconciliation, and patients calling repeatedly for reports. We unified every step into one reliable, cloud-first LIS.', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_labs', 'setting_value' => '500+', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_labs_label', 'setting_value' => 'Labs Integrated', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_uptime', 'setting_value' => '99.9%', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_uptime_label', 'setting_value' => 'Cloud Uptime', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_reports', 'setting_value' => '1.2M+', 'setting_group' => 'about'],
            ['setting_key' => 'about_stat_reports_label', 'setting_value' => 'Monthly Reports', 'setting_group' => 'about'],
            ['setting_key' => 'about_values_subtitle', 'setting_value' => 'Engineering Values', 'setting_group' => 'about'],
            ['setting_key' => 'about_values_title', 'setting_value' => 'Three Pillars of *Clinical Trust*', 'setting_group' => 'about'],
            ['setting_key' => 'about_roadmap_title', 'setting_value' => 'Our Platform *Evolution*', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_date_1', 'setting_value' => 'Mar 2024', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_title_1', 'setting_value' => 'Core Cloud LIS Launch', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_desc_1', 'setting_value' => 'POS billing, smart age/sex reporting, and QR verification shipped.', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_date_2', 'setting_value' => 'Aug 2024', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_title_2', 'setting_value' => 'Analyzer Bridge Agent', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_desc_2', 'setting_value' => 'Plug-and-play RS-232 serial & TCP driver for 200+ analyzers.', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_date_3', 'setting_value' => 'Feb 2025', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_title_3', 'setting_value' => 'B2B Partner & Field Suite', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_desc_3', 'setting_value' => 'Collection center wallets, doctor payouts, and phlebotomist home visit app.', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_date_4', 'setting_value' => '2026 & Beyond', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_title_4', 'setting_value' => 'Scale Across Cities', 'setting_group' => 'about'],
            ['setting_key' => 'about_milestone_desc_4', 'setting_value' => 'External booking API, outsourced PDF merging, and MySQL multi-branch scale.', 'setting_group' => 'about'],
            ['setting_key' => 'about_cta_title', 'setting_value' => 'Ready to *Modernize Your Lab*?', 'setting_group' => 'about'],
            ['setting_key' => 'about_cta_desc', 'setting_value' => 'Join high-growth diagnostic centers running faster turnarounds and automated B2B operations.', 'setting_group' => 'about'],

            // Features & How It Works & Pricing Page Hero Copy
            ['setting_key' => 'features_hero_title', 'setting_value' => 'Engineered for *Diagnostic Precision*', 'setting_group' => 'features'],
            ['setting_key' => 'features_hero_desc', 'setting_value' => 'Every module your pathology center needs—from barcoded sample reception and analyzer bridges to smart QR PDFs, inventory consumption, and franchise accounting.', 'setting_group' => 'features'],
            ['setting_key' => 'how_hero_title', 'setting_value' => 'How ZytrixonLabs *Automates Your Lab*', 'setting_group' => 'how'],
            ['setting_key' => 'how_hero_desc', 'setting_value' => 'Track every sample from patient check-in and tube barcoding to direct analyzer import, doctor digital approval, and automated delivery.', 'setting_group' => 'how'],
            ['setting_key' => 'pricing_hero_subtitle', 'setting_value' => 'Predictable SaaS Plans', 'setting_group' => 'pricing'],
            ['setting_key' => 'pricing_hero_title', 'setting_value' => 'Choose Your *Growth Plan*', 'setting_group' => 'pricing'],
            ['setting_key' => 'pricing_hero_desc', 'setting_value' => 'Simple monthly plans designed for independent clinics, busy diagnostic centers, and multi-branch pathology networks.', 'setting_group' => 'pricing'],
            ['setting_key' => 'pricing_faq_title', 'setting_value' => 'Billing & Plan *Questions*', 'setting_group' => 'pricing'],
            ['setting_key' => 'pricing_cta_title', 'setting_value' => 'Upgrade Your *Diagnostic Operations*', 'setting_group' => 'pricing'],
            ['setting_key' => 'pricing_cta_desc', 'setting_value' => 'Book a personalized walkthrough and migrate your existing test catalog in under 48 hours.', 'setting_group' => 'pricing'],

            // Contact & Social
            ['setting_key' => 'contact_email', 'setting_value' => 'support@zytrixonlabs.com', 'setting_group' => 'contact'],
            ['setting_key' => 'contact_phone', 'setting_value' => '+91 98765 43210', 'setting_group' => 'contact'],
            ['setting_key' => 'contact_address', 'setting_value' => 'Boring Road, Patna / New Delhi, India', 'setting_group' => 'contact'],
            ['setting_key' => 'contact_whatsapp', 'setting_value' => '+91 98765 43210', 'setting_group' => 'contact'],
            ['setting_key' => 'social_twitter', 'setting_value' => '#', 'setting_group' => 'social'],
            ['setting_key' => 'social_facebook', 'setting_value' => '#', 'setting_group' => 'social'],
            ['setting_key' => 'social_linkedin', 'setting_value' => '#', 'setting_group' => 'social'],
            ['setting_key' => 'social_instagram', 'setting_value' => '#', 'setting_group' => 'social'],

            // SEO
            ['setting_key' => 'meta_title', 'setting_value' => 'ZytrixonLabs - Cloud LIS & Diagnostic Management Software', 'setting_group' => 'seo'],
            ['setting_key' => 'meta_description', 'setting_value' => 'Cloud pathology lab software with Smart POS, ASTM/HL7 machine interfacing, B2B collection center wallets, QR PDF reports, and WhatsApp patient delivery.', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_home_title', 'setting_value' => 'ZytrixonLabs - Precision Cloud LIS for Modern Diagnostic Labs', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_home_description', 'setting_value' => 'Automate pathology billing, analyzer interfacing, pathologist sign-off, B2B commission settlements, and QR PDF report delivery.', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_home_keywords', 'setting_value' => 'ZytrixonLabs, pathology lab software, cloud LIS, diagnostic center software, ASTM HL7 machine interfacing, LIMS India', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_features_title', 'setting_value' => 'Features - ZytrixonLabs Cloud LIS', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_pricing_title', 'setting_value' => 'Plans & Pricing - ZytrixonLabs Cloud LIS', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_about_title', 'setting_value' => 'About Us - ZytrixonLabs', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_faq_title', 'setting_value' => 'Help & FAQs - ZytrixonLabs Cloud LIS', 'setting_group' => 'seo'],
            ['setting_key' => 'seo_contact_title', 'setting_value' => 'Contact Sales & Support - ZytrixonLabs', 'setting_group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                $setting
            );
            Cache::forget("site_setting.{$setting['setting_key']}");
        }

        // Default nullable media keys only if missing (never overwrite uploaded files)
        foreach ([
            ['setting_key' => 'site_logo', 'setting_value' => null, 'setting_group' => 'branding'],
            ['setting_key' => 'site_logo_dark', 'setting_value' => null, 'setting_group' => 'branding'],
            ['setting_key' => 'site_logo_sm', 'setting_value' => null, 'setting_group' => 'branding'],
            ['setting_key' => 'site_favicon', 'setting_value' => null, 'setting_group' => 'branding'],
            ['setting_key' => 'hero_image', 'setting_value' => null, 'setting_group' => 'home'],
            ['setting_key' => 'about_image', 'setting_value' => null, 'setting_group' => 'about'],
        ] as $mediaDefault) {
            SiteSetting::firstOrCreate(
                ['setting_key' => $mediaDefault['setting_key']],
                $mediaDefault
            );
        }

        // ── Landing Features (12 Comprehensive Enterprise Modules) ──
        $features = [
            [
                'title' => 'Smart POS Billing & Sample Barcoding',
                'description' => 'Lightning-fast patient registration with test bundles, health packages, membership tiers, voucher discounts, split UPI/cash settlement, and instant 80mm thermal or barcode stickers.',
                'icon' => 'feather-zap',
                'color' => 'primary',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Bi-Directional Machine Interfacing',
                'description' => 'Connect CBC hematology counters, biochemistry analyzers, and electrolyte machines via RS-232 serial or TCP using our lightweight Windows Bridge Agent over ASTM E1394 & HL7.',
                'icon' => 'feather-cpu',
                'color' => 'info',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Automated Smart QR PDF Reporting',
                'description' => 'Age- and gender-specific reference ranges, formula auto-calculation, continuous smart page packing, pathologist e-signatures, and tamper-evident QR verification.',
                'icon' => 'feather-file-text',
                'color' => 'success',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'B2B Collection Center Wallets & Portals',
                'description' => 'Dedicated login portals for collection centers, referring doctors, and field agents with prepaid wallet ledger tracking, B2B rate floors, and one-click payouts.',
                'icon' => 'feather-briefcase',
                'color' => 'warning',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Multi-Branch Cloud Architecture',
                'description' => 'Manage central processing hubs and satellite collection branches from one tenant-isolated workspace with branch-scoped settings, custom letterheads, and analytics.',
                'icon' => 'feather-git-branch',
                'color' => 'danger',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Home Collection & Phlebotomist App',
                'description' => 'Assign doorstep pickups to field phlebotomists, log en-route/collected sample status timestamps, collect partial dues on site, and reconcile reception cash handovers.',
                'icon' => 'feather-navigation',
                'color' => 'teal',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Reagent Inventory & Auto-Deduction',
                'description' => 'Track test kits, reagent batches, supplier purchase orders, inter-branch stock transfers, and automatically deduct consumable stock whenever a test report is approved.',
                'icon' => 'feather-package',
                'color' => 'purple',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'Doctor & Agent Commission Settlements',
                'description' => 'Configure test-wise percentage or fixed referral rules per partner, monitor unpaid vs settled dues, and download transparent PDF settlement statements.',
                'icon' => 'feather-trending-up',
                'color' => 'primary',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'title' => 'Culture, Sensitivity & Widal Layouts',
                'description' => 'Specialized clinical layouts for Microbiology organism/antibiotic sensitivity tables, Widal slide titres, and rich interpretive notes without breaking page flow.',
                'icon' => 'feather-clipboard',
                'color' => 'info',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'title' => 'Outsourced Lab PDF Auto-Merging',
                'description' => 'Upload partner reference-lab PDFs and automatically stamp your laboratory letterhead, header, footer, and patient barcode wrapper cleanly onto the final downloadable file.',
                'icon' => 'feather-layers',
                'color' => 'warning',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'External Website Booking & Tracking API',
                'description' => 'Connect your public diagnostic website directly via token-authenticated APIs for online test catalog display, home-visit bookings, patient SSO, and live report status.',
                'icon' => 'feather-globe',
                'color' => 'success',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'title' => 'Patient Portal & Bank-Grade Security',
                'description' => 'Patients log in securely with phone/bill verification to view invoices and download verified reports anytime. Protected by role permissions, audit logs, and encrypted R2 storage.',
                'icon' => 'feather-shield',
                'color' => 'dark',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($features as $feature) {
            LandingFeature::updateOrCreate(['title' => $feature['title']], $feature);
        }

        // ── Testimonials (6 Detailed Social Proof Stories) ──
        $testimonials = [
            [
                'author_name' => 'Dr. Rajesh Khanna',
                'author_role' => 'Chief Pathologist & MD',
                'author_company' => 'KH Precision Labs',
                'quote' => 'Since switching to ZytrixonLabs, our report turnaround dropped by 40%. Connecting our Sysmex hematology and biochemistry analyzers eliminated manual re-checking.',
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'author_name' => 'Anu Mishra',
                'author_role' => 'Managing Director',
                'author_company' => 'Apex Diagnostic Network',
                'quote' => 'The B2B Partner Portal transformed how we onboard collection centers. Prepaid wallets and automatic commission logs cut our monthly settlement work from 3 days to 15 minutes.',
                'rating' => 5,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'author_name' => 'Dr. Priya Sharma',
                'author_role' => 'Lab Administrator',
                'author_company' => 'LifeCare Diagnostics',
                'quote' => 'Managing 5 branches and our field phlebotomists used to take dozens of phone calls daily. Now sample barcodes, cash handovers, and WhatsApp report links run on autopilot.',
                'rating' => 5,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'author_name' => 'Vikramaditya Sen',
                'author_role' => 'Founder',
                'author_company' => 'CorePath Reference Lab',
                'quote' => 'Even outsourced partner reports get branded cleanly with our header and QR code in seconds. Patients love downloading reports straight from the portal.',
                'rating' => 5,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'author_name' => 'Dr. Meenakshi Nair',
                'author_role' => 'Consultant Microbiologist',
                'author_company' => 'WellCare Diagnostics',
                'quote' => 'Culture & sensitivity tables, Widal titres, and abnormal flagging print cleanly without awkward page breaks. Our NABL audit review praised the report readability.',
                'rating' => 5,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'author_name' => 'Sandeep Kulkarni',
                'author_role' => 'Operations Head',
                'author_company' => 'Metro Care Chains',
                'quote' => 'Automatic reagent inventory deduction after result approval gave us exact cost-per-test visibility and stopped sudden stockouts of ELISA and biochemistry kits.',
                'rating' => 5,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            LandingTestimonial::updateOrCreate(['author_name' => $testimonial['author_name']], $testimonial);
        }

        // ── FAQs (12 Questions Across General, Pricing & Technical) ──
        $faqs = [
            [
                'question' => 'Can I connect my existing hematology and biochemistry analyzers?',
                'answer' => 'Yes. ZytrixonLabs connects with 200+ analyzers using ASTM E1394, HL7 2.x, or custom serial/TCP protocols through our lightweight Windows Bridge Agent—so CBC, biochemistry, and hormone values flow straight into result entry.',
                'category' => 'technical',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'How quickly can our laboratory go live?',
                'answer' => 'Most single-center and multi-branch labs go live within 24 to 48 hours. We include a pre-seeded global master test catalog with normal ranges, formulas, and units so your team only adjusts pricing and letterhead branding.',
                'category' => 'general',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Can I manage B2B collection centers and referring doctors separately?',
                'answer' => 'Yes. Collection centers, doctors, and agents get isolated Partner Portals with custom B2B price floors, prepaid wallet balances, real-time sample status, and downloadable PDF commission settlement statements.',
                'category' => 'general',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'Does the platform support field phlebotomists and home collection?',
                'answer' => 'Yes. Phlebotomists have a mobile-friendly dashboard to view assigned time slots, mark sample collection statuses (En Route, Arrived, Collected, Dispatched), collect pending payments, and reconcile cash handovers with reception.',
                'category' => 'general',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Can patients download their reports online without calling reception?',
                'answer' => 'Yes. Every report PDF carries a unique QR verification link and patients can sign in to the self-service Patient Portal using their registered phone number and bill/patient ID to view invoices and download verified PDFs.',
                'category' => 'technical',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'Do you offer a live demo or onboarding walkthrough before subscribing?',
                'answer' => 'Yes. You can book a tailored live demo via our Enquiry page with sample test billing, analyzer simulation, and multi-branch permissions before choosing a plan.',
                'category' => 'pricing',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'question' => 'Are there hidden per-report fees or extra charges for analyzer drivers?',
                'answer' => 'No. Each plan clearly states branch and report limits upfront. Standard PDF templates, QR verification, and patient portal access are included without surprise per-click charges.',
                'category' => 'pricing',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'question' => 'Can we upgrade from a single lab plan to multi-branch later?',
                'answer' => 'Yes. Because your database is already multi-branch ready from day one, upgrading adds branches, partner portals, and custom letterhead overrides immediately without migrating data.',
                'category' => 'pricing',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'question' => 'Is the B2B Partner Portal available in Starter or Professional plans?',
                'answer' => 'The full B2B Partner Portal (Collection Centers, Referring Doctors, Agents, and Wallet Settlements) is included starting in the Professional and Enterprise Network tiers.',
                'category' => 'pricing',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'question' => 'How are patient PDFs, attachments, and database backups stored?',
                'answer' => 'Generated PDFs, letterheads, and automated daily MySQL SQL dumps are stored securely on S3-compatible Cloudflare R2 encrypted object storage with role-based access control.',
                'category' => 'technical',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'question' => 'Can we connect our existing website for online home collection bookings?',
                'answer' => 'Yes. Our REST Booking & Tracking API lets your marketing website fetch live lab tests, packages, branch availability, submit online bookings, and let patients track sample progress via phone & bill number.',
                'category' => 'technical',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'question' => 'Can we bulk-import our existing tests, doctors, and B2B price lists?',
                'answer' => 'Yes. Built-in Excel/CSV bulk importers let you migrate existing patients, doctors, collection centers, and test catalogs quickly while preserving validation integrity.',
                'category' => 'general',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            LandingFaq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        // ── Landing Plans (3 Complete SaaS Tiers) ──
        $plans = [
            [
                'name' => 'Starter Lab',
                'price_text' => '₹999/month',
                'badge' => null,
                'features' => [
                    '1 Main Laboratory Branch',
                    'Smart POS Billing & 80mm / A4 Receipts',
                    'Up to 1,500 Patient Reports / Month',
                    'QR-Verified PDF Reports & Digital Sign-Off',
                    'Pre-Seeded Global Test & Range Library',
                    'Patient Self-Service Download Portal',
                    'Daily Encrypted Cloud R2 Backups',
                ],
                'cta_text' => 'Request Starter Demo',
                'cta_link' => '/enquiry',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Professional',
                'price_text' => '₹2,499/month',
                'badge' => 'Most Popular',
                'features' => [
                    'Unlimited Patients & Diagnostic Reports',
                    'Bi-Directional ASTM / HL7 Analyzer Bridge',
                    'B2B Collection Center, Doctor & Agent Portals',
                    'Prepaid CC Wallets & Commission Settlements',
                    'Home Collection & Phlebotomist Field Workflow',
                    'Reagent Inventory & Auto Stock Deduction',
                    'Culture, Sensitivity & Widal Report Templates',
                    'Priority WhatsApp & Onboarding Support',
                ],
                'cta_text' => 'Get Professional',
                'cta_link' => '/enquiry',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise Network',
                'price_text' => 'Custom',
                'badge' => 'Multi-Branch',
                'features' => [
                    'Everything in Professional Included',
                    'Unlimited Cities, Labs & Collection Hubs',
                    'Branch-Level Pricing & Custom Letterheads',
                    'Outsourced Reference PDF Header-Footer Merging',
                    'External Website Booking, SSO & Tracking API',
                    'Custom Role Permissions & Full Audit Trails',
                    'Dedicated Account Engineer & Custom SLA',
                ],
                'cta_text' => 'Contact Enterprise Sales',
                'cta_link' => '/contact',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            LandingPlan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
