using System.Collections.ObjectModel;
using System.Net.Mail;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Input;
using System.Windows.Media;
using Npgsql;
using StudentRegistrationWpf.Data;
using StudentRegistrationWpf.Models;

namespace StudentRegistrationWpf;

public partial class MainWindow : Window
{
    private readonly DatabaseHelper _dbHelper;
    private readonly StudentRepository _repository;
    private readonly ObservableCollection<Student> _students = [];

    private int? _selectedStudentId;
    private bool _isLoaded;
    private bool _isBusy;

    public MainWindow()
    {
        InitializeComponent();

        _dbHelper = new DatabaseHelper();
        _repository = new StudentRepository(_dbHelper);

        StudentsDataGrid.ItemsSource = _students;
        ResetForm(generateCode: false);
    }

    private async void Window_Loaded(object sender, RoutedEventArgs e)
    {
        _isLoaded = true;
        await InitializeAndLoadAsync(autoCreateDatabase: true);
    }

    private async Task InitializeAndLoadAsync(bool autoCreateDatabase)
    {
        SetBusy(true, "Menghubungkan ke PostgreSQL...");
        try
        {
            var connectionResult = await _dbHelper.TestConnectionAsync();
            if (!connectionResult.Success && autoCreateDatabase)
            {
                var initResult = await _dbHelper.EnsureDatabaseAndTableAsync(seedSampleData: true);
                if (initResult.Success)
                {
                    connectionResult = await _dbHelper.TestConnectionAsync();
                }
                else
                {
                    SetDbStatus(false, "PostgreSQL belum terhubung");
                    SetFooterMessage(initResult.Message);
                    return;
                }
            }

            if (connectionResult.Success)
            {
                // Pastikan tabel students ada meskipun DB sudah ada
                await _dbHelper.EnsureDatabaseAndTableAsync(seedSampleData: true);
                SetDbStatus(true, "PostgreSQL Terhubung");
                await LoadStudentsAsync();
                await GenerateNextCodeAsync();
                SetFooterMessage(connectionResult.Message);
            }
            else
            {
                SetDbStatus(false, "Koneksi Gagal");
                SetFooterMessage(connectionResult.Message);
            }
        }
        finally
        {
            SetBusy(false);
        }
    }

    private async Task LoadStudentsAsync()
    {
        var keyword = TxtSearch.Text;
        var major = GetSelectedComboText(CmbFilterMajor);
        var status = GetSelectedComboText(CmbFilterStatus);

        var filteredList = await _repository.GetAllAsync(keyword, major, status);

        _students.Clear();
        foreach (var student in filteredList)
        {
            _students.Add(student);
        }

        TxtFilterResultCount.Text = $"{_students.Count} data ditampilkan";

        // Hitung ringkasan dari seluruh data di database
        var allStudents = string.IsNullOrWhiteSpace(keyword)
            && major == "Semua Jurusan"
            && status == "Semua Status"
            ? filteredList
            : await _repository.GetAllAsync();

        TxtTotalCount.Text = allStudents.Count.ToString();
        TxtActiveCount.Text = allStudents.Count(s => s.Status == "Aktif").ToString();
        TxtLeaveCount.Text = allStudents.Count(s => s.Status == "Cuti").ToString();
        TxtOtherCount.Text = allStudents.Count(s => s.Status is "Lulus" or "Non-Aktif").ToString();
    }

    private async Task GenerateNextCodeAsync()
    {
        if (_selectedStudentId.HasValue)
        {
            return;
        }

        try
        {
            TxtStudentCode.Text = await _repository.GenerateNextStudentCodeAsync();
        }
        catch
        {
            if (string.IsNullOrWhiteSpace(TxtStudentCode.Text))
            {
                TxtStudentCode.Text = $"5025241{Random.Shared.Next(0, 1000):D3}";
            }
        }
    }

    private async void BtnInitDb_Click(object sender, RoutedEventArgs e)
    {
        if (_isBusy)
        {
            return;
        }

        SetBusy(true, "Menginisialisasi database dan tabel PostgreSQL...");
        try
        {
            var result = await _dbHelper.EnsureDatabaseAndTableAsync(seedSampleData: true);
            if (result.Success)
            {
                SetDbStatus(true, "PostgreSQL Terhubung");
                await LoadStudentsAsync();
                await GenerateNextCodeAsync();
                SetFooterMessage(result.Message);
                MessageBox.Show(result.Message, "Koneksi Berhasil", MessageBoxButton.OK, MessageBoxImage.Information);
            }
            else
            {
                SetDbStatus(false, "Koneksi Gagal");
                SetFooterMessage(result.Message);
                MessageBox.Show(
                    $"{result.Message}\n\nPastikan service PostgreSQL berjalan dan Username/Password di appsettings.json sudah sesuai.",
                    "Koneksi Database Gagal",
                    MessageBoxButton.OK,
                    MessageBoxImage.Warning);
            }
        }
        finally
        {
            SetBusy(false);
        }
    }

