<?php

declare(strict_types=1);

use App\Core\Database;
use App\Repositories\SchoolRepository;

require dirname(__DIR__) . '/app/Core/helpers.php';
spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $relative = str_replace('\\', '/', substr($class, 4));
        $file = dirname(__DIR__) . '/app/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

$action = strtolower((string) ($argv[1] ?? 'seed'));

try {
    $pdo = Database::connection();
    $school = (new SchoolRepository($pdo))->findDefault();
    if ($school === null) {
        fwrite(STDERR, "No default school found. Run php database/seed.php first.\n");
        exit(1);
    }
    $schoolId = (int) $school['id'];

    if ($action === 'clear' || $action === 'remove') {
        $enqDeleted = $pdo->prepare('DELETE FROM admission_enquiries WHERE school_id = :school_id AND is_demo = 1');
        $enqDeleted->execute(['school_id' => $schoolId]);
        $appDeleted = $pdo->prepare('DELETE FROM job_applications WHERE school_id = :school_id AND is_demo = 1');
        $appDeleted->execute(['school_id' => $schoolId]);

        echo sprintf(
            "Removed demo data: %d enquiries, %d job applications.\n",
            $enqDeleted->rowCount(),
            $appDeleted->rowCount()
        );
        exit(0);
    }

    if ($action !== 'seed') {
        fwrite(STDERR, "Usage: php database/demo.php [seed|clear]\n");
        exit(1);
    }

    $existingDemo = (int) $pdo->query("SELECT COUNT(*) FROM admission_enquiries WHERE school_id = {$schoolId} AND is_demo = 1")->fetchColumn();
    if ($existingDemo > 0) {
        echo "Demo data already present ({$existingDemo} enquiries). Run 'php database/demo.php clear' first to reset.\n";
        exit(0);
    }

    $demoEnquiries = [
        // Month -5
        ['Demo – Aarav S', 'Senthil Kumar', '+91 98422 11001', 'LKG', 'Erode', 'enrolled', '-5 months -12 days'],
        ['Demo – Diya M', 'Murugan R', '+91 98422 11002', 'III', 'Nambiyur', 'enrolled', '-5 months -4 days'],
        // Month -4
        ['Demo – Kavin P', 'Prakash V', '+91 98422 11003', 'Pre Kg', 'Gobichettipalayam', 'enrolled', '-4 months -18 days'],
        ['Demo – Nithya K', 'Karthik N', '+91 98422 11004', 'VI', 'Kurumandur', 'contacted', '-4 months -9 days'],
        ['Demo – Pranav T', 'Thirumalai S', '+91 98422 11005', 'XI', 'Erode', 'enrolled', '-4 months -2 days'],
        // Month -3
        ['Demo – Harini V', 'Velusamy M', '+91 98422 11006', 'UKG', 'Nambiyur', 'enrolled', '-3 months -20 days'],
        ['Demo – Roshan B', 'Balaji K', '+91 98422 11007', 'IV', 'Sathyamangalam', 'enrolled', '-3 months -11 days'],
        ['Demo – Tanvi R', 'Ramesh G', '+91 98422 11008', 'VIII', 'Erode', 'archived', '-3 months -3 days'],
        // Month -2
        ['Demo – Sanjay A', 'Arjun P', '+91 98422 11009', 'I', 'Kurumandur', 'enrolled', '-2 months -22 days'],
        ['Demo – Meera D', 'Dhanapal S', '+91 98422 11010', 'IX', 'Nambiyur', 'contacted', '-2 months -14 days'],
        ['Demo – Vikram L', 'Loganathan R', '+91 98422 11011', 'XI', 'Erode', 'enrolled', '-2 months -7 days'],
        ['Demo – Ananya J', 'Jaganathan M', '+91 98422 11012', 'LKG', 'Gobichettipalayam', 'enrolled', '-2 months -1 days'],
        // Month -1
        ['Demo – Ishaan K', 'Kumarasamy V', '+91 98422 11013', 'II', 'Nambiyur', 'enrolled', '-1 months -24 days'],
        ['Demo – Sahana N', 'Natarajan P', '+91 98422 11014', 'VII', 'Erode', 'contacted', '-1 months -16 days'],
        ['Demo – Mithun R', 'Rajendran K', '+91 98422 11015', 'Pre Kg', 'Kurumandur', 'enrolled', '-1 months -10 days'],
        ['Demo – Keerthana S', 'Subramanian T', '+91 98422 11016', 'XII', 'Erode', 'enrolled', '-1 months -5 days'],
        ['Demo – Siddharth M', 'Manickam R', '+91 98422 11017', 'V', 'Nambiyur', 'contacted', '-1 months -2 days'],
        // Current month
        ['Demo – Varun G', 'Ganesan P', '+91 98422 11018', 'LKG', 'Erode', 'new', '-12 days'],
        ['Demo –Yazhini K', 'Krishnan S', '+91 98422 11019', 'VI', 'Nambiyur', 'new', '-9 days'],
        ['Demo – Adithya B', 'Boopathi R', '+91 98422 11020', 'XI', 'Gobichettipalayam', 'enrolled', '-7 days'],
        ['Demo – Vaishnavi M', 'Mohanraj V', '+91 98422 11021', 'III', 'Kurumandur', 'contacted', '-5 days'],
        ['Demo – Darshan P', 'Palanisamy K', '+91 98422 11022', 'UKG', 'Erode', 'new', '-3 days'],
        ['Demo – Shruti R', 'Ravichandran M', '+91 98422 11023', 'IX', 'Nambiyur', 'new', '-1 days'],
        ['Demo – Karthikeyan S', 'Selvaraj N', '+91 98422 11024', 'I', 'Erode', 'enrolled', 'now'],
    ];

    $enqStmt = $pdo->prepare(
        'INSERT INTO admission_enquiries (school_id, student_name, father_name, phone, grade, address, status, notes, is_demo, created_at)
         VALUES (:school_id, :student_name, :father_name, :phone, :grade, :address, :status, :notes, 1, :created_at)'
    );

    foreach ($demoEnquiries as [$student, $father, $phone, $grade, $addr, $status, $offset]) {
        $enqStmt->execute([
            'school_id' => $schoolId,
            'student_name' => str_replace('–Yazhini', '– Yazhini', $student),
            'father_name' => $father,
            'phone' => $phone,
            'grade' => $grade,
            'address' => $addr . ', Erode District, Tamil Nadu',
            'status' => $status,
            'notes' => '[DEMO] Sample admission enquiry',
            'created_at' => date('Y-m-d H:i:s', strtotime($offset)),
        ]);
    }

    $demoApps = [
        ['Demo – Priya Dharshini', 'priya.demo@example.com', '+91 98422 22001', 'new', '-5 months -10 days'],
        ['Demo – Arvind Kumar', 'arvind.demo@example.com', '+91 98422 22002', 'shortlisted', '-4 months -14 days'],
        ['Demo – Deepika S', 'deepika.demo@example.com', '+91 98422 22003', 'hired', '-3 months -15 days'],
        ['Demo – Vigneshwaran R', 'vignesh.demo@example.com', '+91 98422 22004', 'interviewed', '-3 months -5 days'],
        ['Demo – Janani M', 'janani.demo@example.com', '+91 98422 22005', 'shortlisted', '-2 months -12 days'],
        ['Demo – Sureshkumar P', 'suresh.demo@example.com', '+91 98422 22006', 'new', '-1 months -18 days'],
        ['Demo – Mahalakshmi V', 'maha.demo@example.com', '+91 98422 22007', 'interviewed', '-1 months -6 days'],
        ['Demo – Gokulnath T', 'gokul.demo@example.com', '+91 98422 22008', 'new', '-8 days'],
        ['Demo – Nivedha K', 'nivedha.demo@example.com', '+91 98422 22009', 'shortlisted', '-4 days'],
        ['Demo – Prakashraj B', 'prakash.demo@example.com', '+91 98422 22010', 'new', '-1 days'],
    ];

    $appStmt = $pdo->prepare(
        'INSERT INTO job_applications (school_id, name, email, phone, city, state, status, notes, is_demo, created_at)
         VALUES (:school_id, :name, :email, :phone, :city, :state, :status, :notes, 1, :created_at)'
    );

    foreach ($demoApps as [$name, $email, $phone, $status, $offset]) {
        $appStmt->execute([
            'school_id' => $schoolId,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'city' => 'Erode',
            'state' => 'Tamil Nadu',
            'status' => $status,
            'notes' => '[DEMO] Sample job application',
            'created_at' => date('Y-m-d H:i:s', strtotime($offset)),
        ]);
    }

    echo sprintf(
        "Seeded demo data for %s: %d enquiries, %d job applications. Remove anytime with: php database/demo.php clear\n",
        $school['short_name'],
        count($demoEnquiries),
        count($demoApps)
    );
} catch (Throwable $e) {
    fwrite(STDERR, 'Demo script failed: ' . $e->getMessage() . "\n");
    exit(1);
}
