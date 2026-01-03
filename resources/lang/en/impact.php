<?php

return [
    'meta_title' => 'Donor Impact - Yad Ta3ti wa Yad Tabni',

    'hero' => [
        'title' => 'Donor Impact',
        'desc'  => 'This page shows the impact of donations transparently based on database records. Only <strong>paid donations</strong> (status = paid) are counted in totals.',
        'note'  => 'If numbers show <strong>0</strong> despite existing donations, make sure the donation status becomes <code>paid</code> after the Stripe webhook.',
    ],

    'stats' => [
        'total_paid' => [
            'label' => 'Total Paid Donations',
            'hint'  => 'Sum of amounts that were successfully confirmed as paid',
        ],
        'count_paid' => [
            'label' => 'Paid Donations Count',
            'hint'  => 'Completed payments',
        ],
        'funded_projects' => [
            'label' => 'Funded Projects',
            'hint'  => 'Projects that have paid donations',
        ],
    ],

    'top_projects' => [
        'title' => 'Top Funded Projects',
        'sub'   => 'Projects ranked by total paid donations',
        'view_all' => 'View all projects',
        'empty' => 'Not enough data to show project rankings right now.<br><strong>Note:</strong> A project will appear here only if it has at least one donation with status <code>paid</code>.',
        'raised' => 'Raised',
        'donate' => 'Donate to this project',
        'details' => 'Details',
    ],

    'latest' => [
        'title' => 'Latest Confirmed Donations',
        'sub'   => 'Latest 10 payments confirmed as paid',
        'empty' => 'No donations with status <strong>paid</strong> yet.<br>If you use Stripe: make sure your webhook route is correct and returns <code>200</code> (not <code>404</code>).',
        'table' => [
            'id' => '#',
            'project' => 'Project',
            'amount' => 'Amount',
            'date' => 'Date',
        ],
        'dash' => '—',
    ],
];