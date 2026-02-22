<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;
use App\Models\Notice;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\News;
use App\Models\PageContent;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Sliders
        $sliders = [
            [
                'title' => 'Welcome to Institute of Information and Communication Technology',
                'subtitle' => 'Shaping the future of technology',
                'image' => 'https://iict.ruet.ac.bd/assets/images/slider/slide1.jpg',
                'button_text' => 'Learn More',
                'link' => '/about',
                'position' => 1,
                'status' => 'active',
            ],
            [
                'title' => 'Academic Excellence',
                'subtitle' => 'Quality education for tomorrow\'s leaders',
                'image' => 'https://iict.ruet.ac.bd/assets/images/slider/slide2.jpg',
                'button_text' => 'Apply Now',
                'link' => '/admission',
                'position' => 2,
                'status' => 'active',
            ],
            [
                'title' => 'Research & Innovation',
                'subtitle' => 'Cutting-edge research in ICT',
                'image' => 'https://iict.ruet.ac.bd/assets/images/slider/slide3.jpg',
                'button_text' => 'Our Faculty',
                'link' => '/faculty',
                'position' => 3,
                'status' => 'active',
            ],
            [
                'title' => 'State-of-the-Art Facilities',
                'subtitle' => 'Modern laboratories and research centers',
                'image' => 'https://iict.ruet.ac.bd/assets/images/slider/slide4.jpg',
                'button_text' => 'Explore',
                'link' => '/about',
                'position' => 4,
                'status' => 'active',
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }

        // Create Faculty Members
        $facultyMembers = [
            [
                'name' => 'Prof. Dr. Mohammad Shahid',
                'designation' => 'Professor & Director',
                'department' => 'Computer Science & Engineering',
                'email' => 'mshahid@cse.ruet.ac.bd',
                'phone' => '+880 721 750761',
                'biography' => 'Professor Dr. Mohammad Shahid is a renowned academician and researcher in the field of Computer Science and Engineering. He has published numerous papers in international journals and has supervised many PhD students.',
                'research_interests' => 'Artificial Intelligence, Machine Learning, Computer Vision',
                'position' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Mohammad Al - Mamun',
                'designation' => 'Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'mamun@cse.ruet.ac.bd',
                'phone' => '+880 721 750762',
                'biography' => 'Dr. Mohammad Al-Mamun is a professor at IICT with expertise in network security and distributed systems.',
                'research_interests' => 'Network Security, Distributed Systems, Cloud Computing',
                'position' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. S. M. Riaz',
                'designation' => 'Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'riaz@cse.ruet.ac.bd',
                'phone' => '+880 721 750763',
                'biography' => 'Dr. S. M. Riaz specializes in database systems and software engineering.',
                'research_interests' => 'Database Systems, Software Engineering, Data Mining',
                'position' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Amit Kumar Das',
                'designation' => 'Associate Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'akdas@cse.ruet.ac.bd',
                'phone' => '+880 721 750764',
                'biography' => 'Dr. Amit Kumar Das is an associate professor working in the area of computer networks and cybersecurity.',
                'research_interests' => 'Computer Networks, Cybersecurity, Internet of Things',
                'position' => 4,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Mohammad Shaheed',
                'designation' => 'Associate Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'shaheed@cse.ruet.ac.bd',
                'phone' => '+880 721 750765',
                'biography' => 'Dr. Mohammad Shaheed focuses on image processing and pattern recognition.',
                'research_interests' => 'Image Processing, Pattern Recognition, Computer Vision',
                'position' => 5,
                'status' => 'active',
            ],
            [
                'name' => 'Md. Azizur Rahman',
                'designation' => 'Associate Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'aziz@cse.ruet.ac.bd',
                'phone' => '+880 721 750766',
                'biography' => 'Md. Azizur Rahman specializes in algorithms and data structures.',
                'research_interests' => 'Algorithms, Data Structures, Computational Complexity',
                'position' => 6,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Subrata Kumar Dash',
                'designation' => 'Assistant Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'skdash@cse.ruet.ac.bd',
                'phone' => '+880 721 750767',
                'biography' => 'Dr. Subrata Kumar Dash works in the area of machine learning and data science.',
                'research_interests' => 'Machine Learning, Data Science, Big Data Analytics',
                'position' => 7,
                'status' => 'active',
            ],
            [
                'name' => 'Dr. Mohammad Mahfuzul Haque',
                'designation' => 'Assistant Professor',
                'department' => 'Computer Science & Engineering',
                'email' => 'mhaque@cse.ruet.ac.bd',
                'phone' => '+880 721 750768',
                'biography' => 'Dr. Mohammad Mahfuzul Haque specializes in computer graphics and visualization.',
                'research_interests' => 'Computer Graphics, Visualization, Virtual Reality',
                'position' => 8,
                'status' => 'active',
            ],
        ];

        foreach ($facultyMembers as $member) {
            Faculty::create($member);
        }

        // Create Notices
        $notices = [
            [
                'title' => 'Undergraduate Admission Notice for Spring 2026',
                'description' => 'IICT, RUET invites applications for Undergraduate admission in Spring 2026. Eligible candidates are requested to apply through the online admission portal.',
                'notice_date' => now()->subDays(5),
                'status' => 'active',
            ],
            [
                'title' => 'Mid-Term Examination Schedule - Fall 2025',
                'description' => 'The mid-term examination schedule for Fall 2025 semester has been published. All students are requested to check their respective course schedules.',
                'notice_date' => now()->subDays(10),
                'status' => 'active',
            ],
            [
                'title' => 'Research Symposium 2025',
                'description' => 'IICT is organizing a Research Symposium on December 15, 2025. All faculty members and students are encouraged to participate.',
                'notice_date' => now()->subDays(15),
                'status' => 'active',
            ],
            [
                'title' => 'Internship Opportunity at leading IT Companies',
                'description' => 'Several leading IT companies have expressed interest in hiring interns from IICT. Students interested in internships are requested to submit their CVs.',
                'notice_date' => now()->subDays(20),
                'status' => 'active',
            ],
            [
                'title' => 'Lab Practical Examination Notice',
                'description' => 'The lab practical examinations will be held from November 20-25, 2025. Students are advised to prepare accordingly.',
                'notice_date' => now()->subDays(25),
                'status' => 'active',
            ],
            [
                'title' => 'Course Registration for Fall 2025',
                'description' => 'Course registration for Fall 2025 semester will commence from August 1, 2025. Students are requested to complete their registration on time.',
                'notice_date' => now()->subDays(30),
                'status' => 'active',
            ],
        ];

        foreach ($notices as $notice) {
            Notice::create($notice);
        }

        // Create Events
        $events = [
            [
                'title' => 'TechFest 2025',
                'description' => 'Annual technology festival featuring programming contests, hackathons, and tech exhibitions.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/events/techfest.jpg',
                'event_date' => now()->addDays(30),
                'location' => 'IICT Auditorium',
                'status' => 'active',
            ],
            [
                'title' => 'International Conference on ICT',
                'description' => 'ICICT 2025 - International Conference on Information and Communication Technology.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/events/icict.jpg',
                'event_date' => now()->addDays(60),
                'location' => 'RUET Central Auditorium',
                'status' => 'active',
            ],
            [
                'title' => 'Industry Academia Meet',
                'description' => 'Meet with industry leaders and explore collaboration opportunities.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/events/iam.jpg',
                'event_date' => now()->addDays(15),
                'location' => 'IICT Seminar Hall',
                'status' => 'active',
            ],
            [
                'title' => 'Workshop on AI and Machine Learning',
                'description' => 'Hands-on workshop on artificial intelligence and machine learning fundamentals.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/events/ai-workshop.jpg',
                'event_date' => now()->addDays(45),
                'location' => 'IICT Computer Lab',
                'status' => 'active',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // Create Gallery Images
        $galleryImages = [
            [
                'title' => 'IICT Building',
                'category' => 'campus',
                'description' => 'Main building of Institute of Information and Communication Technology',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Computer Laboratory',
                'category' => 'lab',
                'description' => 'State-of-the-art computer laboratory',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Research Laboratory',
                'category' => 'lab',
                'description' => 'Advanced research laboratory',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Seminar Hall',
                'category' => 'events',
                'description' => 'IICT Seminar Hall',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Library',
                'category' => 'campus',
                'description' => 'IICT Library',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Students in Lab',
                'category' => 'students',
                'description' => 'Students working in computer lab',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'Convocation',
                'category' => 'events',
                'description' => 'Convocation ceremony',
                'image' => '',
                'status' => 'active',
            ],
            [
                'title' => 'TechFest',
                'category' => 'events',
                'description' => 'Annual TechFest celebration',
                'image' => '',
                'status' => 'active',
            ],
        ];

        foreach ($galleryImages as $image) {
            Gallery::create($image);
        }

        // Create Programs
        $programs = [
            [
                'name' => 'B.Sc. in Information and Communication Technology',
                'type' => 'undergraduate',
                'duration' => '4 Years',
                'description' => 'Bachelor of Science in Information and Communication Technology program equips students with fundamental knowledge and practical skills in ICT.',
                'eligibility' => 'SSC and HSC (Science) or equivalent with minimum GPA 6.0 (combined) including Physics, Chemistry, and Mathematics',
                'fees' => 150000,
                'application_deadline' => now()->addMonths(2),
                'seats' => 120,
                'status' => 'open',
                'is_active' => true,
            ],
            [
                'name' => 'M.Sc. in Information and Communication Technology',
                'type' => 'graduate',
                'duration' => '2 Years',
                'description' => 'Master of Science in Information and Communication Technology program for graduates seeking advanced knowledge.',
                'eligibility' => 'B.Sc. in CSE/ICT/ECE or equivalent with minimum CGPA 2.5',
                'fees' => 100000,
                'application_deadline' => now()->addMonths(3),
                'seats' => 50,
                'status' => 'open',
                'is_active' => true,
            ],
            [
                'name' => 'PhD Program',
                'type' => 'phd',
                'duration' => '3-5 Years',
                'description' => 'Doctor of Philosophy program for research-oriented students.',
                'eligibility' => 'M.Sc. in CSE/ICT/ECE with minimum CGPA 3.5 and research proposal',
                'fees' => 200000,
                'application_deadline' => now()->addMonths(6),
                'seats' => 20,
                'status' => 'open',
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }

        // Create News
        $news = [
            [
                'title' => 'IICT Students Win National Programming Contest',
                'content' => 'A team of IICT students has won the National Programming Contest organized by BUET. The team demonstrated exceptional problem-solving skills and programming expertise.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/news/programming-contest.jpg',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'title' => 'New Research Lab Inaugurated at IICT',
                'content' => 'A state-of-the-art research laboratory has been inaugurated at IICT. The lab is equipped with advanced computing resources for cutting-edge research in AI and machine learning.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/news/research-lab.jpg',
                'status' => 'active',
                'is_featured' => true,
            ],
            [
                'title' => 'IICT Signs MOU with Leading IT Companies',
                'content' => 'IICT has signed Memoranda of Understanding with several leading IT companies in Bangladesh for internship and placement opportunities for students.',
                'image' => 'https://iict.ruet.ac.bd/assets/images/news/mou.jpg',
                'status' => 'active',
                'is_featured' => false,
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }

        // Create Page Contents
        $pageContents = [
            ['page_name' => 'mission-vision', 'section' => 'main', 'title' => 'Mission & Vision', 'content' => '<p>To produce highly skilled and innovative professionals in Information and Communication Technology.</p>', 'status' => 'active'],
            ['page_name' => 'history', 'section' => 'main', 'title' => 'Our Journey', 'content' => '<p>The Institute of Information and Communication Technology (IICT) was established in 2005.</p>', 'status' => 'active'],
            ['page_name' => 'infrastructure', 'section' => 'main', 'title' => 'Campus Infrastructure', 'content' => '<p>IICT is housed in a modern building with state-of-the-art facilities.</p>', 'status' => 'active'],
            ['page_name' => 'undergraduate', 'section' => 'main', 'title' => 'Undergraduate Programs', 'content' => '<p>IICT offers undergraduate programs in CSE and ICT.</p>', 'status' => 'active'],
            ['page_name' => 'graduate', 'section' => 'main', 'title' => 'Graduate Programs', 'content' => '<p>IICT offers postgraduate programs for graduates.</p>', 'status' => 'active'],
            ['page_name' => 'phd', 'section' => 'main', 'title' => 'PhD Program', 'content' => '<p>IICT offers PhD programs for researchers.</p>', 'status' => 'active'],
            ['page_name' => 'research', 'section' => 'main', 'title' => 'Research at IICT', 'content' => '<p>IICT is committed to conducting high-quality research.</p>', 'status' => 'active'],
            ['page_name' => 'director', 'section' => 'main', 'title' => 'Director', 'content' => '<p>Welcome to IICT at RUET.</p>', 'status' => 'active'],
            ['page_name' => 'staff', 'section' => 'main', 'title' => 'Staff', 'content' => '<p>IICT has dedicated administrative and support staff.</p>', 'status' => 'active'],
            ['page_name' => 'library', 'section' => 'main', 'title' => 'Library', 'content' => '<p>The IICT Library is a well-stocked knowledge resource center.</p>', 'status' => 'active'],
            ['page_name' => 'computer-lab', 'section' => 'main', 'title' => 'Computer Lab', 'content' => '<p>IICT has well-equipped computer laboratories.</p>', 'status' => 'active'],
            ['page_name' => 'hostel', 'section' => 'main', 'title' => 'Hostel', 'content' => '<p>IICT provides comfortable hostel accommodation.</p>', 'status' => 'active'],
            ['page_name' => 'career', 'section' => 'main', 'title' => 'Career', 'content' => '<p>IICT provides excellent career opportunities for graduates.</p>', 'status' => 'active'],
        ];

        foreach ($pageContents as $content) {
            PageContent::create($content);
        }

        $this->command->info('Content seeded successfully!');
    }
}