    private async void BtnAutoCode_Click(object sender, RoutedEventArgs e)
    {
        if (_isBusy)
        {
            return;
        }

        try
        {
            TxtStudentCode.Text = await _repository.GenerateNextStudentCodeAsync();
        }
        catch (Exception ex)
        {
            ShowValidationError($"Gagal generate NRP: {ex.Message}");
        }
    }

    private async void BtnSave_Click(object sender, RoutedEventArgs e)
    {
        if (_isBusy)
        {
            return;
        }

        HideValidationError();

        if (!TryBuildStudentFromForm(out var student, out var errorMessage))
        {
            ShowValidationError(errorMessage);
            return;
        }

        SetBusy(true, _selectedStudentId.HasValue ? "Memperbarui data mahasiswa..." : "Menyimpan data mahasiswa...");
        try
        {
            var (codeExists, emailExists) = await _repository.CheckDuplicateAsync(
                student.StudentCode,
                student.Email,
                _selectedStudentId);

            if (codeExists)
            {
                ShowValidationError($"NRP '{student.StudentCode}' sudah terdaftar. Gunakan NRP lain.");
                return;
            }

            if (emailExists)
            {
                ShowValidationError($"Email '{student.Email}' sudah digunakan oleh mahasiswa lain.");
                return;
            }

            if (_selectedStudentId.HasValue)
            {
                student.StudentId = _selectedStudentId.Value;
                var updated = await _repository.UpdateAsync(student);
                if (updated)
                {
                    SetFooterMessage($"Data mahasiswa '{student.FullName}' ({student.StudentCode}) berhasil diperbarui.");
                    await LoadStudentsAsync();
                    ResetForm(generateCode: false);
                    await GenerateNextCodeAsync();
                }
                else
                {
                    ShowValidationError("Data mahasiswa tidak ditemukan atau sudah dihapus.");
                }
            }
            else
            {
                var newId = await _repository.InsertAsync(student);
                SetFooterMessage($"Mahasiswa '{student.FullName}' ({student.StudentCode}) berhasil didaftarkan (ID #{newId}).");
                await LoadStudentsAsync();
                ResetForm(generateCode: false);
                await GenerateNextCodeAsync();
            }
        }
        catch (PostgresException ex) when (ex.SqlState == PostgresErrorCodes.UniqueViolation)
        {
            ShowValidationError("NRP atau Email sudah terdaftar di database.");
        }
        catch (Exception ex)
        {
            ShowValidationError($"Gagal menyimpan data: {ex.Message}");
            SetFooterMessage($"Error: {ex.Message}");
        }
        finally
        {
            SetBusy(false);
        }
    }

    private async void BtnDelete_Click(object sender, RoutedEventArgs e)
    {
        if (_isBusy || !_selectedStudentId.HasValue)
        {
            return;
        }

        var fullName = TxtFullName.Text.Trim();
        var code = TxtStudentCode.Text.Trim();

        var confirm = MessageBox.Show(
            $"Apakah Anda yakin ingin menghapus data mahasiswa:\n\n{fullName} ({code})?",
            "Konfirmasi Hapus",
            MessageBoxButton.YesNo,
            MessageBoxImage.Question);

        if (confirm != MessageBoxResult.Yes)
        {
            return;
        }

        SetBusy(true, "Menghapus data mahasiswa...");
        try
        {
            var deleted = await _repository.DeleteAsync(_selectedStudentId.Value);
            if (deleted)
            {
                SetFooterMessage($"Data mahasiswa '{fullName}' ({code}) berhasil dihapus.");
                await LoadStudentsAsync();
                ResetForm(generateCode: false);
                await GenerateNextCodeAsync();
            }
            else
            {
                ShowValidationError("Data tidak ditemukan di database.");
            }
        }
        catch (Exception ex)
        {
            ShowValidationError($"Gagal menghapus data: {ex.Message}");
            SetFooterMessage($"Error: {ex.Message}");
        }
        finally
        {
            SetBusy(false);
        }
    }

    private async void BtnReset_Click(object sender, RoutedEventArgs e)
    {
        ResetForm(generateCode: false);
        await GenerateNextCodeAsync();
        SetFooterMessage("Form direset ke mode tambah mahasiswa baru.");
    }

