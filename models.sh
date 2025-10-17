#!/bin/bash

# Define an array with 10 values
my_array=(\
    "Course"\
    "GroupCourse"\
    "GroupCourseTeacher"\
    "OperatingPlan"\
    "OperatingPlanCourse"\
    "Process"\
    "ProcessUnit"\
    "Program"\
    "ProgramStudent"\
    "Student"\
    "Teacher"\
    "Unit"\
    "UserOperatingPlan"\
    "UserProgram"\
    "UserUnit"\
    #"OperatingPlanFirstTemplate"\
    #"OperatingPlanSecondTemplate"\
)

# Loop through the array and print each value
for item in "${my_array[@]}"; do
  php artisan make:model $item -c
done
