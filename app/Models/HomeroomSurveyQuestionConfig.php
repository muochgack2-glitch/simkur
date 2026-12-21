<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeroomSurveyQuestionConfig extends Model
{
    use HasFactory;

    protected $table = 'homeroom_survey_question_config';

    protected $fillable = [
        'setting_key',
        'question_title',
        'question_description',
    ];

    /**
     * Get all 3 questions in order
     */
    public static function getAllQuestions(): array
    {
        $questions = self::whereIn('setting_key', ['question_1', 'question_2', 'question_3'])
            ->orderBy('setting_key')
            ->get()
            ->keyBy('setting_key');

        return [
            1 => $questions->get('question_1'),
            2 => $questions->get('question_2'),
            3 => $questions->get('question_3'),
        ];
    }

    /**
     * Get question by number (1, 2, or 3)
     */
    public static function getQuestion(int $number)
    {
        return self::where('setting_key', 'question_' . $number)->first();
    }

    /**
     * Reset all questions to default
     */
    public static function resetToDefault(): void
    {
        $defaults = [
            [
                'setting_key' => 'question_1',
                'question_title' => 'Kenyamanan Bercerita',
                'question_description' => 'Jika sedang menghadapi masalah pribadi, merasa sedih, atau memiliki keluh kesah, kepada guru siapa Anda merasa paling nyaman untuk bercerita?',
            ],
            [
                'setting_key' => 'question_2',
                'question_title' => 'Kepercayaan dan Keterbukaan',
                'question_description' => 'Kepada guru siapa Anda merasa paling percaya untuk menyampaikan pendapat, menceritakan kesulitan, serta mengungkapkan sesuatu yang mungkin sulit Anda ceritakan kepada orang lain?',
            ],
            [
                'setting_key' => 'question_3',
                'question_title' => 'Pendampingan dan Motivasi',
                'question_description' => 'Jika mengalami kesulitan dalam belajar, kehilangan semangat, atau membutuhkan arahan dalam menghadapi permasalahan di sekolah, guru siapa yang paling Anda harapkan untuk mendampingi dan memberikan motivasi?',
            ],
        ];

        foreach ($defaults as $default) {
            self::where('setting_key', $default['setting_key'])->update([
                'question_title' => $default['question_title'],
                'question_description' => $default['question_description'],
            ]);
        }
    }
}
