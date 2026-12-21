<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeroomSurveyQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seed default questions for homeroom teacher survey.
     * These questions can be edited later by admin via settings page.
     */
    public function run(): void
    {
        $questions = [
            [
                'setting_key' => 'question_1',
                'question_title' => 'Kenyamanan Bercerita',
                'question_description' => 'Jika sedang menghadapi masalah pribadi, merasa sedih, atau memiliki keluh kesah, kepada guru siapa Anda merasa paling nyaman untuk bercerita?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'question_2',
                'question_title' => 'Kepercayaan dan Keterbukaan',
                'question_description' => 'Kepada guru siapa Anda merasa paling percaya untuk menyampaikan pendapat, menceritakan kesulitan, serta mengungkapkan sesuatu yang mungkin sulit Anda ceritakan kepada orang lain?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'setting_key' => 'question_3',
                'question_title' => 'Pendampingan dan Motivasi',
                'question_description' => 'Jika mengalami kesulitan dalam belajar, kehilangan semangat, atau membutuhkan arahan dalam menghadapi permasalahan di sekolah, guru siapa yang paling Anda harapkan untuk mendampingi dan memberikan motivasi?',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('homeroom_survey_question_config')->insert($questions);
        
        $this->command->info('✅ 3 default homeroom survey questions seeded successfully!');
    }
}