    private async void BtnSearch_Click(object sender, RoutedEventArgs e)
    {
        await ExecuteRefreshAsync();
    }

    private async void BtnRefresh_Click(object sender, RoutedEventArgs e)
    {
        TxtSearch.Text = string.Empty;
        CmbFilterMajor.SelectedIndex = 0;
        CmbFilterStatus.SelectedIndex = 0;
        await ExecuteRefreshAsync();
    }

    private async void TxtSearch_KeyDown(object sender, KeyEventArgs e)
    {
        if (e.Key == Key.Enter)
        {
            await ExecuteRefreshAsync();
        }
    }

    private async void FilterChanged(object sender, SelectionChangedEventArgs e)
    {
        if (!_isLoaded || _isBusy)
        {
            return;
        }

        await ExecuteRefreshAsync();
    }

    private async Task ExecuteRefreshAsync()
    {
        if (_isBusy)
        {
            return;
        }

        SetBusy(true, "Memuat data mahasiswa...");
        try
        {
            await LoadStudentsAsync();
            SetDbStatus(true, "PostgreSQL Terhubung");
            SetFooterMessage($"Data diperbarui ({_students.Count} baris ditampilkan).");
        }
        catch (Exception ex)
        {
            SetDbStatus(false, "Koneksi Gagal");
            SetFooterMessage($"Gagal memuat data: {ex.Message}");
        }
        finally
        {
            SetBusy(false);
        }
    }

    private void StudentsDataGrid_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (StudentsDataGrid.SelectedItem is not Student selected)
        {
            return;
        }

        HideValidationError();

        _selectedStudentId = selected.StudentId;
        TxtStudentCode.Text = selected.StudentCode;
        TxtFullName.Text = selected.FullName;
        TxtEmail.Text = selected.Email;
        TxtPhone.Text = selected.Phone ?? string.Empty;
        DpDateOfBirth.SelectedDate = selected.DateOfBirth;
        SelectComboBoxByText(CmbGender, selected.Gender);
        CmbMajor.Text = selected.Major;
        DpEnrollmentDate.SelectedDate = selected.EnrollmentDate;
        SelectComboBoxByText(CmbStatus, selected.Status);
        TxtAddress.Text = selected.Address ?? string.Empty;

