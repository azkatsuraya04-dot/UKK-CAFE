
class Customer {
  final int id;
  final String name;
  final String phone;
  final String role;
  final bool mustChangePassword;

  const Customer({
    required this.id,
    required this.name,
    required this.phone,
    required this.role,
    required this.mustChangePassword,
  });

  factory Customer.fromJson(Map<String, dynamic> json) {
    return Customer(
      id: int.tryParse('${json['id']}') ?? 0,
      name: json['name']?.toString() ?? '',
      phone: json['phone']?.toString() ?? '',
      role: json['role']?.toString() ?? 'pelanggan',
      mustChangePassword:
          json['must_change_password'] == true ||
          json['must_change_password'] == 1 ||
          json['must_change_password'] == '1',
    );
  }
}

class AuthResult {
  final String token;
  final Customer customer;

  const AuthResult({
    required this.token,
    required this.customer,
  });

  factory AuthResult.fromJson(Map<String, dynamic> json) {
    final token = json['token'];
    final user = json['user'];

    if (token == null || token.toString().isEmpty) {
      throw const FormatException('Token login tidak ditemukan.');
    }

    if (user is! Map) {
      throw const FormatException('Data pelanggan tidak valid.');
    }

    return AuthResult(
      token: token.toString(),
      customer: Customer.fromJson(
        Map<String, dynamic>.from(user),
      ),
    );
  }
}
