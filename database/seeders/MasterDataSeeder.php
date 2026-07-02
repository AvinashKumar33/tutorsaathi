<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\City;
use App\Models\ClassLevel;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    /**
     * Seed the core master data. Idempotent: safe to re-run.
     */
    public function run(): void
    {
        $this->seedSubjects();
        $this->seedClassLevels();
        $this->seedBoards();
        $this->seedCities();
    }

    private function seedSubjects(): void
    {
        $subjects = [
            'Mathematics', 'English', 'Science', 'Physics', 'Chemistry',
            'Biology', 'Hindi', 'Social Science', 'History', 'Geography',
            'Economics', 'Accountancy', 'Business Studies', 'Computer Science',
            'Sanskrit', 'Political Science',
        ];

        foreach ($subjects as $name) {
            Subject::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            );
        }
    }

    private function seedClassLevels(): void
    {
        $classes = [
            'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5',
            'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10',
            'Class 11', 'Class 12',
        ];

        foreach ($classes as $index => $name) {
            ClassLevel::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }

    private function seedBoards(): void
    {
        $boards = ['CBSE', 'ICSE', 'State Board', 'IB', 'IGCSE', 'NIOS'];

        foreach ($boards as $name) {
            Board::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            );
        }
    }

    private function seedCities(): void
    {
        $cities = [
            ['Pune', 'Maharashtra', 18.5204, 73.8567],
            ['Mumbai', 'Maharashtra', 19.0760, 72.8777],
            ['Delhi', 'Delhi', 28.7041, 77.1025],
            ['Bengaluru', 'Karnataka', 12.9716, 77.5946],
            ['Hyderabad', 'Telangana', 17.3850, 78.4867],
            ['Chennai', 'Tamil Nadu', 13.0827, 80.2707],
            ['Kolkata', 'West Bengal', 22.5726, 88.3639],
            ['Ahmedabad', 'Gujarat', 23.0225, 72.5714],
            ['Jaipur', 'Rajasthan', 26.9124, 75.7873],
            ['Lucknow', 'Uttar Pradesh', 26.8467, 80.9462],
            ['Patna', 'Bihar', 25.5941, 85.1376],
            ['Indore', 'Madhya Pradesh', 22.7196, 75.8577],
        ];

        foreach ($cities as [$name, $state, $lat, $lng]) {
            City::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'state' => $state,
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'is_active' => true,
                ],
            );
        }
    }
}
