<?php
/**
 * Schema bootstrap (for optional SQLite local preview) and idempotent seed helper.
 */

function initializeSqliteSchema(PDO $pdo): void
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS Admin (
            Admin_ID TEXT PRIMARY KEY,
            Name TEXT NOT NULL,
            Username TEXT NOT NULL UNIQUE,
            Password TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS Teacher (
            Teacher_ID TEXT PRIMARY KEY,
            Name TEXT NOT NULL,
            Username TEXT NOT NULL UNIQUE,
            Password TEXT NOT NULL,
            Admin_ID TEXT NULL REFERENCES Admin(Admin_ID) ON DELETE SET NULL ON UPDATE CASCADE
        );

        CREATE TABLE IF NOT EXISTS Student (
            Student_ID TEXT PRIMARY KEY,
            Roll_No TEXT NOT NULL,
            Name TEXT NOT NULL,
            Class TEXT NOT NULL,
            Username TEXT NOT NULL UNIQUE,
            Password TEXT NOT NULL,
            Admin_ID TEXT NULL REFERENCES Admin(Admin_ID) ON DELETE SET NULL ON UPDATE CASCADE,
            UNIQUE (Roll_No, Class)
        );

        CREATE TABLE IF NOT EXISTS Attendance (
            Attendance_ID INTEGER PRIMARY KEY AUTOINCREMENT,
            Student_ID TEXT NOT NULL REFERENCES Student(Student_ID) ON DELETE RESTRICT ON UPDATE CASCADE,
            Teacher_ID TEXT NOT NULL REFERENCES Teacher(Teacher_ID) ON DELETE RESTRICT ON UPDATE CASCADE,
            Date TEXT NOT NULL,
            Status TEXT NOT NULL CHECK (Status IN (\'Present\', \'Absent\')),
            UNIQUE (Student_ID, Date)
        );
    ');
}

function seedDatabase(PDO $pdo): void
{
    $adminCount = (int) $pdo->query('SELECT COUNT(*) FROM Admin')->fetchColumn();
    if ($adminCount > 0) {
        return;
    }

    $adminPass = password_hash('Admin@123', PASSWORD_DEFAULT);
    $teacherPass = password_hash('Teacher@123', PASSWORD_DEFAULT);
    $studentPass = password_hash('Student@123', PASSWORD_DEFAULT);

    $pdo->beginTransaction();
    try {
        $adminStmt = $pdo->prepare(
            'INSERT INTO Admin (Admin_ID, Name, Username, Password) VALUES (?, ?, ?, ?)'
        );
        $adminStmt->execute(['ADM-01', 'Anupam Kakati', 'admin', $adminPass]);

        $teachers = [
            ['TCH-CS-01', 'Dr. Anjana Kakoti Mahanta', 'anjana.mahanta'],
            ['TCH-CS-02', 'Dr. Sanjib Kumar Kalita', 'sanjib.kalita'],
            ['TCH-CS-03', 'Dr. Pranjal Kumar Bora', 'pranjal.bora'],
        ];
        $teacherStmt = $pdo->prepare(
            'INSERT INTO Teacher (Teacher_ID, Name, Username, Password, Admin_ID) VALUES (?, ?, ?, ?, ?)'
        );
        foreach ($teachers as [$id, $name, $user]) {
            $teacherStmt->execute([$id, $name, $user, $teacherPass, 'ADM-01']);
        }

        $students = [
            ['PS-251-811-0011', 'CS-01', 'Abhinav Hazarika', 'M.Sc. CS - Sem 1', 'abhinav.hazarika'],
            ['PS-251-811-0012', 'CS-02', 'Bhargavi Baruah', 'M.Sc. CS - Sem 1', 'bhargavi.baruah'],
            ['PS-251-811-0013', 'CS-03', 'Chiranjib Das', 'M.Sc. CS - Sem 1', 'chiranjib.das'],
            ['PS-251-811-0014', 'CS-04', 'Debashree Kalita', 'M.Sc. CS - Sem 1', 'debashree.kalita'],
            ['PS-251-811-0015', 'CS-05', 'Eshanee Goswami', 'M.Sc. CS - Sem 1', 'eshanee.goswami'],
            ['PS-251-811-0016', 'CS-06', 'Farhan Ahmed', 'M.Sc. CS - Sem 3', 'farhan.ahmed'],
            ['PS-251-811-0017', 'CS-07', 'Gitashree Sarma', 'M.Sc. CS - Sem 3', 'gitashree.sarma'],
            ['PS-251-811-0018', 'CS-08', 'Hrishikesh Borah', 'M.Sc. CS - Sem 3', 'hrishikesh.borah'],
            ['PS-251-811-0019', 'CS-09', 'Jyotirmoy Nath', 'M.Sc. CS - Sem 3', 'jyotirmoy.nath'],
            ['PS-251-811-0020', 'CS-10', 'Kangkanjyoti Deka', 'M.Sc. CS - Sem 3', 'kangkanjyoti.deka'],
        ];
        $studentStmt = $pdo->prepare(
            'INSERT INTO Student (Student_ID, Roll_No, Name, Class, Username, Password, Admin_ID) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($students as [$id, $roll, $name, $class, $user]) {
            $studentStmt->execute([$id, $roll, $name, $class, $user, $studentPass, 'ADM-01']);
        }

        $sampleAttendance = [
            ['PS-251-811-0011', 'TCH-CS-01', '2026-12-14', 'Present'],
            ['PS-251-811-0012', 'TCH-CS-01', '2026-12-14', 'Present'],
            ['PS-251-811-0013', 'TCH-CS-01', '2026-12-14', 'Absent'],
            ['PS-251-811-0014', 'TCH-CS-01', '2026-12-14', 'Present'],
            ['PS-251-811-0015', 'TCH-CS-01', '2026-12-14', 'Present'],
            ['PS-251-811-0016', 'TCH-CS-03', '2026-12-14', 'Present'],
            ['PS-251-811-0017', 'TCH-CS-03', '2026-12-14', 'Present'],
            ['PS-251-811-0018', 'TCH-CS-03', '2026-12-14', 'Absent'],
            ['PS-251-811-0019', 'TCH-CS-03', '2026-12-14', 'Present'],
            ['PS-251-811-0020', 'TCH-CS-03', '2026-12-14', 'Present'],
            ['PS-251-811-0011', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0012', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0013', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0014', 'TCH-CS-02', '2026-12-15', 'Absent'],
            ['PS-251-811-0015', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0016', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0017', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0018', 'TCH-CS-02', '2026-12-15', 'Absent'],
            ['PS-251-811-0019', 'TCH-CS-02', '2026-12-15', 'Present'],
            ['PS-251-811-0020', 'TCH-CS-02', '2026-12-15', 'Absent'],
        ];
        $attStmt = $pdo->prepare(
            'INSERT INTO Attendance (Student_ID, Teacher_ID, Date, Status) VALUES (?, ?, ?, ?)'
        );
        foreach ($sampleAttendance as $row) {
            $attStmt->execute($row);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
