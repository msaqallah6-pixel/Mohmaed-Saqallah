<?php

Student::updateOrCreate(
    ['email' => $s['email'] ?? ''],
    [
        'name' => $s['name'] ?? '',
        'course' => $s['course'] ?? '',
    ]
);
{
    //
}
