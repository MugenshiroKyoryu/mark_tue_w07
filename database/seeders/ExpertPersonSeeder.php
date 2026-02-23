<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExpertPersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('expert_person')->insert([
            [
                'fname'        => 'สมศักดิ์',
                'lname'        => 'เก่งงาน',
                'description'  => 'ผู้เชี่ยวชาญด้านการเกษตรอินทรีย์',
                'community_id' => 1,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ],
            [
                'fname'        => 'สมพร',
                'lname'        => 'รอบรู้',
                'description'  => 'ผู้เชี่ยวชาญด้านการท่องเที่ยวชุมชน',
                'community_id' => 2,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ],
            [
                'fname'        => 'วิทยา',
                'lname'        => 'ชำนาญกิจ',
                'description'  => 'ผู้เชี่ยวชาญด้านหัตถกรรมพื้นบ้าน',
                'community_id' => 3,
                'created_at'   => Carbon::now(),
                'updated_at'   => Carbon::now(),
            ],
        ]);
    }
}
