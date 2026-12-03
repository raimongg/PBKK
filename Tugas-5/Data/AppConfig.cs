using System.IO;
using System.Text.Json;

namespace StudentRegistrationWpf.Data;

public static class AppConfig
{
    private const string FallbackConnectionString =
        "Host=localhost;Port=5432;Database=student_registration_db;Username=postgres;Password=postgres;";

    public static string GetConnectionString()
    {
        var configPath = Path.Combine(AppContext.BaseDirectory, "appsettings.json");
        if (!File.Exists(configPath))
        {
            return FallbackConnectionString;
        }

        try
        {
            using var stream = File.OpenRead(configPath);
            using var document = JsonDocument.Parse(stream);

            if (document.RootElement.TryGetProperty("ConnectionStrings", out var connStrings) &&
                connStrings.TryGetProperty("DefaultConnection", out var defaultConn))
            {
                var value = defaultConn.GetString();
                if (!string.IsNullOrWhiteSpace(value))
                {
                    return value;
                }
            }
        }
        catch
        {
            // Gunakan fallback jika appsettings.json tidak valid
        }

        return FallbackConnectionString;
    }
}
