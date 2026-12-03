using Npgsql;
using NpgsqlTypes;
using StudentRegistrationWpf.Models;

namespace StudentRegistrationWpf.Data;

public sealed class StudentRepository
{
    private readonly DatabaseHelper _db;

    public StudentRepository(DatabaseHelper db)
    {
        _db = db;
    }

    public async Task<List<Student>> GetAllAsync(
        string? searchKeyword = null,
        string? majorFilter = null,
        string? statusFilter = null,
        CancellationToken cancellationToken = default)
    {
        var students = new List<Student>();

        const string sql = """
            SELECT
                student_id,
                student_code,
                full_name,
                email,
                phone,
                date_of_birth,
                gender,
                major,
                address,
                enrollment_date,
                status,
                created_at,
                updated_at
            FROM students
            WHERE (@Keyword IS NULL
                   OR student_code ILIKE @KeywordPattern
                   OR full_name ILIKE @KeywordPattern
                   OR email ILIKE @KeywordPattern
                   OR COALESCE(phone, '') ILIKE @KeywordPattern)
              AND (@Major IS NULL OR major = @Major)
              AND (@Status IS NULL OR status = @Status)
            ORDER BY student_id DESC;
            """;

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);

        var trimmedKeyword = string.IsNullOrWhiteSpace(searchKeyword) ? null : searchKeyword.Trim();
        var trimmedMajor = string.IsNullOrWhiteSpace(majorFilter) || majorFilter == "Semua Jurusan"
            ? null
            : majorFilter.Trim();
        var trimmedStatus = string.IsNullOrWhiteSpace(statusFilter) || statusFilter == "Semua Status"
            ? null
            : statusFilter.Trim();

        command.Parameters.Add("@Keyword", NpgsqlDbType.Text).Value = (object?)trimmedKeyword ?? DBNull.Value;
        command.Parameters.Add("@KeywordPattern", NpgsqlDbType.Text).Value =
            trimmedKeyword is null ? DBNull.Value : $"%{trimmedKeyword}%";
        command.Parameters.Add("@Major", NpgsqlDbType.Text).Value = (object?)trimmedMajor ?? DBNull.Value;
        command.Parameters.Add("@Status", NpgsqlDbType.Text).Value = (object?)trimmedStatus ?? DBNull.Value;

        await using var reader = await command.ExecuteReaderAsync(cancellationToken);
        while (await reader.ReadAsync(cancellationToken))
        {
            students.Add(MapStudent(reader));
        }

