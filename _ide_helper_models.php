<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property bool $is_active
 * @property bool $is_ppdb_open
 * @property \Illuminate\Support\Carbon|null $ppdb_window_from
 * @property \Illuminate\Support\Carbon|null $ppdb_window_to
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereIsPpdbOpen($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear wherePpdbWindowFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear wherePpdbWindowTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AcademicYear whereUpdatedAt($value)
 */
	class AcademicYear extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\AcademicYear|null $academicYear
 * @property-read \App\Models\Major|null $major
 * @property-read \App\Models\School|null $school
 * @property-read \App\Models\SchoolReference|null $sourceSchoolRef
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Applicant newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Applicant newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Applicant query()
 */
	class Applicant extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arrear newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arrear newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Arrear query()
 */
	class Arrear extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int|null $enrollment_id
 * @property int $fee_type_id
 * @property int $academic_year_id
 * @property int $school_id
 * @property string $amount
 * @property string $due_date
 * @property string $status
 * @property int|null $period_month
 * @property int|null $period_year
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $fee_exemption_id
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \App\Models\StudentEnrollment|null $enrollment
 * @property-read \App\Models\FeeType $feeType
 * @property-read float $remaining_amount
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \App\Models\School $school
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereEnrollmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereFeeExemptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereFeeTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill wherePeriodMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill wherePeriodYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Bill whereUpdatedAt($value)
 */
	class Bill extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property int|null $year
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Curriculum whereYear($value)
 */
	class Curriculum extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $regency_id
 * @property string $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|District whereRegencyId($value)
 */
	class District extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property bool $requires_major
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereRequiresMajor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationLevel whereUpdatedAt($value)
 */
	class EducationLevel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string $nik
 * @property string|null $nuptk
 * @property string|null $title_prefix
 * @property string $full_name
 * @property string|null $title_suffix
 * @property string|null $position
 * @property string|null $birth_place
 * @property \Illuminate\Support\Carbon|null $birth_date
 * @property string|null $religion
 * @property string|null $gender
 * @property string|null $phone_number
 * @property string|null $street_name
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $province
 * @property string|null $regency
 * @property string|null $district
 * @property string|null $village
 * @property string|null $photo_path
 * @property int|null $data_owner_school_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployeeEmployment> $activeEmployments
 * @property-read int|null $active_employments_count
 * @property-read \App\Models\School|null $dataOwnerSchool
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployeeEmployment> $employments
 * @property-read int|null $employments_count
 * @property-read \App\Models\EmployeeEmployment|null $primaryEmployment
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployeeRoleAssignment> $roleAssignments
 * @property-read int|null $role_assignments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\School> $schools
 * @property-read int|null $schools_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereBirthPlace($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereDataOwnerSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereNuptk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereProvince($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereRegency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereReligion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereStreetName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereTitlePrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereTitleSuffix($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereVillage($value)
 */
	class Employee extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $school_id
 * @property bool $is_primary
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string $status
 * @property int|null $created_by
 * @property int|null $ended_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Employee $employee
 * @property-read \App\Models\User|null $ender
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment ofSchool($schoolId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment primary()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereEndedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeEmployment whereUpdatedAt($value)
 */
	class EmployeeEmployment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $school_id
 * @property int $academic_year_id
 * @property string $role_name
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property int|null $assigned_by
 * @property int|null $ended_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $assigner
 * @property-read \App\Models\Employee $employee
 * @property-read \App\Models\User|null $ender
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereAssignedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereEndedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeRoleAssignment whereUpdatedAt($value)
 */
	class EmployeeRoleAssignment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $checker
 * @property-read \App\Models\ExamType|null $examType
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamDisciplineCheck newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamDisciplineCheck newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamDisciplineCheck query()
 */
	class ExamDisciplineCheck extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_type_id
 * @property int $student_id
 * @property int $requirement_id
 * @property bool $is_met
 * @property int|null $checked_by_user_id
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $checker
 * @property-read \App\Models\ExamType $examType
 * @property-read \App\Models\ExamRequirement $requirement
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereCheckedByUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereExamTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereIsMet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereRequirementId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityCheck whereUpdatedAt($value)
 */
	class ExamEligibilityCheck extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_type_id
 * @property int $student_id
 * @property int $approved_by_user_id
 * @property string $reason
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $type
 * @property string|null $parent_name
 * @property string|null $parent_phone
 * @property \Illuminate\Support\Carbon|null $agreement_date
 * @property bool $from_dispensation true jika perjanjian dibuat setelah ada dispensasi kepsek
 * @property-read \App\Models\User $approver
 * @property-read \App\Models\ExamType $examType
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereAgreementDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereApprovedByUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereExamTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereFromDispensation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereParentName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereParentPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamEligibilityOverride whereUpdatedAt($value)
 */
	class ExamEligibilityOverride extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_type_id
 * @property string $type
 * @property string $description
 * @property int|null $fee_type_id
 * @property int|null $required_month
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamType $examType
 * @property-read \App\Models\FeeType|null $feeType
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereExamTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereFeeTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereRequiredMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamRequirement whereUpdatedAt($value)
 */
	class ExamRequirement extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_type_id
 * @property int|null $student_class_id
 * @property string $day
 * @property \Illuminate\Support\Carbon $date
 * @property string $start_time
 * @property string $end_time
 * @property string $subject_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamType $examType
 * @property-read \App\Models\StudentClass|null $studentClass
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereExamTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereStudentClassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereSubjectName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSchedule whereUpdatedAt($value)
 */
	class ExamSchedule extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $exam_type_id
 * @property int $student_id
 * @property string|null $room_number
 * @property string|null $seat_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ExamType $examType
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereExamTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereRoomNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereSeatNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamSeatAssignment whereUpdatedAt($value)
 */
	class ExamSeatAssignment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $academic_year_id
 * @property int $school_id
 * @property string $name
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property bool $is_active
 * @property string|null $target_grade_levels
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamEligibilityOverride> $eligibilityOverrides
 * @property-read int|null $eligibility_overrides_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamRequirement> $requirements
 * @property-read int|null $requirements_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamSchedule> $schedules
 * @property-read int|null $schedules_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamSeatAssignment> $seatAssignments
 * @property-read int|null $seat_assignments_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereTargetGradeLevels($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ExamType whereUpdatedAt($value)
 */
	class ExamType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $school_id
 * @property int $academic_year_id
 * @property int $student_id
 * @property int $fee_type_id
 * @property \Illuminate\Support\Carbon|null $start_period Untuk SPP, awal periode pembebasan
 * @property \Illuminate\Support\Carbon|null $end_period Untuk SPP, akhir periode pembebasan
 * @property string $responsible_person
 * @property string|null $notes
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $creator
 * @property-read \App\Models\FeeType $feeType
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereEndPeriod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereFeeTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereResponsiblePerson($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereStartPeriod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeExemption whereUpdatedAt($value)
 */
	class FeeExemption extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property float $amount
 * @property string $type
 * @property bool $is_optional
 * @property string $target_grade_level
 * @property string|null $target_statuses
 * @property int|null $due_day
 * @property \Illuminate\Support\Carbon|null $start_billing_date
 * @property int $school_id
 * @property int $academic_year_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bill> $bills
 * @property-read int|null $bills_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \App\Models\School $school
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereDueDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereIsOptional($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereStartBillingDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereTargetGradeLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereTargetStatuses($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FeeType whereUpdatedAt($value)
 */
	class FeeType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 * @property-read \App\Models\Subject|null $subject
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LearningTarget newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LearningTarget newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LearningTarget query()
 */
	class LearningTarget extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $school_id
 * @property int|null $ref_major_id
 * @property int|null $curriculum_id
 * @property string $name
 * @property string|null $short_name
 * @property string|null $code
 * @property bool $is_4years
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentClass> $classes
 * @property-read int|null $classes_count
 * @property-read \App\Models\Curriculum|null $curriculum
 * @property-read string $display_name
 * @property-read \App\Models\RefMajor|null $refMajor
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major forSchool($schoolId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major search($term)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereCurriculumId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereIs4years($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereRefMajorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereShortName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Major whereUpdatedAt($value)
 */
	class Major extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $bill_id
 * @property int $student_id
 * @property int $user_id
 * @property int $school_id
 * @property \Illuminate\Support\Carbon $payment_date
 * @property string $amount_paid
 * @property string $payment_method
 * @property string $receipt_number
 * @property string|null $notes
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Bill $bill
 * @property-read \App\Models\School $school
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment excludeHistorical()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereBillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment wherePaymentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereReceiptNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payment whereUserId($value)
 */
	class Payment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property string|null $registration_number
 * @property bool $detail_completed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Major|null $major
 * @property-read \App\Models\Payment|null $payment
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereDetailCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereRegistrationNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PpdbRegistration whereUpdatedAt($value)
 */
	class PpdbRegistration extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Province whereName($value)
 */
	class Province extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $checker
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PstsDisciplineCheck newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PstsDisciplineCheck newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PstsDisciplineCheck query()
 */
	class PstsDisciplineCheck extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\LearningTarget|null $competency
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $options
 * @property-read int|null $options_count
 * @property-read \App\Models\Subject|null $subject
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question query()
 */
	class Question extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Question|null $question
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption query()
 */
	class QuestionOption extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $curriculum_id
 * @property int|null $skill_program_id
 * @property string|null $level
 * @property string|null $code
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Curriculum|null $curriculum
 * @property-read string $display_name
 * @property-read \App\Models\RefSkillProgram|null $program
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Major> $schoolMajors
 * @property-read int|null $school_majors_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor forLevel(string $levelCode)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor search(?string $term)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereCurriculumId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereSkillProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefMajor whereUpdatedAt($value)
 */
	class RefMajor extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $curriculum_id
 * @property string $code
 * @property string $name
 * @property string|null $level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RefSkillProgram> $programs
 * @property-read int|null $programs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereCurriculumId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillField whereUpdatedAt($value)
 */
	class RefSkillField extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $curriculum_id
 * @property int $skill_field_id
 * @property string $code
 * @property string $name
 * @property string|null $level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\RefSkillField $field
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\RefMajor> $majors
 * @property-read int|null $majors_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram forLevel(string $levelCode)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereCurriculumId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereSkillFieldId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RefSkillProgram whereUpdatedAt($value)
 */
	class RefSkillProgram extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $payment_id
 * @property int $student_id
 * @property string $amount
 * @property string|null $reason
 * @property int $user_id User yang memproses refund
 * @property string $refund_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Payment $payment
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund wherePaymentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereRefundDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Refund whereUserId($value)
 */
	class Refund extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $province_id
 * @property string $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Regency whereProvinceId($value)
 */
	class Regency extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $education_level_id
 * @property string|null $principal_name
 * @property string|null $npsn
 * @property string|null $address_line_1
 * @property string|null $address_line_2
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $admission_info
 * @property string|null $brochure_path
 * @property string|null $logo
 * @property string|null $letterhead_path
 * @property string|null $lat
 * @property string|null $lng
 * @property int|null $geofence_radius_m
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $letterhead_css
 * @property string|null $logo_kiri
 * @property string|null $logo_kanan
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bill> $bills
 * @property-read int|null $bills_count
 * @property-read \App\Models\Curriculum|null $curriculum
 * @property-read \App\Models\EducationLevel $educationLevel
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FeeType> $feeTypes
 * @property-read int|null $fee_types_count
 * @property-read string|null $level_name
 * @property-read string|null $principal_computed_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SchoolIdentityLine> $identityLines
 * @property-read int|null $identity_lines_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Major> $schoolMajors
 * @property-read int|null $school_majors_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentEnrollment> $studentEnrollments
 * @property-read int|null $student_enrollments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereAddressLine1($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereAddressLine2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereAdmissionInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereBrochurePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereEducationLevelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereGeofenceRadiusM($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLetterheadCss($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLetterheadPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLogoKanan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereLogoKiri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School wherePrincipalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|School whereUpdatedAt($value)
 */
	class School extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $school_id
 * @property string $text
 * @property int $sort_order
 * @property bool $is_bold
 * @property int $font_size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereFontSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereIsBold($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolIdentityLine whereUpdatedAt($value)
 */
	class SchoolIdentityLine extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $npsn
 * @property string|null $level
 * @property string|null $district
 * @property string|null $regency
 * @property string|null $province
 * @property string $source
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereDistrict($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereProvince($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereRegency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SchoolReference whereUpdatedAt($value)
 */
	class SchoolReference extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string $nis
 * @property string|null $nisn
 * @property string|null $nik
 * @property string|null $kk_number
 * @property string|null $no_akte
 * @property string $full_name
 * @property string|null $birth_place
 * @property \Illuminate\Support\Carbon|null $birth_date
 * @property string|null $religion
 * @property string|null $gender
 * @property string|null $email
 * @property float|null $lat
 * @property float|null $lng
 * @property string|null $phone_number
 * @property string|null $address
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $postal_code
 * @property string|null $village_id
 * @property string|null $district_id
 * @property string|null $regency_id
 * @property string|null $province_id
 * @property string|null $residence
 * @property string|null $transport_mode
 * @property string|null $birth_order
 * @property string|null $father_name
 * @property string|null $father_nik
 * @property string|null $father_birth_year
 * @property string|null $father_education
 * @property string|null $father_occupation
 * @property string|null $father_income
 * @property string|null $father_phone
 * @property string|null $mother_name
 * @property string|null $mother_nik
 * @property string|null $mother_birth_year
 * @property string|null $mother_education
 * @property string|null $mother_occupation
 * @property string|null $mother_income
 * @property string|null $mother_phone
 * @property string|null $guardian_name
 * @property string|null $guardian_nik
 * @property string|null $guardian_birth_year
 * @property string|null $guardian_education
 * @property string|null $guardian_occupation
 * @property string|null $guardian_income
 * @property string|null $guardian_relation
 * @property string|null $guardian_phone
 * @property bool $parent_address_same_as_student
 * @property string|null $parent_address
 * @property string|null $parent_rt
 * @property string|null $parent_rw
 * @property string|null $parent_village_id
 * @property string|null $parent_district_id
 * @property string|null $parent_regency_id
 * @property string|null $parent_province_id
 * @property string|null $source_school_name
 * @property string|null $source_school_npsn
 * @property int|null $source_school_ref_id
 * @property string|null $no_ijazah
 * @property string|null $path_pas_foto
 * @property string|null $path_akte
 * @property string|null $path_kk
 * @property string|null $path_kelulusan
 * @property string|null $path_ket_sehat
 * @property string|null $path_kip
 * @property string|null $path_sktm
 * @property string|null $path_kis
 * @property string|null $path_bansos
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bill> $bills
 * @property-read int|null $bills_count
 * @property-read \App\Models\StudentEnrollment|null $currentEnrollment
 * @property-read \App\Models\District|null $district
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamEligibilityCheck> $eligibilityChecks
 * @property-read int|null $eligibility_checks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamEligibilityOverride> $eligibilityOverrides
 * @property-read int|null $eligibility_overrides_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentEnrollment> $enrollments
 * @property-read int|null $enrollments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentEnrollment> $enrollmentsAll
 * @property-read int|null $enrollments_all_count
 * @property-read \App\Models\ExamSeatAssignment|null $examSeatAssignment
 * @property-read \App\Models\District|null $parentDistrict
 * @property-read \App\Models\Province|null $parentProvince
 * @property-read \App\Models\Regency|null $parentRegency
 * @property-read \App\Models\Village|null $parentVillage
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payment> $payments
 * @property-read int|null $payments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentPeriodicData> $periodicData
 * @property-read int|null $periodic_data_count
 * @property-read \App\Models\PpdbRegistration|null $ppdbRegistration
 * @property-read \App\Models\Province|null $province
 * @property-read \App\Models\Refund|null $refund
 * @property-read \App\Models\Regency|null $regency
 * @property-read \App\Models\School|null $school
 * @property-read \App\Models\StudentClass|null $studentClass
 * @property-read \App\Models\TestAttempt|null $testAttempt
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TestAttempt> $testAttempts
 * @property-read int|null $test_attempts_count
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\Village|null $village
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereBirthOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereBirthPlace($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherBirthYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherEducation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherIncome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherOccupation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFatherPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereFullName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianBirthYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianEducation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianIncome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianOccupation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereGuardianRelation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereKkNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherBirthYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherEducation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherIncome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherOccupation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereMotherPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereNis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereNoAkte($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereNoIjazah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentAddressSameAsStudent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentProvinceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentRegencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereParentVillageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathAkte($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathBansos($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathKelulusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathKetSehat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathKip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathKis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathKk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathPasFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePathSktm($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereProvinceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereRegencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereReligion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereResidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereSourceSchoolName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereSourceSchoolNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereSourceSchoolRefId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereTransportMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereVillageId($value)
 */
	class Student extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $school_id
 * @property string $recorded_at
 * @property string $lat
 * @property string $lng
 * @property int $distance_m
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\School $school
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereDistanceM($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereLat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereLng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereRecordedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereUpdatedAt($value)
 */
	class StudentAttendance extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $grade_level
 * @property int $school_id
 * @property int $academic_year_id
 * @property int|null $major_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentEnrollment> $enrollments
 * @property-read int|null $enrollments_count
 * @property-read \App\Models\Major|null $major
 * @property-read \App\Models\School $school
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereGradeLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereMajorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentClass whereUpdatedAt($value)
 */
	class StudentClass extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $academic_year_id
 * @property int $class_id
 * @property int $school_id
 * @property string $grade_level
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $is_arrears_exempt
 * @property string|null $arrears_exemption_reason
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Bill> $bills
 * @property-read int|null $bills_count
 * @property-read \App\Models\School $school
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\StudentClass $studentClass
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereArrearsExemptionReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereClassId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereGradeLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereIsArrearsExempt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentEnrollment year($academicYearId = null)
 */
	class StudentEnrollment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $student_id
 * @property int $academic_year_id
 * @property int $semester
 * @property string $fill_date
 * @property int|null $height
 * @property int|null $weight
 * @property int|null $head_circumference
 * @property int|null $siblings_count
 * @property string|null $distance_to_school
 * @property string|null $hobby
 * @property string|null $ambition
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\AcademicYear $academicYear
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereAcademicYearId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereAmbition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereDistanceToSchool($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereFillDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereHeadCircumference($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereHeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereHobby($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereSemester($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereSiblingsCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentPeriodicData whereWeight($value)
 */
	class StudentPeriodicData extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Employee> $employees
 * @property-read int|null $employees_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subject newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subject newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subject query()
 */
	class Subject extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestAttempt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestAttempt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TestAttempt query()
 */
	class TestAttempt extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $school_id
 * @property int|null $employee_id
 * @property int|null $student_id
 * @property-read \App\Models\Employee|null $employee
 * @property-read mixed $role
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\School|null $school
 * @property-read \App\Models\Student|null $student
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereSchoolId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, $guard = null)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $district_id
 * @property string $name
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village whereDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Village whereName($value)
 */
	class Village extends \Eloquent {}
}

