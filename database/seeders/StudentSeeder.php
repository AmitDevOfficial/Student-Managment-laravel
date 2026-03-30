<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for($i=0; $i<=50; $i++){

            $filename = "default.png";

            $student = new Student;

            $student->stu_id = mt_rand(1111, 9999);
            $student->firstName = $faker->firstName;
            $student->lastName = $faker->lastName;
            $student->email = $faker->email;
            $student->password = bcrypt("123");
            $student->phone = $faker->phoneNumber;
            $student->gender = $faker->randomElement(['M', 'F']);
            $student->department = $faker->randomElement(['PHP', 'JAVA', '.NET']);
            $student->image = $filename;
            $student->status = 1;
            $student->isAdmin = 0;

            $student->save();

        }
    }
}
