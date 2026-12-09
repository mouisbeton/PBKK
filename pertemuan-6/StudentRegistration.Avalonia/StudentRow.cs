using StudentRegistration.Models;

namespace StudentRegistration.Avalonia;

/// <summary>
/// Baris tampilan DataGrid versi Avalonia. Tanggal diformat di sini karena binding
/// DateTime dengan StringFormat pada DataGrid Avalonia 11.3 tidak stabil.
/// Project WPF tetap memakai StringFormat langsung pada XAML.
/// </summary>
public sealed class StudentRow(Student student)
{
    public int StudentId { get; } = student.StudentId;
    public string NIM { get; } = student.NIM;
    public string Name { get; } = student.Name;
    public string ProgramName { get; } = student.ProgramName;
    public string BirthDate { get; } = student.BirthDate?.ToString("dd/MM/yyyy") ?? string.Empty;
    public string PhoneNumber { get; } = student.PhoneNumber;
    public string Address { get; } = student.Address;
    public string CreatedAt { get; } = student.CreatedAt.ToString("dd/MM/yyyy HH:mm");
}