        UpdateFormModeUi(isEditMode: true);
        SetFooterMessage($"Memilih mahasiswa '{selected.FullName}' ({selected.StudentCode}) untuk diedit.");
    }

    private void ResetForm(bool generateCode)
    {
        _selectedStudentId = null;
        StudentsDataGrid.SelectedItem = null;

        if (!generateCode)
        {
            TxtStudentCode.Text = string.Empty;
        }

        TxtFullName.Text = string.Empty;
        TxtEmail.Text = string.Empty;
        TxtPhone.Text = string.Empty;
        DpDateOfBirth.SelectedDate = new DateTime(2005, 1, 1);
        CmbGender.SelectedIndex = 0;
        CmbMajor.SelectedIndex = 0;
        DpEnrollmentDate.SelectedDate = DateTime.Today;
        CmbStatus.SelectedIndex = 0;
        TxtAddress.Text = string.Empty;

        HideValidationError();
        UpdateFormModeUi(isEditMode: false);
    }

    private void UpdateFormModeUi(bool isEditMode)
    {
        if (isEditMode)
        {
            FormModeText.Text = $"Edit ID #{_selectedStudentId}";
            FormModeText.Foreground = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#92400E"));
            FormModeBadge.Background = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#FEF3C7"));
            BtnSave.Content = "Perbarui Data";
            BtnDelete.IsEnabled = true;
        }
        else
        {
            FormModeText.Text = "Tambah Baru";
            FormModeText.Foreground = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#1D4ED8"));
            FormModeBadge.Background = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#EFF6FF"));
            BtnSave.Content = "Simpan Data";
            BtnDelete.IsEnabled = false;
        }
    }

    private bool TryBuildStudentFromForm(out Student student, out string errorMessage)
    {
        student = new Student();
        errorMessage = string.Empty;

        var code = TxtStudentCode.Text.Trim();
        var fullName = TxtFullName.Text.Trim();
        var email = TxtEmail.Text.Trim();
        var phone = TxtPhone.Text.Trim();
        var major = CmbMajor.Text.Trim();
        var gender = GetSelectedComboText(CmbGender);
        var status = GetSelectedComboText(CmbStatus);

        if (string.IsNullOrWhiteSpace(code))
        {
            errorMessage = "NRP wajib diisi.";
            TxtStudentCode.Focus();
            return false;
        }

        if (string.IsNullOrWhiteSpace(fullName))
        {
            errorMessage = "Nama lengkap wajib diisi.";
            TxtFullName.Focus();
            return false;
        }

        if (string.IsNullOrWhiteSpace(email) || !IsValidEmail(email))
        {
            errorMessage = "Masukkan alamat email yang valid (contoh: nama@kampus.ac.id).";
            TxtEmail.Focus();
            return false;
        }

        if (DpDateOfBirth.SelectedDate is null)
        {
            errorMessage = "Tanggal lahir wajib dipilih.";
            DpDateOfBirth.Focus();
            return false;
        }

        if (DpDateOfBirth.SelectedDate.Value.Date >= DateTime.Today)
        {
            errorMessage = "Tanggal lahir harus sebelum hari ini.";
            DpDateOfBirth.Focus();
            return false;
        }

        if (string.IsNullOrWhiteSpace(major))
        {
            errorMessage = "Jurusan / Program Studi wajib diisi.";
            CmbMajor.Focus();
            return false;
        }

        if (DpEnrollmentDate.SelectedDate is null)
        {
            errorMessage = "Tanggal daftar wajib dipilih.";
            DpEnrollmentDate.Focus();
            return false;
        }

        student = new Student
        {
            StudentCode = code,
            FullName = fullName,
            Email = email,
            Phone = string.IsNullOrWhiteSpace(phone) ? null : phone,
            DateOfBirth = DpDateOfBirth.SelectedDate.Value.Date,
            Gender = string.IsNullOrWhiteSpace(gender) ? "Laki-laki" : gender,
            Major = major,
            Address = string.IsNullOrWhiteSpace(TxtAddress.Text) ? null : TxtAddress.Text.Trim(),
            EnrollmentDate = DpEnrollmentDate.SelectedDate.Value.Date,
            Status = string.IsNullOrWhiteSpace(status) ? "Aktif" : status
        };

        return true;
    }

    private static bool IsValidEmail(string email)
    {
        try
        {
            var address = new MailAddress(email);
            return address.Address.Equals(email, StringComparison.OrdinalIgnoreCase);
        }
        catch
        {
            return false;
        }
    }

    private static string GetSelectedComboText(ComboBox comboBox)
    {
        if (comboBox.SelectedItem is ComboBoxItem item)
        {
            return item.Content?.ToString() ?? string.Empty;
        }

        return comboBox.Text?.Trim() ?? string.Empty;
    }

    private static void SelectComboBoxByText(ComboBox comboBox, string value)
    {
        foreach (var obj in comboBox.Items)
        {
            if (obj is ComboBoxItem item &&
                string.Equals(item.Content?.ToString(), value, StringComparison.OrdinalIgnoreCase))
            {
                comboBox.SelectedItem = item;
                return;
            }
        }

        comboBox.Text = value;
    }

    private void ShowValidationError(string message)
    {
        ValidationMessageText.Text = message;
        ValidationBanner.Visibility = Visibility.Visible;
    }

    private void HideValidationError()
    {
        ValidationMessageText.Text = string.Empty;
        ValidationBanner.Visibility = Visibility.Collapsed;
    }

    private void SetDbStatus(bool connected, string text)
    {
        DbStatusText.Text = text;
        if (connected)
        {
            DbStatusBadge.Background = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#DCFCE7"));
            DbStatusDot.Fill = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#16A34A"));
            DbStatusText.Foreground = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#166534"));
        }
        else
        {
            DbStatusBadge.Background = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#FEE2E2"));
            DbStatusDot.Fill = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#DC2626"));
            DbStatusText.Foreground = new SolidColorBrush((Color)ColorConverter.ConvertFromString("#991B1B"));
        }
    }

    private void SetBusy(bool busy, string? statusMessage = null)
    {
        _isBusy = busy;
        Mouse.OverrideCursor = busy ? Cursors.Wait : null;
        BtnSave.IsEnabled = !busy;
        BtnInitDb.IsEnabled = !busy;
        BtnSearch.IsEnabled = !busy;
        BtnRefresh.IsEnabled = !busy;
        BtnDelete.IsEnabled = !busy && _selectedStudentId.HasValue;

        if (!string.IsNullOrWhiteSpace(statusMessage))
        {
            SetFooterMessage(statusMessage);
        }
    }

    private void SetFooterMessage(string message)
    {
        TxtFooterMessage.Text = message;
    }
}
