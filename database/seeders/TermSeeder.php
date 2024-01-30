<?php

namespace Database\Seeders;

use App\Models\Term;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $terms = array(
            array(
                'id' => 1,
                'term_name' => "First Term",
                'status' => 'active'
            ),
            array(
                'id' => 2,
                'term_name' => "Second Term",
                'status' => 'active'
            ),
            array(
                'id' => 3,
                'term_name' => "Third Term",
                'status' => 'active'
            )
        );


        foreach ($terms as $value) {
            $user = Term::updateOrCreate($value);
        }
    }
}
