<?php

namespace Tests\Feature;

use App\Livewire\HomeroomSurvey\Admin\Candidates\Manage as CandidatesManage;
use App\Livewire\HomeroomSurvey\Admin\Monitoring\Responders as MonitoringResponders;
use App\Livewire\HomeroomSurvey\Admin\Monitoring\Results as MonitoringResults;
use App\Livewire\HomeroomSurvey\Admin\Periods\Create as PeriodsCreate;
use App\Livewire\HomeroomSurvey\Admin\Periods\Edit as PeriodsEdit;
use App\Livewire\HomeroomSurvey\Admin\Periods\Index as PeriodsIndex;
use App\Livewire\HomeroomSurvey\Admin\Questions\Settings as QuestionsSettings;
use App\Livewire\HomeroomSurvey\Public\Form as PublicForm;
use App\Livewire\HomeroomSurvey\Public\Landing as PublicLanding;
use App\Models\AcademicYear;
use App\Models\HomeroomSurveyAnswer;
use App\Models\HomeroomSurveyCandidate;
use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyQuestionConfig;
use App\Models\HomeroomSurveyResponse;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class HomeroomSurveyTest extends TestCase
{
    use DatabaseTransactions;

    protected AcademicYear $academicYear;
    protected SchoolClass $schoolClass;
    protected User $admin;
    protected User $teacherRole;
    protected User $student1;
    protected User $student2;
    protected array $teachers = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->academicYear = AcademicYear::create([
            'year' => '2099/2100',
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonths(5)->toDateString(),
            'is_active' => true,
            'is_archived' => false,
        ]);

        $this->schoolClass = SchoolClass::create([
            'name' => 'X TEST 1',
            'grade' => 'X',
            'major' => 'MPLB',
            'rombel' => 1,
            'academic_year_id' => $this->academicYear->id,
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test Wali',
            'username' => 'admin_test_wali_' . uniqid(),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        for ($i = 1; $i <= 3; $i++) {
            $this->teachers[] = User::create([
                'name' => "Guru Kandidat {$i}",
                'username' => "guru_kandidat_{$i}_" . uniqid(),
                'password' => Hash::make('password'),
                'role' => 'guru',
                'is_active' => true,
            ]);
        }

        $this->teacherRole = $this->teachers[0];

        $this->student1 = User::create([
            'name' => 'Budi Santoso Test',
            'username' => 'siswa_test_1_' . uniqid(),
            'nis' => '99001',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_id' => $this->schoolClass->id,
            'birth_date' => '2010-05-15',
            'is_active' => true,
            'is_alumni' => false,
        ]);

        $this->student2 = User::create([
            'name' => 'Siti Aminah Test',
            'username' => 'siswa_test_2_' . uniqid(),
            'nis' => '99002',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'class_id' => $this->schoolClass->id,
            'birth_date' => '2010-08-20',
            'is_active' => true,
            'is_alumni' => false,
        ]);

        foreach ([1, 2, 3] as $num) {
            HomeroomSurveyQuestionConfig::updateOrCreate(
                ['setting_key' => "question_{$num}"],
                [
                    'question_title' => "Judul Pertanyaan {$num}",
                    'question_description' => "Deskripsi pertanyaan {$num}",
                ]
            );
        }
    }

    protected function createActivePeriod(int $maxChoices = 3, ?string $accessPin = 'WALI26'): HomeroomSurveyPeriod
    {
        $period = HomeroomSurveyPeriod::create([
            'name' => 'Periode Uji Guru Wali',
            'academic_year_id' => $this->academicYear->id,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'max_choices_per_question' => $maxChoices,
            'access_pin' => $accessPin,
            'is_active' => false,
            'created_by' => $this->admin->id,
        ]);
        $period->activate();

        foreach ($this->teachers as $teacher) {
            HomeroomSurveyCandidate::create([
                'period_id' => $period->id,
                'teacher_id' => $teacher->id,
                'is_active' => true,
            ]);
        }

        return $period->fresh();
    }

    public function test_admin_can_access_homeroom_survey_pages_and_guru_is_blocked(): void
    {
        $period = $this->createActivePeriod();

        $this->actingAs($this->admin)
            ->get(route('homeroom-survey.admin.periods.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('homeroom-survey.admin.questions.settings'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('homeroom-survey.admin.candidates.manage', $period->id))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('homeroom-survey.admin.monitoring.responders', $period->id))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('homeroom-survey.admin.monitoring.results', $period->id))
            ->assertOk();

        $this->actingAs($this->teacherRole)
            ->get(route('homeroom-survey.admin.periods.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_edit_toggle_search_and_delete_period(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(PeriodsCreate::class)
            ->set('name', 'Periode Baru Test')
            ->set('academic_year_id', $this->academicYear->id)
            ->set('start_date', now()->toDateString())
            ->set('end_date', now()->addDays(5)->toDateString())
            ->set('max_choices_per_question', 3)
            ->set('is_active', true)
            ->call('save')
            ->assertRedirect(route('homeroom-survey.admin.periods.index'));

        $period = HomeroomSurveyPeriod::where('name', 'Periode Baru Test')->firstOrFail();
        $this->assertTrue($period->is_active);

        Livewire::test(PeriodsEdit::class, ['id' => $period->id])
            ->set('name', 'Periode Edited Test')
            ->call('save')
            ->assertRedirect(route('homeroom-survey.admin.periods.index'));

        $this->assertDatabaseHas('homeroom_survey_periods', [
            'id' => $period->id,
            'name' => 'Periode Edited Test',
        ]);

        // Search by academic year string (verifies ->where('year', ...))
        Livewire::test(PeriodsIndex::class)
            ->set('search', '2099/2100')
            ->assertSee('Periode Edited Test');

        // Delete empty period succeeds
        Livewire::test(PeriodsIndex::class)
            ->call('delete', $period->id);

        $this->assertDatabaseMissing('homeroom_survey_periods', ['id' => $period->id]);
    }

    public function test_admin_can_update_question_settings(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(QuestionsSettings::class)
            ->set('questions.1.title', 'Judul Baru 1')
            ->set('questions.1.description', 'Deskripsi baru 1')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('homeroom_survey_question_config', [
            'setting_key' => 'question_1',
            'question_title' => 'Judul Baru 1',
        ]);

        Livewire::test(QuestionsSettings::class)
            ->call('resetToDefault');

        $this->assertDatabaseHas('homeroom_survey_question_config', [
            'setting_key' => 'question_1',
            'question_title' => 'Kenyamanan Bercerita',
        ]);
    }

    public function test_admin_can_manage_candidates(): void
    {
        $period = $this->createActivePeriod();
        $this->actingAs($this->admin);

        Livewire::test(CandidatesManage::class, ['periodId' => $period->id])
            ->set('selectedTeachers', [$this->teachers[0]->id, $this->teachers[1]->id])
            ->set('capacities', [$this->teachers[0]->id => 20])
            ->call('save')
            ->assertRedirect(route('homeroom-survey.admin.periods.index'));

        $this->assertDatabaseHas('homeroom_survey_candidates', [
            'period_id' => $period->id,
            'teacher_id' => $this->teachers[0]->id,
            'max_capacity' => 20,
        ]);
        $this->assertDatabaseMissing('homeroom_survey_candidates', [
            'period_id' => $period->id,
            'teacher_id' => $this->teachers[2]->id,
        ]);
    }

    public function test_public_student_flow_validates_submits_and_blocks_duplicate(): void
    {
        $period = $this->createActivePeriod(3);

        // Landing page displays period name and academic year
        $this->get(route('public.homeroom-survey.landing'))
            ->assertOk()
            ->assertSee($period->name)
            ->assertSee($this->academicYear->year);

        // Wrong PIN should be blocked
        Livewire::test(PublicLanding::class)
            ->set('class_id', $this->schoolClass->id)
            ->set('student_id', $this->student1->id)
            ->set('access_pin', 'SALAH')
            ->call('submit')
            ->assertNoRedirect();

        // Validate class + student + PIN and redirect to form
        Livewire::test(PublicLanding::class)
            ->set('class_id', $this->schoolClass->id)
            ->set('student_id', $this->student1->id)
            ->set('access_pin', 'wali26')
            ->call('submit')
            ->assertRedirect(route('public.homeroom-survey.form'));

        $this->assertEquals($this->student1->id, session('homeroom_survey_student_id'));
        $this->assertEquals($period->id, session('homeroom_survey_period_id'));

        // Submit duplicate teacher in Q1 should be blocked
        Livewire::test(PublicForm::class)
            ->set('answers', [
                1 => [1 => $this->teachers[0]->id, 2 => $this->teachers[0]->id, 3 => $this->teachers[2]->id],
                2 => [1 => $this->teachers[0]->id, 2 => $this->teachers[1]->id, 3 => $this->teachers[2]->id],
                3 => [1 => $this->teachers[0]->id, 2 => $this->teachers[1]->id, 3 => $this->teachers[2]->id],
            ])
            ->call('submit');

        $this->assertDatabaseMissing('homeroom_survey_responses', [
            'period_id' => $period->id,
            'student_id' => $this->student1->id,
        ]);

        // Valid submission succeeds
        Livewire::test(PublicForm::class)
            ->set('answers', [
                1 => [1 => $this->teachers[0]->id, 2 => $this->teachers[1]->id, 3 => $this->teachers[2]->id],
                2 => [1 => $this->teachers[0]->id, 2 => $this->teachers[2]->id, 3 => $this->teachers[1]->id],
                3 => [1 => $this->teachers[1]->id, 2 => $this->teachers[0]->id, 3 => $this->teachers[2]->id],
            ])
            ->call('submit')
            ->assertRedirect(route('public.homeroom-survey.landing'));

        $this->assertDatabaseHas('homeroom_survey_responses', [
            'period_id' => $period->id,
            'student_id' => $this->student1->id,
        ]);
        $this->assertEquals(9, HomeroomSurveyAnswer::whereHas('response', function ($q) use ($period) {
            $q->where('period_id', $period->id)->where('student_id', $this->student1->id);
        })->count());

        // Second submission attempt by same student is rejected at landing
        Livewire::test(PublicLanding::class)
            ->set('class_id', $this->schoolClass->id)
            ->set('student_id', $this->student1->id)
            ->set('access_pin', 'WALI26')
            ->call('submit')
            ->assertNoRedirect();
    }

    public function test_admin_monitoring_results_and_excel_exports(): void
    {
        $period = $this->createActivePeriod(3);

        $response = HomeroomSurveyResponse::create([
            'period_id' => $period->id,
            'student_id' => $this->student1->id,
            'submitted_at' => now(),
        ]);

        // Teacher 0 gets 3+3+2 = 8 pts; Teacher 1 gets 2+1+3 = 6 pts; Teacher 2 gets 1+2+1 = 4 pts
        $data = [
            [1, $this->teachers[0]->id, 1, 3],
            [1, $this->teachers[1]->id, 2, 2],
            [1, $this->teachers[2]->id, 3, 1],
            [2, $this->teachers[0]->id, 1, 3],
            [2, $this->teachers[2]->id, 2, 2],
            [2, $this->teachers[1]->id, 3, 1],
            [3, $this->teachers[1]->id, 1, 3],
            [3, $this->teachers[0]->id, 2, 2],
            [3, $this->teachers[2]->id, 3, 1],
        ];
        foreach ($data as [$q, $teacherId, $rank, $weight]) {
            HomeroomSurveyAnswer::create([
                'response_id' => $response->id,
                'question_number' => $q,
                'teacher_id' => $teacherId,
                'choice_rank' => $rank,
                'weight' => $weight,
            ]);
        }

        $this->actingAs($this->admin);

        // Responders filter: submitted vs pending keeps pagination valid
        Livewire::test(MonitoringResponders::class, ['periodId' => $period->id])
            ->set('filterStatus', 'submitted')
            ->assertSee($this->student1->name)
            ->assertDontSee($this->student2->name);

        Livewire::test(MonitoringResponders::class, ['periodId' => $period->id])
            ->set('filterStatus', 'pending')
            ->assertSee($this->student2->name)
            ->assertDontSee($this->student1->name);

        // Results: teachers tab & students tab
        Livewire::test(MonitoringResults::class, ['periodId' => $period->id])
            ->assertSee($this->teachers[0]->name)
            ->assertSee('8')
            ->call('setActiveTab', 'students')
            ->assertSee($this->student1->name)
            ->call('toggleStudentDetail', $this->student1->id)
            ->assertSee('Skor per Guru');

        // Excel exports return binary xlsx response
        $this->get(route('homeroom-survey.admin.monitoring.responders.export', $period->id))
            ->assertOk()
            ->assertHeader('content-disposition');

        $this->get(route('homeroom-survey.admin.monitoring.results.export', $period->id))
            ->assertOk()
            ->assertHeader('content-disposition');
    }
}
