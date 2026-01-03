<?php

return [
    'meta_title' => 'A Hand Gives & A Hand Builds - Donations & Small Projects Platform',

    'common' => [
        'currency' => 'YER',
        'donor_unit' => 'Donor',
        'small_project' => 'Small Project',
        'unnamed_project' => 'Untitled Project',
        'project_fallback_desc' => 'Project details will appear here.',
        'partner' => 'Partner',
    ],

    'slider' => [
        'aria' => 'Main hero slider',
        'prev' => 'Previous',
        'next' => 'Next',
        'dots' => 'Slider indicators',
        'slides' => [
            ['image'=>'/assets/img/slider/img1.jpeg','tag'=>'Development Charity Platform','title'=>'Turn your donation into a small business that changes a family’s life','desc'=>'Instead of temporary aid, we focus on projects that provide sustainable income.'],
            ['image'=>'/assets/img/slider/img2.jpeg','tag'=>'Diverse Opportunities','title'=>'Support small projects for productive families','desc'=>'Home workshops, work tools, or a small seed fund to start strong.'],
            ['image'=>'/assets/img/slider/img3.jpeg','tag'=>'Training & Empowerment','title'=>'Invest in vocational training for youth','desc'=>'Training seats in in-demand fields to enter the job market confidently.'],
            ['image'=>'/assets/img/slider/img4.jpeg','tag'=>'Transparency','title'=>'Clear spending & impact reports','desc'=>'Track execution, beneficiaries, and long-term outcomes.'],
            ['image'=>'/assets/img/slider/img5.jpeg','tag'=>'Emergency Cases','title'=>'Urgent support for humanitarian cases','desc'=>'Help with treatment, rent, or essential needs when necessary.'],
            ['image'=>'/assets/img/slider/img6.jpeg','tag'=>'Execution Partners','title'=>'Trusted partners to deliver projects','desc'=>'We select field partners to ensure real execution and higher impact quality.'],
            ['image'=>'/assets/img/slider/img7.jpeg','tag'=>'Ease','title'=>'Fast donations with multiple payment options','desc'=>'A simple interface that helps you complete donations in minutes.'],
            ['image'=>'/assets/img/slider/img8.jpg','tag'=>'Cumulative Impact','title'=>'Every contribution builds a new success story','desc'=>'Small donations add up to a big difference for many families.'],
            ['image'=>'/assets/img/slider/img9.png','tag'=>'Follow Up','title'=>'Follow the project from start to results','desc'=>'We share short, clear updates on execution progress.'],
            ['image'=>'/assets/img/slider/img10.jpeg','tag'=>'Start Now','title'=>'Choose the right donation opportunity','desc'=>'Browse available projects and start a lasting contribution.'],
        ],
    ],

    'features' => [
        'aria' => 'Platform features',
        'sustainability' => ['title'=>'Real Sustainability','desc'=>'Our projects build ongoing income sources instead of temporary aid.'],
        'dashboards' => ['title'=>'Complete Dashboards','desc'=>'Separate dashboards for donors, beneficiaries, partners, plus an admin panel.'],
        'reports' => ['title'=>'Transparency & Reports','desc'=>'Each project is backed by trusted partner reports that donors can see.'],
    ],

    'how' => [
        'title' => 'How does “A Hand Gives & A Hand Builds” work?',
        'subtitle' => 'Clear steps from request submission, to approval, to execution, then reporting to donors.',
        'steps' => [
            ['title'=>'Receiving support requests','desc'=>'Beneficiaries submit requests with family situation and project idea (if any).'],
            ['title'=>'Review & approval','desc'=>'The team filters cases and turns suitable ones into executable projects.'],
            ['title'=>'Execution & follow-up','desc'=>'Projects are executed with trusted partners and periodic progress/impact reports.'],
        ],
    ],

    'stats' => [
        'title' => 'Donation Statistics',
        'subtitle' => 'Transparent numbers that reassure donors',
        'tabs_aria' => 'Statistics filters',
        'tabs' => ['today'=>'Today','month'=>'This month','year'=>'This year','all'=>'All time'],
        'cards' => ['distributed'=>'Distributed Amount','total'=>'Total Donations','projects'=>'Project Donations','donors'=>'Number of Donors'],
    ],

    'campaigns' => [
        'title' => 'Donation Opportunities Available Now',
        'view_all' => 'View All',
        'subtitle' => 'Examples of projects from the database that donors can support.',
        'aria' => 'Donation opportunities slider',
        'project_image_alt' => 'Project image: :name',
        'progress_aria' => 'Fundraising progress',
        'target' => 'Target',
        'raised' => 'Raised',
        'support' => 'Support this project',
        'empty' => 'No projects yet. Add projects from the admin panel.',
    ],

    'partners' => [
        'title' => 'Our Impact Partners',
        'subtitle' => 'Organizations we work with to deliver projects, training, or facilitate payments.',
        'partner_logo_alt' => 'Partner: :name',
        'visit_site' => 'Visit partner website',
        'empty' => 'Partners will appear here once added from the admin panel.',
    ],

    'reports' => [
        'title' => 'Transparency & Execution Reports',
        'desc' => 'Partners submit reports through their dashboard, admins review them, then summaries are shared with donors.',
        'count_label' => 'recent reports',
        'aria' => 'Reports slider',
        'default_title' => 'Partner report',
        'project' => 'Project',
        'date' => 'Report date',
        'no_project' => 'Not linked to a specific project',
        'no_summary' => 'No summary provided yet.',
        'empty' => 'Once partner reports are approved, clear summaries will appear here for visitors and donors.',
        'status' => ['under_review'=>'Under review','approved'=>'Approved','rejected'=>'Rejected'],
    ],

    'contact' => [
        'title' => 'Contact Us',
        'card_aria' => 'Contact information',
        'form' => [
            'name' => 'Full name',
            'name_ph' => 'Type your name',
            'phone' => 'Phone number',
            'phone_ph' => 'Example: 771234567',
            'email' => 'Email (optional)',
            'type' => 'Inquiry type',
            'type_general' => 'General inquiry',
            'type_partnership' => 'Partnership',
            'type_donation_issue' => 'Donation issue',
            'message' => 'Message',
            'submit' => 'Send message',
        ],
        'card' => [
            'title' => 'Get in touch',
            'desc' => 'We handle all inquiries carefully. We will contact you using the phone number you provided.',
            'li1' => 'We contact via phone or WhatsApp',
            'li2' => 'We respond as soon as possible',
            'li3' => 'Your data is safe',
            'q_title' => 'We can help with:',
            'q1' => 'Donations & projects',
            'q2' => 'Beneficiary requests',
            'q3' => 'Partnerships',
            'q4' => 'Technical issues & support',
            'why_title' => 'Why contact us?',
            'why1' => 'We take inquiries seriously',
            'why2' => 'Fast response',
            'why3' => 'Direct phone contact',
            'why4' => 'Your data is not shared',
        ],
    ],
];