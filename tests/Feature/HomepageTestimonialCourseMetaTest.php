<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\SurveyTestimonial;
use Tests\TestCase;

class HomepageTestimonialCourseMetaTest extends TestCase
{
    public function test_cards_show_course_topic_and_female_instructor_when_enabled(): void
    {
        $html = $this->renderCards(topic: true, instructor: true, gender: 'female');

        $this->assertStringContainsString('Temat szkolenia', $html);
        $this->assertStringContainsString('Matematyka w praktyce', $html);
        $this->assertStringNotContainsString('<b>', $html);
        $this->assertStringContainsString('Prowadząca', $html);
        $this->assertStringContainsString('dr Anna Kowalska', $html);
    }

    public function test_cards_hide_course_meta_when_disabled(): void
    {
        $html = $this->renderCards(topic: false, instructor: false, gender: 'male');

        $this->assertStringNotContainsString('Temat szkolenia', $html);
        $this->assertStringNotContainsString('Matematyka w praktyce', $html);
        $this->assertStringNotContainsString('Prowadzący', $html);
        $this->assertStringNotContainsString('Jan Kowalski', $html);
        $this->assertStringContainsString('Anna Nowak', $html);
    }

    public function test_topic_only_omits_instructor(): void
    {
        $html = $this->renderCards(topic: true, instructor: false, gender: 'male');

        $this->assertStringContainsString('Matematyka w praktyce', $html);
        $this->assertStringNotContainsString('Jan Kowalski', $html);
    }

    private function renderCards(bool $topic, bool $instructor, string $gender): string
    {
        $person = $gender === 'female'
            ? new Instructor([
                'title' => 'dr',
                'first_name' => 'Anna',
                'last_name' => 'Kowalska',
                'gender' => 'female',
            ])
            : new Instructor([
                'title' => 'dr',
                'first_name' => 'Jan',
                'last_name' => 'Kowalski',
                'gender' => 'male',
            ]);

        $course = new Course(['title' => '<b>Matematyka w praktyce</b>']);
        $course->setRelation('instructor', $person);

        $testimonial = new SurveyTestimonial([
            'author_name' => 'Anna Nowak',
            'quote' => 'Bardzo pomocne szkolenie.',
            'rating' => 5,
            'avatar_type' => 'none',
        ]);
        $testimonial->id = 7;
        $testimonial->setRelation('course', $course);

        return view('partials.homepage-testimonial-cards', [
            'testimonials' => collect([$testimonial]),
            'showTestimonialDate' => false,
            'showTestimonialCourseTopic' => $topic,
            'showTestimonialInstructor' => $instructor,
        ])->render();
    }
}
