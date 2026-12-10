<?php
/**
 * Structured Tour Packages Dataset & Category Helpers
 * Ready for future database / REST API integration.
 */

$destinationCategories = [
    'rajasthan' => [
        'name' => 'Rajasthan',
        'description' => 'Explore royal palaces, majestic forts, golden desert safaris, and vibrant Rajasthani heritage across Jaipur, Udaipur, Jodhpur, and Jaisalmer.',
        'image' => 'assets/img/destination/rajasthan.jpg',
    ],
    'leh' => [
        'name' => 'Leh',
        'description' => 'Discover high-altitude mountain passes, turquoise Pangong Lake, ancient monasteries, and thrilling Ladakh road trips.',
        'image' => 'assets/img/destination/leh.jpg',
    ],
    'karnataka' => [
        'name' => 'Karnataka',
        'description' => 'Experience UNESCO heritage ruins in Hampi, misty Coorg coffee estates, Mysore palaces, and lush Western Ghats waterfalls.',
        'image' => 'assets/img/destination/karnataka.jpg',
    ],
    'madhya-pradesh' => [
        'name' => 'Madhya Pradesh',
        'description' => 'Discover thrilling tiger safaris in Bandhavgarh & Kanha, sacred Ujjain & Omkareshwar, and historic Khajuraho & Mandu.',
        'image' => 'assets/img/destination/madhya-pradesh.jpg',
    ],
    'andaman-nicobar' => [
        'name' => 'Andaman & Nicobar',
        'description' => 'Unwind on pristine white-sand beaches, crystal-clear coral reefs, Radhanagar Beach, and historic Cellular Jail.',
        'image' => 'assets/img/destination/andaman.jpg',
    ],
    'gujarat' => [
        'name' => 'Gujarat',
        'description' => 'Journey through the White Rann of Kutch, Asiatic lions in Gir, Somnath & Dwarka temples, and vibrant cultural heritage.',
        'image' => 'assets/img/themes/spiritual-journeys.jpg',
    ],
    'himachal-pradesh' => [
        'name' => 'Himachal Pradesh',
        'description' => 'Escape to snow-dusted Shimla, Manali valleys, Dharamshala monasteries, and scenic Himalayan hill retreats.',
        'image' => 'assets/img/themes/hill-stations.jpg',
    ],
    'goa' => [
        'name' => 'Goa',
        'description' => 'Enjoy sun-kissed beaches, Portuguese heritage churches, vibrant nightlife, water sports, and serene coastal resorts.',
        'image' => 'assets/img/travel-styles/friends.jpg',
    ],
    'kashmir' => [
        'name' => 'Kashmir',
        'description' => 'Experience paradise on earth with Dal Lake shikara rides, Gulmarg meadows, Pahalgam valleys, and snowy peaks.',
        'image' => 'assets/img/themes/honeymoon-packages.jpg',
    ],
    'kerala' => [
        'name' => 'Kerala',
        'description' => 'Cruise tranquil Alleppey backwaters, explore Munnar tea gardens, and relax in Ayurveda & coastal retreats.',
        'image' => 'assets/img/home1/about-img1.jpg',
    ],
    'uttarakhand' => [
        'name' => 'Uttarakhand',
        'description' => 'Experience serene Himalayan hill stations in Nainital & Mussoorie, Rishikesh Ganga aarti, and Jim Corbett safaris.',
        'image' => 'assets/img/destination/uttarakhand.jpg',
    ],
    'uttar-pradesh' => [
        'name' => 'Uttar Pradesh',
        'description' => 'Discover sacred Varanasi ghats, Ayodhya Ram Mandir, Prayagraj Sangam, and iconic Agra heritage.',
        'image' => 'assets/img/destination/uttar-pradesh.jpg',
    ],
    'maharashtra' => [
        'name' => 'Maharashtra',
        'description' => 'Explore misty Sahyadri hill stations in Lonavala & Mahabaleshwar, ancient caves, and coastal getaways.',
        'image' => 'assets/img/destination/maharashtra.jpg',
    ],
];

$themeCategories = [
    'wildlife-adventures' => [
        'name' => 'Wildlife Adventures',
        'description' => 'Track Bengal tigers, Asiatic lions, and exotic birdlife on guided jungle safaris across India’s premier national parks.',
    ],
    'spiritual-journeys' => [
        'name' => 'Spiritual Journeys',
        'description' => 'Reconnect with peace and devotion at sacred temples, ancient ghats, Jyotirlingas, and Himalayan monasteries.',
    ],
    'hill-stations' => [
        'name' => 'Hill Stations',
        'description' => 'Breathe in crisp mountain air across misty valleys, pine forests, tea estates, and scenic Himalayan viewpoints.',
    ],
    'beach-escapes' => [
        'name' => 'Beach Escapes',
        'description' => 'Soak up coastal sunshine with island hopping, turquoise lagoons, water sports, and beachfront resort stays.',
    ],
    'heritage-trails' => [
        'name' => 'Heritage Trails',
        'description' => 'Step back in time through royal palaces, hilltop citadels, UNESCO World Heritage temples, and living cultural traditions.',
    ],
    'honeymoon-packages' => [
        'name' => 'Honeymoon Packages',
        'description' => 'Celebrate love with romantic houseboats, candlelight dinners, boutique hill resorts, and private beach getaways.',
    ],
];

$travellerCategories = [
    'couples' => [
        'name' => 'Couples',
        'description' => 'Thoughtfully paced romantic holidays with private transfers, scenic stays, and unforgettable experiences for two.',
    ],
    'families' => [
        'name' => 'Families',
        'description' => 'Fun-filled, comfortable itineraries designed for every generation with kid-friendly sightseeing and spacious stays.',
    ],
    'friends' => [
        'name' => 'Friends',
        'description' => 'High-energy road trips, adventure sports, beach vibes, and memorable group experiences with your squad.',
    ],
    'group-tour' => [
        'name' => 'Group Tour',
        'description' => 'Well-organized guided group departures with curated sightseeing, seamless logistics, and great camaraderie.',
    ],
    'solo-traveler' => [
        'name' => 'Solo Traveler',
        'description' => 'Safe, flexible, and enriching journeys crafted for independent explorers seeking authentic local connections.',
    ],
    'senior-citizen' => [
        'name' => 'Senior Citizen',
        'description' => 'Relaxed, unhurried itineraries featuring comfortable travel, accessible stays, and attentive 24/7 support.',
    ],
];

