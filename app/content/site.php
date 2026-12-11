<?php
/**
 * Brand and business facts. Every fact here is taken from the company's own
 * published websites (ecopergola.ae, ecosmartline.com) or supplied by the owner.
 * See docs/CONTENT-SOURCES.md before adding any new claim.
 */
return [
    'brand'        => 'Dubai Pergola',
    'tagline'      => 'Aluminium pergolas and outdoor living, engineered in Dubai',
    'legal_name'   => 'Eco Pergola Technical Services LLC',
    'parent_note'  => 'Dubai Pergola is a brand of Eco Pergola Technical Services LLC.',
    'phone'        => '+971 55 339 9107', // owner: use the WhatsApp number for calls too
    'phone_href'   => '+971553399107',
    'whatsapp'     => '+971 55 339 9107',
    'whatsapp_num' => '971553399107',
    'email'        => 'info@ecopergola.ae',
    'address' => [
        'street'   => 'Al Quoz Industrial Area 3',
        'locality' => 'Dubai',
        'region'   => 'Dubai',
        'country'  => 'AE',
        'po_box'   => 'P.O. Box 390774',
    ],
    // Approximate centre of Al Quoz Industrial Area 3. Replace with the exact pin from Google Business Profile.
    'geo'          => ['lat' => 25.1316, 'lng' => 55.2257],
    'hours_text'   => 'Monday to Saturday, 8:00 AM to 6:00 PM',
    'hours_schema' => ['days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'], 'opens' => '08:00', 'closes' => '18:00'],
    'area_served'  => ['Dubai', 'Abu Dhabi', 'Sharjah'],

    // Claims published on ecopergola.ae/about (checked December 2026).
    'facts' => [
        ['value' => '10+',  'label' => 'Years in UAE construction'],
        ['value' => '100+', 'label' => 'Clients served'],
        ['value' => '3',    'label' => 'ISO management certifications'],
        ['value' => '1',    'label' => 'In-house workshop in Al Quoz'],
    ],
    'certifications' => [
        ['code' => 'ISO 9001:2015',  'name' => 'Quality management'],
        ['code' => 'ISO 14001:2015', 'name' => 'Environmental management'],
        ['code' => 'ISO 45001:2018', 'name' => 'Occupational health and safety'],
    ],
    'certifier'   => 'QAI Certification Services LLC, Dubai',
    'cert_scope'  => 'Glass and aluminium systems fabrication, installation and maintenance, plus electromechanical equipment installation and maintenance.',
    'systems'     => ['Schüco', 'Gutmann', 'Alumil', 'EFP by Kömmerling', 'Altest'],

    'sister_sites' => [
        ['name' => 'Eco Pergola', 'url' => 'https://ecopergola.ae/', 'desc' => 'Aluminium, glass and architectural metal works contractor'],
        ['name' => 'Eco Smart Line', 'url' => 'https://www.ecosmartline.com/', 'desc' => 'Facades, doors, windows and glass systems'],
    ],

    // Non-pergola work by the group, shown as a credentials strip only (no project pages here).
    'group_work' => [
        ['Armani, Dubai Mall', 'Cladding'],
        ['Mercedes-Benz Showroom', 'Cladding'],
        ['Address Hillcrest, Dubai Hills', 'Handrails'],
        ['Sharjah National Park', 'Handrails'],
        ['45 Villas, MBR City District One', 'Doors and windows'],
        ['504 Villas, Garden City', 'Doors and windows'],
    ],
    'group_work_url' => 'https://ecopergola.ae/projects',

    'social' => [
        // Add verified profile URLs here; they feed the Organization schema sameAs list.
    ],
];
