<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title'=> 'Friday task',
            'description'=> 'Final project TASK Api',
            'status'=> 'Completed',
            'user_id'=> 1,
        ]);
    }
}
