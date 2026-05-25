<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PackagesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Munnar
            [
                'location' => 'Munnar',
                'title' => 'Munnar Tea Plantation Tour',
                'description' => 'Explore the lush tea plantations, misty hills, and serene landscapes of Munnar. Visit Eravikulam National Park and enjoy a peaceful retreat.',
                'price' => 5000.00,
                'duration' => '3 Days / 2 Nights',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Munnar',
                'title' => 'Munnar Wildlife and Adventure',
                'description' => 'A thrilling adventure through Munnar\'s wildlife sanctuaries, trekking, and boating in the backwaters.',
                'price' => 7000.00,
                'duration' => '4 Days / 3 Nights',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Munnar',
                'title' => 'Munnar Cultural Experience',
                'description' => 'Immerse in the local culture, visit spice plantations, and enjoy traditional Kerala cuisine.',
                'price' => 4500.00,
                'duration' => '2 Days / 1 Night',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Alleppey
            [
                'location' => 'Alleppey',
                'title' => 'Alleppey Backwater Cruise',
                'description' => 'Sail through the serene backwaters of Alleppey on a traditional houseboat, enjoying the scenic beauty and local delicacies.',
                'price' => 6000.00,
                'duration' => '2 Days / 1 Night',
                'images' => json_encode(['https://images.unsplash.com/photo-1593693397690-362cb966e48e', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Alleppey',
                'title' => 'Alleppey Beach and Village Tour',
                'description' => 'Relax on the beautiful beaches, visit local villages, and experience the coastal life of Alleppey.',
                'price' => 3500.00,
                'duration' => '1 Day',
                'images' => json_encode(['https://images.unsplash.com/photo-1593693397690-362cb966e48e', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Wayanad
            [
                'location' => 'Wayanad',
                'title' => 'Wayanad Wildlife Safari',
                'description' => 'Explore the wildlife in Muthanga Wildlife Sanctuary, trek through forests, and visit ancient caves.',
                'price' => 5500.00,
                'duration' => '3 Days / 2 Nights',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Wayanad',
                'title' => 'Wayanad Hill Station Retreat',
                'description' => 'A relaxing stay in the hills, visiting waterfalls, coffee plantations, and enjoying the cool climate.',
                'price' => 4800.00,
                'duration' => '2 Days / 1 Night',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Kochi
            [
                'location' => 'Kochi',
                'title' => 'Kochi Historical Tour',
                'description' => 'Discover the rich history of Kochi, visiting Fort Kochi, Chinese Fishing Nets, and colonial architecture.',
                'price' => 4000.00,
                'duration' => '2 Days / 1 Night',
                'images' => json_encode(['https://images.unsplash.com/photo-1593693397690-362cb966e48e', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Kochi',
                'title' => 'Kochi Cultural and Culinary Experience',
                'description' => 'Experience the vibrant culture, visit spice markets, and enjoy authentic Kerala cuisine.',
                'price' => 4500.00,
                'duration' => '1 Day',
                'images' => json_encode(['https://images.unsplash.com/photo-1593693397690-362cb966e48e', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Kovalam
            [
                'location' => 'Kovalam',
                'title' => 'Kovalam Beach Relaxation',
                'description' => 'Relax on the pristine beaches of Kovalam, enjoy water sports, and unwind in luxury resorts.',
                'price' => 6500.00,
                'duration' => '3 Days / 2 Nights',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'location' => 'Kovalam',
                'title' => 'Kovalam Adventure Package',
                'description' => 'Thrilling adventures including surfing, scuba diving, and exploring nearby attractions.',
                'price' => 7500.00,
                'duration' => '4 Days / 3 Nights',
                'images' => json_encode(['https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'https://images.unsplash.com/photo-1551632811-561732d1e306']),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('packages')->insertBatch($data);
    }
}
