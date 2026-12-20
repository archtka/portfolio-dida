<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'App Pegawai (HRIS & RESTful API)',
                'slug' => 'app-pegawai',
                'category' => 'Laravel',
                'role' => 'Fullstack Laravel Developer',
                'period' => '2025 – 2026',
                'summary' => 'End-to-end employee management system (Employees, Departments, Positions, Attendance, Payroll) built with Laravel 11, MySQL, Session Auth, & Sanctum REST API.',
                'description' => 'A comprehensive HRIS web application built with Laravel 11 and MySQL to manage the entire employee lifecycle. Features web session authentication, versioned RESTful API v1 powered by Laravel Sanctum, centralized Form Request validation, N+1 query prevention, RESTRICT foreign key constraints for data integrity, a live JavaScript payroll calculator, 13 PHPUnit feature tests, and GitHub Actions CI.',
                'tech_stack' => ['PHP 8.2+', 'Laravel 11', 'MySQL', 'Laravel Sanctum', 'Blade', 'JavaScript', 'PHPUnit'],
                'highlights' => [
                    'Real-time HR KPI dashboard tracking active employees, daily attendance, and monthly payroll totals.',
                    'Versioned /api/v1/* RESTful API with Sanctum Bearer Tokens, JsonResource formatting, and standard HTTP status codes (201/401/409/422).',
                    'MySQL schema integrity using restrictOnDelete(), DECIMAL(15,2) monetary fields, and composite unique indexes for attendance & payroll.',
                    '13 automated PHPUnit Feature & Unit tests running continuously on GitHub Actions CI.',
                ],
                'github_url' => 'https://github.com/archtka/app-pegawai',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'TechNova — Road Infrastructure Reporting',
                'slug' => 'technova',
                'category' => 'React / Next.js',
                'role' => 'Fullstack Next.js Developer',
                'period' => '2025 – 2026',
                'summary' => '3-person mini-class fullstack web project for public road damage reporting built with Next.js 15 App Router, TypeScript, Prisma ORM, Zod, and Playwright E2E Testing.',
                'description' => 'Built in a 3-person team for a web development mini class, this civic road infrastructure reporting portal connects citizens with Public Works officers. Serving as Fullstack Developer, engineered the Next.js 15 App Router and strict TypeScript architecture with Node.js API Route Handlers, Zod validation, signed HTTP-only cookie auth (HMAC-SHA256), atomic Prisma transactions for ticket generation & inbox notifications, and 4 Playwright E2E test suites.',
                'tech_stack' => ['Next.js 15', 'TypeScript', 'React 19', 'Tailwind CSS', 'Prisma ORM', 'Zod', 'Playwright'],
                'highlights' => [
                    'Collaborated in a 3-person mini-class team while leading fullstack Next.js & Prisma implementation.',
                    'Role-based Citizen and Public Works Admin portals protected by server-side layout guards.',
                    'Damage evidence photo uploads, status filtering, and a 2-panel real-time messaging inbox.',
                    'Atomic database transactions ($transaction) automatically issuing ticket numbers & Playwright E2E CI.',
                ],
                'github_url' => 'https://github.com/archtka/Project-TechNova',
                'demo_url' => null,
                'app_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'AjakMain E-Voting — Inlife Surabaya',
                'slug' => 'ajakmain-inlife',
                'category' => 'React / Next.js',
                'role' => 'Frontend & Supabase Developer',
                'period' => '2026',
                'summary' => 'Multi-event e-voting platform & Telkomsel product catalog with dual-bundle Vite architecture (Public & Admin) and Supabase RLS & RPC security.',
                'description' => 'A multi-event e-voting web platform created for Inlife Surabaya sponsored by Telkomsel. Compiles two isolated Vite production bundles (public dist/ and internal dist-admin/), relies on PostgreSQL SECURITY DEFINER RPCs with FOR UPDATE row locking to prevent voting & stock race conditions, performs client-side Canvas API image compression, and ships with a responsive dark glassmorphic UI.',
                'tech_stack' => ['React 19', 'Vite', 'Tailwind CSS', 'Supabase', 'PostgreSQL RLS', 'ESLint'],
                'highlights' => [
                    'Dual-entry Vite build completely isolating Admin panel source code from the public bundle.',
                    'Atomic PostgreSQL RPCs (cast_vote, purchase_product) with row locking to eliminate double-spend race conditions.',
                    'Automatic client-side image compression to WebP/JPEG (max 1200px) prior to Supabase Storage upload.',
                    'ErrorBoundary protection, accessible dialogs, and automated GitHub Actions CI lint & dual build.',
                ],
                'github_url' => 'https://github.com/archtka/inlife-evoting',
                'demo_url' => 'https://inlife-evoting.vercel.app/',
                'app_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'DayOff — Employee Leave Management',
                'slug' => 'dayoff-pdbl',
                'category' => 'UI/UX & Mobile',
                'role' => 'UI/UX Designer & Front-End Developer (Landing Page)',
                'period' => 'Feb 2026 – Present',
                'summary' => 'Attendance and employee leave management platform (PBL with PT Sinergi Dinamika) featuring a Figma design system, production React landing page, and Google Play mobile app.',
                'description' => 'A Project-Based Learning (PBL) initiative developed in a 7-member Agile team partnering directly with PT Sinergi Dinamika. Designed wireframes, interactive prototypes, and leave request user flows in Figma across mobile (managers & employees) and web (HR & admin) interfaces, and engineered the production React Front-End landing page alongside product visual identity assets.',
                'tech_stack' => ['Figma', 'React.js', 'Tailwind CSS', 'Agile Scrum', 'UI/UX Design'],
                'highlights' => [
                    'Authored a unified design system (tokens, typography, reusable components) spanning mobile and web platforms.',
                    'Built and shipped the production React Front-End landing page (11 sections covering product workflows & team profile).',
                    'Created brand visual identity assets including product mascot illustrations and YouTube channel branding.',
                    'Conducted Agile sprint reviews and iterative design handoffs directly with PT Sinergi Dinamika stakeholders.',
                ],
                'github_url' => 'https://github.com/pens-pbl/dayoff-landing-page',
                'demo_url' => 'https://dayoff.southeastasia.cloudapp.azure.com/',
                'app_url' => 'https://play.google.com/store/apps/details?id=ac.id.pens.it.labs.dayoff&pcampaignid=web_share',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'TB Care — Tuberculosis Medication Tracker',
                'slug' => 'tb-care',
                'category' => 'UI/UX & Mobile',
                'role' => 'UI/UX Designer & Mobile Developer',
                'period' => 'May 2026 – Jul 2026',
                'summary' => 'Flutter & SQLite mobile application supporting tuberculosis patient medication adherence with 7–8 Figma screens, daily streaks, and schedule reminders.',
                'description' => 'A 3-person capstone mobile project dedicated to helping tuberculosis (TB) patients maintain consistent daily medication routines. Crafted 7–8 end-to-end screens in Figma covering dose logging and adherence streaks, and collaborated on Flutter front-end implementation and daily reminder verification.',
                'tech_stack' => ['Flutter', 'Dart', 'SQLite', 'Figma', 'Local Notifications'],
                'highlights' => [
                    'Designed a calm dark emerald & mint UI/UX system in Figma across 7–8 core patient flows.',
                    'Implemented daily adherence streaks, medication logs, and missed-dose local notifications.',
                    'Structured offline-first SQLite database spanning 9 relational tables.',
                ],
                'github_url' => 'https://github.com/salmariza/2026-TBCare',
                'demo_url' => null,
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Campus Room Booking System',
                'slug' => 'peminjaman-ruang',
                'category' => 'Fullstack / ML',
                'role' => 'Fullstack Developer',
                'period' => '2026',
                'summary' => 'Decoupled campus room reservation app combining a React TypeScript frontend with an ASP.NET Core 8 REST API and Entity Framework Core.',
                'description' => 'A campus room and schedule reservation system separating a React TypeScript frontend from an ASP.NET Core 8 (.NET) Web API backed by SQLite and Entity Framework Core. Supports room CRUD operations, time-slot booking requests, approval workflows (Pending, Approved, Rejected), and schedule search.',
                'tech_stack' => ['React', 'TypeScript', 'ASP.NET Core 8', 'C#', 'EF Core', 'SQLite', 'Bootstrap'],
                'highlights' => [
                    'Clean separation between the React TypeScript client and the ASP.NET Core 8 Web API.',
                    'Interactive Swagger / OpenAPI endpoint documentation for rapid testing.',
                    'Booking approval state machine and automated schedule conflict detection.',
                ],
                'github_url' => 'https://github.com/archtka/2026-peminjaman-ruangan-frontend',
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'title' => 'AutoScore — Car Evaluation ML Platform',
                'slug' => 'autoscore',
                'category' => 'React / Next.js',
                'role' => 'Frontend Developer',
                'period' => '2026',
                'summary' => '3-person team Machine Learning web app (Decision Tree) where I built the React Vite frontend for evaluation forms, Explainable AI results, and prediction history.',
                'description' => 'Developed in a 3-person team as an intelligent car suitability evaluation platform powered by a Decision Tree classifier on a Python FastAPI backend. Serving as Frontend Developer, built the responsive React Vite interface connecting to authenticated REST APIs to submit vehicle parameters, visualize class probabilities and Explainable AI decision paths, and browse saved prediction history.',
                'tech_stack' => ['React', 'Vite', 'JavaScript', 'Tailwind CSS', 'REST API Integration'],
                'highlights' => [
                    'Built the React Vite frontend within a 3-person team alongside backend & ML teammates.',
                    'Designed clear interactive evaluation forms and visual Explainable AI decision path & probability readouts.',
                    'Integrated Bearer Token authenticated endpoints for real-time predictions, history logs, and statistics.',
                ],
                'github_url' => 'https://github.com/zuzustack/AutoScore-Backend',
                'demo_url' => null,
                'app_url' => null,
                'is_featured' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'E-Mart — React E-Commerce Storefront',
                'slug' => 'e-mart',
                'category' => 'React / Next.js',
                'role' => 'Frontend React Developer',
                'period' => '2024',
                'summary' => 'Modern frontend e-commerce storefront built with React 18, Redux Toolkit cart state management, and React Router.',
                'description' => 'A Web Design Workshop course project delivering a responsive online storefront (E-Mart) powered by React 18, Redux Toolkit for centralized shopping cart and product state management, and React Router DOM for smooth catalog-to-detail navigation.',
                'tech_stack' => ['React 18', 'Redux Toolkit', 'React Router', 'JavaScript', 'CSS'],
                'highlights' => [
                    'Centralized global cart and catalog state powered by Redux Toolkit.',
                    'Seamless client-side multi-page routing with React Router DOM.',
                ],
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 8,
            ],
            [
                'title' => 'PENS Campus Portal — Bootstrap UI',
                'slug' => 'uts-portal-pens',
                'category' => 'Web Fundamentals',
                'role' => 'Web Designer & Frontend',
                'period' => '2024',
                'summary' => 'Responsive campus information portal prototype for PENS built with semantic HTML5 and the Bootstrap 5 grid system.',
                'description' => 'Midterm Web Design Workshop project designing a responsive academic portal prototype for Politeknik Elektronika Negeri Surabaya (PENS), featuring structured navigation, announcement banners, and a responsive Bootstrap 5 grid layout.',
                'tech_stack' => ['HTML5', 'CSS3', 'Bootstrap 5'],
                'highlights' => [
                    'Implemented responsive Bootstrap 5 grid templates and semantic navigation patterns.',
                ],
                'github_url' => null,
                'demo_url' => null,
                'is_featured' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }

        $experiences = [
            [
                'title' => 'Facilitator & Creative Commission',
                'organization' => 'LKMM PENS Facilitators',
                'type' => 'organization',
                'period' => 'Aug 2025 – Present',
                'description' => 'Facilitating Student Management Skills Training (Pra-TD & TD) as a session mentor and curriculum speaker while producing visual media campaigns.',
                'highlights' => [
                    'Designed training outlines, structured discussion frameworks, and participant observation rubrics.',
                    'Led group simulations, mentored student cohorts, and evaluated leadership competencies.',
                    'Produced 16 short-form videos, posters, and Instagram carousels per term using CapCut, Figma, and Canva.',
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Publication & Creative Media Member',
                'organization' => 'Teman Lestari (Youth Community)',
                'type' => 'organization',
                'period' => 'Mar 2026 – Oct 2026',
                'description' => 'Produced recurring digital campaigns for a youth volunteer movement focused on coastal community empowerment and environmental sustainability.',
                'highlights' => [
                    'Delivered 2–3 multimedia campaigns monthly spanning reels, posters, and Instagram feeds.',
                    'Edited short-form videos and designed social assets with CapCut, Canva, and Figma.',
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Publication, Design & Documentation (PDD)',
                'organization' => 'Dies Natalis PENS 2026',
                'type' => 'committee',
                'period' => 'August 2026',
                'description' => 'Spearheaded visual branding assets, event promotional designs, and live documentation for PENS 2026 Anniversary celebrations.',
                'highlights' => [
                    'Created cohesive visual templates across event banners, stage graphics, and social announcements.',
                ],
                'sort_order' => 3,
            ],
            [
                'title' => 'Treasurer',
                'organization' => 'IT-COMP PENS (Informatics Competition)',
                'type' => 'committee',
                'period' => 'April 2026',
                'description' => 'Managed event budgeting, cash-flow tracking, sponsorship disbursements, and financial accountability reports for the annual campus IT competition.',
                'highlights' => [
                    'Maintained transparent transaction logs and final budget reconciliation across all divisions.',
                ],
                'sort_order' => 4,
            ],
            [
                'title' => 'Publication, Design & Documentation (PDD)',
                'organization' => 'HIMIT PENS Succession 2024',
                'type' => 'committee',
                'period' => 'November 2025',
                'description' => 'Designed campaign visuals, information graphics, and event documentation for the Informatics Engineering Student Association leadership succession.',
                'highlights' => [
                    'Delivered timely digital communication assets supporting student election engagement.',
                ],
                'sort_order' => 5,
            ],
        ];

        Experience::query()->delete();
        foreach ($experiences as $exp) {
            Experience::create($exp);
        }
    }
}
