<?php

/**
 * Single source of truth for CV facts (HTML, agent markdown, PDF).
 *
 * @return array{
 *     name: string,
 *     location: string,
 *     headline: string,
 *     summary: string,
 *     experience: list<array{org: string, place: ?string, roles: list<array{title: string, dates: string, bullets: list<string>, tech: ?string}>}>,
 *     education: array{school: string, place: string, degree: string, bullets: list<string>},
 *     books: list<array{title: string, href: string, hrefMd: string, dates: string, meta: string, bullets: list<string>}>,
 *     skills: list<array{key: string, value: string}>,
 *     certifications: list<string>,
 *     spokenLanguages: string,
 *     community: list<string>
 * }
 */
return [
    'name' => 'Nuruzzaman Milon',
    'location' => 'Vancouver, BC, Canada',
    'headline' => 'Engineering Tech Lead · Vancouver, British Columbia.',
    'summary' => 'Software engineer with over a decade of experience across healthcare, travel, ecommerce, and gaming. I lead backend teams shipping production systems that have to stay up — architecture, performance, fraud controls, and the operational work after deploy. Strongest in Laravel/PHP, with production experience in Java, TypeScript, React, and AWS.',
    'experience' => [
        [
            'org' => 'Punt',
            'place' => 'Vancouver, BC, Canada',
            'roles' => [
                [
                    'title' => 'Engineering Tech Lead',
                    'dates' => 'January 2026 – Present',
                    'bullets' => [
                        'Lead the engineering team for the sweepstakes casino: backend API suite and admin panel.',
                        'Spearheaded platform expansion into new markets, including Canada and Europe.',
                        'Drive code quality and architectural decisions, establishing technical standards across the organization.',
                    ],
                    'tech' => null,
                ],
                [
                    'title' => 'Senior Software Engineer',
                    'dates' => 'January 2025 – January 2026',
                    'bullets' => [
                        'Rewrote the legacy admin panel for two sweepstakes casino platforms: chanced.com and punt.com.',
                        'Optimized the backend API suite to handle 16k concurrent users.',
                        'Migrated the backend API suite to current Laravel and PHP versions for performance, security, and maintainability.',
                        'Built fraud detection for the user redemption workflow, cutting fraudulent activity by 38%.',
                        'Implemented load-testing infrastructure simulating up to 25k concurrent users so new features stayed within performance budgets.',
                    ],
                    'tech' => 'PHP, Laravel, PostgreSQL, Redis, React, Docker, AWS, k6',
                ],
            ],
        ],
        [
            'org' => 'Amazon',
            'place' => 'Canada',
            'roles' => [
                [
                    'title' => 'Software Development Engineer II',
                    'dates' => 'December 2023 – December 2024 · Vancouver, BC',
                    'bullets' => [
                        'Gift Card Fulfillment and Delivery Charter team, focused on Amazon Gift Cards.',
                        'Migrated the Gift Card Organization’s email suite to Amazon’s new templating system.',
                    ],
                    'tech' => 'Java, TypeScript, React, AWS',
                ],
                [
                    'title' => 'Software Development Engineer II',
                    'dates' => 'February 2023 – November 2023 · Toronto, ON',
                    'bullets' => [
                        'Amazon Connections, UX Tech team.',
                    ],
                    'tech' => 'TypeScript, React, AWS',
                ],
            ],
        ],
        [
            'org' => 'Flix',
            'place' => 'Berlin, Germany',
            'roles' => [
                [
                    'title' => 'Senior Software Engineer',
                    'dates' => 'January 2020 – January 2023',
                    'bullets' => [
                        'Managed network inventory, ride generation, and vehicle circulation for FlixBus and FlixTrain across 38 countries on 4 continents.',
                        'Built a proprietary navigation system for bus drivers in the FlixDriver app, removing external dependencies.',
                        'Shipped lost-and-found reporting in FlixDriver, reducing lost-baggage claims by 44%.',
                    ],
                    'tech' => 'PHP, Laravel, Symfony, Java, Kotlin, React Native, Kafka, SQS, MySQL, Docker, AWS, Kubernetes, GitLab CI, React, TypeScript',
                ],
            ],
        ],
        [
            'org' => 'Urban Sports Club',
            'place' => 'Berlin, Germany',
            'roles' => [
                [
                    'title' => 'Senior Software Engineer',
                    'dates' => 'July 2019 – December 2019',
                    'bullets' => [
                        'Built a multi-currency payment system and integrated new payment gateways to support faster growth.',
                        'Led work across financing, payments, and GDPR compliance.',
                    ],
                    'tech' => 'PHP, Laravel, Symfony, Phalcon, MySQL, RabbitMQ, Redis, AWS',
                ],
            ],
        ],
        [
            'org' => 'Check24',
            'place' => 'Münster, NRW, Germany',
            'roles' => [
                [
                    'title' => 'Senior Software Engineer',
                    'dates' => 'May 2018 – June 2019',
                    'bullets' => [
                        'Developed and maintained tires, car parts, and insurance portals for the Autoteile team, serving over 10 million customers.',
                    ],
                    'tech' => 'PHP, Symfony, Laravel, MySQL, Doctrine, React, Elasticsearch',
                ],
            ],
        ],
        [
            'org' => 'Telenor Health',
            'place' => 'Dhaka, Bangladesh',
            'roles' => [
                [
                    'title' => 'Senior Software Engineer',
                    'dates' => 'May 2016 – April 2018',
                    'bullets' => [
                        'Built digital healthcare products reaching over 5.5 million people (medications, information, insurance, and related services).',
                        'Managed a team of 4 developers, 3 interns, 1 QA, and 1 DevOps specialist.',
                        'Built a high-traffic SMS gateway handling 3k req/s and HTTP-based inter-app communication.',
                        'Shipped a CMS distributing healthcare information to 10 million people, plus tooling for queue management, monitoring, and reporting.',
                    ],
                    'tech' => 'PHP, Laravel, Lumen, Node.js, Express.js, PostgreSQL, Jenkins, Docker, AWS, Ansible, Angular, XMPP',
                ],
            ],
        ],
        [
            'org' => 'WeDevs Ltd.',
            'place' => 'Dhaka, Bangladesh',
            'roles' => [
                [
                    'title' => 'Software Engineer',
                    'dates' => 'February 2015 – April 2016',
                    'bullets' => [
                        'Built the Rx71 health service: articles, symptom checker, doctor/hospital directory, booking, and diet plans.',
                        'Managed 6 developers, 2 SQA, and 1 DevOps; served as interim CTO for 3 months.',
                    ],
                    'tech' => 'PHP, Laravel, Lumen, WordPress, MySQL, Angular, IonicJS, socket.io',
                ],
            ],
        ],
        [
            'org' => 'Brotecs Technologies Ltd.',
            'place' => 'Dhaka, Bangladesh',
            'roles' => [
                [
                    'title' => 'Software Engineer',
                    'dates' => 'September 2013 – January 2015',
                    'bullets' => [
                        'Built VoIP calling apps for native Android and iOS.',
                        'Developed a web GUI for maintaining the Asterisk PABX server.',
                        'Created an airplane entertainment module for SAP-212 hardware (call, email, browsing).',
                    ],
                    'tech' => 'PHP, CodeIgniter, Android SDK, Objective-C, Angular, Asterisk',
                ],
            ],
        ],
        [
            'org' => 'ITMedicus Bangladesh Ltd.',
            'place' => 'Dhaka, Bangladesh',
            'roles' => [
                [
                    'title' => 'Programmer and System Analyst',
                    'dates' => 'February 2011 – August 2013',
                    'bullets' => [
                        'Owned codebase, database, and product design; handled direct client communication.',
                        'Built telemedicine software supporting custom hardware for rural healthcare delivery.',
                    ],
                    'tech' => 'PHP, MySQL, Redis, jQuery, Bootstrap',
                ],
            ],
        ],
    ],
    'education' => [
        'school' => 'Mawlana Bhashani Science and Technology University',
        'place' => 'Tangail, Bangladesh',
        'degree' => 'B.Sc. Engineering in Information and Communication Technology (ICT)',
        'bullets' => [
            'President, Society of ICT',
            'Chief Organizer, 1st MBSTU ICT Fest',
            'Member, Rotary Club of MBSTU',
        ],
    ],
    'books' => [
        [
            'title' => 'Laravel After Deploy',
            'href' => 'https://laravel-after-deploy.milon.im/',
            'hrefMd' => 'https://laravel-after-deploy.milon.im/',
            'dates' => 'August 2026',
            'meta' => 'Architecture, Performance, and Operations at Scale · ISBN 979-8193747345',
            'bullets' => [
                'Production playbook for Laravel engineers: architecture, performance, correctness, observability, deployment, and operations at scale.',
            ],
        ],
        [
            'title' => 'Laravel PHP Web Framework',
            'href' => '/book/laravel',
            'hrefMd' => '/book/laravel.md',
            'dates' => 'May 2015',
            'meta' => 'Dimik Prokashoni · ISBN 978-9843391902 · two editions',
            'bullets' => [
                'Both editions became bestsellers in Bangladesh and West Bengal, India.',
            ],
        ],
    ],
    'skills' => [
        ['key' => 'Languages', 'value' => 'PHP, Java, Python, Node'],
        ['key' => 'Frameworks', 'value' => 'Laravel, Symfony, React, Vue'],
        ['key' => 'Data', 'value' => 'PostgreSQL, MySQL, Redis, Elasticsearch, MongoDB, DynamoDB, Kafka, RabbitMQ'],
        ['key' => 'Cloud / Ops', 'value' => 'AWS, Docker, Kubernetes, Jenkins, Ansible, Nginx'],
        ['key' => 'Practices', 'value' => 'Microservices, REST, GraphQL, TDD, DDD, Agile / Scrum / Kanban'],
    ],
    'certifications' => [
        'Certified Laravel Developer — 2018',
        'Certified Scrum Professional — Developer — 2018',
        'Certified Scrum Professional — ScrumMaster — 2017',
        'Advanced Certified Scrum Developer — 2017',
        'Certified Scrum Developer — 2017',
        'Certified ScrumMaster — 2016',
    ],
    'spokenLanguages' => 'English (C1), Bengali (native), German (A2)',
    'community' => [
        'Manages phpXperts (largest PHP community in Bangladesh) and Talk.js (largest JS community in Bangladesh)',
        'Conference speaker',
    ],
];
