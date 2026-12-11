<?php
/**
 * Seed data for the projects table. Only facts published on ecopergola.ae/projects
 * (checked December 2026). Only pergola-relevant projects are listed; the group's other work
 * appears as a credentials strip (site.php 'group_work') linking to ecopergola.ae. Where a field is unknown it is left empty and is not shown.
 * After the first install, projects are managed in the admin area.
 */
return [
 ['slug' => 'neem-lounge-restaurant-cafe', 'title' => 'Neem Lounge Restaurant & Cafe', 'location' => 'Dubai', 'year' => '',
  'category' => 'Pergolas', 'service_slug' => 'commercial-pergola-dubai', 'featured' => 1,
  'summary' => 'An outdoor pergola for a restaurant and café terrace in Dubai.',
  'body' => "Our team designed, fabricated and installed the pergola over the outdoor seating area of Neem Lounge Restaurant & Cafe in Dubai, giving the terrace shade for daytime guests and a defined, sheltered space in the evening.\n\nThe structure was fabricated in our Al Quoz workshop and installed by our own crew.",
  'images' => ['neem-lounge-1', 'neem-lounge-2', 'neem-lounge-3', 'neem-lounge-4']],

 ['slug' => 'jaydeep-villa-dubai-hills', 'title' => 'Jaydeep Villa, Dubai Hills', 'location' => 'Dubai Hills', 'year' => '2025',
  'category' => 'Villa outdoor living', 'service_slug' => 'villa-garden-pergola-dubai', 'featured' => 1,
  'summary' => 'A villa outdoor-living package in Dubai Hills including a bioclimatic pergola, glass rooms and slim aluminium doors.',
  'body' => "A 2025 private villa project in Dubai Hills. The published scope covered minimal, slim and folding aluminium doors, a bioclimatic pergola, gazebo-style glass rooms, a glass facade, a spiral staircase and a glass partition.\n\nFabrication took place in our Al Quoz workshop and installation was carried out by our own crew.",
  'images' => ['jaydeep-villa']],

];
