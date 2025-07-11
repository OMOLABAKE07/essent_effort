<?php

namespace Database\Seeders;

use App\Models\PaymentHead;
use App\Models\PaymentName;
use Illuminate\Database\Seeder;

class PaymentHeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payhead = array(
            array('payhead_name' => 'Bece Payment','payhead_code' => 'BPAY'),
            array('payhead_name' => 'Screening Test Payment','payhead_code' => 'SCRPAY'),
            array('payhead_name' => 'Placement Payment','payhead_code' => 'PLACPAY'),
            array('payhead_name' => 'Transfer Payment','payhead_code' => 'TRANSPAY')
          );
          foreach ($payhead as $ph) {
            PaymentName::updateOrCreate([
                'name' => $ph['payhead_name'],
                'code' => $ph['payhead_code']
            ]
            );
        }
    }
}
