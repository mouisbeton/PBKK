/*
  Hands-On Lab 1: Database Student Registration dengan SQL Server
  Script dapat dijalankan ulang tanpa membuat data ganda.
*/

IF DB_ID(N'StudentRegistrationDB') IS NULL
    CREATE DATABASE StudentRegistrationDB;
GO

USE StudentRegistrationDB;
GO

SELECT DB_NAME() AS CurrentDatabase;
GO

/* LAB 11: Tabel Programs */
IF OBJECT_ID(N'dbo.Programs', N'U') IS NULL
BEGIN
    CREATE TABLE Programs
    (
        ProgramId INT IDENTITY(1,1)
            CONSTRAINT PK_Programs PRIMARY KEY,
        ProgramCode VARCHAR(20) NOT NULL
            CONSTRAINT UQ_Programs_ProgramCode UNIQUE,
        ProgramName VARCHAR(100) NOT NULL,
        IsActive BIT NOT NULL
            CONSTRAINT DF_Programs_IsActive DEFAULT 1,
        CreatedAt DATETIME2 NOT NULL
            CONSTRAINT DF_Programs_CreatedAt DEFAULT SYSDATETIME()
    );
END
GO

/* LAB 12: Data program studi */
INSERT INTO Programs (ProgramCode, ProgramName)
SELECT v.ProgramCode, v.ProgramName
FROM (VALUES
    ('TI', 'Teknik Informatika'),
    ('SI', 'Sistem Informasi'),
    ('MNJ', 'Manajemen'),
    ('TE', 'Teknik Elektro'),
    ('DKV', 'Desain Komunikasi Visual')
) AS v (ProgramCode, ProgramName)
WHERE NOT EXISTS (SELECT 1 FROM Programs p WHERE p.ProgramCode = v.ProgramCode);
GO

/* LAB 13 */
SELECT * FROM Programs;
GO

/* LAB 14: Tabel Students dengan relasi ke Programs */
IF OBJECT_ID(N'dbo.Students', N'U') IS NULL
BEGIN
    CREATE TABLE Students
    (
        StudentId INT IDENTITY(1,1)
            CONSTRAINT PK_Students PRIMARY KEY,
        NIM VARCHAR(20) NOT NULL
            CONSTRAINT UQ_Students_NIM UNIQUE,
        Name VARCHAR(100) NOT NULL,
        ProgramId INT NOT NULL,
        BirthDate DATE NULL,
        Address VARCHAR(250) NULL,
        PhoneNumber VARCHAR(20) NULL,
        CreatedAt DATETIME2 NOT NULL
            CONSTRAINT DF_Students_CreatedAt DEFAULT SYSDATETIME(),
        UpdatedAt DATETIME2 NULL,
        CONSTRAINT FK_Students_Programs
            FOREIGN KEY (ProgramId)
            REFERENCES Programs(ProgramId)
    );
END
GO

/* LAB 16: Data mahasiswa awal. ProgramId dicari dari ProgramCode. */
INSERT INTO Students (NIM, Name, ProgramId, BirthDate, Address, PhoneNumber)
SELECT v.NIM, v.Name, p.ProgramId, v.BirthDate, v.Address, v.PhoneNumber
FROM (VALUES
    ('20231001', 'Ahmad Rizki', 'TI', CAST('2003-03-12' AS DATE), 'Jl. Merdeka No. 123, Surabaya', '081234567890'),
    ('20231002', 'Siti Aisyah', 'SI', CAST('2004-07-21' AS DATE), 'Jl. Diponegoro No. 45, Surabaya', '082233445566'),
    ('20231003', 'Budi Santoso', 'TI', CAST('2003-11-05' AS DATE), 'Jl. Ahmad Yani No. 10, Surabaya', '081355667788'),
    ('20231004', 'Citra Lestari', 'MNJ', CAST('2004-01-18' AS DATE), 'Jl. Darmo No. 20, Surabaya', '089900112233'),
    ('20231005', 'Dimas Prayoga', 'TE', CAST('2003-09-27' AS DATE), 'Jl. Raya ITS, Surabaya', '081288776655')
) AS v (NIM, Name, ProgramCode, BirthDate, Address, PhoneNumber)
INNER JOIN Programs p ON p.ProgramCode = v.ProgramCode
WHERE NOT EXISTS (SELECT 1 FROM Students s WHERE s.NIM = v.NIM);
GO

