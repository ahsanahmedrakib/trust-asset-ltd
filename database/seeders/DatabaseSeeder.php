<?php

namespace Database\Seeders;

use App\Models\Activity;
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
            ['email' => 'admin@trustassetbd.com'],
            ['name' => 'Site Administrator', 'password' => Hash::make('Admin@12345')]
        );

        $settings = [
            'site_name' => 'Trust Asset Limited',
            'tagline' => 'Building Trust, Creating Value',
            'phone' => '+88 01924588707',
            'phone_alt' => '+880 2 58071164, +880 2 58071165',
            'email' => 'info@trustassetbd.com',
            'email_alt' => 'm.gm@trustassetbd.com',
            'website' => 'www.trustassetbd.com',
            'address' => 'House-1244 (5th Floor), Road - 09, DOHS, Mirpur, Dhaka-1216',
            'address_short' => 'House-1244 (5th Floor), Road - 09, DOHS, Mirpur, Dhaka-1216',
            'whatsapp' => 'https://wa.me/8801924588707',
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://twitter.com',
            'linkedin' => 'https://linkedin.com',
            'youtube' => 'https://youtube.com',
            'chairman_name' => 'W/Cdr Khondaker Abul Faiz Md Mohibullah, psc (Retd)',
            'map_embed' => 'https://www.google.com/maps?q=Mirpur%20DOHS%20Dhaka&output=embed',
            'about_intro' => 'Trust Asset Ltd. is one of the fastest growing Construction/Real Estate companies in Bangladesh. Under the guidance of our top management, our team of expert Engineers and Architects are committed to revolutionize the modern real estate industry of Bangladesh through achieving total satisfaction of our coveted customers.',
            'vision' => 'To be the most preferred innovative construction company of the World.',
            'mission' => 'To be the market leader of the industry by offering innovative eco friendly and cutting edge technology.',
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
                'bio' => "The officer is having about 36 years of commission service with extensive training at home and abroad. He was employed to different civil and military position to put his enormous experiences into practice at different levels to implement those into practice. He developed very well accomplished personality with excellent academic qualification, practical experiences and leadership competencies in civil, military, technical and top level managerial positions of national importance i.e Naval Aviation Commander, Sergeant at Arms at National parliament, Shipbuilding project in China, Chairman Mongla Port etc. He is adequately experienced, energetic and fully charged for further contribution wherever the opportunity is available. His dream is to develop an entrepreneurship or contribute to a business which will directly or indirectly will benefit the country, society and the people. His motto is \"Living though meaningful contribution for the society will bring peace, pleasure and prosperity.\"",
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['slug' => $member['slug']], $member + ['is_active' => true, 'is_leadership' => true]);
        }

        $properties = [
            [
                'title' => 'Park Avenue Apartment',
                'category' => 'Apartment',
                'location' => 'DOHS, Mirpur, Dhaka-1216',
                'short_description' => 'Spacious and elegantly designed family apartments in the heart of Mirpur DOHS.',
                'description' => 'Park Avenue Apartment offers a refined residential experience with generous living spaces, modern fittings and abundant natural light. Every apartment is thoughtfully planned to balance comfort, privacy and convenience for the modern family.',
                'total_area' => '4800 sq ft',
                'bedrooms' => 5,
                'bathrooms' => 5,
                'garage' => 1,
                'price' => 'BDT 1.35 Cr',
                'image' => 'images/property-1.svg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Park Avenue Residence',
                'category' => 'Apartment',
                'location' => 'DOHS, Mirpur, Dhaka-1216',
                'short_description' => 'A premium residence crafted for comfortable urban living.',
                'description' => 'Park Avenue Residence is designed for those who appreciate calm, secure and connected living. The project features wide balconies, a rooftop community space and dedicated parking.',
                'total_area' => '4800 sq ft',
                'bedrooms' => 5,
                'bathrooms' => 5,
                'garage' => 1,
                'price' => 'BDT 1.35 Cr',
                'image' => 'images/property-2.svg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Park Avenue Heights',
                'category' => 'Apartment',
                'location' => 'DOHS, Mirpur, Dhaka-1216',
                'short_description' => 'Contemporary apartments with panoramic city views.',
                'description' => 'Park Avenue Heights combines contemporary architecture with practical layouts, offering residents a secure, well-connected and beautifully landscaped environment.',
                'total_area' => '4800 sq ft',
                'bedrooms' => 5,
                'bathrooms' => 5,
                'garage' => 1,
                'price' => 'BDT 1.35 Cr',
                'image' => 'images/property-3.svg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Cultural Center',
                'category' => 'Commercial',
                'location' => 'Mirpur DOHS, Dhaka Cantt, Dhaka',
                'short_description' => '5 storied multi purpose complex with one swimming pool & two basements.',
                'description' => 'A landmark multi-purpose complex featuring a swimming pool, two basements of parking and flexible commercial spaces designed to serve the growing Mirpur DOHS community.',
                'total_area' => '12,500 sq ft',
                'bedrooms' => null,
                'bathrooms' => 6,
                'garage' => 12,
                'price' => 'On Request',
                'image' => 'images/property-4.svg',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Trust Asset Lake Breeze',
                'category' => 'Apartment',
                'location' => 'D.O.H.S, Mirpur, Dhaka',
                'short_description' => 'Plot No : 939-940, Road No. 14/15 — lakeside living redefined.',
                'description' => 'Trust Asset Lake Breeze brings serene lakeside living to Mirpur DOHS. The project offers well-proportioned apartments, landscaped open spaces and premium finishes.',
                'total_area' => '3600 sq ft',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'garage' => 1,
                'price' => 'On Request',
                'image' => 'images/property-2.svg',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Trust Asset Green Valley',
                'category' => 'Apartment',
                'location' => 'Baridhara DOHS, Dhaka-1206',
                'short_description' => 'Green surroundings, modern comfort and secure family living.',
                'description' => 'Green Valley is a thoughtfully planned residential project surrounded by greenery, offering a peaceful environment with easy access to schools, hospitals and shopping.',
                'total_area' => '4200 sq ft',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'garage' => 2,
                'price' => 'On Request',
                'image' => 'images/property-1.svg',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($properties as $property) {
            Property::updateOrCreate(
                ['slug' => Str::slug($property['title'])],
                $property + ['slug' => Str::slug($property['title']), 'is_published' => true]
            );
        }

        $newsItems = [
            [
                'title' => 'Nearest mall in high tech goes your villa',
                'excerpt' => 'Trust Asset continues to bring modern retail and lifestyle convenience closer to your doorstep.',
                'body' => 'As part of our commitment to holistic living, Trust Asset is developing community retail spaces that place everyday conveniences within walking distance of your home.',
                'image' => 'images/news-1.svg',
                'published_at' => '2017-02-22 10:00:00',
            ],
            [
                'title' => 'Trust Asset Lake Breeze project update',
                'excerpt' => 'Construction at Lake Breeze is progressing on schedule with premium finishes underway.',
                'body' => 'Our engineers are closely supervising every phase of construction to ensure the highest standards of quality and safety at Lake Breeze.',
                'image' => 'images/news-2.svg',
                'published_at' => '2017-02-22 10:00:00',
            ],
            [
                'title' => 'REHAB fair highlights affordable housing',
                'excerpt' => 'Trust Asset showcases its latest residential projects at the REHAB property fair.',
                'body' => 'Visitors explored our latest designs and financing options, reinforcing our reputation for trust and quality in the real estate sector.',
                'image' => 'images/news-3.svg',
                'published_at' => '2017-02-22 10:00:00',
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
            ['title' => 'Annual General Meeting 2024', 'image' => 'images/gallery-1.svg', 'activity_date' => '2024-12-15', 'description' => 'Shareholders and management reviewed the year\'s achievements and future roadmap.'],
            ['title' => 'Tree Plantation Drive', 'image' => 'images/gallery-2.svg', 'activity_date' => '2024-06-05', 'description' => 'Team members and residents planted saplings across our project sites.'],
            ['title' => 'REHAB Property Fair', 'image' => 'images/gallery-3.svg', 'activity_date' => '2024-04-20', 'description' => 'Trust Asset showcased its residential portfolio to prospective homeowners.'],
            ['title' => 'Employee Welfare Program', 'image' => 'images/gallery-4.svg', 'activity_date' => '2024-03-10', 'description' => 'Recognising the people who build our projects and serve our customers.'],
            ['title' => 'Community Iftar', 'image' => 'images/gallery-5.svg', 'activity_date' => '2024-03-25', 'description' => 'Bringing neighbours together during the holy month of Ramadan.'],
            ['title' => 'Project Site Safety Visit', 'image' => 'images/gallery-6.svg', 'activity_date' => '2024-02-18', 'description' => 'A routine safety and quality audit across all active construction sites.'],
        ];

        foreach ($activities as $activity) {
            Activity::updateOrCreate(
                ['slug' => Str::slug($activity['title'])],
                $activity + ['slug' => Str::slug($activity['title']), 'is_published' => true]
            );
        }

        $galleryTitles = [
            ['Park Avenue Apartment', 'Projects'],
            ['Lake Breeze', 'Projects'],
            ['Cultural Center', 'Projects'],
            ['Green Valley', 'Projects'],
            ['Annual General Meeting', 'Events'],
            ['REHAB Fair', 'Events'],
            ['Corporate Office', 'Office'],
            ['Team Retreat', 'Events'],
        ];

        foreach ($galleryTitles as $i => [$title, $category]) {
            Gallery::updateOrCreate(
                ['image' => 'images/gallery-'.($i + 1).'.svg'],
                ['title' => $title, 'category' => $category, 'sort_order' => $i + 1]
            );
        }
    }
}
