#!/bin/bash

# Define an array with 10 values
my_array=(\
    "CourseData" \
    "GroupCourseData" \
    "GroupCourseTeacherData" \
    "OperatingPlanData" \
    "OperatingPlanCourseData" \
    "ProcessData" \
    "ProcessUnitData" \
    "ProgramData" \
    "ProgramStudentData" \
    "StudentData" \
    "TeacherData" \
    "UnitData" \
    "UserOperatingPlanData" \
    "UserProgramData" \
    "UserUnitData" \
    "OperatingPlanFirstTemplateData" \
    "OperatingPlanSecondTemplateData" \
)

# Loop through the array and print each value
for item in "${my_array[@]}"; do
  cp ./app/Http/Data/BaseData.php.txt ./app/Http/Data/$item.php
  sed -i "s/BaseData/${item}/g" ./app/Http/Data/$item.php
done
