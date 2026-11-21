
class ApiConfig {
  // Alamat server Laravel pada laptop.
  // HP dan laptop harus terhubung ke jaringan Wi-Fi yang sama.
  static const String baseUrl = 'http://192.168.100.10:8000/api';

  static const Duration timeout = Duration(seconds: 20);
}
