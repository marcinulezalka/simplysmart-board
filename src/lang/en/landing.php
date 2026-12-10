<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/board.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

return [
    'meta_description' => ':name — on-demand IT support and software development for small and medium businesses. Pay with tokens for real work, with no full-time hire and no open-ended contract.',
    'nav' => [
        'label' => 'Page sections',
        'services' => 'Services',
        'pricing' => 'Pricing',
        'faq' => 'Help',
    ],
    'hero' => [
        'badge' => 'For small and medium businesses',
        'title' => 'Your IT department and developers by the hour — no hiring, no waiting',
        'lead' => ':name supports your company with everyday IT issues, builds new tools and improves the systems you already use. You pay for real work — with tokens, without open-ended contracts.',
        'secondary' => 'See pricing',
    ],
    'problems' => [
        'title' => 'Sound familiar?',
        'lead' => 'Everyday IT issues cost you time and money — and hiring your own development team rarely makes sense for a small business.',
        'downtime' => ['title' => 'Outages slow your business down', 'text' => 'Every hour of downtime is a real loss, and a full-time IT specialist costs more than you need.'],
        'integration' => ['title' => 'Your systems don\'t talk to each other', 'text' => 'Copying data between programs by hand takes hours that a single integration could eliminate.'],
        'contact' => ['title' => 'No idea whom to ask', 'text' => 'Freelancers disappear, agencies take months to quote. You need a partner who picks up the phone.'],
    ],
    'services' => [
        'eyebrow' => 'Our services',
        'title' => 'Everything your IT needs',
        'lead' => 'One team, one contact, one invoice — instead of looking separately for a developer, a consultant and technical support.',
        'helpdesk' => ['title' => 'IT support and helpdesk by the hour', 'text' => 'Ongoing technical help for your team — without waiting in an outsourcer\'s queue.'],
        'development' => ['title' => 'Custom software development', 'text' => 'We build dedicated tools and automations that fit your company\'s processes.'],
        'improvements' => ['title' => 'Improving existing systems', 'text' => 'We extend and optimise the tools you already have instead of replacing everything.'],
        'integrations' => ['title' => 'Integrations with external systems', 'text' => 'We connect your software with partner APIs, payments, couriers and accounting systems.'],
        'consulting' => ['title' => 'IT consulting', 'text' => 'We advise on technology choices and infrastructure plans — before you make a costly mistake.'],
        'audits' => ['title' => 'System audits and benchmarks', 'text' => 'We check the performance and security of your systems and point out what is worth improving.'],
    ],
    'steps' => [
        'title' => 'How we work together',
        'lead' => 'From the first contact to delivery — simple and without needless formalities.',
        'tokens' => ['title' => 'You buy tokens', 'text' => 'You choose a package that fits your company and pay upfront for a pool of tokens.'],
        'request' => ['title' => 'You request work', 'text' => 'You submit tasks in the client area — no formalities and no lengthy onboarding.'],
        'settlement' => ['title' => 'We deliver and settle', 'text' => 'We complete the task and deduct only the time actually worked from your token pool.'],
    ],
    'pricing' => [
        'eyebrow' => 'Billing model',
        'title' => 'Pay for tokens, not for a full-time hire',
        'lead' => '1 token = 1 minute of our team\'s work (development, IT support, consulting) — :rate net per hour. Buy a token package and use it whenever you need, with no expiry date.',
        'package' => 'Package',
        'featured' => 'Most popular',
        'net' => 'net',
        'tokens' => ':tokens tokens (:hours h of team work)',
        'token_price' => ':price net per token / minute',
        'order' => 'Order',
        'vat' => 'Net prices. VAT is added at the applicable rate.',
        'comparison' => 'For comparison: the full employer cost of one full-time developer is about :cost a month — about :tokens tokens in our model.',
    ],
    'plans' => [
        'starter' => ['name' => 'Starter', 'text' => 'To get started and for small ongoing tasks.', 'feature' => 'No expiry date'],
        'pro' => ['name' => 'Pro', 'text' => 'For companies with regular IT needs.', 'feature' => 'Priority ticket handling'],
        'business' => [
            'name' => 'Business',
            'text' => 'A large project, an integration or ongoing support on custom terms.',
            'price' => 'Quote on request',
            'scope' => 'Scope and price tailored to your needs',
            'sla' => 'SLA agreement for larger companies',
        ],
    ],
    'faq' => [
        'title' => 'Frequently asked questions',
        'tokens' => ['question' => 'What are tokens and how are they settled?', 'answer' => 'A token is one minute of our team\'s work. You buy a token package and we deduct only the time actually spent on your tickets.'],
        'change' => ['question' => 'Can I change my package later?', 'answer' => 'Yes. You can top up tokens or switch to another package at any time, depending on your company\'s current needs.'],
        'start' => ['question' => 'How quickly do you start?', 'answer' => 'After the first call and agreeing on the scope, we usually start within 2–3 business days.'],
        'projects' => ['question' => 'Do you also take on one-off projects?', 'answer' => 'Yes, besides token packages we also deliver one-off projects quoted individually — such as audits or larger implementations.'],
        'technologies' => ['question' => 'Which technologies do you use?', 'answer' => 'We choose technologies to fit the client\'s needs and existing systems — most often modern web solutions and API integrations.'],
    ],
    'cta' => [
        'title' => 'Let\'s schedule a demo',
        'text' => 'Book a free call and find out how many tokens your company needs.',
    ],
    'contact' => [
        'demo' => 'Book a demo',
        'demo_subject' => 'Demo request',
        'order_subject' => 'Order: :plan package',
    ],
    'portal_action' => 'Client area',
    'team_action' => 'Team sign-in',
    'legal' => 'Legal documents',
    'footer' => 'IT support and software development for small businesses.',
    'copyright' => '© :year :name',
];
