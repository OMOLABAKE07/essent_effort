<?php

namespace Database\Seeders;

use App\Models\StateLga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LgaCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $codes = [
            'A','B','C','D','E','F','G','H','I','J',
            'K','L','M','N','O','P','Q','R','S','T'
        ];
        $sateDate = StateLga::where('state_id', 27)->get();
        foreach ($sateDate as $key => $value) {
            StateLga::where('id', $value->id)->first()->update(['lga_code'=>$codes[$key]]);
        }
        DB::select(DB::raw("UPDATE state_lgas SET lga_code = 'Z' WHERE state_id != 27 "));
    }

   
}
