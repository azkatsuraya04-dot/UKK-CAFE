import '../orders/cart_screen.dart';

import '../orders/order_history_screen.dart';

import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

import '../../models/customer.dart';
import '../../services/api_service.dart';

// Satu instance API digunakan bersama oleh semua halaman autentikasi.
final ApiService customerApi = ApiService();

// ============================================================
// WARNA APLIKASI
// ============================================================

class AuthColors {
  static const berry = Color(0xFF783B54);
  static const dustyRose = Color(0xFFA94F70);
  static const rosePink = Color(0xFFD77D9A);
  static const blush = Color(0xFFF0CBD6);
  static const ivory = Color(0xFFFFF8F6);
  static const text = Color(0xFF583A45);
  static const muted = Color(0xFF947B84);
  static const border = Color(0xFFEAD9DF);
}

// ============================================================
// VALIDASI PASSWORD
// ============================================================

class PasswordRules {
  static bool minLength(String value) => value.length >= 8;

  static bool hasUppercase(String value) => RegExp(r'[A-Z]').hasMatch(value);

  static bool hasNumber(String value) => RegExp(r'[0-9]').hasMatch(value);

  static bool isValid(String value) =>
      minLength(value) && hasUppercase(value) && hasNumber(value);
}

// ============================================================
// KOMPONEN UI BERSAMA
// ============================================================

class AuthBackground extends StatelessWidget {
  final Widget child;

  const AuthBackground({super.key, required this.child});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AuthColors.ivory,
      body: Container(
        width: double.infinity,
        height: double.infinity,
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [Color(0xFFFFFBFA), AuthColors.ivory, Color(0xFFFFF0F4)],
          ),
        ),
        child: SafeArea(child: child),
      ),
    );
  }
}

class AuthBrand extends StatelessWidget {
  const AuthBrand({super.key});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Container(
          width: 72,
          height: 72,
          decoration: BoxDecoration(
            shape: BoxShape.circle,
            color: AuthColors.blush.withValues(alpha: 0.55),
            border: Border.all(
              color: AuthColors.rosePink.withValues(alpha: 0.55),
              width: 2,
            ),
          ),
          child: Padding(
            padding: const EdgeInsets.all(5),
            child: ClipOval(
              child: Image.asset(
                'assets/images/kedai_splash_logo.png',
                fit: BoxFit.cover,
                errorBuilder: (context, error, stackTrace) {
                  return const Icon(
                    Icons.local_cafe_outlined,
                    size: 36,
                    color: AuthColors.berry,
                  );
                },
              ),
            ),
          ),
        ),
        const SizedBox(height: 8),
        const Text(
          'KEDAI KOPI SENJA',
          style: TextStyle(
            color: AuthColors.dustyRose,
            fontSize: 11,
            fontWeight: FontWeight.w700,
            letterSpacing: 3,
          ),
        ),
      ],
    );
  }
}

class AuthTitle extends StatelessWidget {
  final String title;
  final String subtitle;

  const AuthTitle({super.key, required this.title, required this.subtitle});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(
            color: AuthColors.berry,
            fontSize: 27,
            fontWeight: FontWeight.w700,
          ),
        ),
        const SizedBox(height: 7),
        Text(
          subtitle,
          style: const TextStyle(
            color: AuthColors.muted,
            fontSize: 13,
            height: 1.5,
          ),
        ),
      ],
    );
  }
}

class AuthTextField extends StatelessWidget {
  final String label;
  final String hint;
  final TextEditingController controller;
  final TextInputType keyboardType;
  final bool obscureText;
  final bool enabled;
  final bool readOnly;
  final IconData? prefixIcon;
  final Widget? suffixIcon;
  final List<TextInputFormatter>? inputFormatters;
  final TextCapitalization textCapitalization;
  final TextInputAction textInputAction;
  final String? Function(String?)? validator;
  final ValueChanged<String>? onChanged;

  const AuthTextField({
    super.key,
    required this.label,
    required this.hint,
    required this.controller,
    this.keyboardType = TextInputType.text,
    this.obscureText = false,
    this.enabled = true,
    this.readOnly = false,
    this.prefixIcon,
    this.suffixIcon,
    this.inputFormatters,
    this.textCapitalization = TextCapitalization.none,
    this.textInputAction = TextInputAction.next,
    this.validator,
    this.onChanged,
  });

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            color: AuthColors.text,
            fontSize: 13,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 8),
        TextFormField(
          controller: controller,
          keyboardType: keyboardType,
          obscureText: obscureText,
          enabled: enabled,
          readOnly: readOnly,
          inputFormatters: inputFormatters,
          textCapitalization: textCapitalization,
          textInputAction: textInputAction,
          validator: validator,
          onChanged: onChanged,
          style: const TextStyle(color: AuthColors.text, fontSize: 14),
          decoration: InputDecoration(
            hintText: hint,
            hintStyle: const TextStyle(color: Color(0xFFB9A6AE), fontSize: 13),
            prefixIcon: prefixIcon == null
                ? null
                : Icon(prefixIcon, color: AuthColors.dustyRose, size: 20),
            suffixIcon: suffixIcon,
            filled: true,
            fillColor: Colors.white,
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 15,
              vertical: 16,
            ),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: AuthColors.border),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: AuthColors.border),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(
                color: AuthColors.dustyRose,
                width: 1.5,
              ),
            ),
            errorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Colors.redAccent),
            ),
            focusedErrorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Colors.redAccent, width: 1.2),
            ),
            errorStyle: const TextStyle(fontSize: 11, height: 1.4),
          ),
        ),
      ],
    );
  }
}

class AuthButton extends StatelessWidget {
  final String label;
  final bool loading;
  final VoidCallback onPressed;

  const AuthButton({
    super.key,
    required this.label,
    required this.loading,
    required this.onPressed,
  });

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      height: 52,
      width: double.infinity,
      child: FilledButton(
        onPressed: loading ? null : onPressed,
        style: FilledButton.styleFrom(
          backgroundColor: AuthColors.berry,
          disabledBackgroundColor: AuthColors.berry.withValues(alpha: 0.55),
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
        ),
        child: loading
            ? const SizedBox(
                height: 21,
                width: 21,
                child: CircularProgressIndicator(
                  strokeWidth: 2,
                  color: Colors.white,
                ),
              )
            : Text(
                label,
                style: const TextStyle(
                  fontWeight: FontWeight.w600,
                  fontSize: 14,
                ),
              ),
      ),
    );
  }
}