/* LAB 17 */
SELECT * FROM Students;
GO

/* LAB 18: Menggabungkan dua tabel */
SELECT
    s.StudentId,
    s.NIM,
    s.Name,
    p.ProgramCode,
    p.ProgramName,
    s.BirthDate,
    s.PhoneNumber
FROM Students s
INNER JOIN Programs p ON s.ProgramId = p.ProgramId;
GO

/* LAB 19: ProgramId 99 tidak ada, sehingga harus ditolak FOREIGN KEY. */
BEGIN TRY
    INSERT INTO Students (NIM, Name, ProgramId)
    VALUES ('20231099', 'Test Student', 99);
    PRINT 'GAGAL: data dengan ProgramId 99 ternyata diterima.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak sesuai harapan (FOREIGN KEY): ' + ERROR_MESSAGE();
END CATCH;
GO

/* LAB 20: NIM 20231001 sudah ada, sehingga harus ditolak UNIQUE. */
BEGIN TRY
    INSERT INTO Students (NIM, Name, ProgramId)
    VALUES ('20231001', 'Mahasiswa Duplikat', 1);
    PRINT 'GAGAL: NIM duplikat ternyata diterima.';
END TRY
BEGIN CATCH
    PRINT 'Ditolak sesuai harapan (UNIQUE): ' + ERROR_MESSAGE();
END CATCH;
GO

/* LAB 24: Query challenge */
-- Challenge 1: seluruh mahasiswa
SELECT * FROM Students;

-- Challenge 2: mahasiswa Teknik Informatika
SELECT s.NIM, s.Name, p.ProgramName
FROM Students s
INNER JOIN Programs p ON s.ProgramId = p.ProgramId
WHERE p.ProgramCode = 'TI';

-- Challenge 3: jumlah mahasiswa
SELECT COUNT(*) AS TotalMahasiswa FROM Students;

-- Challenge 4: jumlah mahasiswa per program studi
SELECT p.ProgramName, COUNT(s.StudentId) AS JumlahMahasiswa
FROM Programs p
LEFT JOIN Students s ON p.ProgramId = s.ProgramId
GROUP BY p.ProgramId, p.ProgramName;
GO

/* Mini Assignment: satu mahasiswa TI, SI, dan TE */
INSERT INTO Students (NIM, Name, ProgramId, BirthDate, Address, PhoneNumber)
SELECT v.NIM, v.Name, p.ProgramId, v.BirthDate, v.Address, v.PhoneNumber
FROM (VALUES
    ('20231006', 'Raka Aditya', 'TI', CAST('2004-02-14' AS DATE), 'Jl. Kertajaya No. 8, Surabaya', '081377889900'),
    ('20231007', 'Nadia Puspita', 'SI', CAST('2004-05-09' AS DATE), 'Jl. Gubeng No. 31, Surabaya', '085611223344'),
    ('20231008', 'Yoga Pranata', 'TE', CAST('2003-12-01' AS DATE), 'Jl. Mulyosari No. 17, Surabaya', '087755443322')
) AS v (NIM, Name, ProgramCode, BirthDate, Address, PhoneNumber)
INNER JOIN Programs p ON p.ProgramCode = v.ProgramCode
WHERE NOT EXISTS (SELECT 1 FROM Students s WHERE s.NIM = v.NIM);
GO

SELECT
    s.NIM,
    s.Name,
    p.ProgramName,
    s.BirthDate,
    s.PhoneNumber
FROM Students s
INNER JOIN Programs p ON s.ProgramId = p.ProgramId
ORDER BY s.Name;
GO
