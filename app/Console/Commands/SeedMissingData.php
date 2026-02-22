<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\News;

class SeedMissingData extends Command
{
    protected $signature = 'seed:missing-data';

    protected $description = 'Seed missing data for the IICT website';

    public function handle()
    {
        // Create Gallery Images
        $galleryImages = [
            ['title' => 'IICT Building', 'category' => 'campus', 'description' => 'Main building of Institute of Information and Communication Technology', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/building.jpg'],
            ['title' => 'Computer Laboratory', 'category' => 'lab', 'description' => 'State-of-the-art computer laboratory', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/lab.jpg'],
            ['title' => 'Research Laboratory', 'category' => 'lab', 'description' => 'Advanced research laboratory', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/research-lab.jpg'],
            ['title' => 'Seminar Hall', 'category' => 'events', 'description' => 'IICT Seminar Hall', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/seminar.jpg'],
            ['title' => 'Library', 'category' => 'campus', 'description' => 'IICT Library', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/library.jpg'],
            ['title' => 'Students in Lab', 'category' => 'students', 'description' => 'Students working in computer lab', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/students.jpg'],
            ['title' => 'Convocation', 'category' => 'events', 'description' => 'Convocation ceremony', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/convocation.jpg'],
            ['title' => 'TechFest', 'category' => 'events', 'description' => 'Annual TechFest celebration', 'image' => 'https://iict.ruet.ac.bd/assets/images/gallery/techfest.jpg'],
        ];

        foreach ($galleryImages as $image) {
            Gallery::firstOrCreate(
                ['title' => $image['title']],
                array_merge($image, ['status' => 'active'])
            );
        }

        $this->info('Gallery: ' . Gallery::count() . ' records');

        // Create Programs
        $programs = [
            ['name' => 'B.Sc. in Information and Communication Technology', 'type' => 'undergraduate', 'duration' => '4 Years', 'description' => 'Bachelor of Science in Information and Communication Technology program equips students with fundamental knowledge and practical skills in ICT.', 'eligibility' => 'SSC and HSC (Science) or equivalent with minimum GPA 6.0 (combined) including Physics, Chemistry, and Mathematics', 'fees' => 150000, 'seats' => 120, 'status' => 'open'],
            ['name' => 'M.Sc. in Information and Communication Technology', 'type' => 'graduate', 'duration' => '2 Years', 'description' => 'Master of Science in Information and Communication Technology program for graduates seeking advanced knowledge.', 'eligibility' => 'B.Sc. in CSE/ICT/ECE or equivalent with minimum CGPA 2.5', 'fees' => 100000, 'seats' => 50, 'status' => 'open'],
            ['name' => 'PhD Program', 'type' => 'phd', 'duration' => '3-5 Years', 'description' => 'Doctor of Philosophy program for research-oriented students.', 'eligibility' => 'M.Sc. in CSE/ICT/ECE with minimum CGPA 3.5 and research proposal', 'fees' => 200000, 'seats' => 20, 'status' => 'open'],
        ];

        foreach ($programs as $program) {
            Program::firstOrCreate(
                ['name' => $program['name']],
                array_merge($program, ['is_active' => true])
            );
        }

        $this->info('Programs: ' . Program::count() . ' records');

        // Create News
        $news = [
            ['title' => 'IICT Students Win National Programming Contest', 'content' => 'A team of IICT students has won the National Programming Contest organized by BUET. The team demonstrated exceptional problem-solving skills and programming expertise.', 'is_featured' => true, 'image' => 'https://iict.ruet.ac.bd/assets/images/news/programming.jpg'],
            ['title' => 'New Research Lab Inaugurated at IICT', 'content' => 'A state-of-the-art research laboratory has been inaugurated at IICT. The lab is equipped with advanced computing resources for cutting-edge research in AI and machine learning.', 'is_featured' => true, 'image' => 'https://iict.ruet.ac.bd/assets/images/news/lab.jpg'],
            ['title' => 'IICT Signs MOU with Leading IT Companies', 'content' => 'IICT has signed Memoranda of Understanding with several leading IT companies in Bangladesh for internship and placement opportunities for students.', 'is_featured' => false, 'image' => 'https://iict.ruet.ac.bd/assets/images/news/mou.jpg'],
        ];

        foreach ($news as $item) {
            News::firstOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['status' => 'active'])
            );
        }

        $this->info('News: ' . News::count() . ' records');

        $this->info('Missing data seeded successfully!');
    }
}
