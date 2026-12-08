<?php
/**
 * Conference Static Data Model
 * Extracted directly from src/App.tsx to maintain 100% data fidelity
 */

return [
    'stats' => [],
    'highlights' => [
        'Interdisciplinary Research Presentation',
        'Seven Thematic Engineering Tracks',
        'Peer-Reviewed Technical Submissions',
        'Academic & Industry Knowledge Exchange',
    ],

    'tracks' => [
        [
            'trackNum' => 'Track 1',
            'title' => 'Sustainable Automotive Mobility, Electric Vehicles and Intelligent Transportation Systems',
            'icon' => '🚗',
            'topics' => [
                'Electric Vehicles & Hybrid Powertrains',
                'Intelligent Transportation Systems (ITS)',
                'Autonomous & Connected Vehicles',
                'Battery Management Systems & Charging Infrastructure',
                'Vehicle Dynamics & Aerodynamics for Efficiency',
                'Sustainable Automotive Materials & Recycling',
            ],
        ],
        [
            'trackNum' => 'Track 2',
            'title' => 'Intelligent Sustainable Manufacturing, Industrial Automation and Industry 5.0',
            'icon' => '🏭',
            'topics' => [
                'Industry 5.0 & Human-Centric Manufacturing',
                'Intelligent Automation & Smart Robotics',
                'Additive Manufacturing & Precision Engineering',
                'Green Manufacturing & Resource Efficiency',
                'Digital Twins in Manufacturing Operations',
                'Resilient & Sustainable Supply Chains',
            ],
        ],
        [
            'trackNum' => 'Track 3',
            'title' => 'Smart and Sustainable Materials, Infrastructure and Advanced Engineering Systems',
            'icon' => '🏗️',
            'topics' => [
                'Advanced Smart & Bio-Based Materials',
                'Resilient & Sustainable Infrastructure',
                'Intelligent & Net-Zero Built Environments',
                'Structural Health Monitoring & Non-Destructive Testing',
                'Smart Cities & Urban Systems Modeling',
                'Disaster-Resilient Engineering Systems',
            ],
        ],
        [
            'trackNum' => 'Track 4',
            'title' => 'Sustainable Energy Systems, Thermal Engineering and Renewable Energy Integration',
            'icon' => '⚡',
            'topics' => [
                'Renewable Energy Integration (Solar, Wind, Bioenergy)',
                'Advanced Thermal Engineering, HVAC & Heat Recovery',
                'Energy Storage Technologies & Microgrids',
                'Hydrogen Energy & Alternative Clean Fuels',
                'Decarbonization & Industrial Energy Efficiency',
                'Net-Zero Energy Systems & Policy',
            ],
        ],
        [
            'trackNum' => 'Track 5',
            'title' => 'Environmental Sustainability, Climate Resilience and Circular Economy',
            'icon' => '🌿',
            'topics' => [
                'Climate Change Mitigation & Adaptation Strategies',
                'Circular Economy Models & Life Cycle Assessment',
                'Industrial Waste Valorization & Recycling Technologies',
                'Air, Water & Soil Quality Engineering',
                'Carbon Capture, Utilization & Storage (CCUS)',
                'Ecological Conservation & Environmental Governance',
            ],
        ],
        [
            'trackNum' => 'Track 6',
            'title' => 'AI, Machine Learning, and Data-Driven Technologies for Sustainable Engineering in Healthcare, Agriculture, and Allied Domains',
            'icon' => '🤖',
            'topics' => [
                'Artificial Intelligence & Machine Learning for Healthcare and Agricultural Engineering',
                'Predictive Analytics & Data-Driven Modeling for Health, Crop and Environmental Systems',
                'Deep Learning for Medical Diagnostics, Biomedical Signals and Precision Agriculture',
                'Computer Vision for Medical Imaging, Crop Monitoring and Automated Quality Inspection',
                'AI for Resource Optimization, Smart Farming and Energy-Efficient Healthcare Systems',
                'Ethics, Governance & Trustworthy AI in Healthcare, Agriculture and Allied Domains',
                'IoT and Smart Sensing for Remote Patient Monitoring and Smart Farming',
                'Food Processing, Supply Chain and Post-Harvest Technologies',
            ],
        ],
        [
            'trackNum' => 'Track 7',
            'title' => 'Emerging Computing Technologies, Cybersecurity and Next-Generation Information Systems',
            'icon' => '💻',
            'topics' => [
                'Cybersecurity, Privacy & Critical Infrastructure Protection',
                'Cloud, Edge & High-Performance Computing',
                'Internet of Things (IoT) & Smart Connected Systems',
                'Cyber-Physical Systems & Distributed Networks',
                'Blockchain, Distributed Ledger & Digital Trust',
                'Quantum Computing & Next-Generation Computing Architectures',
            ],
        ],
    ],

    // Important Conference Dates (Official Schedule)
    'dates' => [
        ['label' => 'Paper Submission Deadline', 'date' => '15 January 2027',  'type' => 'deadline', 'status' => 'Official'],
        ['label' => 'Acceptance Notification',   'date' => '20 January 2027',  'type' => 'info',     'status' => 'Official'],
        ['label' => 'Camera-Ready Submission',   'date' => '30 January 2027',  'type' => 'info',     'status' => 'Official'],
        ['label' => 'Registration Deadline',     'date' => '20 February 2027', 'type' => 'special',  'status' => 'Official'],
        ['label' => 'Conference Dates',          'date' => '9–10 April 2027',  'type' => 'event',    'status' => 'Official'],
    ],

    // Keynote & Invited Speakers (Remaining Confirmed Lineup - 6 Speakers)
    // Note: Milind Rane, Ashish Rakheja, Nishant Gupta, Prasad Kokil, and Pankaj Dharkar
    // are now showcased under 'Guests of Honour' within Conference Leadership & Committees.
    'speakers_confirmed' => true,
    'speakers' => [
        [
            'name' => 'Dr. Yash Shukla',
            'designation' => 'Principal Researcher & Centre Head',
            'organization' => 'Centre for Advanced Research in Building Science and Energy (CARBSE), Centre for Environmental Planning and Technology (CEPT) University, Ahmedabad',
            'linkedin' => 'https://www.linkedin.com/in/yash-shukla-55587b107',
            'image' => 'assets/images/speakers/Yash Shukla.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Prof. Jyotirmay Mathur',
            'designation' => 'Professor, Department of Mechanical Engineering',
            'organization' => 'Malaviya National Institute of Technology (MNIT), Jaipur',
            'linkedin' => 'https://www.linkedin.com/in/jyotirmay-mathur-7488903',
            'image' => 'assets/images/speakers/Jyoutirmay Mathur.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Dr. Shantipal Ohol',
            'designation' => 'Associate Professor, Mechanical Engineering',
            'organization' => 'COEP Technological University, Pune',
            'linkedin' => 'https://www.linkedin.com/in/dr-shantipal-ohol-8547b620',
            'image' => 'assets/images/speakers/Shantipal ohol updated.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Mr. Sahastrarashmi Pund',
            'designation' => 'Head – Intellectual Property Rights (IPR)',
            'organization' => 'Endurance Technologies Ltd., Chhatrapati Sambhajinagar',
            'linkedin' => 'https://www.linkedin.com/in/sahastrarashmi-pund-3b6784a',
            'image' => 'assets/images/speakers/Sahastrarashmi Pund.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Dr. Sandeep Kumar',
            'designation' => 'Associate Professor, Energy Science & Engineering',
            'organization' => 'Indian Institute of Technology Bombay (IIT Bombay)',
            'linkedin' => 'https://www.linkedin.com/in/sandeep-kumar-4ab72714',
            'image' => 'assets/images/speakers/Sandeep Kumar.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Ms. Anna Pacak',
            'designation' => 'Assistant Professor & Research Associate',
            'organization' => 'International Institute of Refrigeration (IIR), Paris',
            'linkedin' => 'https://www.linkedin.com/in/anna-pacak-baa451108',
            'image' => 'assets/images/speakers/default user profile icon.jpg',
            'category' => 'speaker',
            'confirmed' => false,
        ],
        [
            'name' => 'Rajendra Karmarkar',
            'designation' => 'ISHRAE CSN Chapter Past President & Director',
            'organization' => 'AEROCOOL ENGINEERS Chhatrapati Sambhajinagar',
            'linkedin' => null,
            'image' => 'assets/images/speakers/Rajendra Karmarkar.jpeg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
        [
            'name' => 'Dr. Kishor Khankari',
            'designation' => 'President',
            'organization' => 'AnSight LLC, Ann Arbor, MI, USA',
            'linkedin' => null,
            'image' => 'assets/images/speakers/default user profile icon.jpg',
            'category' => 'speaker',
            'confirmed' => true,
        ],
    ],

    'reg_fees' => [
        ['category' => 'Student / Researcher (SAARC)', 'early' => '₹4,750', 'spot' => '₹5,500'],
        ['category' => 'Faculty (SAARC)',              'early' => '₹8,500', 'spot' => '₹9,500'],
        ['category' => 'Industry (SAARC)',             'early' => '₹12,500', 'spot' => '₹13,500'],
        ['category' => 'International (Non-SAARC)',    'early' => '$400',   'spot' => '$450'],
        ['category' => 'Accompanying Person',          'early' => '$200',   'spot' => '$225'],
    ],

    // Supporting Professional Societies & Sponsors
    'sponsors' => [
        [
            'name'        => 'ISHRAE',
            'full_name'   => 'Indian Society of Heating, Refrigerating and Air Conditioning Engineers',
            'chapter'     => 'Chhatrapati Sambhajinagar Chapter',
            'role'        => 'Supporting Professional Society',
            'logo'        => 'assets/images/sponsors/ISHRAE CHHATRAPATI SAMBHAJI NAGAR LOGO.png',
            'website'     => 'https://ishrae.in',
            'description' => 'Founded in 1981, ISHRAE is India’s premier professional society dedicated to advancing HVAC&R engineering. It promotes energy conservation, indoor environmental quality, and sustainable building technologies through technical education, industry standards, and scientific research.',
            'highlights'  => ['HVAC&R Engineering', 'Energy Conservation & IAQ', 'Sustainable Built Environment'],
        ],
        [
            'name'        => 'ASHRAE',
            'full_name'   => 'American Society of Heating, Refrigerating and Air-Conditioning Engineers',
            'chapter'     => 'Pune Chapter',
            'role'        => 'Supporting Professional Society',
            'logo'        => 'assets/images/sponsors/ASHRAE PUNE CHAPTER LOGO.png',
            'website'     => 'https://www.ashrae.org',
            'description' => 'Founded in 1894, ASHRAE is a global society advancing human well-being through sustainable technology for the built environment. With over 50,000 members worldwide, it shapes international standards for building systems, energy efficiency, and refrigeration.',
            'highlights'  => ['Global Building Standards', 'Energy Efficiency & IAQ', 'Sustainable Built Environment'],
        ],
        [
            'name'        => 'SAEINDIA',
            'full_name'   => 'Society of Automotive Engineers India',
            'chapter'     => 'Chhatrapati Sambhajinagar Division',
            'role'        => 'Supporting Professional Society',
            'logo'        => 'assets/images/sponsors/SAE INDIA LOGO.png',
            'website'     => 'https://www.saeindia.org',
            'description' => 'An affiliate of SAE International, SAEINDIA is India’s premier professional society for mobility technology. It advances engineering across automotive, aerospace, and off-highway sectors while fostering innovation through student design programs.',
            'highlights'  => ['Mobility & EV Engineering', 'Automotive Innovation', 'Aerospace & Transport Systems'],
        ],
        [
            'name'        => 'IGBC',
            'full_name'   => 'Indian Green Building Council',
            'chapter'     => 'CII – Indian Green Building Council',
            'role'        => 'Supporting Professional Society',
            'logo'        => 'assets/images/IGBC logo.jpeg',
            'website'     => 'https://www.igbc.in',
            'description' => 'Formed by the Confederation of Indian Industry (CII) in 2001, IGBC is India’s premier body for green building certification and sustainable built environments. It advances energy efficiency, water conservation, and eco-friendly engineering practices.',
            'highlights'  => ['Green Building Standards', 'Sustainable Built Environment', 'Energy & Water Conservation'],
        ],
    ],

    // Descriptive Industry Collaboration & Sponsorship Opportunities (Qualitative exploratory categories, no prices or tiers)
    'sponsorship_collaboration_areas' => [
        [
            'title' => 'Academic & Institutional Collaboration',
            'icon' => '🤝',
            'description' => 'Exploratory dialogue for academic, research, and professional organizations interested in supporting conference activities and sustainable engineering dialogues.',
            'engagement' => 'Exploratory discussions on institutional visibility, academic session support, and non-financial collaboration, subject to mutual agreement.',
        ],
        [
            'title' => 'Technical Track Collaboration',
            'icon' => '⚙️',
            'description' => 'Opportunities for technology and engineering organizations to explore collaborative engagement with thematic research tracks in mobility, manufacturing, materials, and energy.',
            'engagement' => 'Potential dialogue on industry-academic knowledge exchange and technical track interaction, pending formal review.',
        ],
        [
            'title' => 'Research Dissemination Support',
            'icon' => '📚',
            'description' => 'Exploratory engagement for academic societies and scholarly groups interested in supporting the academic dissemination of conference research.',
            'engagement' => 'Potential collaboration on scholarly visibility and research documentation support; formal publication arrangements remain subject to institutional approval.',
        ],
        [
            'title' => 'Student & Scholar Engagement',
            'icon' => '🏆',
            'description' => 'Exploratory avenues to encourage student participation, youth innovation initiatives, and emerging researcher interaction.',
            'engagement' => 'Potential opportunities to support student technical engagement; award frameworks and recognition models are exploratory and subject to committee approval.',
        ],
    ],

    'scopes' => [
        'Sustainable Automotive Mobility, Electric Vehicles & Powertrain Innovations',
        'Intelligent Sustainable Manufacturing, Smart Robotics & Industry 5.0',
        'Smart and Sustainable Materials, Infrastructure & Advanced Engineering',
        'Sustainable Energy Systems, Thermal Engineering & Renewable Energy Integration',
        'Artificial Intelligence, Digital Technologies & Cyber-Physical Systems',
        'Environmental Sustainability, Climate Resilience & Circular Economy Models',
    ],

    'objectives' => [
        'Provide a premier international forum bringing together academia, automotive professionals, industry leaders, and researchers to share breakthroughs in intelligent engineering and sustainable technologies.',
        'Promote sustainable automotive mobility, electric vehicles, and intelligent transportation solutions supporting climate resilience and decarbonization goals.',
        'Advance the integration of Industry 5.0, Human-Centric Manufacturing, Artificial Intelligence, and Digital Technologies across diverse engineering domains.',
        'Foster active linkages and collaborative partnerships between academic institutions and global industries through joint research, circular economy models, and technological exchange.',
    ],

    'committee' => require __DIR__ . '/committee_members.php',

    'nav_links' => [
        ['label' => 'Home',            'target' => 'top',             'page' => 'home'],
        ['label' => 'About',           'target' => 'about',           'page' => 'home'],
        ['label' => 'Tracks',          'target' => 'tracks',          'page' => 'home'],
        ['label' => 'Paper Submission', 'target' => 'abstract-submission', 'page' => 'abstract-submission'],
        ['label' => 'Committee',       'target' => 'committee',       'page' => 'home'],
        ['label' => 'Speakers',        'target' => 'speakers',        'page' => 'home'],
        ['label' => 'Sponsor',         'target' => 'sponsor',         'page' => 'sponsor'],
        ['label' => 'Terms & Conditions', 'target' => 'terms-and-conditions', 'page' => 'terms-and-conditions'],
        ['label' => 'Registration',    'target' => 'fees',            'page' => 'abstract-submission'],
        ['label' => 'Venue',           'target' => 'venue',           'page' => 'home'],
    ]
];
