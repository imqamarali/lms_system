<?php

/**
 * Generate 500 Pakistani Student Records for Import Testing
 */

// Pakistani First Names
$maleFirstNames = ['Ahmed', 'Muhammad', 'Ali', 'Hassan', 'Hussain', 'Omar', 'Usman', 'Bilal', 'Ibrahim', 'Hamza', 'Imran', 'Tariq', 'Kamran', 'Adnan', 'Asad', 'Faisal', 'Rashid', 'Zahid', 'Tahir', 'Junaid', 'Arslan', 'Zubair', 'Khalid', 'Saad', 'Waleed', 'Abdullah', 'Hamid', 'Naveed', 'Shahid', 'Rasheed'];

$femaleFirstNames = ['Fatima', 'Aisha', 'Zainab', 'Maryam', 'Sara', 'Amna', 'Ayesha', 'Hira', 'Sana', 'Rabia', 'Nida', 'Saba', 'Hina', 'Noor', 'Aliya', 'Maha', 'Laiba', 'Areeba', 'Bushra', 'Farah', 'Samina', 'Rubina', 'Shaista', 'Nadia', 'Uzma', 'Saima', 'Asma', 'Shazia', 'Raheela', 'Fouzia'];

$lastNames = ['Khan', 'Ali', 'Ahmed', 'Malik', 'Hussain', 'Siddiqui', 'Rauf', 'Rehman', 'Yousaf', 'Rasheed', 'Hassan', 'Nawaz', 'Iqbal', 'Tariq', 'Azam', 'Raza', 'Akram', 'Ashraf', 'Karim', 'Haider', 'Shah', 'Mirza', 'Chaudhry', 'Butt', 'Sheikh', 'Baig', 'Zaheer', 'Jamil', 'Farooq', 'Mahmood'];

// Pakistani Cities
$cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala', 'Hyderabad', 'Abbottabad', 'Mardan', 'Sargodha', 'Bahawalpur'];

$areas = ['DHA', 'Gulberg', 'Model Town', 'Bahria Town', 'Johar Town', 'Cantt', 'PECHS', 'Clifton', 'Garden Town', 'Shadman'];

// Occupations
$occupations = ['Engineer', 'Doctor', 'Teacher', 'Businessman', 'Banker', 'Lawyer', 'Accountant', 'Manager', 'Government Officer', 'Pilot', 'Architect', 'Professor', 'Contractor', 'Shop Owner', 'IT Professional'];

// Blood Groups
$bloodGroups = [1, 2, 3, 4]; // IDs for A+, B+, O+, AB+

// Schools
$schools = ['Green Valley School', 'City School', 'Beaconhouse School', 'LGS', 'Roots School', 'Army Public School', 'Aitchison College', 'St. Patricks School', 'Garrison Academy', 'Oxford School', 'Grammar School', 'Foundation School', 'Divisional Public School'];

// Banks
$banks = ['Habib Bank Limited', 'United Bank Limited', 'MCB Bank', 'Allied Bank', 'Bank Alfalah', 'Faysal Bank', 'Meezan Bank', 'Standard Chartered', 'JS Bank', 'Silk Bank', 'Askari Bank', 'Summit Bank'];

// Medical conditions
$medicalConditions = ['None', 'None', 'None', 'Asthma', 'Allergies to pollen', 'Migraine', 'None', 'None', 'Diabetes', 'None'];

// Generate CSV
$csv = [];

// Headers
$headers = [
    'first_name',
    'last_name',
    'admission_no',
    'roll_no',
    'class_id',
    'section_id',
    'gender',
    'dob',
    'religion',
    'caste',
    'blood_group_id',
    'category_id',
    'mobile_number',
    'email',
    'admission_date',
    'height',
    'weight',
    'measurement_date',
    'medical_history',
    'father_name',
    'father_phone',
    'father_occupation',
    'mother_name',
    'mother_phone',
    'mother_occupation',
    'guardian_name',
    'guardian_phone',
    'guardian_email',
    'guardian_address',
    'guardian_occupation',
    'guardian_is',
    'guardian_relation',
    'previous_school',
    'national_id_number',
    'bank_account_number',
    'bank_name',
    'ifsc_code',
    'additional_note'
];

$csv[] = $headers;

