<?php
namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StagaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('stagaires')->insert([
            [
            'nom' => 'jamal',
            'Genre' => 'H',
            'note'=>14
            ],
            [
            'nom' => 'hamid',
            'Genre' => 'H',
            'note'=>12
            ],
            [
            'nom' => 'kamal',
            'Genre' => 'H',
            'note'=>15
            ]
        ]);
    }
}
