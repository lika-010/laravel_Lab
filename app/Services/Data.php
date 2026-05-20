<?php

namespace App\Services;

class Data{
    public static array $students =[
        [
            'id' => 1,
            'name' => 'Sok pisey',
            'gender' => 'female',
            'email' => 'sokpisey@example.com',
            'phone' => '012 345 678',
            'class' => 'Laravel A1',
            'status' => 'Active',

        ],
        [
            'id' => 2,
            'name' => 'John Doe',
            'gender' => 'male',
            'email' => 'johndoe@example.com',
            'phone' => '012 345 679',
            'class' => 'Laravel A1',
            'status' => 'Active',
        ],
        [
            'id' => 3,
            'name' => 'Jane Smith',
            'gender' => 'female',
            'email' => 'janesmith@example.com',
            'phone' => '012 345 680',
            'class' => 'Laravel A1',
            'status' => 'Active',
        ],
        [
            'id' => 4,
            'name' => 'Bob Johnson',
            'gender' => 'male',
            'email' => 'bobjohnson@example.com',
            'phone' => '012 345 681',
            'class' => 'Laravel A1',
            'status' => 'Active',
        ],
        [
            'id' => 5,
            'name' => 'Chan Leakhena',
            'gender' => 'Female',
            'email' => 'chan.leakhena@rupp.edu.kh',
            'phone' => '090 233 322',
            'class' => 'Laravel C',
            'status' => 'Active',

        ],
    ];

    public static array $genders=[
        ['id' => 1, 'name' => 'Male'],
        ['id' => 2, 'name' => 'Female'],

    ];

    public static function students(): array{
        return self::$students;
    }

    public static function gender(): array{
        return self::$genders;
    }

    public static function findStudent(int $id): ?array{
        return collect(self::$students)->firstWhere('id', $id);
    }
}