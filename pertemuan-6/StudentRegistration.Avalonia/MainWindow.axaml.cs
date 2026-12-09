using Avalonia.Controls;
using Avalonia.Interactivity;
using StudentRegistration.Repositories;

namespace StudentRegistration.Avalonia;

public partial class MainWindow : Window
{
    private readonly StudentRepository _studentRepository;

    public MainWindow()
    {
        InitializeComponent();
        _studentRepository = new StudentRepository();
        LoadStudents();
    }

    public void LoadStudents()
    {
        try
        {
            StudentDataGrid.ItemsSource = _studentRepository.GetAll().Select(s => new StudentRow(s)).ToList();
            TotalStudentsTextBlock.Text = $"Total Mahasiswa: {_studentRepository.GetTotalCount()}";
        }
        catch (Exception ex)
        {
            // Avalonia tidak memiliki MessageBox bawaan, sehingga pesan error ditampilkan di bawah tabel.
            StudentDataGrid.ItemsSource = null;
            TotalStudentsTextBlock.Text = "Database Error: " + ex.Message;
        }
    }

    private void RefreshButton_Click(object? sender, RoutedEventArgs e) => LoadStudents();
}
