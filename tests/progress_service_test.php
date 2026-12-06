<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace block_my_progress;

#[\PHPUnit\Framework\Attributes\CoversClass(progress_service::class)]
/**
 * Tests for the progress service.
 *
 * @package    block_my_progress
 * @copyright  2026 LMS Hosting Services
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_my_progress\progress_service
 */
final class progress_service_test extends \advanced_testcase {
    /**
     * Only courses the user takes as a learner are listed.
     */
    public function test_lists_only_learner_courses(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $learn = $gen->create_course(['enablecompletion' => 1]);
        $teach = $gen->create_course(['enablecompletion' => 1]);
        $user = $gen->create_user();
        $gen->enrol_user($user->id, $learn->id, 'student');
        $gen->enrol_user($user->id, $teach->id, 'editingteacher');

        $data = (new progress_service())->get_user_progress($user->id, true);
        $this->assertTrue($data['hascourses']);
        $this->assertSame(1, $data['totalcourses']);

        $trainer = $gen->create_user();
        $gen->enrol_user($trainer->id, $teach->id, 'editingteacher');
        $data = (new progress_service())->get_user_progress($trainer->id, true);
        $this->assertFalse($data['hascourses']);
    }
}