class AuthErrorBanner extends StatelessWidget {
  final String message;

  const AuthErrorBanner({super.key, required this.message});

  @override
  Widget build(BuildContext context) {
    if (message.isEmpty) return const SizedBox.shrink();

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: const Color(0xFFFFEEEE),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: const Color(0xFFFFCDD2)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Icon(Icons.error_outline, color: Colors.redAccent, size: 18),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              message,
              style: const TextStyle(color: Color(0xFFB3261E), fontSize: 12),
            ),
          ),
        ],
      ),
    );
  }
}

class PasswordRequirement extends StatelessWidget {
  final String label;
  final bool fulfilled;

  const PasswordRequirement({
    super.key,
    required this.label,
    required this.fulfilled,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Icon(
          fulfilled ? Icons.check_circle : Icons.circle_outlined,
          size: 15,
          color: fulfilled
              ? Colors.green
              : AuthColors.muted.withValues(alpha: 0.6),
        ),
        const SizedBox(width: 8),
        Text(
          label,
          style: TextStyle(
            fontSize: 11,
            color: fulfilled ? AuthColors.berry : AuthColors.muted,
            fontWeight: fulfilled ? FontWeight.w600 : FontWeight.normal,
          ),
        ),
      ],
    );
  }
}

void showAuthMessage(
  BuildContext context,
  String message, {
  bool success = false,
}) {
  ScaffoldMessenger.of(context).showSnackBar(
    SnackBar(
      content: Text(message),
      backgroundColor: success ? AuthColors.berry : Colors.redAccent,
      behavior: SnackBarBehavior.floating,
    ),
  );
}

// ============================================================
// LOGIN SCREEN
// ============================================================

class CustomerLoginScreen extends StatefulWidget {
  const CustomerLoginScreen({super.key});

  @override
  State<CustomerLoginScreen> createState() => _CustomerLoginScreenState();
}

class _CustomerLoginScreenState extends State<CustomerLoginScreen> {
  final _formKey = GlobalKey<FormState>();

  final _phoneController = TextEditingController();
  final _passwordController = TextEditingController();

  bool _obscurePassword = true;
  bool _loading = false;

  String? _phoneApiError;
  String? _passwordApiError;
  String _serverError = '';

  @override
  void dispose() {
    _phoneController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  Future<void> _login() async {
    FocusScope.of(context).unfocus();

    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _loading = true;
      _serverError = '';
      _phoneApiError = null;
      _passwordApiError = null;
    });

