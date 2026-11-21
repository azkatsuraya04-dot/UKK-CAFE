
import 'dart:async';
import 'dart:convert';
import 'dart:io';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

import '../config/api_config.dart';
import '../models/customer.dart';

// ============================================================
// API EXCEPTION
// ============================================================

class ApiException implements Exception {
  final String message;
  final Map<String, List<String>> errors;

  const ApiException(
    this.message, {
    this.errors = const {},
  });

  factory ApiException.fromResponse(
    Map<String, dynamic> data,
  ) {
    final parsedErrors = <String, List<String>>{};
    final rawErrors = data['errors'];

    if (rawErrors is Map) {
      rawErrors.forEach((key, value) {
        if (value is List) {
          parsedErrors[key.toString()] =
              value.map((item) => item.toString()).toList();
        } else if (value != null) {
          parsedErrors[key.toString()] = [value.toString()];
        }
      });
    }

    return ApiException(
      data['message']?.toString() ??
          'Terjadi kesalahan pada server.',
      errors: parsedErrors,
    );
  }

  @override
  String toString() => message;
}

// ============================================================
// API SERVICE
// ============================================================

class ApiService {
  final http.Client _client;
  final FlutterSecureStorage _storage;

  static const String _tokenKey = 'customer_auth_token';

  ApiService({
    http.Client? client,
    FlutterSecureStorage? storage,
  })  : _client = client ?? http.Client(),
        _storage = storage ?? const FlutterSecureStorage();

  // ----------------------------------------------------------
  // TOKEN
  // ----------------------------------------------------------

  Future<void> saveToken(String token) async {
    await _storage.write(
      key: _tokenKey,
      value: token,
    );
  }

  Future<String?> getToken() async {
    return await _storage.read(key: _tokenKey);
  }

  Future<bool> hasToken() async {
    final token = await getToken();
    return token != null && token.isNotEmpty;
  }

  Future<void> clearToken() async {
    await _storage.delete(key: _tokenKey);
  }

  // ----------------------------------------------------------
  // REQUEST HANDLER
  // ----------------------------------------------------------

  Map<String, dynamic> _decodeResponse(http.Response response) {
    if (response.bodyBytes.isEmpty) {
      return {};
    }

    final body = utf8.decode(response.bodyBytes);

    try {
      final decoded = jsonDecode(body);

      if (decoded is Map<String, dynamic>) {
        return decoded;
      }

      return {'data': decoded};
    } catch (_) {
      return {'message': body};
    }
  }

  Future<Map<String, dynamic>> _request({
    required String method,
    required String path,
    Map<String, dynamic>? body,
    bool requiresAuth = false,
  }) async {
    final uri = Uri.parse('${ApiConfig.baseUrl}$path');

    final headers = <String, String>{
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    };

    if (requiresAuth) {
      final token = await getToken();

      if (token == null || token.isEmpty) {
        throw const ApiException(
          'Sesi login tidak ditemukan. Silakan login kembali.',
        );
      }

      headers['Authorization'] = 'Bearer $token';
    }

    late http.Response response;

    try {
      switch (method.toUpperCase()) {
        case 'GET':
          response = await _client
              .get(uri, headers: headers)
              .timeout(ApiConfig.timeout);
          break;

        case 'POST':
          response = await _client
              .post(
                uri,
                headers: headers,
                body: jsonEncode(body ?? {}),
              )
              .timeout(ApiConfig.timeout);
          break;

        case 'PUT':
          response = await _client
              .put(
                uri,
                headers: headers,
                body: jsonEncode(body ?? {}),
              )
              .timeout(ApiConfig.timeout);
          break;

        default:
          throw const ApiException(
            'Metode HTTP tidak didukung.',
          );
      }
    } on SocketException {
      throw const ApiException(
        'Tidak dapat terhubung ke server. '
        'Periksa Wi-Fi dan pastikan server Laravel berjalan.',
      );
    } on TimeoutException {
      throw const ApiException(
        'Koneksi ke server terlalu lama. Coba kembali.',
      );
    } on http.ClientException {
      throw const ApiException(
        'Terjadi masalah saat menghubungi server.',
      );
    }

    final data = _decodeResponse(response);

    if (response.statusCode < 200 ||
        response.statusCode >= 300) {
      throw ApiException.fromResponse(data);
    }

    return data;
  }

