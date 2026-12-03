namespace StudentRegistrationWpf.Models;

public sealed class Student
{
    public int StudentId { get; set; }
    public string StudentCode { get; set; } = string.Empty;
    public string FullName { get; set; } = string.Empty;
    public string Email { get; set; } = string.Empty;
    public string? Phone { get; set; }
    public DateTime DateOfBirth { get; set; } = new(2005, 1, 1);
    public string Gender { get; set; } = "Laki-laki";
    public string Major { get; set; } = "Teknik Informatika";
    public string? Address { get; set; }
    public DateTime EnrollmentDate { get; set; } = DateTime.Today;
    public string Status { get; set; } = "Aktif";
    public DateTime CreatedAt { get; set; }
    public DateTime? UpdatedAt { get; set; }
}
