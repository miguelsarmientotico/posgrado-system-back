#!/bin/bash

# Define an array with 10 values
my_array=(\
    "units" \
    "programs" \
    "courses" \
    "processes" \
    "process_units" \
    "operating_plans" \
    "operating_plan_courses" \
    "user_operating_plans" \
    "user_programs" \
    "user_units" \
    "group_courses" \
    "students" \
    "teachers" \
    "group_course_teachers" \
    "program_students" \
)

# Loop through the array and print each value
for item in "${my_array[@]}"; do
  php artisan make:migration create_${item}_table
  sleep 10
done
