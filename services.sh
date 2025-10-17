#!/bin/bash

# Define an array with 10 values
my_array=(\
    "CourseService" \
    "GroupCourseService" \
    "GroupCourseTeacherService" \
    "OperatingPlanService" \
    "OperatingPlanCourseService" \
    "ProcessService" \
    "ProcessUnitService" \
    "ProgramService" \
    "ProgramStudentService" \
    "StudentService" \
    "TeacherService" \
    "UnitService" \
    "UserOperatingPlanService" \
    "UserProgramService" \
    "UserUnitService" \
    "OperatingPlanFirstTemplateService" \
    "OperatingPlanSecondTemplateService" \
)

# Loop through the array and print each value
for item in "${my_array[@]}"; do
  cp ./app/Services/BaseService.php.txt ./app/Services/$item.php
  sed -i "s/BaseService/${item}/g" ./app/Services/$item.php
done