    try {
      final result = await customerApi.login(
        phone: _phoneController.text.trim(),
        password: _passwordController.text,
      );

      if (!mounted) return;

      if (result.customer.mustChangePassword) {
        Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => CustomerChangePasswordScreen(
              customer: result.customer,
              currentPassword: _passwordController.text,
            ),
          ),
        );
      } else {
        Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => CustomerHomeScreen(customer: result.customer),
          ),
        );
      }
    } on ApiException catch (e) {
      if (!mounted) return;

      setState(() {
        _phoneApiError = e.errors['phone']?.first;
        _passwordApiError = e.errors['password']?.first;

        if (e.errors.isEmpty) {
          _passwordApiError = e.message;
        }
      });
    } catch (_) {
      if (!mounted) return;

      setState(() {
        _serverError = 'Terjadi kesalahan. Silakan coba kembali.';
      });
    } finally {
      if (mounted) {
        setState(() => _loading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return AuthBackground(
      child: LayoutBuilder(
        builder: (context, constraints) {
          return SingleChildScrollView(
            padding: const EdgeInsets.fromLTRB(25, 25, 25, 30),
            child: ConstrainedBox(
              constraints: BoxConstraints(
                minHeight: constraints.maxHeight - 55,
              ),
              child: IntrinsicHeight(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Center(child: AuthBrand()),
                    const SizedBox(height: 38),

                    const AuthTitle(
                      title: 'Selamat datang',
                      subtitle:
                          'Masuk ke akunmu dan nikmati menu Kedai Kopi Senja.',
                    ),

                    const SizedBox(height: 27),

                    Form(
                      key: _formKey,
                      autovalidateMode: AutovalidateMode.onUserInteraction,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          AuthTextField(
                            label: 'Nomor HP',
                            hint: 'Masukkan nomor HP',
                            controller: _phoneController,
                            keyboardType: TextInputType.phone,
                            prefixIcon: Icons.phone_android,
                            inputFormatters: [
                              FilteringTextInputFormatter.digitsOnly,
                              LengthLimitingTextInputFormatter(20),
                            ],
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Nomor HP wajib diisi.';
                              }

                              if (!RegExp(r'^[0-9]{10,20}$').hasMatch(value)) {
                                return 'Nomor HP harus 10–20 digit angka.';
                              }

                              return _phoneApiError;
                            },
                            onChanged: (_) {
                              setState(() {
                                _phoneApiError = null;
                                _serverError = '';
                              });
                            },
                          ),

                          const SizedBox(height: 19),

                          AuthTextField(
                            label: 'Password',
                            hint: 'Masukkan password',
                            controller: _passwordController,
                            obscureText: _obscurePassword,
                            prefixIcon: Icons.lock_outline,
                            textInputAction: TextInputAction.done,
                            suffixIcon: IconButton(
                              onPressed: () {
                                setState(() {
                                  _obscurePassword = !_obscurePassword;
                                });
                              },
                              icon: Icon(
                                _obscurePassword
                                    ? Icons.visibility_off_outlined
                                    : Icons.visibility_outlined,
                                color: AuthColors.muted,
                                size: 20,
                              ),
                            ),
                            validator: (value) {
                              if (value == null || value.isEmpty) {
                                return 'Password wajib diisi.';
                              }

                              return _passwordApiError;
                            },
                            onChanged: (_) {
                              setState(() {
                                _passwordApiError = null;
                                _serverError = '';
                              });
                            },
                          ),

                          const SizedBox(height: 10),

                          const Align(
                            alignment: Alignment.centerRight,
                            child: Text(
                              'Lupa password? Hubungi kasir untuk reset.',
                              style: TextStyle(
                                fontSize: 11,
                                color: AuthColors.dustyRose,
                              ),
                            ),
                          ),

                          const SizedBox(height: 17),

                          AuthErrorBanner(message: _serverError),

                          if (_serverError.isNotEmpty)
                            const SizedBox(height: 12),

                          AuthButton(
                            label: 'Masuk',
                            loading: _loading,
                            onPressed: _login,
                          ),
                        ],
                      ),
                    ),

                    const Spacer(),

                    const SizedBox(height: 25),

                    Center(
                      child: Wrap(
                        alignment: WrapAlignment.center,
                        children: [
                          const Text(
                            'Belum punya akun? ',
                            style: TextStyle(
                              color: AuthColors.muted,
                              fontSize: 12,
                            ),
                          ),
                          GestureDetector(
                            onTap: _loading
                                ? null
                                : () {
                                    Navigator.of(context).push(
                                      MaterialPageRoute(
                                        builder: (_) =>
                                            const CustomerRegisterScreen(),
                                      ),
                                    );
                                  },
                            child: const Text(
                              'Daftar sekarang',
                              style: TextStyle(
                                color: AuthColors.dustyRose,
                                fontWeight: FontWeight.w700,
                                fontSize: 12,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }
}

// ============================================================
// REGISTER SCREEN
// ============================================================

class CustomerRegisterScreen extends StatefulWidget {
  const CustomerRegisterScreen({super.key});

  @override
  State<CustomerRegisterScreen> createState() => _CustomerRegisterScreenState();
}

class _CustomerRegisterScreenState extends State<CustomerRegisterScreen> {
  final _formKey = GlobalKey<FormState>();

  final _nameController = TextEditingController();
  final _phoneController = TextEditingController();
  final _passwordController = TextEditingController();
  final _confirmationController = TextEditingController();

  bool _obscurePassword = true;
  bool _obscureConfirmation = true;
  bool _loading = false;

  String? _nameApiError;
  String? _phoneApiError;
  String? _passwordApiError;
  String? _confirmationApiError;
  String _serverError = '';

  bool get _passwordMinLength =>
      PasswordRules.minLength(_passwordController.text);

  bool get _passwordUppercase =>
      PasswordRules.hasUppercase(_passwordController.text);

  bool get _passwordNumber => PasswordRules.hasNumber(_passwordController.text);

  @override
  void dispose() {
    _nameController.dispose();
    _phoneController.dispose();
    _passwordController.dispose();
    _confirmationController.dispose();
    super.dispose();
  }

  Future<void> _register() async {
    FocusScope.of(context).unfocus();

    if (!_formKey.currentState!.validate()) return;

    setState(() {
      _loading = true;
      _serverError = '';
    });

    try {
      final result = await customerApi.register(
        name: _nameController.text.trim(),
        phone: _phoneController.text.trim(),
        password: _passwordController.text,
        passwordConfirmation: _confirmationController.text,
      );

      if (!mounted) return;

      if (result.customer.mustChangePassword) {
        Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => CustomerChangePasswordScreen(
              customer: result.customer,
              currentPassword: _passwordController.text,
            ),
          ),
        );
      } else {
        Navigator.of(context).pushAndRemoveUntil(
          MaterialPageRoute(
            builder: (_) => CustomerHomeScreen(customer: result.customer),
          ),
          (route) => false,
        );
      }
    } on ApiException catch (e) {
      if (!mounted) return;

      setState(() {
        _nameApiError = e.errors['name']?.first;
        _phoneApiError = e.errors['phone']?.first;
        _passwordApiError = e.errors['password']?.first;
        _confirmationApiError = e.errors['password_confirmation']?.first;

        if (e.errors.isEmpty) {
          _serverError = e.message;
        }
      });
    } catch (_) {
      if (!mounted) return;

      setState(() {
        _serverError = 'Terjadi kesalahan. Silakan coba kembali.';
      });
    } finally {
      if (mounted) {
        setState(() => _loading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return AuthBackground(
      child: LayoutBuilder(
        builder: (context, constraints) {
          return SingleChildScrollView(
            padding: const EdgeInsets.fromLTRB(25, 18, 25, 30),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    IconButton(
                      onPressed: _loading ? null : () => Navigator.pop(context),
                      icon: const Icon(
                        Icons.arrow_back_ios_new,
                        color: AuthColors.berry,
                        size: 19,
                      ),
                    ),
                    const Spacer(),
                    const Text(
                      'KEDAI KOPI SENJA',
                      style: TextStyle(
                        color: AuthColors.dustyRose,
                        fontSize: 10,
                        fontWeight: FontWeight.w700,
                        letterSpacing: 2,
                      ),
                    ),
                    const Spacer(),
                    const SizedBox(width: 45),
                  ],
                ),

                const SizedBox(height: 15),

                const AuthTitle(
                  title: 'Buat akun',
                  subtitle:
                      'Daftar untuk mulai menikmati menu Kedai Kopi Senja.',
                ),

                const SizedBox(height: 25),

                Form(
                  key: _formKey,
                  autovalidateMode: AutovalidateMode.onUserInteraction,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      AuthTextField(
                        label: 'Nama lengkap',
                        hint: 'Masukkan nama lengkap',
                        controller: _nameController,
                        prefixIcon: Icons.person_outline,
                        textCapitalization: TextCapitalization.words,
                        validator: (value) {
                          if (value == null || value.trim().isEmpty) {
                            return 'Nama lengkap wajib diisi.';
                          }

                          if (value.trim().length > 255) {
                            return 'Nama maksimal 255 karakter.';
                          }

                          return _nameApiError;
                        },
                        onChanged: (_) {
                          setState(() {
                            _nameApiError = null;
                            _serverError = '';
                          });
                        },
                      ),

                      const SizedBox(height: 17),

                      AuthTextField(
                        label: 'Nomor HP',
                        hint: 'Contoh: 081234567890',
                        controller: _phoneController,
                        keyboardType: TextInputType.phone,
                        prefixIcon: Icons.phone_android,
                        inputFormatters: [
                          FilteringTextInputFormatter.digitsOnly,
                          LengthLimitingTextInputFormatter(20),
                        ],
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Nomor HP wajib diisi.';
                          }

                          if (!RegExp(r'^[0-9]{10,20}$').hasMatch(value)) {
                            return 'Nomor HP harus 10–20 digit angka.';
                          }

                          return _phoneApiError;
                        },
                        onChanged: (_) {
                          setState(() {
                            _phoneApiError = null;
                            _serverError = '';
                          });
                        },
                      ),

                      const SizedBox(height: 17),

                      AuthTextField(
                        label: 'Password',
                        hint: 'Buat password',
                        controller: _passwordController,
                        obscureText: _obscurePassword,
                        prefixIcon: Icons.lock_outline,
                        suffixIcon: IconButton(
                          onPressed: () {
                            setState(() {
                              _obscurePassword = !_obscurePassword;
                            });
                          },
                          icon: Icon(
                            _obscurePassword
                                ? Icons.visibility_off_outlined
                                : Icons.visibility_outlined,
                            color: AuthColors.muted,
                            size: 20,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Password wajib diisi.';
                          }

                          if (!PasswordRules.isValid(value)) {
                            return 'Password belum memenuhi ketentuan.';
                          }

                          return _passwordApiError;
                        },
                        onChanged: (_) {
                          setState(() {
                            _passwordApiError = null;
                            _confirmationApiError = null;
                            _serverError = '';
                          });
                        },
                      ),

                      const SizedBox(height: 13),

                      // Indikator password selalu tampil sejak awal.
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(14),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.72),
                          border: Border.all(color: AuthColors.border),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Ketentuan password',
                              style: TextStyle(
                                color: AuthColors.berry,
                                fontSize: 12,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                            const SizedBox(height: 11),
                            PasswordRequirement(
                              label: 'Minimal 8 karakter',
                              fulfilled: _passwordMinLength,
                            ),
                            const SizedBox(height: 8),
                            PasswordRequirement(
                              label: 'Minimal 1 huruf besar (A–Z)',
                              fulfilled: _passwordUppercase,
                            ),
                            const SizedBox(height: 8),
                            PasswordRequirement(
                              label: 'Minimal 1 angka (0–9)',
                              fulfilled: _passwordNumber,
                            ),
                          ],
                        ),
                      ),

                      const SizedBox(height: 17),

                      AuthTextField(
                        label: 'Konfirmasi password',
                        hint: 'Ulangi password',
                        controller: _confirmationController,
                        obscureText: _obscureConfirmation,
                        prefixIcon: Icons.lock_outline,
                        textInputAction: TextInputAction.done,
                        suffixIcon: IconButton(
                          onPressed: () {
                            setState(() {
                              _obscureConfirmation = !_obscureConfirmation;
                            });
                          },
                          icon: Icon(
                            _obscureConfirmation
                                ? Icons.visibility_off_outlined
                                : Icons.visibility_outlined,
                            color: AuthColors.muted,
                            size: 20,
                          ),
                        ),
                        validator: (value) {
                          if (value == null || value.isEmpty) {
                            return 'Konfirmasi password wajib diisi.';
                          }

                          if (value != _passwordController.text) {
                            return 'Konfirmasi password tidak sama.';
                          }

                          return _confirmationApiError;
                        },
                        onChanged: (_) {
                          setState(() {
                            _confirmationApiError = null;
                            _serverError = '';
                          });
                        },
                      ),

                      const SizedBox(height: 18),

                      AuthErrorBanner(message: _serverError),

                      if (_serverError.isNotEmpty) const SizedBox(height: 12),

                      AuthButton(
                        label: 'Daftar',
                        loading: _loading,
                        onPressed: _register,
                      ),
                    ],
                  ),
                ),

                const SizedBox(height: 22),

                Center(
                  child: Wrap(
                    alignment: WrapAlignment.center,
                    children: [
                      const Text(
                        'Sudah punya akun? ',
                        style: TextStyle(color: AuthColors.muted, fontSize: 12),
                      ),
                      GestureDetector(
                        onTap: _loading ? null : () => Navigator.pop(context),
                        child: const Text(
                          'Masuk',
                          style: TextStyle(
                            color: AuthColors.dustyRose,
                            fontSize: 12,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}

// ============================================================
// CHANGE PASSWORD SCREEN
// ============================================================

class CustomerChangePasswordScreen extends StatefulWidget {
  final Customer customer;

  // Null berarti pelanggan membuka fitur ganti password secara mandiri.
  // Terisi berarti pelanggan sedang mengganti password sementara.
  final String? currentPassword;

  const CustomerChangePasswordScreen({
    super.key,
    required this.customer,
    this.currentPassword,
  });

  @override
  State<CustomerChangePasswordScreen> createState() =>
      _CustomerChangePasswordScreenState();
}

class _CustomerChangePasswordScreenState
    extends State<CustomerChangePasswordScreen> {
  final _formKey = GlobalKey<FormState>();

  final _currentPasswordController = TextEditingController();
  final _passwordController = TextEditingController();
  final _confirmationController = TextEditingController();

  bool _obscureCurrentPassword = true;
  bool _obscurePassword = true;
  bool _obscureConfirmation = true;
  bool _loading = false;

  // Membedakan halaman wajib ganti password dan pengaturan akun biasa.
  bool get _isForcedChange => widget.currentPassword != null;

  @override
  void dispose() {
    _currentPasswordController.dispose();
    _passwordController.dispose();
    _confirmationController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    FocusScope.of(context).unfocus();

    if (!_formKey.currentState!.validate()) return;

    setState(() => _loading = true);

    // Ambil password dari login atau dari input pelanggan.
    final currentPassword =
        widget.currentPassword ?? _currentPasswordController.text;

    try {
      await customerApi.changePassword(
        currentPassword: currentPassword,
        newPassword: _passwordController.text,
        passwordConfirmation: _confirmationController.text,
      );

      if (!mounted) return;

      if (_isForcedChange) {
        // Setelah password sementara diganti, pelanggan diarahkan ke beranda.
        final updatedCustomer = Customer(
          id: widget.customer.id,
          name: widget.customer.name,
          phone: widget.customer.phone,
          role: widget.customer.role,
          mustChangePassword: false,
        );

        showAuthMessage(
          context,
          'Password berhasil diperbarui.',
          success: true,
        );

        Navigator.of(context).pushReplacement(
          MaterialPageRoute(
            builder: (_) => CustomerHomeScreen(
              customer: updatedCustomer,
            ),
          ),
        );
      } else {
        // Untuk perubahan mandiri, kembali ke beranda tanpa logout.
        final messenger = ScaffoldMessenger.of(context);

        Navigator.of(context).pop();

        messenger.showSnackBar(
          const SnackBar(
            content: Text('Password berhasil diperbarui.'),
            backgroundColor: AuthColors.berry,
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    } on ApiException catch (e) {
      if (!mounted) return;

      // Utamakan pesan validasi dari server jika tersedia.
      var message = e.message;

      for (final errors in e.errors.values) {
        if (errors.isNotEmpty) {
          message = errors.first;
          break;
        }
      }

      showAuthMessage(context, message);
    } catch (_) {
      if (!mounted) return;

      showAuthMessage(
        context,
        'Terjadi kesalahan. Silakan coba kembali.',
      );
    } finally {
      if (mounted) {
        setState(() => _loading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return AuthBackground(
      child: SingleChildScrollView(
        padding: const EdgeInsets.all(25),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Center(child: AuthBrand()),
            const SizedBox(height: 35),

            AuthTitle(
              title: _isForcedChange
                  ? 'Ganti password'
                  : 'Ubah password',
              subtitle: _isForcedChange
                  ? 'Buat password baru sebelum melanjutkan ke aplikasi.'
                  : 'Perbarui password akunmu untuk menjaga keamanan.',
            ),

            const SizedBox(height: 16),

            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(13),
              decoration: BoxDecoration(
                color: AuthColors.blush.withValues(alpha: 0.4),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Text(
                _isForcedChange
                    ? 'Halo, ${widget.customer.name}. Kamu perlu mengganti password sementara terlebih dahulu.'
                    : 'Halo, ${widget.customer.name}. Masukkan password saat ini untuk mengubah password akun.',
                style: const TextStyle(
                  color: AuthColors.berry,
                  fontSize: 12,
                  height: 1.5,
                ),
              ),
            ),

            const SizedBox(height: 23),

            Form(
              key: _formKey,
              autovalidateMode: AutovalidateMode.onUserInteraction,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Mode mandiri wajib memverifikasi password saat ini.
                  if (!_isForcedChange) ...[
                    AuthTextField(
                      label: 'Password saat ini',
                      hint: 'Masukkan password saat ini',
                      controller: _currentPasswordController,
                      obscureText: _obscureCurrentPassword,
                      textInputAction: TextInputAction.next,
                      prefixIcon: Icons.lock_outline,
                      suffixIcon: IconButton(
                        onPressed: () {
                          setState(() {
                            _obscureCurrentPassword =
                                !_obscureCurrentPassword;
                          });
                        },
                        icon: Icon(
                          _obscureCurrentPassword
                              ? Icons.visibility_off_outlined
                              : Icons.visibility_outlined,
                        ),
                      ),
                      validator: (value) {
                        if (value == null || value.isEmpty) {
                          return 'Password saat ini wajib diisi.';
                        }

                        return null;
                      },
                    ),
                    const SizedBox(height: 19),
                  ],

                  AuthTextField(
                    label: 'Password baru',
                    hint: 'Masukkan password baru',
                    controller: _passwordController,
                    obscureText: _obscurePassword,
                    prefixIcon: Icons.lock_outline,
                    suffixIcon: IconButton(
                      onPressed: () {
                        setState(() {
                          _obscurePassword = !_obscurePassword;
                        });
                      },
                      icon: Icon(
                        _obscurePassword
                            ? Icons.visibility_off_outlined
                            : Icons.visibility_outlined,
                      ),
                    ),
                    validator: (value) {
                      if (value == null || value.isEmpty) {
                        return 'Password baru wajib diisi.';
                      }

                      if (!PasswordRules.isValid(value)) {
                        return 'Password belum memenuhi ketentuan.';
                      }

                      return null;
                    },
                    onChanged: (_) => setState(() {}),
                  ),

                  const SizedBox(height: 13),

                  // Petunjuk aturan password diperbarui secara langsung.
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(14),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: AuthColors.border),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Ketentuan password',
                          style: TextStyle(
                            color: AuthColors.berry,
                            fontWeight: FontWeight.bold,
                            fontSize: 12,
                          ),
                        ),
                        const SizedBox(height: 11),
                        PasswordRequirement(
                          label: 'Minimal 8 karakter',
                          fulfilled: PasswordRules.minLength(
                            _passwordController.text,
                          ),
                        ),
                        const SizedBox(height: 8),
                        PasswordRequirement(
                          label: 'Minimal 1 huruf besar (A–Z)',
                          fulfilled: PasswordRules.hasUppercase(
                            _passwordController.text,
                          ),
                        ),
                        const SizedBox(height: 8),
                        PasswordRequirement(
                          label: 'Minimal 1 angka (0–9)',
                          fulfilled: PasswordRules.hasNumber(
                            _passwordController.text,
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 19),

                  AuthTextField(
                    label: 'Konfirmasi password baru',
                    hint: 'Ulangi password baru',
                    controller: _confirmationController,
                    obscureText: _obscureConfirmation,
                    textInputAction: TextInputAction.done,
                    prefixIcon: Icons.lock_outline,
                    suffixIcon: IconButton(
                      onPressed: () {
                        setState(() {
                          _obscureConfirmation =
                              !_obscureConfirmation;
                        });
                      },
                      icon: Icon(
                        _obscureConfirmation
                            ? Icons.visibility_off_outlined
                            : Icons.visibility_outlined,
                      ),
                    ),
                    validator: (value) {
                      if (value == null || value.isEmpty) {
                        return 'Konfirmasi password wajib diisi.';
                      }

                      if (value != _passwordController.text) {
                        return 'Konfirmasi password tidak sama.';
                      }

                      return null;
                    },
                  ),

                  const SizedBox(height: 25),

                  AuthButton(
                    label: 'Simpan password baru',
                    loading: _loading,
                    onPressed: _submit,
                  ),

                  if (!_isForcedChange) ...[
                    const SizedBox(height: 10),
                    SizedBox(
                      width: double.infinity,
                      child: TextButton(
                        onPressed: _loading
                            ? null
                            : () => Navigator.pop(context),
                        child: const Text(
                          'Batal',
                          style: TextStyle(
                            color: AuthColors.muted,
                          ),
                        ),
                      ),
                    ),
                  ],
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}


// ============================================================
// BERANDA DAN KATALOG MENU PELANGGAN
// ============================================================

class CustomerHomeScreen extends StatefulWidget {
  final Customer customer;

  const CustomerHomeScreen({super.key, required this.customer});

  @override
  State<CustomerHomeScreen> createState() => _CustomerHomeScreenState();
}

class _CustomerHomeScreenState extends State<CustomerHomeScreen> {
  // Membuka halaman pengaturan password untuk pelanggan yang sudah login.
Future<void> _openPasswordChange() async {
  await Navigator.of(context).push<void>(
    MaterialPageRoute(
      builder: (_) => CustomerChangePasswordScreen(
        customer: widget.customer,
      ),
    ),
  );
}
  // Data menu diambil langsung dari REST API Laravel.
  List<Map<String, dynamic>> _menus = [];

  bool _isLoading = true;
  bool _isLoggingOut = false;

  String? _errorMessage;
  String _searchQuery = '';
  String _selectedCategory = 'Semua';

  @override
  void initState() {
    super.initState();
    _fetchMenus();
  }

  // Mengambil katalog menu dari endpoint GET /api/menus.
  Future<void> _fetchMenus() async {
    if (mounted && !_isLoading) {
      setState(() {
        _isLoading = true;
        _errorMessage = null;
      });
    }

    try {
      final menus = await customerApi.getMenus();

      if (!mounted) return;

      setState(() {
        _menus = menus;
        _errorMessage = null;
        _isLoading = false;
      });
    } on ApiException catch (e) {
      if (!mounted) return;

      setState(() {
        _errorMessage = e.message;
        _isLoading = false;
      });
    } catch (_) {
      if (!mounted) return;

      setState(() {
        _errorMessage = 'Gagal mengambil katalog menu. Coba kembali.';
        _isLoading = false;
      });
    }
  }

  // Kategori dibuat dari data menu yang diterima dari server.
  String _categoryOf(Map<String, dynamic> menu) {
    final category = menu['category']?.toString().trim() ?? '';
    return category.isEmpty ? 'Lainnya' : category;
  }

  List<String> get _categories {
    final categories = _menus.map(_categoryOf).toSet().toList()..sort();

    return ['Semua', ...categories];
  }

  // Pencarian dan filter kategori hanya mengolah data yang sudah diterima.
  List<Map<String, dynamic>> get _filteredMenus {
    final query = _searchQuery.trim().toLowerCase();

    return _menus.where((menu) {
      final name = (menu['name'] ?? '').toString().toLowerCase();
      final code = (menu['code'] ?? '').toString().toLowerCase();
      final category = _categoryOf(menu);

      final matchesQuery =
          query.isEmpty || name.contains(query) || code.contains(query);

      final matchesCategory =
          _selectedCategory == 'Semua' || category == _selectedCategory;

      return matchesQuery && matchesCategory;
    }).toList();
  }

  // Mengubah nominal harga menjadi format Rupiah.
  String _formatRupiah(dynamic value) {
    final amount = value is num ? value.round() : int.tryParse('$value') ?? 0;

    final formatted = amount.toString().replaceAllMapped(
      RegExp(r'\B(?=(\d{3})+(?!\d))'),
      (match) => '.',
    );

    return 'Rp $formatted';
  }

  // Ikon menyesuaikan kategori karena API belum menyediakan gambar menu.
  IconData _categoryIcon(String category) {
    final value = category.toLowerCase();

    if (value.contains('makanan') ||
        value.contains('snack') ||
        value.contains('dessert')) {
      return Icons.restaurant_outlined;
    }

    return Icons.local_cafe_outlined;
  }

  // Logout mencabut token melalui API dan mengembalikan pengguna ke login.
  Future<void> _logout() async {
    if (_isLoggingOut) return;

    setState(() => _isLoggingOut = true);

    try {
      await customerApi.logout();

      if (!mounted) return;

      Navigator.of(context).pushAndRemoveUntil(
        MaterialPageRoute(builder: (_) => const CustomerLoginScreen()),
        (route) => false,
      );
    } on ApiException catch (e) {
      if (!mounted) return;
      showAuthMessage(context, e.message);
    } catch (_) {
      if (!mounted) return;
      showAuthMessage(context, 'Tidak dapat logout. Coba kembali.');
    } finally {
      if (mounted) {
        setState(() => _isLoggingOut = false);
      }
    }
  }

  // Kartu informasi untuk kondisi loading, error, dan katalog kosong.
  Widget _buildInfoCard({
    required IconData icon,
    required String title,
    required String description,
    Widget? action,
  }) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        border: Border.all(color: AuthColors.border),
      ),
      child: Column(
        children: [
          Icon(icon, color: AuthColors.dustyRose, size: 36),
          const SizedBox(height: 12),
          Text(
            title,
            textAlign: TextAlign.center,
            style: const TextStyle(
              color: AuthColors.berry,
              fontWeight: FontWeight.bold,
              fontSize: 15,
            ),
          ),
          const SizedBox(height: 7),
          Text(
            description,
            textAlign: TextAlign.center,
            style: const TextStyle(
              color: AuthColors.muted,
              fontSize: 12,
              height: 1.5,
            ),
          ),
          if (action != null) ...[const SizedBox(height: 15), action],
        ],
      ),
    );
  }

  // Menampilkan menu, status stok, serta tombol tambah ke keranjang.
  Widget _buildMenuCard(Map<String, dynamic> menu) {
    final name = (menu['name'] ?? 'Menu').toString();
    final code = (menu['code'] ?? '-').toString();
    final category = _categoryOf(menu);
    final price = _formatRupiah(menu['selling_price']);

    final isAvailable = menu['is_available'] == true;

    final status =
        (menu['availability_label'] ??
                (isAvailable ? 'Tersedia' : 'Tidak tersedia'))
            .toString();

    final statusColor = isAvailable
        ? Colors.green.shade700
        : Colors.red.shade700;

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AuthColors.border),
      ),
      child: Row(
        children: [
          Container(
            width: 52,
            height: 52,
            decoration: BoxDecoration(
              color: AuthColors.blush.withValues(alpha: 0.45),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(
              _categoryIcon(category),
              color: AuthColors.berry,
              size: 27,
            ),
          ),
          const SizedBox(width: 13),

          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  name,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(
                    color: AuthColors.text,
                    fontSize: 13,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  '$code • $category',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(color: AuthColors.muted, fontSize: 10),
                ),
                const SizedBox(height: 8),
                Text(
                  price,
                  style: const TextStyle(
                    color: AuthColors.berry,
                    fontWeight: FontWeight.bold,
                    fontSize: 13,
                  ),
                ),
              ],
            ),
          ),

          const SizedBox(width: 8),

          Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                constraints: const BoxConstraints(maxWidth: 85),
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 6),
                decoration: BoxDecoration(
                  color: statusColor.withValues(alpha: 0.10),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Text(
                  status,
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: statusColor,
                    fontSize: 9,
                    fontWeight: FontWeight.w700,
                  ),
                ),
              ),

              // Menu yang tidak tersedia tidak dapat ditambahkan.
              IconButton(
                tooltip: 'Tambah ke keranjang',
                onPressed: isAvailable ? () => _addToCart(menu) : null,
                icon: const Icon(Icons.add_circle_outline),
                color: AuthColors.berry,
                disabledColor: AuthColors.muted.withValues(alpha: 0.35),
                visualDensity: VisualDensity.compact,
                constraints: const BoxConstraints.tightFor(
                  width: 40,
                  height: 36,
                ),
                padding: EdgeInsets.zero,
              ),
            ],
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return AuthBackground(
      child: RefreshIndicator(
        color: AuthColors.berry,
        onRefresh: _fetchMenus,
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.fromLTRB(22, 18, 22, 28),
          children: [
            Stack(
              alignment: Alignment.topCenter,
              children: [
                const AuthBrand(),

                // Tombol untuk membuka keranjang dan melihat jumlah porsi.
                Positioned(
                  left: 0,
                  top: 0,
                  child: IconButton(
                    tooltip: 'Keranjang',
                    onPressed: _openCart,
                    icon: Stack(
                      clipBehavior: Clip.none,
                      children: [
                        const Icon(
                          Icons.shopping_bag_outlined,
                          color: AuthColors.berry,
                          size: 25,
                        ),
                        if (_cartCount > 0)
                          Positioned(
                            right: -8,
                            top: -7,
                            child: Container(
                              padding: const EdgeInsets.all(4),
                              constraints: const BoxConstraints(
                                minWidth: 18,
                                minHeight: 18,
                              ),
                              decoration: const BoxDecoration(
                                color: AuthColors.dustyRose,
                                shape: BoxShape.circle,
                              ),
                              child: Text(
                                _cartCount > 99 ? '99+' : '$_cartCount',
                                textAlign: TextAlign.center,
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 9,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ),
                      ],
                    ),
                  ),
                ),

                // Tombol logout tetap tersedia.
                Positioned(
                  right: 0,
                  top: 0,
                  child: IconButton(
                    tooltip: 'Keluar',
                    onPressed: _isLoggingOut ? null : _logout,
                    icon: _isLoggingOut
                        ? const SizedBox(
                            width: 19,
                            height: 19,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: AuthColors.berry,
                            ),
                          )
                        : const Icon(Icons.logout, color: AuthColors.berry),
                  ),
                ),
              ],
            ),

            const SizedBox(height: 30),

            // Identitas pelanggan yang sedang login.
            Text(
              'Halo, ${widget.customer.name}',
              style: const TextStyle(
                color: AuthColors.berry,
                fontSize: 23,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 5),
            const Text(
              'Selamat datang di Kedai Kopi Senja.',
              style: TextStyle(color: AuthColors.muted, fontSize: 12),
            ),

            const SizedBox(height: 27),

            const SizedBox(height: 17),

            // Akses riwayat pesanan milik pelanggan yang sedang login.
            SizedBox(
              width: double.infinity,
              child: OutlinedButton.icon(
                onPressed: _openOrderHistory,
                icon: const Icon(Icons.receipt_long_outlined),
                label: const Text('Riwayat pesanan'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: AuthColors.berry,
                  side: const BorderSide(color: AuthColors.border),
                  padding: const EdgeInsets.symmetric(vertical: 13),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
            ),

            const SizedBox(height: 25),

            const SizedBox(height: 10),

            // Akses pelanggan untuk mengubah password akun secara mandiri.
            SizedBox(
              width: double.infinity,
              child: OutlinedButton.icon(
                onPressed: _openPasswordChange,
                icon: const Icon(Icons.lock_outline),
                label: const Text('Ganti password'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: AuthColors.berry,
                  side: const BorderSide(color: AuthColors.border),
                  padding: const EdgeInsets.symmetric(vertical: 13),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
            ),

            // Judul katalog dan jumlah menu dari server.
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Menu kami',
                  style: TextStyle(
                    color: AuthColors.berry,
                    fontSize: 19,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                Text(
                  '${_menus.length} menu',
                  style: const TextStyle(color: AuthColors.muted, fontSize: 11),
                ),
              ],
            ),

            const SizedBox(height: 14),

            // Pencarian berdasarkan nama atau kode menu.
            TextField(
              onChanged: (value) {
                setState(() => _searchQuery = value);
              },
              decoration: InputDecoration(
                hintText: 'Cari nama atau kode menu',
                hintStyle: const TextStyle(
                  color: Color(0xFFB9A6AE),
                  fontSize: 12,
                ),
                prefixIcon: const Icon(
                  Icons.search,
                  color: AuthColors.dustyRose,
                ),
                filled: true,
                fillColor: Colors.white,
                contentPadding: const EdgeInsets.symmetric(
                  horizontal: 14,
                  vertical: 13,
                ),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: const BorderSide(color: AuthColors.border),
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: const BorderSide(color: AuthColors.border),
                ),
                focusedBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: const BorderSide(
                    color: AuthColors.dustyRose,
                    width: 1.4,
                  ),
                ),
              ),
            ),

            const SizedBox(height: 14),

            // Filter kategori dibentuk berdasarkan kategori yang tersedia.
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: _categories.map((category) {
                  final selected = _selectedCategory == category;

                  return Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: FilterChip(
                      label: Text(category),
                      selected: selected,
                      showCheckmark: false,
                      onSelected: (_) {
                        setState(() {
                          _selectedCategory = category;
                        });
                      },
                      selectedColor: AuthColors.blush,
                      backgroundColor: Colors.white,
                      side: BorderSide(
                        color: selected
                            ? AuthColors.dustyRose
                            : AuthColors.border,
                      ),
                      labelStyle: TextStyle(
                        color: selected ? AuthColors.berry : AuthColors.muted,
                        fontSize: 11,
                        fontWeight: selected
                            ? FontWeight.w700
                            : FontWeight.normal,
                      ),
                    ),
                  );
                }).toList(),
              ),
            ),

            const SizedBox(height: 18),

            // Menampilkan kondisi sesuai hasil pemuatan katalog.
            if (_isLoading && _menus.isEmpty)
              _buildInfoCard(
                icon: Icons.local_cafe_outlined,
                title: 'Memuat menu',
                description: 'Sedang mengambil katalog dari server.',
                action: const CircularProgressIndicator(
                  color: AuthColors.berry,
                  strokeWidth: 2,
                ),
              )
            else if (_errorMessage != null && _menus.isEmpty)
              _buildInfoCard(
                icon: Icons.wifi_off_outlined,
                title: 'Katalog belum dapat dimuat',
                description: _errorMessage!,
                action: TextButton.icon(
                  onPressed: _fetchMenus,
                  icon: const Icon(Icons.refresh),
                  label: const Text('Coba lagi'),
                ),
              )
            else if (_filteredMenus.isEmpty)
              _buildInfoCard(
                icon: Icons.search_off,
                title: 'Menu tidak ditemukan',
                description:
                    _searchQuery.isNotEmpty || _selectedCategory != 'Semua'
                    ? 'Coba ubah kata pencarian atau pilih kategori lain.'
                    : 'Belum ada menu yang tersedia.',
              )
            else ...[
              if (_errorMessage != null) ...[
                AuthErrorBanner(message: _errorMessage!),
                const SizedBox(height: 12),
              ],
              ..._filteredMenus.map(_buildMenuCard),
            ],

            const SizedBox(height: 10),

            const Center(
              child: Text(
                'Tarik layar ke bawah untuk memperbarui katalog.',
                textAlign: TextAlign.center,
                style: TextStyle(color: AuthColors.muted, fontSize: 10),
              ),
            ),
          ],
        ),
      ),
    );
  }

  // Menyimpan menu yang dipilih pelanggan berdasarkan ID menu.
  final Map<int, Map<String, dynamic>> _cart = {};

  // Total porsi yang ada di keranjang.
  int get _cartCount {
    return _cart.values.fold<int>(
      0,
      (total, item) => total + (int.tryParse('${item['quantity']}') ?? 0),
    );
  }

  // Menambahkan menu yang tersedia ke keranjang.
  void _addToCart(Map<String, dynamic> menu) {
    if (menu['is_available'] != true) return;

    final id = int.tryParse('${menu['id']}');
    if (id == null) return;

    setState(() {
      final existingItem = _cart[id];

      if (existingItem == null) {
        _cart[id] = {...menu, 'quantity': 1};
      } else {
        final quantity = int.tryParse('${existingItem['quantity']}') ?? 1;

        // Batasi jumlah sesuai validasi kuantitas pada API.
        if (quantity < 999) {
          existingItem['quantity'] = quantity + 1;
        }
      }
    });

    showAuthMessage(
      context,
      '${menu['name']} ditambahkan ke keranjang.',
      success: true,
    );
  }

  // Sinkronkan perubahan kuantitas dari halaman keranjang.
  void _syncCart(List<Map<String, dynamic>> updatedItems) {
    if (!mounted) return;

    setState(() {
      _cart.clear();

      for (final item in updatedItems) {
        final id = int.tryParse('${item['id']}');

        if (id != null) {
          _cart[id] = Map<String, dynamic>.from(item);
        }
      }
    });
  }

  // Membuka riwayat pesanan menggunakan token pelanggan yang sedang aktif.
  Future<void> _openOrderHistory() async {
    await Navigator.of(context).push<void>(
      MaterialPageRoute(
        builder: (_) => CustomerOrderHistoryScreen(apiService: customerApi),
      ),
    );
  }

  // Buka halaman keranjang dengan data menu yang sudah dipilih.
  Future<void> _openCart() async {
    if (_cart.isEmpty) {
      showAuthMessage(context, 'Keranjang masih kosong.');
      return;
    }

    await Navigator.of(context).push<void>(
      MaterialPageRoute(
        builder: (_) => CustomerCartScreen(
          initialItems: _cart.values
              .map((item) => Map<String, dynamic>.from(item))
              .toList(),
          apiService: customerApi,
          onCartChanged: _syncCart,
          onOrderCompleted: _handleOrderCompleted,
        ),
      ),
    );
  }

  // Kosongkan keranjang dan perbarui status menu setelah pesanan sukses.
  void _handleOrderCompleted() {
    if (!mounted) return;

    setState(() => _cart.clear());
    _fetchMenus();
  }
}
