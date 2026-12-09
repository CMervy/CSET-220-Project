<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\DailyActivity;
use App\Models\Employee;
use App\Models\Patient;
use App\Models\Role;
use App\Models\Roster;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::now('America/New_York');

        $roles = [];
        $levels = ['Admin' => 1, 'Supervisor' => 2, 'Doctor' => 3, 'Caregiver' => 4, 'Patient' => 5, 'Family' => 6];
        foreach ($levels as $name => $level) {
            $roles[$name] = Role::create(['name' => $name, 'access_level' => $level]);
        }

        $makeUser = function (string $role, string $first, string $last, bool $approved = true, ?string $email = null, string $password = 'password') use ($roles) {
            return User::create([
                'role_id' => $roles[$role]->role_id,
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email ?? strtolower($first . '.' . $last) . '@example.com',
                'phone' => '717-555-0100',
                'password' => $password,
                'date_of_birth' => '1980-01-01',
                'is_approved' => $approved,
            ]);
        };

        $makeEmployee = function (string $role, string $first, string $last, int $salary, ?string $email = null, string $password = 'password') use ($makeUser) {
            return Employee::create([
                'user_id' => $makeUser($role, $first, $last, true, $email, $password)->user_id,
                'salary' => $salary,
            ]);
        };

        $makeEmployee('Admin', 'Admin', 'User', 90000, 'admin@admin.com', 'administrator');
        $supervisor = $makeEmployee('Supervisor', 'Mark', 'Davis', 65000);
        $drDoe = $makeEmployee('Doctor', 'Jane', 'Doe', 150000, 'drjanedoe@dr.com', 'imadoctor');
        $drLee = $makeEmployee('Doctor', 'Sara', 'Lee', 148000);
        $anna = $makeEmployee('Caregiver', 'Anna', 'Lopez', 42000);
        $james = $makeEmployee('Caregiver', 'James', 'Carter', 41000);
        $maria = $makeEmployee('Caregiver', 'Maria', 'Gomez', 43000);
        $priya = $makeEmployee('Caregiver', 'Priya', 'Shah', 42500);

        $makePatient = function (string $first, string $last, int $group, string $code, bool $approved = true) use ($makeUser, $today) {
            return Patient::create([
                'user_id' => $makeUser('Patient', $first, $last, $approved)->user_id,
                'family_code' => $code,
                'emergency_contact_name' => 'Family of ' . $last,
                'emergency_contact_phone' => '717-555-0199',
                'emergency_contact_relation' => 'Relative',
                'group' => $group,
                'admission_date' => $today->copy()->subDays(30)->toDateString(),
            ]);
        };

        $john = $makePatient('John', 'Smith', 1, 'SMITH01');
        $ruth = $makePatient('Ruth', 'Miller', 2, 'MILLER02');
        $makePatient('Walter', 'Jones', 3, 'JONES03');
        $makePatient('Eleanor', 'Grant', 1, 'GRANT04', false);

        $makeUser('Family', 'Mary', 'Smith');

        $rosters = [
            -1 => [$supervisor, $drDoe, [$anna, $james, $maria, $priya]],
            0 => [$supervisor, $drDoe, [$anna, $james, $maria, $priya]],
            1 => [$supervisor, $drLee, [$james, $anna, $priya, $maria]],
            2 => [$supervisor, $drLee, [$maria, $priya, $anna, $james]],
        ];

        foreach ($rosters as $offset => [$sup, $doctor, $caregivers]) {
            Roster::create([
                'date' => $today->copy()->addDays($offset)->toDateString(),
                'supervisor_id' => $sup->emp_id,
                'doctor_id' => $doctor->emp_id,
                'caregiver1_id' => $caregivers[0]->emp_id,
                'caregiver2_id' => $caregivers[1]->emp_id,
                'caregiver3_id' => $caregivers[2]->emp_id,
                'caregiver4_id' => $caregivers[3]->emp_id,
            ]);
        }

        Appointment::create([
            'patient_id' => $john->patient_id,
            'doctor_id' => $drDoe->emp_id,
            'appointment_date' => $today->copy()->subDay()->toDateString(),
            'is_completed' => false,
        ]);
        Appointment::create([
            'patient_id' => $john->patient_id,
            'doctor_id' => $drDoe->emp_id,
            'appointment_date' => $today->toDateString(),
            'is_completed' => false,
        ]);
        Appointment::create([
            'patient_id' => $ruth->patient_id,
            'doctor_id' => $drLee->emp_id,
            'appointment_date' => $today->copy()->addDay()->toDateString(),
            'is_completed' => false,
        ]);

        DailyActivity::create([
            'patient_id' => $john->patient_id,
            'caregiver_id' => $anna->emp_id,
            'activity_date' => $today->copy()->subDay()->toDateString(),
            'morning_med' => true,
            'breakfast' => true,
            'lunch' => true,
        ]);
        DailyActivity::create([
            'patient_id' => $john->patient_id,
            'caregiver_id' => $anna->emp_id,
            'activity_date' => $today->toDateString(),
            'morning_med' => true,
            'breakfast' => true,
        ]);
        DailyActivity::create([
            'patient_id' => $ruth->patient_id,
            'caregiver_id' => $james->emp_id,
            'activity_date' => $today->toDateString(),
            'morning_med' => true,
            'afternoon_med' => true,
            'night_med' => true,
            'breakfast' => true,
            'lunch' => true,
            'dinner' => true,
        ]);
    }
}