$tourPackages = [
    [
        'id' => 1,
        'slug' => 'royal-rajasthan-heritage-jaipur-udaipur-jodhpur',
        'title' => 'Royal Rajasthan Heritage: Jaipur, Jodhpur & Udaipur',
        'destination' => 'Rajasthan',
        'destinationSlug' => 'rajasthan',
        'themes' => ['heritage-trails', 'honeymoon-packages'],
        'travellerTypes' => ['couples', 'families', 'senior-citizen', 'group-tour'],
        'durationDays' => 7,
        'durationNights' => 6,
        'price' => 24999,
        'originalPrice' => 29999,
        'rating' => 4.9,
        'reviewsCount' => 142,
        'badge' => 'Bestseller',
        'images' => [
            'assets/img/destination/rajasthan.jpg',
        ],
        'description' => 'Experience the grandeur of Rajasthan across the Pink City Jaipur, the Blue City Jodhpur, and the City of Lakes Udaipur with royal forts, palace museums, and cultural evenings.',
        'highlights' => [
            'Amber Fort elephant/jeep ride & Hawa Mahal photo stop in Jaipur',
            'Majestic Mehrangarh Fort & Jaswant Thada tour in Jodhpur',
            'Sunset boat ride on Lake Pichola & City Palace visit in Udaipur',
            'Traditional Rajasthani folk dinner at Chokhi Dhani',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Jaipur & Pink City Welcome',
                'distance' => 'Jaipur Airport / Station Pickup',
                'stay' => 'Jaipur',
                'activities' => [
                    'Meet & greet at Jaipur Airport or Railway Station and transfer to hotel',
                    'Evening visit to Birla Mandir and Albert Hall Museum illumination',
                    'Optional traditional Rajasthani dinner at Chokhi Dhani',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Jaipur Royal Forts & Palaces',
                'distance' => 'Full Day Local Sightseeing',
                'stay' => 'Jaipur',
                'activities' => [
                    'Morning excursion to Amber Fort and Jal Mahal',
                    'Afternoon tour of City Palace, Jantar Mantar, and Hawa Mahal',
                    'Free time for shopping in Johari & Bapu Bazaar',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Jaipur to Jodhpur via Ajmer & Pushkar',
                'distance' => 'Approx. 340 KMs / 6 hrs',
                'stay' => 'Jodhpur',
                'activities' => [
                    'Drive to Jodhpur with a scenic stop at Pushkar Lake & Brahma Temple',
                    'Check-in at Jodhpur heritage hotel and evening Clock Tower walk',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Jodhpur Forts & Drive to Udaipur',
                'distance' => 'Approx. 250 KMs / 5 hrs',
                'stay' => 'Udaipur',
                'activities' => [
                    'Explore Mehrangarh Fort, Moti Mahal, and Jaswant Thada',
                    'Afternoon scenic drive through the Aravalli hills to Udaipur',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Udaipur City of Lakes Sightseeing',
                'distance' => 'Full Day Local Sightseeing',
                'stay' => 'Udaipur',
                'activities' => [
                    'Visit City Palace, Jagdish Temple, and Saheliyon Ki Bari',
                    'Evening sunset boat cruise on Lake Pichola overlooking Jag Mandir',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Sajjangarh Monsoon Palace & Leisure',
                'distance' => 'Local Sightseeing',
                'stay' => 'Udaipur',
                'activities' => [
                    'Morning visit to Fateh Sagar Lake and Sajjangarh Palace',
                    'Evening cultural show at Bagore Ki Haveli',
                ],
            ],
            [
                'day' => 7,
                'title' => 'Departure from Udaipur',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast at hotel followed by transfer to Udaipur Airport/Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '6 Nights accommodation in well-rated 3★ / 4★ heritage hotels',
            'Daily buffet breakfast at all hotels',
            'Private AC sedan/SUV for all transfers & sightseeing',
            'Lake Pichola shared sunset boat ride in Udaipur',
            'All toll taxes, parking, driver allowance & GST',
        ],
        'exclusions' => [
            'Airfare or train tickets to/from Rajasthan',
            'Monument entry tickets & camera fees',
            'Lunch, dinner & personal expenses',
            'Tips, laundry & optional cultural show tickets',
        ],
        'accommodation' => [
            'Standard' => 'Comfortable 3-Star Heritage-style hotels with breakfast & AC rooms.',
            'Deluxe' => 'Boutique 4-Star Havelis & resorts with pool access and prime city locations.',
            'Premium' => 'Luxury 5-Star Palace hotels offering royal hospitality and fine dining.',
        ],
        'importantInfo' => [
            'Best time to visit: October to March for pleasant desert weather.',
            'Carry valid government photo ID for hotel check-in.',
            'Itinerary can be customized with Jaisalmer Desert Camp on request.',
        ],
    ],
    [
        'id' => 2,
        'slug' => 'ranthambore-tiger-safari-jaipur-wildlife-trail',
        'title' => 'Ranthambore Tiger Safari & Jaipur Wildlife Trail',
        'destination' => 'Rajasthan',
        'destinationSlug' => 'rajasthan',
        'themes' => ['wildlife-adventures', 'heritage-trails'],
        'travellerTypes' => ['families', 'friends', 'couples', 'solo-traveler'],
        'durationDays' => 4,
        'durationNights' => 3,
        'price' => 15499,
        'originalPrice' => 18500,
        'rating' => 4.8,
        'reviewsCount' => 94,
        'badge' => 'Wildlife Special',
        'images' => [
            'assets/img/themes/wildlife-adventures.jpg'
        ],
        'description' => 'Combine thrilling jungle safaris in Ranthambore National Park with Jaipur’s iconic forts on an action-packed 4-day wildlife and heritage getaway.',
        'highlights' => [
            '2 Guided Jungle Safaris (Jeep/Canter) in Ranthambore Tiger Reserve',
            'Visit historic Ranthambore Fort overlooking Padam Talao',
            'Jaipur Amber Fort & Hawa Mahal city tour',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Jaipur Arrival & Transfer to Ranthambore',
                'distance' => 'Approx. 180 KMs / 3.5 hrs',
                'stay' => 'Ranthambore',
                'activities' => [
                    'Pickup from Jaipur and drive to Sawai Madhopur (Ranthambore)',
                    'Check-in at jungle resort and evening nature walk',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Morning & Afternoon Tiger Safaris',
                'distance' => 'Inside Ranthambore National Park',
                'stay' => 'Ranthambore',
                'activities' => [
                    'Early morning Zone 1-5 Gypsy/Canter safari with naturalist',
                    'Afternoon second safari & visit to Ranthambore Fort',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Drive to Jaipur & Pink City Tour',
                'distance' => 'Approx. 180 KMs / 3.5 hrs',
                'stay' => 'Jaipur',
                'activities' => [
                    'Morning drive back to Jaipur',
                    'Visit Amber Fort, Jal Mahal, and vibrant local bazaars',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Jaipur Sightseeing & Departure',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Visit City Palace & Hawa Mahal before drop at Jaipur Airport/Station',
                ],
            ],
        ],
        'inclusions' => [
            '3 Nights accommodation (2N Ranthambore Resort + 1N Jaipur Hotel)',
            'Daily breakfast & all meals at Ranthambore jungle resort',
            '2 Shared Canter/Jeep safari permits with naturalist',
            'Private AC vehicle for all road transfers',
        ],
        'exclusions' => [
            'Airfare / Train fare',
            'Monument entrance fees in Jaipur',
            'Personal expenses & camera fees inside the park',
        ],
        'accommodation' => [
            'Standard' => 'Clean jungle cottages in Ranthambore and 3-Star hotel in Jaipur.',
            'Deluxe' => 'Luxury wildlife resort near park gate with swimming pool.',
            'Premium' => 'Boutique luxury tented camp & 5-Star Jaipur palace stay.',
        ],
        'importantInfo' => [
            'Safari zones are allotted by Forest Department subject to availability.',
            'Original ID proof used during booking is mandatory at park entry.',
        ],
    ],
    [
        'id' => 3,
        'slug' => 'magical-leh-ladakh-pangong-nubra-expedition',
        'title' => 'Magical Leh Ladakh: Nubra Valley & Pangong Lake',
        'destination' => 'Leh',
        'destinationSlug' => 'leh',
        'themes' => ['hill-stations', 'spiritual-journeys'],
        'travellerTypes' => ['friends', 'couples', 'solo-traveler', 'group-tour'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 21999,
        'originalPrice' => 26500,
        'rating' => 4.9,
        'reviewsCount' => 178,
        'badge' => 'Trending',
        'images' => [
            'assets/img/destination/leh.jpg',
        ],
        'description' => 'Conquer Khardung La, ride double-humped Bactrian camels in Hunder sand dunes, meditate at Thiksey Monastery, and wake up beside color-changing Pangong Tso.',
        'highlights' => [
            'Drive across Khardung La Pass (17,582 ft)',
            'Overnight luxury camp stay at Nubra Valley & Pangong Lake',
            'Visit Shanti Stupa, Leh Palace, Magnetic Hill & Hall of Fame',
            'Thiksey & Diskit Buddhist Monastery visits',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Leh & Acclimatization',
                'distance' => 'Leh Airport Pickup',
                'stay' => 'Leh',
                'activities' => [
                    'Pickup from Kushok Bakula Rimpochee Airport and hotel check-in',
                    'Complete rest for high-altitude acclimatization; evening Leh Market walk',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Leh Sham Valley Sightseeing',
                'distance' => 'Approx. 120 KMs Round Trip',
                'stay' => 'Leh',
                'activities' => [
                    'Visit Hall of Fame, Gurudwara Pathar Sahib, and Magnetic Hill',
                    'Witness Sangam (confluence of Indus & Zanskar rivers) and Shanti Stupa sunset',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Leh to Nubra Valley via Khardung La',
                'distance' => 'Approx. 160 KMs / 5 hrs',
                'stay' => 'Nubra Valley',
                'activities' => [
                    'Cross Khardung La Pass with panoramic Himalayan views',
                    'Visit Diskit Monastery & enjoy Bactrian camel ride at Hunder Sand Dunes',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Nubra Valley to Pangong Lake via Shyok',
                'distance' => 'Approx. 170 KMs / 6 hrs',
                'stay' => 'Pangong Lake',
                'activities' => [
                    'Scenic drive along the Shyok River valley to Pangong Tso',
                    'Evening stargazing and lakeside camp stay',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Pangong Lake to Leh via Chang La',
                'distance' => 'Approx. 225 KMs / 6 hrs',
                'stay' => 'Leh',
                'activities' => [
                    'Sunrise by Pangong Lake and drive back over Chang La Pass',
                    'En route visit Thiksey Monastery and Rancho School',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure from Leh',
                'distance' => 'Airport Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Early morning drop at Leh Airport with lifelong mountain memories',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights stay (3N Leh Hotel + 1N Nubra Camp + 1N Pangong Cottage)',
            'Daily breakfast and dinner (MAP plan)',
            'Non-AC Innova / Xylo / Tempo Traveller for all sightseeing',
            'Inner Line Permits & Ladakh environmental fees',
            'Oxygen cylinder backup in vehicle',
        ],
        'exclusions' => [
            'Flight tickets to/from Leh',
            'Camel ride, ATV ride & river rafting charges',
            'Lunches & personal expenses',
        ],
        'accommodation' => [
            'Standard' => 'Cozy 3-Star Leh guesthouse & Swiss tents in Nubra/Pangong.',
            'Deluxe' => 'Boutique Ladakhi hotels & heated wooden cottages at Pangong.',
            'Premium' => 'Luxury Himalayan retreats with oxygen-enriched rooms.',
        ],
        'importantInfo' => [
            'Best season: May to September.',
            'Day 1 complete rest is essential for altitude acclimatization.',
        ],
    ],
    [
        'id' => 4,
        'slug' => 'karnataka-heritage-mysore-coorg-hampi',
        'title' => 'Karnataka Splendour: Mysore, Coorg & Hampi Heritage',
        'destination' => 'Karnataka',
        'destinationSlug' => 'karnataka',
        'themes' => ['heritage-trails', 'hill-stations'],
        'travellerTypes' => ['families', 'senior-citizen', 'couples', 'group-tour'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 19999,
        'originalPrice' => 24000,
        'rating' => 4.7,
        'reviewsCount' => 88,
        'badge' => 'Family Favorite',
        'images' => [
            'assets/img/destination/karnataka.jpg',
            'assets/img/themes/heritage-trails.jpg',
            'assets/img/themes/hill-stations.jpg',
        ],
        'description' => 'Blend royal Mysore palaces, misty coffee plantations in Coorg, and South India’s richest architectural heritage into one seamless Karnataka holiday.',
        'highlights' => [
            'Illuminated Mysore Palace & Chamundi Hills tour',
            'Abbey Falls, Raja’s Seat & Dubare Elephant Camp in Coorg',
            'Coffee estate walk and local Kodava hospitality',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Bengaluru Arrival & Drive to Mysore',
                'distance' => 'Approx. 150 KMs / 3.5 hrs',
                'stay' => 'Mysore',
                'activities' => [
                    'Pickup from Bengaluru Airport/Station and drive to Mysore',
                    'Visit Srirangapatna & evening musical fountain at Brindavan Gardens',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Mysore Royal Sightseeing',
                'distance' => 'Local Sightseeing',
                'stay' => 'Mysore',
                'activities' => [
                    'Explore Mysore Palace, St. Philomena’s Church & Chamundi Hill',
                    'Evening stroll through Devaraja Spice & Silk Market',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Mysore to Coorg (Scotland of India)',
                'distance' => 'Approx. 120 KMs / 3 hrs',
                'stay' => 'Coorg',
                'activities' => [
                    'Stop at Bylakuppe Golden Temple (Namdroling Monastery)',
                    'Check-in at Coorg plantation resort and relax amidst greenery',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Coorg Waterfalls & Coffee Trails',
                'distance' => 'Local Sightseeing',
                'stay' => 'Coorg',
                'activities' => [
                    'Visit Dubare Elephant Camp, Abbey Falls & Madikeri Fort',
                    'Sunset views from Raja’s Seat viewpoint',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Coorg to Bengaluru',
                'distance' => 'Approx. 265 KMs / 5.5 hrs',
                'stay' => 'Bengaluru',
                'activities' => [
                    'Morning coffee plantation walk and drive back to Bengaluru',
                    'Evening free for MG Road & Lalbagh exploration',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Bengaluru Departure',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and transfer to Bengaluru Airport/Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights accommodation in 3★ / 4★ hotels & Coorg resort',
            'Daily breakfast',
            'Private AC vehicle for entire tour',
            'All driver allowances, tolls & parking',
        ],
        'exclusions' => [
            'Flights / Train tickets',
            'Entry tickets & elephant camp activities',
            'Lunches & dinners',
        ],
        'accommodation' => [
            'Standard' => '3-Star city hotels and cozy Coorg homestay/resort.',
            'Deluxe' => '4-Star Mysore hotel & Coorg coffee-estate resort.',
            'Premium' => 'Luxury heritage palace hotel & private pool villa in Coorg.',
        ],
        'importantInfo' => [
            'Ideal year-round destination; peak lushness from September to March.',
        ],
    ],
    [
        'id' => 5,
        'slug' => 'madhya-pradesh-wildlife-spiritual-kanha-ujjain',
        'title' => 'Picturesque Madhya Pradesh: Wildlife & Spiritual Trail',
        'destination' => 'Madhya Pradesh',
        'destinationSlug' => 'madhya-pradesh',
        'themes' => ['wildlife-adventures', 'spiritual-journeys', 'heritage-trails'],
        'travellerTypes' => ['families', 'senior-citizen', 'group-tour', 'couples'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 18499,
        'originalPrice' => 22500,
        'rating' => 4.8,
        'reviewsCount' => 112,
        'badge' => 'Popular',
        'images' => [
            'assets/img/destination/madhya-pradesh.jpg',
            'assets/img/themes/wildlife-adventures.jpg',
            'assets/img/themes/spiritual-journeys.jpg',
        ],
        'description' => 'Witness the heart of India from Bandhavgarh’s dense tiger forests to sacred Ujjain Mahakaleshwar Jyotirlinga, Sanchi Stupa, and serene Pachmarhi.',
        'highlights' => [
            '2 Jeep Safaris in Bandhavgarh / Kanha National Park',
            'Mahakaleshwar Jyotirlinga & Omkareshwar temple darshan',
            'UNESCO Khajuraho / Sanchi heritage exploration',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Indore & Ujjain Spiritual Tour',
                'distance' => 'Approx. 55 KMs / 1.5 hrs',
                'stay' => 'Ujjain',
                'activities' => [
                    'Pickup from Indore Airport/Station and transfer to Ujjain',
                    'Darshan at Shri Mahakaleshwar Jyotirlinga, Mahakal Lok & Harsiddhi Temple',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Ujjain to Omkareshwar & Bhopal',
                'distance' => 'Approx. 260 KMs',
                'stay' => 'Bhopal',
                'activities' => [
                    'Morning darshan at Omkareshwar Jyotirlinga on Narmada island',
                    'Drive to Bhopal and evening lakeside promenade',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Sanchi Stupa & Drive to Bandhavgarh',
                'distance' => 'Approx. 350 KMs',
                'stay' => 'Bandhavgarh',
                'activities' => [
                    'Visit UNESCO World Heritage Sanchi Stupa',
                    'Continue to Bandhavgarh wildlife lodge',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Bandhavgarh Tiger Reserve Safaris',
                'distance' => 'Jungle Safari Zones',
                'stay' => 'Bandhavgarh',
                'activities' => [
                    'Morning & afternoon open-gypsy safaris in Tala/Magadhi zone',
                    'Evening wildlife documentary & bonfire at resort',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Bandhavgarh to Jabalpur (Bhedaghat)',
                'distance' => 'Approx. 170 KMs / 3.5 hrs',
                'stay' => 'Jabalpur',
                'activities' => [
                    'Drive to Jabalpur and visit Marble Rocks & Dhuandhar Falls',
                    'Sunset boat ride on the Narmada River',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure from Jabalpur',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and drop at Jabalpur Airport/Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights accommodation with daily breakfast',
            'Dinner included at Bandhavgarh wildlife resort',
            '2 Jeep safaris in Bandhavgarh with forest permit',
            'Private AC cab for complete itinerary',
        ],
        'exclusions' => [
            'Airfare / Train tickets',
            'VIP Darshan passes & monument fees',
            'Personal expenses',
        ],
        'accommodation' => [
            'Standard' => '3-Star city hotels and cozy wildlife cottages.',
            'Deluxe' => '4-Star hotels and luxury jungle resort near Tala gate.',
            'Premium' => 'Heritage lakeside suites & boutique wildlife lodges.',
        ],
        'importantInfo' => [
            'Bhasma Aarti at Ujjain requires advance online slot booking.',
        ],
    ],
    [
        'id' => 6,
        'slug' => 'andaman-tropical-beach-escape-havelock-neil',
        'title' => 'Andaman Tropical Escape: Port Blair, Havelock & Neil',
        'destination' => 'Andaman & Nicobar',
        'destinationSlug' => 'andaman-nicobar',
        'themes' => ['beach-escapes', 'honeymoon-packages'],
        'travellerTypes' => ['couples', 'families', 'friends'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 25999,
        'originalPrice' => 31500,
        'rating' => 4.9,
        'reviewsCount' => 165,
        'badge' => 'Honeymoon Pick',
        'images' => [
            'assets/img/destination/andaman.jpg',
        ],
        'description' => 'Sail across turquoise waters to Havelock and Neil Islands, walk on Asia’s finest Radhanagar Beach, and enjoy coral snorkeling.',
        'highlights' => [
            'Sunset at Radhanagar Beach (Asia’s #1 Beach)',
            'High-speed AC ferry transfers between Port Blair, Havelock & Neil',
            'Elephant Beach snorkeling & Cellular Jail Light & Sound Show',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Port Blair & Cellular Jail',
                'distance' => 'Airport Pickup',
                'stay' => 'Port Blair',
                'activities' => [
                    'Meet at Port Blair Airport and transfer to hotel',
                    'Visit Corbyn’s Cove Beach & Cellular Jail Light and Sound Show',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Ferry to Havelock & Radhanagar Beach',
                'distance' => '90-min Cruise',
                'stay' => 'Havelock Island',
                'activities' => [
                    'Morning cruise to Havelock Island',
                    'Afternoon leisure & sunset at Radhanagar Beach',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Elephant Beach Water Sports',
                'distance' => 'Speedboat Excursion',
                'stay' => 'Havelock Island',
                'activities' => [
                    'Boat ride to Elephant Beach for complimentary snorkeling',
                    'Optional scuba diving, sea walk, or kayaking',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Neil Island Coral Bridges',
                'distance' => '60-min Cruise',
                'stay' => 'Neil Island',
                'activities' => [
                    'Ferry to Neil Island; visit Bharatpur & Laxmanpur beaches',
                    'Explore Natural Coral Bridge during low tide',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Return to Port Blair & Shopping',
                'distance' => '75-min Cruise',
                'stay' => 'Port Blair',
                'activities' => [
                    'Morning ferry back to Port Blair & Sagarika Emporium shopping',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure from Port Blair',
                'distance' => 'Airport Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Transfer to Veer Savarkar Airport for your flight home',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights beachfront & island resort stays with breakfast',
            'Private AC cab transfers on all islands',
            'Makruzz / Nautika luxury ferry tickets',
            'Cellular Jail entry & Light and Sound tickets',
        ],
        'exclusions' => [
            'Flight tickets to Port Blair',
            'Scuba diving & optional water sports',
            'Lunch & dinner',
        ],
        'accommodation' => [
            'Standard' => '3-Star beach cottages & island resorts.',
            'Deluxe' => '4-Star beachfront resorts with pool & sea-view rooms.',
            'Premium' => '5-Star luxury island villas with candlelight dinner.',
        ],
        'importantInfo' => [
            'Carry valid photo ID for ferry boarding.',
        ],
    ],
    [
        'id' => 7,
        'slug' => 'himachal-shimla-manali-snow-hill-retreat',
        'title' => 'Himalayan Bliss: Shimla, Manali & Solang Valley',
        'destination' => 'Himachal Pradesh',
        'destinationSlug' => 'himachal-pradesh',
        'themes' => ['hill-stations', 'honeymoon-packages'],
        'travellerTypes' => ['couples', 'families', 'friends', 'group-tour'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 14999,
        'originalPrice' => 18999,
        'rating' => 4.8,
        'reviewsCount' => 195,
        'badge' => 'Best Value',
        'images' => [
            'assets/img/destination/himachal-pradesh.jpg',
        ],
        'description' => 'Wake up to pine-scented Himalayan mornings in Shimla and Manali, play in the snow at Solang Valley, and drive through the iconic Atal Tunnel.',
        'highlights' => [
            'Mall Road, Ridge & Kufri snow-point excursion in Shimla',
            'Hadimba Devi Temple, Vashisht Hot Springs & Old Manali cafes',
            'Solang Valley snow activities & Atal Tunnel Sissu drive',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Chandigarh / Delhi to Shimla',
                'distance' => 'Approx. 115 KMs from Chandigarh',
                'stay' => 'Shimla',
                'activities' => [
                    'Scenic mountain drive to Shimla & hotel check-in',
                    'Evening walk on The Ridge & Mall Road',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Kufri & Shimla Sightseeing',
                'distance' => 'Local Excursion',
                'stay' => 'Shimla',
                'activities' => [
                    'Morning excursion to Kufri Green Valley & Jakhoo Temple',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Shimla to Manali via Kullu',
                'distance' => 'Approx. 250 KMs / 7 hrs',
                'stay' => 'Manali',
                'activities' => [
                    'Drive along Beas River; optional river rafting in Kullu',
                    'Evening check-in at Manali mountain resort',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Solang Valley & Atal Tunnel',
                'distance' => 'Approx. 45 KMs',
                'stay' => 'Manali',
                'activities' => [
                    'Full day snow adventure at Solang Valley & Atal Tunnel to Sissu',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Manali Local & Departure Drive',
                'distance' => 'Local Sightseeing',
                'stay' => 'Manali',
                'activities' => [
                    'Visit Hadimba Temple, Van Vihar & Tibetan Monastery',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Return to Chandigarh / Delhi',
                'distance' => 'Drop at Airport / Station',
                'stay' => 'Departure',
                'activities' => [
                    'Morning drive back to Chandigarh/Delhi for onward journey',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights hill-view hotel stay with breakfast & dinner',
            'Private AC vehicle for transfers & sightseeing',
            'All tolls, hill taxes & parking',
        ],
        'exclusions' => [
            'Snow adventure activities & Rohtang permit (if applicable)',
            'Heater charges & personal expenses',
        ],
        'accommodation' => [
            'Standard' => '3-Star mountain hotels with valley views.',
            'Deluxe' => '4-Star boutique resorts with balcony rooms.',
            'Premium' => 'Luxury Himalayan spa resorts.',
        ],
        'importantInfo' => [
            'AC is switched off in hill climbs for vehicle safety.',
        ],
    ],
    [
        'id' => 8,
        'slug' => 'goa-beach-party-coastal-holiday',
        'title' => 'Goa Coastal Vibes: Beaches, Forts & Sunset Cruise',
        'destination' => 'Goa',
        'destinationSlug' => 'goa',
        'themes' => ['beach-escapes', 'honeymoon-packages'],
        'travellerTypes' => ['friends', 'couples', 'solo-traveler'],
        'durationDays' => 4,
        'durationNights' => 3,
        'price' => 11499,
        'originalPrice' => 14500,
        'rating' => 4.7,
        'reviewsCount' => 210,
        'badge' => 'Squad Favorite',
        'images' => [
            'assets/img/destination/goa.jpg',
        ],
        'description' => 'Soak in Goa’s laid-back coastal charm with North Goa’s lively beaches & forts, Old Goa’s UNESCO churches, and a Mandovi River sunset cruise.',
        'highlights' => [
            'Fort Aguada, Chapora Fort & Baga–Calangute beach belt',
            'Basilica of Bom Jesus & Se Cathedral in Old Goa',
            'Mandovi River Sunset Cruise with Goan folk music',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Goa & Beach Sunset',
                'distance' => 'Airport / Station Pickup',
                'stay' => 'North Goa',
                'activities' => [
                    'Pickup and check-in at beach resort',
                    'Evening leisure at Calangute/Baga beach shacks',
                ],
            ],
            [
                'day' => 2,
                'title' => 'North Goa Forts & Beaches',
                'distance' => 'Full Day Tour',
                'stay' => 'North Goa',
                'activities' => [
                    'Visit Fort Aguada, Sinquerim, Anjuna & Vagator (Chapora Fort)',
                ],
            ],
            [
                'day' => 3,
                'title' => 'South Goa Heritage & Mandovi Cruise',
                'distance' => 'Full Day Tour',
                'stay' => 'North Goa',
                'activities' => [
                    'Explore Old Goa churches, Mangueshi Temple & Dona Paula',
                    'Evening Mandovi River Sunset Cruise',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Departure from Goa',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and transfer to Goa Airport/Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '3 Nights stay near North Goa beaches with breakfast',
            'Private AC cab for airport transfers & 2-day sightseeing',
            'Mandovi River Sunset Cruise ticket',
        ],
        'exclusions' => [
            'Flights / Train tickets',
            'Water sports & nightlife entry',
        ],
        'accommodation' => [
            'Standard' => '3-Star resort near Calangute/Candolim.',
            'Deluxe' => '4-Star boutique resort with pool.',
            'Premium' => '5-Star beachfront luxury resort.',
        ],
        'importantInfo' => [
            'Scooter rentals available locally on request.',
        ],
    ],
    [
        'id' => 9,
        'slug' => 'kashmir-paradise-srinagar-gulmarg-pahalgam',
        'title' => 'Kashmir Paradise: Srinagar, Gulmarg & Pahalgam',
        'destination' => 'Kashmir',
        'destinationSlug' => 'kashmir',
        'themes' => ['hill-stations', 'honeymoon-packages'],
        'travellerTypes' => ['couples', 'families', 'senior-citizen'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 22499,
        'originalPrice' => 27000,
        'rating' => 4.9,
        'reviewsCount' => 154,
        'badge' => 'Romantic Special',
        'images' => [
            'assets/img/destination/kashmir.jpg',
        ],
        'description' => 'Glide across Dal Lake on a traditional Shikara, ride the Gulmarg Gondola over snow-capped peaks, and stroll through Pahalgam’s Betaab Valley.',
        'highlights' => [
            '1 Night luxury Dal Lake Houseboat stay + Shikara ride',
            'Gulmarg Gondola Cable Car experience',
            'Mughal Gardens (Nishat & Shalimar Bagh) in Srinagar',
            'Aru & Betaab Valley excursion in Pahalgam',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Srinagar Arrival & Dal Lake Shikara',
                'distance' => 'Airport Pickup',
                'stay' => 'Srinagar Houseboat',
                'activities' => [
                    'Pickup from Srinagar Airport & Houseboat check-in',
                    '1-Hour sunset Shikara ride on Dal Lake',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Srinagar to Gulmarg Snow Meadows',
                'distance' => 'Approx. 55 KMs / 2 hrs',
                'stay' => 'Gulmarg',
                'activities' => [
                    'Drive to Gulmarg and take the Gondola Phase 1/2 ride',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Gulmarg to Pahalgam Valley',
                'distance' => 'Approx. 140 KMs / 4 hrs',
                'stay' => 'Pahalgam',
                'activities' => [
                    'Drive past Pampore saffron fields and Avantipura ruins to Pahalgam',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Pahalgam Aru & Betaab Valley',
                'distance' => 'Local Valley Excursion',
                'stay' => 'Pahalgam',
                'activities' => [
                    'Explore Betaab Valley, Aru Valley & Chandanwari',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Pahalgam to Srinagar Mughal Gardens',
                'distance' => 'Approx. 95 KMs',
                'stay' => 'Srinagar',
                'activities' => [
                    'Visit Nishat Bagh, Shalimar Bagh & Shankaracharya Temple',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure from Srinagar',
                'distance' => 'Airport Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Drop at Srinagar Airport 2 hours before flight',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights stay (1N Houseboat + 4N Hotels) with breakfast & dinner',
            'Complimentary 1-hr Shikara ride on Dal Lake',
            'Private cab for all transfers & sightseeing',
        ],
        'exclusions' => [
            'Airfare',
            'Gulmarg Gondola tickets & Pahalgam union cab',
        ],
        'accommodation' => [
            'Standard' => 'Deluxe Houseboat & 3-Star Kashmir hotels.',
            'Deluxe' => 'Super Deluxe Houseboat & 4-Star mountain resorts.',
            'Premium' => '5-Star luxury palace & boutique river resorts.',
        ],
        'importantInfo' => [
            'Postpaid SIM cards work across Jammu & Kashmir.',
        ],
    ],
    [
        'id' => 10,
        'slug' => 'kerala-backwaters-munnar-thekkady-alleppey',
        'title' => 'Kerala Backwaters & Hills: Munnar, Thekkady & Alleppey',
        'destination' => 'Kerala',
        'destinationSlug' => 'kerala',
        'themes' => ['hill-stations', 'beach-escapes', 'honeymoon-packages', 'wildlife-adventures'],
        'travellerTypes' => ['couples', 'families', 'senior-citizen'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 20999,
        'originalPrice' => 25500,
        'rating' => 4.9,
        'reviewsCount' => 136,
        'badge' => 'All-Season Hit',
        'images' => [
            'assets/img/destination/kerala.jpg',
        ],
        'description' => 'Unwind in misty Munnar tea plantations, spot wild elephants at Periyar Lake in Thekkady, and cruise Kerala’s emerald backwaters in a private Alleppey houseboat.',
        'highlights' => [
            'Munnar Tea Museum, Mattupetty Dam & Eravikulam National Park',
            'Periyar Wildlife Sanctuary boat cruise & spice plantation tour',
            'Overnight Private Deluxe Houseboat cruise in Alleppey',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Kochi Arrival & Drive to Munnar',
                'distance' => 'Approx. 130 KMs / 4 hrs',
                'stay' => 'Munnar',
                'activities' => [
                    'Pickup from Kochi Airport & stop at Cheeyappara Waterfalls',
                    'Check-in at Munnar tea-estate resort',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Munnar Tea Gardens & Echo Point',
                'distance' => 'Local Sightseeing',
                'stay' => 'Munnar',
                'activities' => [
                    'Visit Eravikulam National Park, Tea Museum, Mattupetty Dam & Echo Point',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Munnar to Thekkady Periyar Reserve',
                'distance' => 'Approx. 95 KMs / 3 hrs',
                'stay' => 'Thekkady',
                'activities' => [
                    'Periyar Lake wildlife boat safari & Kathakali cultural show',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Thekkady to Alleppey Private Houseboat',
                'distance' => 'Approx. 140 KMs / 4 hrs',
                'stay' => 'Alleppey Houseboat',
                'activities' => [
                    'Board private houseboat at 12:00 PM with all Kerala meals onboard',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Alleppey to Kochi Heritage Tour',
                'distance' => 'Approx. 55 KMs',
                'stay' => 'Kochi',
                'activities' => [
                    'Visit Fort Kochi, Chinese Fishing Nets & Mattancherry Palace',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure from Kochi',
                'distance' => 'Airport Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and transfer to Kochi International Airport',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights stay (4N Hotels + 1N Private Houseboat)',
            'Daily breakfast + all 3 meals on Houseboat',
            'Private AC sedan/SUV for entire trip',
        ],
        'exclusions' => [
            'Flights / Train fare',
            'Entry tickets & Periyar boat fee',
        ],
        'accommodation' => [
            'Standard' => '3-Star hill resorts & Deluxe AC Houseboat.',
            'Deluxe' => '4-Star tea valley resorts & Premium Houseboat.',
            'Premium' => '5-Star luxury resorts & Upper-deck Houseboat.',
        ],
        'importantInfo' => [
            'Houseboat AC operates from 9 PM to 6 AM in Standard/Deluxe categories.',
        ],
    ],
    [
        'id' => 11,
        'slug' => 'gujarat-gir-lions-somnath-dwarka-spiritual-wildlife',
        'title' => 'Sacred Gujarat & Gir Lions: Dwarka, Somnath & Gir',
        'destination' => 'Gujarat',
        'destinationSlug' => 'gujarat',
        'themes' => ['spiritual-journeys', 'wildlife-adventures'],
        'travellerTypes' => ['families', 'senior-citizen', 'group-tour'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 17999,
        'originalPrice' => 21999,
        'rating' => 4.8,
        'reviewsCount' => 76,
        'badge' => 'Spiritual + Safari',
        'images' => [
            'assets/img/themes/spiritual-journeys.jpg',
            'assets/img/themes/wildlife-adventures.jpg',
            'assets/img/travel-styles/senior-citizen.jpg',
        ],
        'description' => 'Seek blessings at Dwarkadhish and Somnath Jyotirlinga temples while spotting the majestic Asiatic Lions of Sasan Gir National Park.',
        'highlights' => [
            'Dwarkadhish Temple, Bet Dwarka & Nageshwar Jyotirlinga',
            'Evening Aarti at Somnath Jyotirlinga Temple',
            'Asiatic Lion Safari in Sasan Gir National Park',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Ahmedabad / Rajkot Arrival to Dwarka',
                'distance' => 'Approx. 225 KMs from Rajkot',
                'stay' => 'Dwarka',
                'activities' => [
                    'Drive to sacred Dwarka & evening Dwarkadhish Temple aarti',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Bet Dwarka & Nageshwar Jyotirlinga',
                'distance' => 'Local Excursion',
                'stay' => 'Dwarka',
                'activities' => [
                    'Boat ride to Bet Dwarka, Rukmini Temple & Nageshwar Jyotirlinga',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Dwarka to Somnath via Porbandar',
                'distance' => 'Approx. 235 KMs / 4.5 hrs',
                'stay' => 'Somnath',
                'activities' => [
                    'Stop at Kirti Mandir (Porbandar) & evening Somnath Temple Light Show',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Somnath to Sasan Gir Safari',
                'distance' => 'Approx. 45 KMs / 1 hr',
                'stay' => 'Sasan Gir',
                'activities' => [
                    'Morning Somnath darshan and drive to Gir Wildlife Sanctuary',
                    'Afternoon Gir Interpretation Zone / Jungle Safari',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Gir Morning Safari & Drive to Rajkot/Ahmedabad',
                'distance' => 'Approx. 160 KMs to Rajkot',
                'stay' => 'Rajkot',
                'activities' => [
                    'Early morning Gir Jeep Safari & drive back to Rajkot',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Departure',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and transfer for departure',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights comfortable hotel & Gir resort stay with breakfast',
            'Private AC vehicle for all transfers & temple visits',
            'All tolls & parking',
        ],
        'exclusions' => [
            'Gir Jungle Safari permit (booked directly as per govt slot)',
            'Airfare / Train tickets & lunches/dinners',
        ],
        'accommodation' => [
            'Standard' => 'Clean 3-Star pilgrimage hotels & Gir farmstay.',
            'Deluxe' => '4-Star hotels & Gir jungle lodge with pool.',
            'Premium' => 'Luxury heritage resorts.',
        ],
        'importantInfo' => [
            'Sasan Gir National Park remains closed from June 16 to October 15.',
        ],
    ],
    [
        'id' => 12,
        'slug' => 'madhya-pradesh-spiritual-heritage-tour',
        'title' => 'Divine Madhya Pradesh: Ujjain, Omkareshwar & Maheshwar',
        'destination' => 'Madhya Pradesh',
        'destinationSlug' => 'madhya-pradesh',
        'themes' => ['spiritual-journeys', 'heritage-trails'],
        'travellerTypes' => ['senior-citizen', 'families', 'group-tour', 'solo-traveler'],
        'durationDays' => 5,
        'durationNights' => 4,
        'price' => 16499,
        'originalPrice' => 19999,
        'rating' => 4.9,
        'reviewsCount' => 128,
        'badge' => 'Senior Friendly',
        'images' => [
            'assets/img/destination/ujjain.jpg',
        ],
        'description' => 'Discover the spiritual and cultural beauty of Madhya Pradesh with Mahakaleshwar Jyotirlinga in Ujjain, the sacred island temple of Omkareshwar, the beautiful ghats of Maheshwar and the vibrant city of Indore.',
        'highlights' => [
            'Mahakaleshwar Jyotirlinga darshan & Mahakal Lok in Ujjain',
            'Omkareshwar Jyotirlinga temple visit & Narmada river views',
            'Maheshwar Fort, riverside ghats & traditional handloom heritage',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Indore & Local Sightseeing',
                'distance' => 'Airport / Railway Station Pickup',
                'stay' => 'Indore',
                'activities' => [
                    'Pickup and hotel check-in',
                    'Visit Rajwada Palace, Lal Bagh Palace and local markets',
                    'Enjoy famous Indore street food at Sarafa Bazaar',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Indore to Ujjain – Mahakal Darshan',
                'distance' => 'Approx. 55 KMs',
                'stay' => 'Ujjain',
                'activities' => [
                    'Visit Shri Mahakaleshwar Jyotirlinga Temple and Mahakal Lok',
                    'Explore Harsiddhi Temple, Ram Ghat and Kal Bhairav Temple',
                    'Experience the peaceful atmosphere of the Shipra River',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Ujjain to Omkareshwar & Return to Indore',
                'distance' => 'Approx. 140 KMs',
                'stay' => 'Indore',
                'activities' => [
                    'Visit Omkareshwar Jyotirlinga Temple on the sacred Narmada island',
                    'Explore Mamleshwar Temple and nearby ghats',
                    'Enjoy scenic views of the Narmada River before returning to Indore',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Maheshwar Fort & Narmada Riverside Experience',
                'distance' => 'Approx. 95 KMs',
                'stay' => 'Indore',
                'activities' => [
                    'Explore the historic Ahilya Fort and beautiful Maheshwar Ghats',
                    'Visit temples and experience traditional Maheshwari handloom weaving',
                    'Enjoy peaceful riverside views before returning to Indore',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Departure from Indore',
                'distance' => 'Airport / Railway Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast at the hotel',
                    'Transfer to Indore Airport or Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '4 Nights accommodation in comfortable 3★ / 4★ hotels',
            'Daily breakfast',
            'Private AC vehicle for the entire tour',
            'All sightseeing as per the itinerary',
        ],
        'exclusions' => [
            'Flights / Train tickets',
            'Special darshan passes and personal offerings',
            'Lunch, dinner and personal expenses',
        ],
        'accommodation' => [
            'Standard' => 'Clean and comfortable 3-Star hotels.',
            'Deluxe' => '4-Star hotels with modern amenities and comfortable rooms.',
            'Premium' => 'Premium heritage-style stays with enhanced comfort.',
        ],
        'importantInfo' => [
            'Wheelchair and senior-assistance arrangements available on request.',
            'Temple darshan timings and entry rules are subject to local authorities.',
        ],
    ],
    [
        'id' => 13,
        'slug' => 'uttarakhand-nainital-corbett-mussoorie',
        'title' => 'Scenic Uttarakhand: Nainital, Jim Corbett & Mussoorie',
        'destination' => 'Uttarakhand',
        'destinationSlug' => 'uttarakhand',
        'themes' => ['hill-stations', 'wildlife-adventures'],
        'travellerTypes' => ['families', 'couples', 'friends', 'group-tour'],
        'durationDays' => 6,
        'durationNights' => 5,
        'price' => 19999,
        'originalPrice' => 23999,
        'rating' => 4.8,
        'reviewsCount' => 94,
        'badge' => 'Mountain Escape',
        'images' => [
            'assets/img/destination/uttarakhand.jpg',
        ],
        'description' => 'Experience the best of Uttarakhand with tranquil lakes in Nainital, thrilling jungle safaris in Jim Corbett National Park, and misty Himalayan views in Mussoorie.',
        'highlights' => [
            'Naini Lake boating & Mall Road sightseeing in Nainital',
            'Morning jeep safari in Jim Corbett National Park',
            'Kempty Falls, Gun Hill & Camel Back Road in Mussoorie',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Delhi to Nainital',
                'distance' => 'Approx. 300 KMs',
                'stay' => 'Nainital',
                'activities' => [
                    'Pickup from Delhi and scenic drive to Nainital',
                    'Hotel check-in and evening walk along Mall Road',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Nainital Lake Tour',
                'distance' => 'Local Sightseeing',
                'stay' => 'Nainital',
                'activities' => [
                    'Boating on Naini Lake and visit to Naina Devi Temple',
                    'Explore Bhimtal, Sattal and Snow View Point',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Nainital to Jim Corbett',
                'distance' => 'Approx. 70 KMs',
                'stay' => 'Jim Corbett',
                'activities' => [
                    'Drive to Jim Corbett National Park and resort check-in',
                    'Visit Garjiya Devi Temple and Kosi River',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Corbett Jungle Safari & Drive to Mussoorie',
                'distance' => 'Approx. 240 KMs',
                'stay' => 'Mussoorie',
                'activities' => [
                    'Early morning open-jeep wildlife safari in Corbett',
                    'Proceed to Mussoorie and check into your hill resort',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Mussoorie Sightseeing',
                'distance' => 'Local Sightseeing',
                'stay' => 'Mussoorie',
                'activities' => [
                    'Visit Kempty Falls, Company Garden and Lal Tibba',
                    'Enjoy sunset views from Gun Hill Ropeway',
                ],
            ],
            [
                'day' => 6,
                'title' => 'Mussoorie to Delhi Departure',
                'distance' => 'Approx. 290 KMs',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast at hotel and check-out',
                    'Drop-off at Delhi Airport / Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '5 Nights stay in 3★ / 4★ hill resorts & jungle lodge',
            'Daily breakfast and dinner',
            'Private AC cab for transfers & sightseeing',
        ],
        'exclusions' => [
            'Corbett safari permit fees & airfare/train tickets',
            'Personal expenses and adventure activities',
        ],
        'accommodation' => [
            'Standard' => 'Comfortable 3-Star hill hotels.',
            'Deluxe' => '4-Star lake-view & forest resorts.',
            'Premium' => 'Luxury boutique resorts with valley views.',
        ],
        'importantInfo' => [
            'Advance ID proof is required for Jim Corbett safari booking.',
        ],
    ],
    [
        'id' => 14,
        'slug' => 'uttar-pradesh-varanasi-ayodhya-prayagraj',
        'title' => 'Sacred Uttar Pradesh: Varanasi, Ayodhya & Prayagraj',
        'destination' => 'Uttar Pradesh',
        'destinationSlug' => 'uttar-pradesh',
        'themes' => ['spiritual-journeys', 'heritage-trails'],
        'travellerTypes' => ['senior-citizen', 'families', 'group-tour'],
        'durationDays' => 5,
        'durationNights' => 4,
        'price' => 17499,
        'originalPrice' => 21499,
        'rating' => 4.9,
        'reviewsCount' => 142,
        'badge' => 'Spiritual Special',
        'images' => [
            'assets/img/destination/uttar-pradesh.jpg',
        ],
        'description' => 'Embark on a deeply soulful journey through Uttar Pradesh covering Kashi Vishwanath & Ganga Aarti in Varanasi, Triveni Sangam in Prayagraj, and Shri Ram Janmabhoomi in Ayodhya.',
        'highlights' => [
            'Evening Dashashwamedh Ghat Ganga Aarti & Kashi Vishwanath Corridor',
            'Morning sunrise boat ride on the sacred Ganges & Sarnath visit',
            'Triveni Sangam holy dip in Prayagraj & Ram Mandir darshan in Ayodhya',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Arrival in Varanasi & Ganga Aarti',
                'distance' => 'Airport / Station Pickup',
                'stay' => 'Varanasi',
                'activities' => [
                    'Pickup and hotel check-in in Varanasi',
                    'Witness the mesmerizing evening Ganga Aarti at Dashashwamedh Ghat',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Kashi Vishwanath Darshan & Sarnath',
                'distance' => 'Local Sightseeing',
                'stay' => 'Varanasi',
                'activities' => [
                    'Early morning boat ride & Kashi Vishwanath Temple darshan',
                    'Afternoon excursion to Sarnath Stupa and Museum',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Varanasi to Prayagraj & Ayodhya',
                'distance' => 'Approx. 290 KMs',
                'stay' => 'Ayodhya',
                'activities' => [
                    'Visit Triveni Sangam, Anand Bhawan & Bade Hanuman Temple in Prayagraj',
                    'Continue to Ayodhya and check into hotel',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Ayodhya Temple Darshan & Saryu Aarti',
                'distance' => 'Local Sightseeing',
                'stay' => 'Ayodhya',
                'activities' => [
                    'Visit Shri Ram Janmabhoomi Mandir, Hanuman Garhi & Kanak Bhawan',
                    'Evening Saryu Ghat Aarti',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Departure from Ayodhya / Varanasi',
                'distance' => 'Airport / Station Drop',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast at hotel and transfer for onward journey',
                ],
            ],
        ],
        'inclusions' => [
            '4 Nights accommodation in comfortable 3★ / 4★ hotels',
            'Daily breakfast',
            'Private AC vehicle for entire tour',
        ],
        'exclusions' => [
            'Airfare / Train tickets & VIP darshan passes',
            'Boat ride charges & personal offerings',
        ],
        'accommodation' => [
            'Standard' => 'Clean 3-Star hotels near temple corridors.',
            'Deluxe' => '4-Star hotels with modern comfort.',
            'Premium' => 'Luxury heritage & riverside stays.',
        ],
        'importantInfo' => [
            'Temple darshan slots are subject to local shrine trust guidelines.',
        ],
    ],
    [
        'id' => 15,
        'slug' => 'maharashtra-lonavala-mahabaleshwar-escape',
        'title' => 'Sahyadri Hills: Lonavala, Khandala & Mahabaleshwar',
        'destination' => 'Maharashtra',
        'destinationSlug' => 'maharashtra',
        'themes' => ['hill-stations', 'honeymoon-packages'],
        'travellerTypes' => ['couples', 'families', 'friends'],
        'durationDays' => 5,
        'durationNights' => 4,
        'price' => 16999,
        'originalPrice' => 20499,
        'rating' => 4.7,
        'reviewsCount' => 76,
        'badge' => 'Weekend Favourite',
        'images' => [
            'assets/img/destination/maharashtra.jpg',
        ],
        'description' => 'Unwind in Maharashtra’s lush Western Ghats with misty valleys in Lonavala & Khandala, strawberry farms in Mahabaleshwar, and panoramic viewpoints in Panchgani.',
        'highlights' => [
            'Tiger Point, Bhushi Dam & Karla Caves in Lonavala',
            'Arthur Seat, Elephant Head Point & Venna Lake in Mahabaleshwar',
            'Table Land & Mapro Garden visit in Panchgani',
        ],
        'itinerary' => [
            [
                'day' => 1,
                'title' => 'Mumbai / Pune to Lonavala',
                'distance' => 'Approx. 85 KMs',
                'stay' => 'Lonavala',
                'activities' => [
                    'Pickup and scenic drive to Lonavala',
                    'Visit Tiger Point, Lion Point and Bhushi Dam',
                ],
            ],
            [
                'day' => 2,
                'title' => 'Lonavala Caves & Drive to Mahabaleshwar',
                'distance' => 'Approx. 180 KMs',
                'stay' => 'Mahabaleshwar',
                'activities' => [
                    'Explore Karla & Bhaja Caves',
                    'Drive to Mahabaleshwar and check into hill resort',
                ],
            ],
            [
                'day' => 3,
                'title' => 'Mahabaleshwar Valley Viewpoints',
                'distance' => 'Local Sightseeing',
                'stay' => 'Mahabaleshwar',
                'activities' => [
                    'Visit Arthur Seat, Kate Point & Mahabaleshwar Temple',
                    'Evening boating at Venna Lake',
                ],
            ],
            [
                'day' => 4,
                'title' => 'Panchgani & Mapro Garden',
                'distance' => 'Approx. 40 KMs',
                'stay' => 'Mahabaleshwar',
                'activities' => [
                    'Visit Table Land plateau, Parsi Point & Mapro Garden',
                    'Leisure evening for shopping & local treats',
                ],
            ],
            [
                'day' => 5,
                'title' => 'Return to Pune / Mumbai',
                'distance' => 'Approx. 120-260 KMs',
                'stay' => 'Departure',
                'activities' => [
                    'Breakfast and transfer to Pune / Mumbai Airport or Railway Station',
                ],
            ],
        ],
        'inclusions' => [
            '4 Nights accommodation in scenic hill resorts',
            'Daily breakfast',
            'Private AC vehicle for all transfers & sightseeing',
        ],
        'exclusions' => [
            'Flights / Train tickets & entry tickets',
            'Lunches, dinners & personal expenses',
        ],
        'accommodation' => [
            'Standard' => 'Cozy 3-Star hill resorts.',
            'Deluxe' => '4-Star valley-view resorts.',
            'Premium' => 'Luxury spa & boutique hilltop resorts.',
        ],
        'importantInfo' => [
            'Best visited year-round; monsoon & winter offer lush misty views.',
        ],
    ],
];

/**
 * Helper: Filter packages based on query parameters.
 */
function getFilteredPackages(array $packages, array $filters): array
{
    $destination = trim((string) ($filters['destination'] ?? ''));
    $theme = trim((string) ($filters['theme'] ?? ''));
    $traveller = trim((string) ($filters['traveller'] ?? ''));
    $minPrice = isset($filters['min_price']) && $filters['min_price'] !== '' ? (int) $filters['min_price'] : null;
    $maxPrice = isset($filters['max_price']) && $filters['max_price'] !== '' ? (int) $filters['max_price'] : null;
    $nights = trim((string) ($filters['nights'] ?? ''));
    $sort = trim((string) ($filters['sort'] ?? 'recommended'));

    $result = array_values(array_filter($packages, function ($pkg) use ($destination, $theme, $traveller, $minPrice, $maxPrice, $nights) {
        if ($destination !== '' && ($pkg['destinationSlug'] ?? '') !== $destination) {
            return false;
        }
        if ($theme !== '' && !in_array($theme, $pkg['themes'] ?? [], true)) {
            return false;
        }
        if ($traveller !== '' && !in_array($traveller, $pkg['travellerTypes'] ?? [], true)) {
            return false;
        }
        if ($minPrice !== null && $pkg['price'] < $minPrice) {
            return false;
        }
        if ($maxPrice !== null && $pkg['price'] > $maxPrice) {
            return false;
        }
        if ($nights !== '') {
            $n = (int) $pkg['durationNights'];
            if ($nights === '1-3' && ($n < 1 || $n > 3))
                return false;
            if ($nights === '4-5' && ($n < 4 || $n > 5))
                return false;
            if ($nights === '6-7' && ($n < 6 || $n > 7))
                return false;
            if ($nights === '8+' && $n < 8)
                return false;
        }
        return true;
    }));

    usort($result, function ($a, $b) use ($sort) {
        switch ($sort) {
            case 'price_asc':
                return $a['price'] <=> $b['price'];
            case 'price_desc':
                return $b['price'] <=> $a['price'];
            case 'duration_asc':
                return $a['durationNights'] <=> $b['durationNights'];
            case 'duration_desc':
                return $b['durationNights'] <=> $a['durationNights'];
            default:
                return $a['id'] <=> $b['id'];
        }
    });

    return $result;
}

/**
 * Helper: Find a single package by slug.
 */
function getPackageBySlug(array $packages, string $slug): ?array
{
    foreach ($packages as $pkg) {
        if ($pkg['slug'] === $slug) {
            return $pkg;
        }
    }
    return null;
}

/**
 * Helper: Get related packages sharing destination or theme.
 */
function getRelatedPackages(array $packages, array $current, int $limit = 3): array
{
    $related = [];
    foreach ($packages as $pkg) {
        if ($pkg['id'] === $current['id']) {
            continue;
        }
        $sameDest = ($pkg['destinationSlug'] === $current['destinationSlug']);
        $sharedTheme = count(array_intersect($pkg['themes'] ?? [], $current['themes'] ?? [])) > 0;
        if ($sameDest || $sharedTheme) {
            $related[] = $pkg;
        }
    }
    if (count($related) < $limit) {
        foreach ($packages as $pkg) {
            if ($pkg['id'] === $current['id'] || in_array($pkg, $related, true)) {
                continue;
            }
            $related[] = $pkg;
            if (count($related) >= $limit) {
                break;
            }
        }
    }
    return array_slice($related, 0, $limit);
}
?>