        return students;
    }

    public async Task<Student?> GetByIdAsync(int studentId, CancellationToken cancellationToken = default)
    {
        const string sql = """
            SELECT
                student_id,
                student_code,
                full_name,
                email,
                phone,
                date_of_birth,
                gender,
                major,
                address,
                enrollment_date,
                status,
                created_at,
                updated_at
            FROM students
            WHERE student_id = @StudentId;
            """;

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        command.Parameters.Add("@StudentId", NpgsqlDbType.Integer).Value = studentId;

        await using var reader = await command.ExecuteReaderAsync(cancellationToken);
        return await reader.ReadAsync(cancellationToken) ? MapStudent(reader) : null;
    }

    public async Task<string> GenerateNextStudentCodeAsync(CancellationToken cancellationToken = default)
    {
        const string prefix = "5025241";

        const string sql = """
            SELECT student_code
            FROM students
            WHERE student_code LIKE @PrefixPattern;
            """;

        var existingCodes = new HashSet<string>(StringComparer.OrdinalIgnoreCase);

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        command.Parameters.Add("@PrefixPattern", NpgsqlDbType.Text).Value = $"{prefix}%";

        await using var reader = await command.ExecuteReaderAsync(cancellationToken);
        while (await reader.ReadAsync(cancellationToken))
        {
            existingCodes.Add(reader.GetString(0));
        }

        // Cari 3 angka acak (000-999) yang belum dipakai di database
        for (var attempt = 0; attempt < 100; attempt++)
        {
            var candidate = $"{prefix}{Random.Shared.Next(0, 1000):D3}";
            if (!existingCodes.Contains(candidate))
            {
                return candidate;
            }
        }

        // Fallback jika banyak kode sudah terpakai: pilih acak dari daftar sisa yang tersedia
        var available = Enumerable.Range(0, 1000)
            .Select(n => $"{prefix}{n:D3}")
            .Where(code => !existingCodes.Contains(code))
            .ToList();

        if (available.Count > 0)
        {
            return available[Random.Shared.Next(available.Count)];
        }

        return $"{prefix}{Random.Shared.Next(0, 1000):D3}";
    }

    public async Task<(bool CodeExists, bool EmailExists)> CheckDuplicateAsync(
        string studentCode,
        string email,
        int? excludeStudentId = null,
        CancellationToken cancellationToken = default)
    {
        const string sql = """
            SELECT
                EXISTS (
                    SELECT 1 FROM students
                    WHERE LOWER(student_code) = LOWER(@StudentCode)
                      AND (@ExcludeId IS NULL OR student_id <> @ExcludeId)
                ) AS code_exists,
                EXISTS (
                    SELECT 1 FROM students
                    WHERE LOWER(email) = LOWER(@Email)
                      AND (@ExcludeId IS NULL OR student_id <> @ExcludeId)
                ) AS email_exists;
            """;

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        command.Parameters.Add("@StudentCode", NpgsqlDbType.Text).Value = studentCode.Trim();
        command.Parameters.Add("@Email", NpgsqlDbType.Text).Value = email.Trim();
        command.Parameters.Add("@ExcludeId", NpgsqlDbType.Integer).Value = (object?)excludeStudentId ?? DBNull.Value;

        await using var reader = await command.ExecuteReaderAsync(cancellationToken);
        if (await reader.ReadAsync(cancellationToken))
        {
            return (reader.GetBoolean(0), reader.GetBoolean(1));
        }

        return (false, false);
    }

    public async Task<int> InsertAsync(Student student, CancellationToken cancellationToken = default)
    {
        const string sql = """
            INSERT INTO students
                (student_code, full_name, email, phone, date_of_birth, gender, major, address, enrollment_date, status)
            VALUES
                (@StudentCode, @FullName, @Email, @Phone, @DateOfBirth, @Gender, @Major, @Address, @EnrollmentDate, @Status)
            RETURNING student_id;
            """;

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        AddStudentParameters(command, student);

        var scalar = await command.ExecuteScalarAsync(cancellationToken);
        return Convert.ToInt32(scalar);
    }

    public async Task<bool> UpdateAsync(Student student, CancellationToken cancellationToken = default)
    {
        const string sql = """
            UPDATE students
            SET student_code    = @StudentCode,
                full_name       = @FullName,
                email           = @Email,
                phone           = @Phone,
                date_of_birth   = @DateOfBirth,
                gender          = @Gender,
                major           = @Major,
                address         = @Address,
                enrollment_date = @EnrollmentDate,
                status          = @Status,
                updated_at      = (NOW() AT TIME ZONE 'utc')
            WHERE student_id = @StudentId;
            """;

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        command.Parameters.Add("@StudentId", NpgsqlDbType.Integer).Value = student.StudentId;
        AddStudentParameters(command, student);

        var rowsAffected = await command.ExecuteNonQueryAsync(cancellationToken);
        return rowsAffected > 0;
    }

    public async Task<bool> DeleteAsync(int studentId, CancellationToken cancellationToken = default)
    {
        const string sql = "DELETE FROM students WHERE student_id = @StudentId;";

        await using var connection = _db.CreateConnection();
        await connection.OpenAsync(cancellationToken);

        await using var command = new NpgsqlCommand(sql, connection);
        command.Parameters.Add("@StudentId", NpgsqlDbType.Integer).Value = studentId;

        var rowsAffected = await command.ExecuteNonQueryAsync(cancellationToken);
        return rowsAffected > 0;
    }

    private static void AddStudentParameters(NpgsqlCommand command, Student student)
    {
        command.Parameters.Add("@StudentCode", NpgsqlDbType.Varchar, 20).Value = student.StudentCode.Trim();
        command.Parameters.Add("@FullName", NpgsqlDbType.Varchar, 100).Value = student.FullName.Trim();
        command.Parameters.Add("@Email", NpgsqlDbType.Varchar, 120).Value = student.Email.Trim();
        command.Parameters.Add("@Phone", NpgsqlDbType.Varchar, 25).Value =
            string.IsNullOrWhiteSpace(student.Phone) ? DBNull.Value : student.Phone.Trim();
        command.Parameters.Add("@DateOfBirth", NpgsqlDbType.Date).Value = student.DateOfBirth.Date;
        command.Parameters.Add("@Gender", NpgsqlDbType.Varchar, 20).Value = student.Gender.Trim();
        command.Parameters.Add("@Major", NpgsqlDbType.Varchar, 80).Value = student.Major.Trim();
        command.Parameters.Add("@Address", NpgsqlDbType.Varchar, 250).Value =
            string.IsNullOrWhiteSpace(student.Address) ? DBNull.Value : student.Address.Trim();
        command.Parameters.Add("@EnrollmentDate", NpgsqlDbType.Date).Value = student.EnrollmentDate.Date;
        command.Parameters.Add("@Status", NpgsqlDbType.Varchar, 20).Value = student.Status.Trim();
    }

    private static Student MapStudent(NpgsqlDataReader reader)
    {
        return new Student
        {
            StudentId = reader.GetInt32(reader.GetOrdinal("student_id")),
            StudentCode = reader.GetString(reader.GetOrdinal("student_code")),
            FullName = reader.GetString(reader.GetOrdinal("full_name")),
            Email = reader.GetString(reader.GetOrdinal("email")),
            Phone = reader.IsDBNull(reader.GetOrdinal("phone"))
                ? null
                : reader.GetString(reader.GetOrdinal("phone")),
            DateOfBirth = reader.GetDateTime(reader.GetOrdinal("date_of_birth")),
            Gender = reader.GetString(reader.GetOrdinal("gender")),
            Major = reader.GetString(reader.GetOrdinal("major")),
            Address = reader.IsDBNull(reader.GetOrdinal("address"))
                ? null
                : reader.GetString(reader.GetOrdinal("address")),
            EnrollmentDate = reader.GetDateTime(reader.GetOrdinal("enrollment_date")),
            Status = reader.GetString(reader.GetOrdinal("status")),
            CreatedAt = reader.GetDateTime(reader.GetOrdinal("created_at")),
            UpdatedAt = reader.IsDBNull(reader.GetOrdinal("updated_at"))
                ? null
                : reader.GetDateTime(reader.GetOrdinal("updated_at"))
        };
    }
}