// Generate 500 records
for ($i = 1; $i <= 500; $i++) {
    $gender = ($i % 2 == 0) ? 'Female' : 'Male';
    $firstName = $gender == 'Male' ? $maleFirstNames[array_rand($maleFirstNames)] : $femaleFirstNames[array_rand($femaleFirstNames)];
    $lastName = $lastNames[array_rand($lastNames)];

    // Calculate class and section based on student number
    $classId = (($i - 1) % 10) + 1; // Classes 1-10
    $sectionId = (($i - 1) % 4) + 1; // Sections 1-4 (A, B, C, D)
    $rollNo = (($i - 1) % 50) + 1; // Roll numbers 1-50 per section

    // Random birth year between 2008-2015
    $birthYear = 2008 + ($i % 8);
    $birthMonth = str_pad((($i % 12) + 1), 2, '0', STR_PAD_LEFT);
    $birthDay = str_pad((($i % 28) + 1), 2, '0', STR_PAD_LEFT);
    $dob = "$birthYear-$birthMonth-$birthDay";

    // Generate phone numbers
    $mobileNumber = '0300' . str_pad($i * 1234 % 10000000, 7, '0', STR_PAD_LEFT);
    $fatherPhone = '0301' . str_pad($i * 5678 % 10000000, 7, '0', STR_PAD_LEFT);
    $motherPhone = '0302' . str_pad($i * 9012 % 10000000, 7, '0', STR_PAD_LEFT);

    // Generate names
    $fatherFirstName = $maleFirstNames[($i * 3) % count($maleFirstNames)];
    $motherFirstName = $femaleFirstNames[($i * 5) % count($femaleFirstNames)];

    // City and area
    $city = $cities[$i % count($cities)];
    $area = $areas[$i % count($areas)];
    $houseNo = 100 + ($i % 900);
    $streetNo = 1 + ($i % 20);

    // Measurements
    $height = 135 + ($i % 30); // 135-165 cm
    $weight = 30 + ($i % 25); // 30-55 kg

    // Admission number
    $admissionNo = '2024' . str_pad($i, 4, '0', STR_PAD_LEFT);

    // Email
    $email = strtolower($firstName . '.' . $lastName . $i . '@example.com');
    $fatherEmail = strtolower($fatherFirstName . '.' . $lastName . '@example.com');

    // Address
    $address = "House $houseNo Street $streetNo $area $city";

    // CNIC (Pakistan National ID)
    $cnicPart1 = str_pad($i % 99999, 5, '0', STR_PAD_LEFT);
    $cnicPart2 = str_pad(($i * 7) % 9999999, 7, '0', STR_PAD_LEFT);
    $cnic = "42$cnicPart1-$cnicPart2-" . (($i % 9) + 1);

    // Bank account
    $bankAccount = str_pad($i * 12345 % 10000000000000, 13, '0', STR_PAD_LEFT);

    $row = [
        $firstName,
        $lastName,
        $admissionNo,
        $rollNo,
        $classId,
        $sectionId,
        $gender,
        $dob,
        'Islam',
        'General',
        $bloodGroups[$i % count($bloodGroups)],
        1, // category_id
        $mobileNumber,
        $email,
        '2024-01-01', // admission_date
        $height,
        $weight,
        '2024-01-01', // measurement_date
        $medicalConditions[$i % count($medicalConditions)],
        "$fatherFirstName $lastName",
        $fatherPhone,
        $occupations[$i % count($occupations)],
        "$motherFirstName $lastName",
        $motherPhone,
        $occupations[($i + 5) % count($occupations)],
        "$fatherFirstName $lastName", // guardian_name
        $fatherPhone, // guardian_phone
        $fatherEmail,
        $address,
        $occupations[$i % count($occupations)], // guardian_occupation
        'Father',
        'Father',
        $schools[$i % count($schools)],
        $cnic,
        $bankAccount,
        $banks[$i % count($banks)],
        'BANK' . str_pad($i, 7, '0', STR_PAD_LEFT),
        'Admitted from ' . $schools[($i + 3) % count($schools)]
    ];

    $csv[] = $row;
}

// Write to file
$fp = fopen(__DIR__ . '/sample_500_pakistani_students.csv', 'w');

foreach ($csv as $row) {
    fputcsv($fp, $row);
}

fclose($fp);

echo "✅ CSV file created successfully!\n";
echo "📊 Total records: 500 students\n";
echo "📁 Location: views/imports/sample_500_pakistani_students.csv\n";
echo "💾 File size: " . number_format(filesize(__DIR__ . '/sample_500_pakistani_students.csv')) . " bytes\n";
