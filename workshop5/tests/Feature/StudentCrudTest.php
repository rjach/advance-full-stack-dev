<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    /**
     * @return array{name: string, email: string, phone: string, address: string, date_of_birth: string}
     */
    private function validStudentData(): array
    {
        return [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ];
    }

    public function test_student_list_page_does_not_render_students(): void
    {
        Student::create($this->validStudentData());

        $this->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Ada Lovelace');
    }

    public function test_data_returns_first_page_with_pagination_info(): void
    {
        foreach (range(1, 25) as $i) {
            Student::create([...$this->validStudentData(), 'name' => "Student {$i}", 'email' => "s{$i}@example.com"]);
        }

        $this->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3);

        $this->getJson('/students/data?page=3')->assertJsonCount(5, 'students');
    }

    public function test_data_filters_by_search_term(): void
    {
        Student::create($this->validStudentData());
        Student::create([...$this->validStudentData(), 'name' => 'John Doe', 'email' => 'john@example.com']);

        $this->getJson('/students/data?search=john')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'John Doe')
            ->assertJsonPath('last_page', 1);
    }

    public function test_data_with_no_matches_returns_empty_list(): void
    {
        $this->getJson('/students/data?search=nobody')
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    public function test_data_requires_authentication(): void
    {
        auth()->logout();

        $this->getJson('/students/data')->assertUnauthorized();
    }

    public function test_create_form_renders(): void
    {
        $this->get('/students/create')
            ->assertOk()
            ->assertSee('Create Student');
    }

    public function test_student_can_be_created(): void
    {
        $this->post('/students', $this->validStudentData())
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Student Ada Lovelace created successfully!');

        $this->assertDatabaseHas('students', ['email' => 'ada@example.com']);
    }

    public function test_create_requires_name_email_and_phone(): void
    {
        $this->from('/students/create')
            ->post('/students', [])
            ->assertRedirect('/students/create')
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_create_rejects_duplicate_email(): void
    {
        Student::create($this->validStudentData());

        $this->post('/students', $this->validStudentData())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_detail_shows_student(): void
    {
        $student = Student::create($this->validStudentData());

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('ada@example.com');
    }

    public function test_missing_student_returns_404(): void
    {
        $this->get('/students/999')->assertNotFound();
    }

    public function test_edit_form_shows_current_values(): void
    {
        $student = Student::create($this->validStudentData());

        $this->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('value="ada@example.com"', false);
    }

    public function test_student_can_be_updated_keeping_same_email(): void
    {
        $student = Student::create($this->validStudentData());

        $this->put("/students/{$student->id}", [...$this->validStudentData(), 'name' => 'Ada King'])
            ->assertRedirect("/students/{$student->id}")
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertSame('Ada King', $student->fresh()->name);
    }

    public function test_update_rejects_email_of_another_student(): void
    {
        Student::create([...$this->validStudentData(), 'email' => 'taken@example.com']);
        $student = Student::create($this->validStudentData());

        $this->put("/students/{$student->id}", [...$this->validStudentData(), 'email' => 'taken@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::create($this->validStudentData());

        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_pages_share_layout_with_navbar_and_footer(): void
    {
        $this->get('/students')
            ->assertOk()
            ->assertSee('Training Institute Management System')
            ->assertSee('href="'.route('courses.index').'"', false);
    }

    public function test_detail_shows_formatted_date_of_birth_and_age(): void
    {
        $student = Student::create([...$this->validStudentData(), 'date_of_birth' => now()->subYears(20)->toDateString()]);

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee($student->date_of_birth->format('d M Y'))
            ->assertSee('<strong>Age:</strong> 20', false);
    }

    public function test_edit_form_formats_date_of_birth_for_date_input(): void
    {
        $student = Student::create($this->validStudentData());

        $this->get("/students/{$student->id}/edit")
            ->assertSee('value="2000-01-15"', false);
    }
}
