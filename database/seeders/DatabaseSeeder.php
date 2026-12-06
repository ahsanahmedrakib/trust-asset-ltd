<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Property;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@trustassetbd.net'],
            ['name' => 'Site Administrator', 'password' => Hash::make('Admin@12345')]
        );

        $settings = [
            'site_name' => 'Trust Asset Limited',
            'tagline' => 'Your Trusted Partner',
            'phone' => '+88 01726 850 822',
            'phone_alt' => '+88 01924 588 707',
            'email' => 'info@trustassetbd.net',
            'email_alt' => 'm.gm@trustassetbd.net',
            'website' => 'www.trustassetbd.net',
            'address' => 'House-1244 (5th Floor), Road-09 (Main Road), Mirpur DOHS, Dhaka-1216, Bangladesh',
            'address_short' => 'House-1244 (5th Floor), Road-09, Mirpur DOHS, Dhaka-1216',
            'whatsapp' => 'https://wa.me/8801924588707',
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://twitter.com',
            'linkedin' => 'https://linkedin.com',
            'youtube' => 'https://youtube.com',
            'chairman_name' => 'W/Cdr Khondaker Abul Faiz Md Mohibullah, psc (Retd)',
            'map_embed' => 'https://www.google.com/maps?q=Mirpur%20DOHS%20Dhaka&output=embed',
            'about_intro' => 'Land owners trust developers to develop their lands, and on the other hand, buyers trust developers to get apartments of their satisfaction. Therefore, this whole arrangement is built primarily on TRUST. So it is our sacred duty to keep their trust and provide them the best possible asset which they expect by investing their valuable earnings.',
            'about_text' => "Land owners trust on developers to develop their lands, and on the other hand, buyers trust developers to get apartments of their satisfaction. Therefore, this whole arrangement is built primarily on TRUST.\n\nIf the land owner's and buyer could develop their lands or apartments, they would try their level best to make their living as comfortable and aesthetic as possible. They would use the best possible materials and fixtures to make their buildings conspicuous. So it is our sacred duty to keep their trust and provide them the best possible asset which they expect by investing their valuable earnings.\n\nIn the above context, our goals to make the land owner's and buyer's wish come true and that is reflected by the very name of our company TRUST ASSET LIMITED.\n\nDear valued customer, the logo of \"TRUST ASSET LIMITED\" is a signature of greenery, our aim is to make eco-friendly building. we achieve it by cutting edge design, sustainable materials, using solar energy and continued innovative & \"out Of The Box\" solution.",
            'preface' => "Trust is the base of good living. Our business is built on TRUST. we believe that TRUST is our prized procession and driving force to keep up good work. We thrive for inculcating trust in our every breath and in our each and every cell of blood. We believe in the omnipresent Allah, who rewards good deeds and punished the dreadful.\n\nLand owners usually do not have the time/money/expertise to develop their lands. Buyers do not have the opportunity to make the apartment of their own.",
            'vision' => 'To be the most preferred innovative developer of the country.',
            'mission' => 'To satisfy our land owners and buyers by our hearts endeavor. Work will amply reflect "TRUST" is the core value of our company.',
            'established' => '2009',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $members = [
            [
                'name' => 'W/Cdr Khondaker Abul Faiz Md Mohibullah, psc (Retd)',
                'slug' => 'chairman',
                'designation' => 'Chairman',
                'photo' => 'images/team/abdul-faiz-chairman.jpeg',
                'sort_order' => 1,
                'bio' => "Trust Asset is the brain child of Mr. Khondaker, a second generation developer. Mr. Khondaker, served the Air Force for 25 years. His entrepreneurial mind always had the vision to set up his own business, and Trust Asset today stands tall as a testimony to that.\n\nWithin only seven years the company has grown significantly and has positioned itself firmly in the industry. Mr. Khondaker is also a commercial pilot license holder and flying as a commercial pilot in South Asian Air Lines Ltd. Mr. Khondaker completed the Executive MBA course from IBA, Dhaka University. He is a well known philanthropist and takes active participation in different social activities.",
            ],
            [
                'name' => 'Maisha Farzana',
                'slug' => 'managing-director',
                'designation' => 'Managing Director',
                'photo' => 'images/team/maisha-farzana-md.jpeg',
                'sort_order' => 2,
                'bio' => 'An exuberant young talent, Ms. Maisha Farzana is the daughter of the Chairman of the company. She is a BSC Engineer in EEE.',
            ],
            [
                'name' => 'Commodore A K M Faruque Hassan, (N), AFWC, NDU, PSC, Navy (Retd)',
                'slug' => 'advisor-ceo',
                'designation' => 'Advisor & CEO',
                'photo' => 'images/team/faruque-hasan.jpeg',
                'sort_order' => 3,
                'bio' => 'The officer is having about 36 years of commission service with extensive training at home and abroad. He was employed to different civil and military position to put his enormous experiences into practice at different levels to implement those into practice. He developed very well accomplished personality with excellent academic qualification, practical experiences and leadership competencies in civil, military, technical and top level managerial positions of national importance i.e Naval Aviation Commander, Sergeant at Arms at National parliament, Shipbuilding project in China, Chairman Mongla Port etc. He is adequately experienced, energetic and fully charged for further contribution wherever the opportunity is available. His dream is to develop an entrepreneurship or contribute to a business which will directly or indirectly will benefit the country, society and the people. His motto is "Living though meaningful contribution for the society will bring peace, pleasure and prosperity."',
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['slug' => $member['slug']], $member + ['is_active' => true, 'is_leadership' => true]);
        }

        Property::query()->delete();
        News::query()->delete();
        Activity::query()->delete();
        Gallery::query()->delete();
        Testimonial::query()->delete();

        $categories = [
            ['name' => 'Apartment', 'slug' => 'apartment', 'sort_order' => 1],
            ['name' => 'On Request', 'slug' => 'on-request', 'sort_order' => 2],
            ['name' => 'Handed Over', 'slug' => 'handed-over', 'sort_order' => 3],
        ];

        $categoryIds = collect($categories)->mapWithKeys(function ($category) {
            $model = Category::updateOrCreate(['slug' => $category['slug']], $category);

            return [$category['slug'] => $model->id];
        });

        $structural = [
            'Building will be planned and designed by qualified professional Architects and structural design Engineers.',
            'For all service connections and disposals (sewerage, solid waste, etc) British American /BNBC building-codes will be followed.',
            'Structural design parameters will be based of American Concrete Institute (ACI) and American standards of Testing Materials (ASTM) And BNBC Codes.',
            'Sub-Soil investigation and soil composition will be analyzed from laboratory.',
            'Building will be comprised of reinforced cement concreter (R.C.C) foundation, column, beam and slab considering systematic and wind effect with modern design concept.',
            'Comprehensive checking and testing of all steel reinforcement will be conducted by professional design and supervising engineers.',
            'All structural materials including steel 72/60 grade S-500 (KSRM,AKS, BSRM) deformed, cement (Insee,Supercreat, Seven Rings, Fresh, Basundhara), bricks (auto bricks machine made 1st class), Shylhet sand, etc, will be of highest available standard.',
        ];

        $amenities = [
            'Doors: Solid wood Decorative (Ctg.segun) main Entrance door and frame with impressive Door Lock, Security lock. Door chain check viewer, calling bell Switch, Brass Plate, apartment number Etc. Internal Door frame will be Mahuguni/Shilkoroi & Door Shutter flash Door (Partax/Akiz/Supper Board/Amber, lock in all doors (China).',
            'Windows: Aluminum Sliding windows, mohair lining and rain water barrier (with mosquito net In aluminum section as per Architectural Design of the building). Clear Glass (5mm Thickness).',
            'Walls and partition: External and Internal wall 5" thick, 1st class Auto bricks. wall surfaces of smooth finished plaster.',
            'Room Finishes: Homogeneous floor (24" x 24") RAK/CBC/Great wall/Akiz tiles in all rooms and verandahs. Plastic paint in all internal walls and ceiling of soft colors. (Burger/Equivalent). French polish in door frames & shutters. Exterior walls of weather proof paint. (Berger/Aqua/Asian).',
            'Toilet Features: RAK commode, lowdown and basin (Karla) or as per availability, only master bath & Dining Basin COTO, Thailand. RAK/CBC/ Akiz wall tiles in bathrooms up to full height (12"x 20"). Basin mirrors of good quality with overhead lamp. Porcelain Soap cases, and towel rails etc. in all bathrooms. Maid\'s toilet with long pan and lowdown (BSF). Provision of concealed hot and cold water line in all bathrooms (with Mixture). Good quality CP sittings (Local made \"Najma / Sattar / Sharif Etc.\"). Storage space over toilets.',
            'Kitchen: Double burner gas outlets over concrete platform in individual apartment. (Marble/granite Counter top). Wall tiles up to 7 feet height (RAK/CBC/Akiz) in front of concrete platform. Matching homogeneous Floor tiles. Good quality double bowl stainless steel sink.',
            'Electrical Features: MK type (Energypec/ART DNA) electrical switches and sockets. Separate Electric distribution for each apartment. All power outlets with earth connection. Including lightening arrester. Provision for Air-conditioner in all Bed rooms. Telephone socket in master bed and living room. Verandahs with suitable light point. Concealed intercom line. Concealed satellite TV cable in the Living and master bed room.',
        ];

        $common = [
            'Building Entrance: Secured decorative S.S gate with lamp as per the elevation & perspective of the building. Attractive Apartment Logos. Comfortable Driveway. Guard post.',
            'Reception Lobby: Impressive reception desk with intercom set. Tiled-floor in reception area (RAK/CBC/Akiz 24"x24"). Lift wall & lobbies & Staircases (10" X 12"). Spacious lift lobby in each floor.',
            'Lift: 1 (one) imported lift of passenger capacity.',
            'Roof Top: Cloth drying area.',
            'Utility connections: Water line connection from WASA. Individual DESCO meter for each apartment. Gas line provision.',
            'Client Service: Preparation of By-Laws and committee formation of apartment owners association. 1 (one) year service for supervision, repair and rectification to technical defect.',
            'Other inclusions: Pavement tiles in rooftop to protect from overheating. Parapet wall of adequate height in rooftop. Under ground and rooftop water reservoir for 3 days water storage. Good quality water pump. Generator of adequate capacity U.K. Emergency supply through generator for lighting in common space, stairs, lift and all points in each apartment.',
        ];

        $features = [
            ['title' => 'Structural & Engineering Features', 'items' => $structural],
            ['title' => 'Individual Amenities of Apartment', 'items' => $amenities],
            ['title' => 'Common Facilities of the Complex', 'items' => $common],
        ];

        $properties = [
            [
                'title' => "Trust Asset Heaven's Dream Garden",
                'category' => 'Apartment',
                'categories' => ['apartment', 'on-request'],
                'location' => 'Plot-789-790, Road-24, Block-F, Basundhara R/A, Dhaka',
                'short_description' => 'A 9-storey residential landmark at Basundhara R/A offering spacious 2850 sft apartments with 4 bedrooms, 5 bathrooms and generous family living spaces.',
                'description' => "Trust Asset Heaven's Dream Garden is a thoughtfully planned residential development in the heart of Basundhara R/A, Dhaka. The 9-storey (G+8) building sits on 6 katha of land and comprises 10 apartments, each approximately 2850 sft.\n\nEvery apartment contains 4 bedrooms, 5 bathrooms, a living room, a family living room, a dining room, 5 verandahs, a kitchen, a servant bed and a store room. The project offers 12 car parking spaces, one lift and one stair, with direct access from Road-24.\n\nThe design combines modern architecture with green, eco-friendly living. Landscaped corners, natural light and cross ventilation are integrated throughout the building to create comfortable, healthy homes for modern families.",
                'details' => [
                    ['label' => 'Project Name', 'value' => "Trust Asset Heaven's Dream Garden"],
                    ['label' => 'Project Address', 'value' => 'Plot-789-790, Road-24, Block-F, Basundhara R/A, Dhaka'],
                    ['label' => 'Nature of Building', 'value' => 'Residential'],
                    ['label' => 'Storey', 'value' => '9 Storied (G+8)'],
                    ['label' => 'Land Area', 'value' => '6 Katha'],
                    ['label' => 'Total Apartment', 'value' => '10 Nos.'],
                    ['label' => 'Parking', 'value' => '12 Nos.'],
                    ['label' => 'Lift', 'value' => '1 (One)'],
                    ['label' => 'Apartment Size', 'value' => '2850 sft.'],
                    ['label' => 'Stair', 'value' => '1 (One)'],
                    ['label' => 'Apartment Contains', 'value' => '4 Bedrooms, 5 Bath Room, 1 Living Room, 1 Family Living Room, Dining Room, 5 Verandah, Kitchen, Servant Bed, 1 Store Room.'],
                    ['label' => 'Developer', 'value' => 'Trust Asset Ltd.'],
                ],
                'features' => $features,
                'total_area' => '2850 sft',
                'bedrooms' => 4,
                'bathrooms' => 5,
                'garage' => 12,
                'price' => 'On Request',
                'image' => 'images/real/dream-garden-day.jpg',
                'gallery' => [
                    'images/real/dream-garden-night.jpg',
                    'images/real/interior-green.jpg',
                    'images/real/interior-sofa.jpg',
                ],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => "Trust Asset Heaven's Light",
                'category' => 'Apartment',
                'categories' => ['apartment', 'on-request'],
                'location' => 'Plot-714, Road-10, Block-I, Basundhara R/A, Dhaka',
                'short_description' => 'A south-facing 9-storey residential building at Basundhara R/A with eight approximately 2300 sft apartments and a warm, light-filled elevation.',
                'description' => "Trust Asset Heaven's Light is a south-facing residential project located at Plot-714, Road-10, Block-I, Basundhara R/A, Dhaka. The 9-storey (G+8) building is developed on 5 katha of land and offers 8 apartments of approximately 2300 sft each.\n\nEach apartment includes 4 bedrooms, 4 bathrooms, a living room, a dining and family living area, 4 verandahs and a kitchen. The project provides 8 parking spaces, one lift and one stair.\n\nThe elevation is designed around light and greenery, with deep balconies, planted edges and a warm brick-and-cream facade that gives the building a distinctive, welcoming character.",
                'details' => [
                    ['label' => 'Project Name', 'value' => "TRUST ASSET Heaven's Light"],
                    ['label' => 'Project Address', 'value' => 'Plot-714, Road-10, Block-I, Basundhara R/A, Dhaka'],
                    ['label' => 'Nature', 'value' => 'Residential'],
                    ['label' => 'Storey', 'value' => '9 Storied (G+8)'],
                    ['label' => 'Land Area', 'value' => '5 Katha'],
                    ['label' => 'No. of Apartment', 'value' => '8 Nos'],
                    ['label' => 'No. of Parking', 'value' => '8 Nos.'],
                    ['label' => 'Facing', 'value' => 'South'],
                    ['label' => 'Lift', 'value' => '1 (One)'],
                    ['label' => 'Stair', 'value' => '1 (One)'],
                    ['label' => 'Apartment Size', 'value' => '2300 Sft. (Approx.)'],
                    ['label' => 'Apartment Contains', 'value' => '4 Bedrooms, 4 Bath Room, Living Room, Dining & F.Living Room, 4 Verandah, Kitchen.'],
                    ['label' => 'Developer', 'value' => 'Trust Asset Ltd.'],
                ],
                'features' => $features,
                'total_area' => '2300 sft',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'garage' => 8,
                'price' => 'On Request',
                'image' => 'images/real/heaven-light-day.jpg',
                'gallery' => [
                    'images/real/heaven-light-night.jpg',
                    'images/real/heaven-light-top.jpg',
                    'images/real/interior-sofa.jpg',
                ],
                'is_featured' => true,
                'sort_order' => 2,
            ],
        ];

        $handover = [
            ['Trust Asset Aanjan', 'Plot-22, Road-04, Sector-05, Uttara, Dhaka-1230', 'handover-01.jpg'],
            ['Trust Asset Dream Height', 'Plot-1356, Avenue-11, Mirpur DOHS, Dhaka-1216', 'handover-02.jpg'],
            ['Trust Asset Emdad Castle', 'Plot-859, Road-13, Avenue-03, Mirpur DOHS, Dhaka-1216', 'handover-03.jpg'],
            ['Trust Asset Ipsita', 'Plot-895, Road-13, Mirpur DOHS, Dhaka-1216', 'handover-04.jpg'],
            ['Trust Asset Julekha Grand Villa', '3, 12, 1, Lalmatia, Dhaka', 'handover-05.jpg'],
            ['Trust Asset Kumkum', 'Plot-1215, Avenue-10, Mirpur DOHS, Dhaka-1216', 'handover-06.jpg'],
            ['Trust Asset Maa Jahanara', 'Plot-1338, Road-13, Avenue-03, Mirpur DOHS, Dhaka-1216', 'handover-07.jpg'],
            ['Trust Asset Meem Mahal', 'Plot-557, Road-09, Mohammadpur Baitul Aman Housing Society, Adabor, Dhaka', 'handover-08.jpg'],
            ['Trust Asset Mou', 'Plot-1244, Road-09 (Main Road), Mirpur DOHS, Dhaka-1216', 'handover-09.jpg'],
            ['Trust Asset Naima', 'Plot-1289, Road-11, Mirpur DOHS, Dhaka-1216', 'handover-10.jpg'],
            ['Trust Asset Professor\'s Garden', 'Plot-70-71, Transmitter Road, Faidabad, Dokshinkhan, Dhaka-1230', 'handover-11.jpg'],
            ['Trust Asset Rakeba Yasim Villa', 'Plot-1174, Avenue-11, Mirpur DOHS, Dhaka-1216', 'handover-12.jpg'],
        ];

        $sort = 3;
        foreach ($handover as [$title, $address, $image]) {
            $properties[] = [
                'title' => $title,
                'category' => 'Apartment',
                'categories' => ['apartment', 'handed-over'],
                'location' => $address,
                'short_description' => 'A completed and successfully handed-over Trust Asset residential project.',
                'description' => $title . ' is one of the many residential projects successfully completed and handed over by Trust Asset Ltd. The project reflects our continued commitment to quality construction, thoughtful design and on-time delivery for our valued clients.',
                'details' => [
                    ['label' => 'Project Name', 'value' => $title],
                    ['label' => 'Project Address', 'value' => $address],
                    ['label' => 'Status', 'value' => 'Completed & Handed Over'],
                    ['label' => 'Developer', 'value' => 'Trust Asset Ltd.'],
                ],
                'features' => [],
                'total_area' => null,
                'bedrooms' => null,
                'bathrooms' => null,
                'garage' => null,
                'price' => 'Handed Over',
                'image' => 'images/real/' . $image,
                'gallery' => [],
                'is_featured' => $title === 'Trust Asset Aanjan',
                'sort_order' => $sort++,
            ];
        }

        foreach ($properties as $property) {
            $categorySlugs = $property['categories'] ?? [];
            unset($property['categories']);

            $model = Property::updateOrCreate(
                ['slug' => Str::slug($property['title'])],
                $property + ['slug' => Str::slug($property['title']), 'is_published' => true]
            );

            $model->categories()->sync($categoryIds->only($categorySlugs)->values()->all());
        }

        $newsItems = [
            [
                'title' => "Heaven's Dream Garden rising at Basundhara R/A",
                'excerpt' => 'Our flagship 9-storey residential project is taking shape with 10 spacious apartments and a green, light-filled design.',
                'body' => "Trust Asset Heaven's Dream Garden at Plot-789-790, Road-24, Block-F, Basundhara R/A is progressing steadily. The project offers 10 apartments of approximately 2850 sft, each with 4 bedrooms, 5 bathrooms, a family living room and generous verandahs.\n\nThe building is designed with an eco-friendly approach, integrating greenery, natural light and cross ventilation throughout.",
                'image' => 'images/real/dream-garden-day.jpg',
                'published_at' => '2024-11-18 10:00:00',
            ],
            [
                'title' => "Heaven's Light brings warm living to Basundhara",
                'excerpt' => 'A south-facing residential building with eight 2300 sft apartments, designed around light and greenery.',
                'body' => "Trust Asset Heaven's Light at Plot-714, Road-10, Block-I, Basundhara R/A offers eight apartments of approximately 2300 sft. Each apartment includes 4 bedrooms, 4 bathrooms, a living room, a dining and family living area, 4 verandahs and a kitchen.\n\nThe warm brick-and-cream facade and planted balconies give the building its distinctive character.",
                'image' => 'images/real/heaven-light-night.jpg',
                'published_at' => '2024-10-02 10:00:00',
            ],
            [
                'title' => 'Handing over homes across Mirpur DOHS',
                'excerpt' => 'Trust Asset continues to deliver completed projects and hand over keys to happy families across Dhaka.',
                'body' => 'From Trust Asset Aanjan in Uttara to Lake Breeze, Spring Field, Celestial and more across Mirpur DOHS, our completed projects stand as a testimony to the trust our clients place in us.\n\nEvery handover is the result of careful planning, quality construction and a team that treats each project as its own.',
                'image' => 'images/real/handover-01.jpg',
                'published_at' => '2024-08-15 10:00:00',
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item + ['slug' => Str::slug($item['title']), 'is_published' => true]
            );
        }

        $testimonials = [
            [
                'name' => 'Sam Nicholson',
                'company' => 'NorthMan Capital',
                'quote' => 'Trust Asset delivered exactly what they promised. Their attention to detail, transparent communication and commitment to quality made the entire experience effortless for our family.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Ayesha Rahman',
                'company' => 'Homeowner, Mirpur DOHS',
                'quote' => 'From the first site visit to handover, the team was professional and responsive. The finishing quality of our apartment exceeded our expectations.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Rafiqul Islam',
                'company' => 'Investor',
                'quote' => 'A dependable developer with a strong track record. Trust Asset values long-term relationships and it clearly shows in the way they handle every project.',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['is_published' => true]
            );
        }

        $activities = [
            ['title' => 'Handover of Trust Asset Aanjan', 'image' => 'images/real/handover-01.jpg', 'activity_date' => '2024-11-10', 'description' => 'Keys handed over to the proud owners of our completed project in Uttara.'],
            ['title' => 'Site inspection at Heaven\'s Light', 'image' => 'images/real/heaven-light-day.jpg', 'activity_date' => '2024-09-22', 'description' => 'Engineering team reviewing structural progress and finishing works.'],
            ['title' => 'Greenery and landscape drive', 'image' => 'images/real/dream-garden-day.jpg', 'activity_date' => '2024-07-05', 'description' => 'Planting and landscaping work across our active project sites.'],
            ['title' => 'Interior finishing showcase', 'image' => 'images/real/interior-green.jpg', 'activity_date' => '2024-06-12', 'description' => 'A look at the premium fittings and finishes used in our apartments.'],
            ['title' => 'Night view of Heaven\'s Dream Garden', 'image' => 'images/real/dream-garden-night.jpg', 'activity_date' => '2024-04-20', 'description' => 'The elevation comes alive at dusk with warm lighting and green balconies.'],
            ['title' => 'Completed project: Dream Height', 'image' => 'images/real/handover-02.jpg', 'activity_date' => '2024-02-18', 'description' => 'Another successful handover at Mirpur DOHS, delivered with quality.'],
        ];

        foreach ($activities as $activity) {
            Activity::updateOrCreate(
                ['slug' => Str::slug($activity['title'])],
                $activity + ['slug' => Str::slug($activity['title']), 'is_published' => true]
            );
        }

        $galleryItems = [
            ["Heaven's Dream Garden", 'images/real/dream-garden-day.jpg', 'Projects'],
            ["Heaven's Dream Garden — Night", 'images/real/dream-garden-night.jpg', 'Projects'],
            ["Heaven's Light", 'images/real/heaven-light-day.jpg', 'Projects'],
            ["Heaven's Light — Night", 'images/real/heaven-light-night.jpg', 'Projects'],
            ["Heaven's Light — Top View", 'images/real/heaven-light-top.jpg', 'Projects'],
            ['Living Room', 'images/real/interior-green.jpg', 'Interiors'],
            ['Family Lounge', 'images/real/interior-sofa.jpg', 'Interiors'],
            ['Trust Asset Aanjan', 'images/real/handover-01.jpg', 'Handover Projects'],
            ['Trust Asset Dream Height', 'images/real/handover-02.jpg', 'Handover Projects'],
            ['Trust Asset Ipsita', 'images/real/handover-04.jpg', 'Handover Projects'],
            ['Trust Asset Kumkum', 'images/real/handover-06.jpg', 'Handover Projects'],
        ];

        foreach ($galleryItems as $i => [$title, $image, $category]) {
            Gallery::updateOrCreate(
                ['image' => $image],
                ['title' => $title, 'category' => $category, 'sort_order' => $i + 1]
            );
        }
    }
}