  // ----------------------------------------------------------
  // LOGIN
  // ----------------------------------------------------------

  Future<AuthResult> login({
    required String phone,
    required String password,
  }) async {
    final response = await _request(
      method: 'POST',
      path: '/login',
      body: {
        'phone': phone,
        'password': password,
      },
    );

    final result = AuthResult.fromJson(response);

    await saveToken(result.token);

    return result;
  }

  // ----------------------------------------------------------
  // REGISTER
  // ----------------------------------------------------------

  Future<AuthResult> register({
    required String name,
    required String phone,
    required String password,
    required String passwordConfirmation,
  }) async {
    final response = await _request(
      method: 'POST',
      path: '/register',
      body: {
        'name': name,
        'phone': phone,
        'password': password,
        'password_confirmation': passwordConfirmation,
      },
    );

    final result = AuthResult.fromJson(response);

    await saveToken(result.token);

    return result;
  }

  // ----------------------------------------------------------
  // CURRENT USER
  // ----------------------------------------------------------

  Future<Customer> getCurrentUser() async {
    final response = await _request(
      method: 'GET',
      path: '/user',
      requiresAuth: true,
    );

    return Customer.fromJson(response);
  }

  // ----------------------------------------------------------
  // CHANGE PASSWORD
  // ----------------------------------------------------------

  Future<void> changePassword({
    required String currentPassword,
    required String newPassword,
    required String passwordConfirmation,
  }) async {
    await _request(
      method: 'PUT',
      path: '/password',
      requiresAuth: true,
      body: {
        'current_password': currentPassword,
        'password': newPassword,
        'password_confirmation': passwordConfirmation,
      },
    );
  }

  // ----------------------------------------------------------
  // LOGOUT
  // ----------------------------------------------------------

  Future<void> logout() async {
    try {
      await _request(
        method: 'POST',
        path: '/logout',
        requiresAuth: true,
      );
    } finally {
      await clearToken();
    }
  }

  // ----------------------------------------------------------
  // MENU CATALOG
  // ----------------------------------------------------------

  Future<List<Map<String, dynamic>>> getMenus() async {
    final response = await _request(
      method: 'GET',
      path: '/menus',
      requiresAuth: true,
    );

    final data = response['data'];

    if (data is! List) {
      return [];
    }

    return data
        .whereType<Map>()
        .map((item) => Map<String, dynamic>.from(item))
        .toList();
  }

  // ----------------------------------------------------------
  // ORDER HISTORY
  // ----------------------------------------------------------

  Future<List<Map<String, dynamic>>> getOrders() async {
    final response = await _request(
      method: 'GET',
      path: '/orders',
      requiresAuth: true,
    );

    final data = response['data'];

    if (data is! List) {
      return [];
    }

    return data
        .whereType<Map>()
        .map((item) => Map<String, dynamic>.from(item))
        .toList();
  }

  // ----------------------------------------------------------
  // CREATE ORDER
  // ----------------------------------------------------------

  Future<Map<String, dynamic>> createOrder({
    required int tableNumber,
    required String paymentMethod,
    required List<Map<String, dynamic>> items,
  }) async {
    final response = await _request(
      method: 'POST',
      path: '/orders',
      requiresAuth: true,
      body: {
        'table_number': tableNumber,
        'payment_method': paymentMethod,
        'items': items,
      },
    );

    final data = response['data'];

    if (data is! Map) {
      throw const FormatException(
        'Respons pesanan dari server tidak valid.',
      );
    }

    return Map<String, dynamic>.from(data);
  }

  // ----------------------------------------------------------
  // ORDER DETAIL AND RECEIPT
  // ----------------------------------------------------------

  Future<Map<String, dynamic>> getOrderDetail(int orderId) async {
    final response = await _request(
      method: 'GET',
      path: '/orders/$orderId',
      requiresAuth: true,
    );

    final data = response['data'];

    if (data is! Map) {
      throw const FormatException(
        'Data detail pesanan tidak valid.',
      );
    }

    return Map<String, dynamic>.from(data);
  }

  // ----------------------------------------------------------
  // DISPOSE
  // ----------------------------------------------------------

  void dispose() {
    _client.close();
  }
}
