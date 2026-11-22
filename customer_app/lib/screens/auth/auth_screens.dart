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
            builder: (_) => CustomerHomeScreen(customer: updatedCustomer),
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

      showAuthMessage(context, 'Terjadi kesalahan. Silakan coba kembali.');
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
              title: _isForcedChange ? 'Ganti password' : 'Ubah password',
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
                            _obscureCurrentPassword = !_obscureCurrentPassword;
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
                          _obscureConfirmation = !_obscureConfirmation;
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
                          style: TextStyle(color: AuthColors.muted),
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
// BERANDA UTAMA DAN NAVIGASI PELANGGAN
// ============================================================

class CustomerHomeScreen extends StatefulWidget {
  final Customer customer;

  const CustomerHomeScreen({super.key, required this.customer});

  @override
  State<CustomerHomeScreen> createState() => _CustomerHomeScreenState();
}

class _CustomerHomeScreenState extends State<CustomerHomeScreen> {
  // Tab: 0 Beranda, 1 Riwayat, 2 Keranjang, 3 Akun.
  int _selectedTab = 0;

  // Data katalog dan status pemuatan dari REST API.
  List<Map<String, dynamic>> _menus = [];
  bool _isLoading = true;
  bool _isLoggingOut = false;
  String? _errorMessage;
  String _searchQuery = '';
  String _selectedCategory = 'Semua';

  // Keranjang disimpan di halaman utama agar tetap ada saat berpindah tab.
  final Map<int, Map<String, dynamic>> _cart = {};

  int get _cartCount => _cart.values.fold<int>(
    0,
    (total, item) => total + (int.tryParse('${item['quantity']}') ?? 0),
  );

  @override
  void initState() {
    super.initState();
    _fetchMenus();
  }

  // Membuka pengaturan password setelah pelanggan berhasil login.
  Future<void> _openPasswordChange() async {
    await Navigator.of(context).push<void>(
      MaterialPageRoute(
        builder: (_) => CustomerChangePasswordScreen(customer: widget.customer),
      ),
    );
  }

  // Mengambil katalog menu dari endpoint GET /api/menus.
  Future<void> _fetchMenus() async {
    if (mounted) {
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
        _isLoading = false;
        _errorMessage = null;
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

  String _categoryOf(Map<String, dynamic> menu) {
    final category = menu['category']?.toString().trim() ?? '';
    return category.isEmpty ? 'Lainnya' : category;
  }

  List<String> get _categories {
    final categories = _menus.map(_categoryOf).toSet().toList()..sort();
    return ['Semua', ...categories];
  }

  // Pencarian berdasarkan nama/kode serta filter kategori dilakukan di sisi aplikasi.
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

  String _formatRupiah(dynamic value) {
    final amount = value is num ? value.round() : int.tryParse('$value') ?? 0;
    final formatted = amount.toString().replaceAllMapped(
      RegExp(r'\B(?=(\d{3})+(?!\d))'),
      (match) => '.',
    );
    return 'Rp $formatted';
  }

  IconData _categoryIcon(String category) {
    final value = category.toLowerCase();
    if (value.contains('makanan') ||
        value.contains('snack') ||
        value.contains('dessert')) {
      return Icons.restaurant_outlined;
    }
    if (value.contains('non kopi') || value.contains('tea')) {
      return Icons.emoji_food_beverage_outlined;
    }
    return Icons.local_cafe_outlined;
  }

  // Tambahkan menu yang tersedia ke keranjang berdasarkan ID menu.
  void _addToCart(Map<String, dynamic> menu) {
    if (menu['is_available'] != true) return;

    final id = int.tryParse('${menu['id']}');
    if (id == null) return;

    setState(() {
      final existing = _cart[id];
      if (existing == null) {
        _cart[id] = {...menu, 'quantity': 1};
      } else {
        final quantity = int.tryParse('${existing['quantity']}') ?? 1;
        if (quantity < 999) existing['quantity'] = quantity + 1;
      }
    });

    showAuthMessage(
      context,
      '${menu['name']} ditambahkan ke keranjang.',
      success: true,
    );
  }

  // Sinkronkan perubahan jumlah dan penghapusan item dari halaman keranjang.
  void _syncCart(List<Map<String, dynamic>> updatedItems) {
    if (!mounted) return;

    setState(() {
      _cart
        ..clear()
        ..addEntries(
          updatedItems
              .map((item) {
                final id = int.tryParse('${item['id']}');
                return MapEntry(id ?? -1, Map<String, dynamic>.from(item));
              })
              .where((entry) => entry.key > 0),
        );
    });
  }

  // Checkout yang berhasil mengosongkan keranjang dan membuka tab riwayat.
  void _handleOrderCompleted() {
    if (!mounted) return;

    setState(() {
      _cart.clear();
      _selectedTab = 1;
    });
    _fetchMenus();
  }

  void _selectTab(int index) {
    if (index < 0 || index > 3) return;
    setState(() => _selectedTab = index);

    // Refresh katalog ketika pelanggan memilih kembali tab Beranda.
    if (index == 0) _fetchMenus();
  }

  // Logout meminta konfirmasi terlebih dahulu agar tidak tertekan tanpa sengaja.
  Future<void> _confirmLogout() async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (dialogContext) => AlertDialog(
        backgroundColor: Colors.white,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
        title: const Text(
          'Keluar dari akun?',
          style: TextStyle(
            color: AuthColors.berry,
            fontWeight: FontWeight.bold,
          ),
        ),
        content: const Text(
          'Kamu perlu login kembali untuk memesan menu.',
          style: TextStyle(color: AuthColors.muted, fontSize: 13),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(dialogContext, false),
            child: const Text('Batal'),
          ),
          FilledButton(
            style: FilledButton.styleFrom(
              backgroundColor: AuthColors.berry,
              foregroundColor: Colors.white,
            ),
            onPressed: () => Navigator.pop(dialogContext, true),
            child: const Text('Keluar'),
          ),
        ],
      ),
    );

    if (confirmed == true && mounted) await _logout();
  }

  // Logout mencabut token aktif melalui API lalu mengembalikan pelanggan ke login.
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
      if (mounted) showAuthMessage(context, e.message);
    } catch (_) {
      if (mounted) {
        showAuthMessage(context, 'Tidak dapat logout. Coba kembali.');
      }
    } finally {
      if (mounted) setState(() => _isLoggingOut = false);
    }
  }

  Widget _buildBrandMark() {
    return Row(
      children: [
        Container(
          width: 46,
          height: 46,
          padding: const EdgeInsets.all(3),
          decoration: BoxDecoration(
            color: Colors.white,
            shape: BoxShape.circle,
            border: Border.all(color: AuthColors.blush, width: 2),
          ),
          child: ClipOval(
            child: Image.asset(
              'assets/images/kedai_splash_logo.png',
              fit: BoxFit.cover,
              errorBuilder: (_, _, _) =>
                  const Icon(Icons.local_cafe, color: AuthColors.berry),
            ),
          ),
        ),
        const SizedBox(width: 10),
        const Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'KEDAI KOPI SENJA',
              style: TextStyle(
                color: AuthColors.berry,
                fontWeight: FontWeight.w900,
                fontSize: 12,
                letterSpacing: 1.5,
              ),
            ),
            SizedBox(height: 3),
            Text(
              'COFFEE • COMFORT • MOMENTS',
              style: TextStyle(
                color: AuthColors.muted,
                fontSize: 8,
                letterSpacing: 1,
                fontWeight: FontWeight.w600,
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildSearchField() {
    return TextField(
      onChanged: (value) => setState(() => _searchQuery = value),
      style: const TextStyle(
        color: AuthColors.text,
        fontSize: 13,
        fontWeight: FontWeight.w500,
      ),
      decoration: InputDecoration(
        hintText: 'Cari kopi, minuman, atau makanan...',
        hintStyle: const TextStyle(color: AuthColors.muted, fontSize: 12),
        prefixIcon: const Icon(
          Icons.search_rounded,
          color: AuthColors.berry,
          size: 21,
        ),
        filled: true,
        fillColor: Colors.white,
        contentPadding: const EdgeInsets.symmetric(vertical: 14),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(15),
          borderSide: const BorderSide(color: AuthColors.border),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(15),
          borderSide: const BorderSide(color: AuthColors.border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(15),
          borderSide: const BorderSide(color: AuthColors.berry, width: 1.5),
        ),
      ),
    );
  }

  Widget _buildCategoryFilters() {
    return SizedBox(
      height: 40,
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        itemCount: _categories.length,
        separatorBuilder: (_, _) => const SizedBox(width: 8),
        itemBuilder: (context, index) {
          final category = _categories[index];
          final selected = _selectedCategory == category;

          return ChoiceChip(
            label: Text(category),
            selected: selected,
            onSelected: (_) => setState(() => _selectedCategory = category),
            showCheckmark: false,
            selectedColor: AuthColors.berry,
            backgroundColor: Colors.white,
            side: BorderSide(
              color: selected ? AuthColors.berry : AuthColors.border,
            ),
            labelStyle: TextStyle(
              color: selected ? Colors.white : AuthColors.text,
              fontSize: 11,
              fontWeight: FontWeight.w700,
            ),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(22),
            ),
          );
        },
      ),
    );
  }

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
        borderRadius: BorderRadius.circular(18),
        border: Border.all(color: AuthColors.border),
      ),
      child: Column(
        children: [
          Icon(icon, color: AuthColors.berry, size: 38),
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

  // Kartu katalog dua kolom dengan status dan tombol tambah keranjang.
  Widget _buildMenuCard(Map<String, dynamic> menu) {
    final name = menu['name']?.toString() ?? 'Menu';
    final category = _categoryOf(menu);
    final code = menu['code']?.toString() ?? '-';
    final isAvailable = menu['is_available'] == true;
    final status =
        menu['availability_label']?.toString() ??
        (isAvailable ? 'Tersedia' : 'Tidak tersedia');
    final statusColor = isAvailable
        ? Colors.green.shade800
        : Colors.red.shade700;

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(17),
        border: Border.all(color: AuthColors.border),
        boxShadow: [
          BoxShadow(
            color: AuthColors.berry.withValues(alpha: 0.07),
            blurRadius: 12,
            offset: const Offset(0, 5),
          ),
        ],
      ),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Stack(
            children: [
              Container(
                height: 112,
                width: double.infinity,
                decoration: const BoxDecoration(
                  gradient: LinearGradient(
                    begin: Alignment.topLeft,
                    end: Alignment.bottomRight,
                    colors: [Color(0xFFF2DFE6), Color(0xFFE8C8D4)],
                  ),
                ),
                child: Icon(
                  _categoryIcon(category),
                  size: 48,
                  color: AuthColors.berry,
                ),
              ),
              Positioned(
                left: 9,
                top: 9,
                child: Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 8,
                    vertical: 5,
                  ),
                  decoration: BoxDecoration(
                    color: isAvailable ? Colors.white : const Color(0xFFFFEEEE),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    status,
                    style: TextStyle(
                      color: statusColor,
                      fontSize: 9,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                ),
              ),
            ],
          ),
          Expanded(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(11, 10, 11, 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    name,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      color: AuthColors.text,
                      fontSize: 12,
                      height: 1.2,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    '$category • $code',
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      color: AuthColors.muted,
                      fontSize: 9,
                    ),
                  ),
                  const Spacer(),
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          _formatRupiah(menu['selling_price']),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            color: AuthColors.berry,
                            fontSize: 11,
                            fontWeight: FontWeight.w900,
                          ),
                        ),
                      ),
                      Material(
                        color: isAvailable
                            ? AuthColors.berry
                            : AuthColors.border,
                        shape: const CircleBorder(),
                        child: InkWell(
                          customBorder: const CircleBorder(),
                          onTap: isAvailable ? () => _addToCart(menu) : null,
                          child: SizedBox(
                            width: 32,
                            height: 32,
                            child: Icon(
                              isAvailable ? Icons.add : Icons.block,
                              color: isAvailable
                                  ? Colors.white
                                  : AuthColors.muted,
                              size: 18,
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildHomeTab() {
    return SafeArea(
      bottom: false,
      child: RefreshIndicator(
        color: AuthColors.berry,
        onRefresh: _fetchMenus,
        child: ListView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.fromLTRB(20, 14, 20, 28),
          children: [
            _buildBrandMark(),
            const SizedBox(height: 20),
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                  colors: [AuthColors.berry, Color(0xFF4B2638)],
                ),
                borderRadius: BorderRadius.circular(22),
                boxShadow: [
                  BoxShadow(
                    color: AuthColors.berry.withValues(alpha: 0.22),
                    blurRadius: 18,
                    offset: const Offset(0, 8),
                  ),
                ],
              ),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'SELAMAT DATANG',
                          style: TextStyle(
                            color: Color(0xFFEFCBD8),
                            fontSize: 9,
                            fontWeight: FontWeight.w800,
                            letterSpacing: 1.7,
                          ),
                        ),
                        const SizedBox(height: 7),
                        Text(
                          widget.customer.name,
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            color: Colors.white,
                            fontSize: 20,
                            height: 1.15,
                            fontWeight: FontWeight.w900,
                          ),
                        ),
                        const SizedBox(height: 8),
                        const Text(
                          'Temukan teman terbaik untuk harimu.',
                          style: TextStyle(
                            color: Color(0xFFF4E5EA),
                            fontSize: 11,
                            height: 1.4,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  Container(
                    width: 66,
                    height: 66,
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.13),
                      shape: BoxShape.circle,
                      border: Border.all(
                        color: Colors.white.withValues(alpha: 0.35),
                      ),
                    ),
                    child: const Icon(
                      Icons.local_cafe_rounded,
                      color: Colors.white,
                      size: 35,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 22),
            _buildSearchField(),
            const SizedBox(height: 21),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Kategori',
                  style: TextStyle(
                    color: AuthColors.text,
                    fontSize: 16,
                    fontWeight: FontWeight.w900,
                  ),
                ),
                Text(
                  '${_menus.length} menu',
                  style: const TextStyle(
                    color: AuthColors.muted,
                    fontSize: 10,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 11),
            _buildCategoryFilters(),
            const SizedBox(height: 21),
            const Text(
              'Menu favoritmu',
              style: TextStyle(
                color: AuthColors.text,
                fontSize: 17,
                fontWeight: FontWeight.w900,
              ),
            ),
            const SizedBox(height: 12),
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
                    ? 'Ubah kata pencarian atau pilih kategori lain.'
                    : 'Belum ada menu yang tersedia.',
              )
            else ...[
              if (_errorMessage != null) ...[
                AuthErrorBanner(message: _errorMessage!),
                const SizedBox(height: 10),
              ],
              GridView.builder(
                itemCount: _filteredMenus.length,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 12,
                  mainAxisSpacing: 12,
                  childAspectRatio: 0.70,
                ),
                itemBuilder: (context, index) =>
                    _buildMenuCard(_filteredMenus[index]),
              ),
            ],
            const SizedBox(height: 15),
            const Text(
              'Tarik layar ke bawah untuk memperbarui katalog.',
              textAlign: TextAlign.center,
              style: TextStyle(color: AuthColors.muted, fontSize: 10),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildProfileAction({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
    Color? iconColor,
  }) {
    return Material(
      color: Colors.white,
      child: InkWell(
        onTap: onTap,
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
          child: Row(
            children: [
              Container(
                width: 39,
                height: 39,
                decoration: BoxDecoration(
                  color: AuthColors.blush,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(
                  icon,
                  color: iconColor ?? AuthColors.berry,
                  size: 20,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      title,
                      style: const TextStyle(
                        color: AuthColors.text,
                        fontWeight: FontWeight.w800,
                        fontSize: 12,
                      ),
                    ),
                    const SizedBox(height: 3),
                    Text(
                      subtitle,
                      style: const TextStyle(
                        color: AuthColors.muted,
                        fontSize: 10,
                      ),
                    ),
                  ],
                ),
              ),
              const Icon(
                Icons.chevron_right_rounded,
                color: AuthColors.berry,
                size: 23,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildProfileTab() {
    final displayName = widget.customer.name.trim().isEmpty
        ? 'Pelanggan'
        : widget.customer.name.trim();
    final initial = displayName.substring(0, 1).toUpperCase();

    return SafeArea(
      bottom: false,
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 20, 20, 30),
        children: [
          const Text(
            'Akun',
            style: TextStyle(
              color: AuthColors.text,
              fontSize: 27,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 16),
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [AuthColors.berry, Color(0xFF4B2638)],
              ),
              borderRadius: BorderRadius.circular(22),
              boxShadow: [
                BoxShadow(
                  color: AuthColors.berry.withValues(alpha: 0.2),
                  blurRadius: 18,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      width: 68,
                      height: 68,
                      decoration: BoxDecoration(
                        color: const Color(0xFFF5E7EC),
                        shape: BoxShape.circle,
                        border: Border.all(color: Colors.white, width: 3),
                      ),
                      alignment: Alignment.center,
                      child: Text(
                        initial,
                        style: const TextStyle(
                          color: AuthColors.berry,
                          fontSize: 27,
                          fontWeight: FontWeight.w900,
                        ),
                      ),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Halo, selamat datang',
                            style: TextStyle(
                              color: Color(0xFFF0D8E1),
                              fontSize: 10,
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                          const SizedBox(height: 5),
                          Text(
                            displayName,
                            maxLines: 2,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 18,
                              height: 1.15,
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                          const SizedBox(height: 5),
                          Text(
                            widget.customer.phone,
                            style: const TextStyle(
                              color: Color(0xFFF0D8E1),
                              fontSize: 11,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 19),
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.symmetric(
                    horizontal: 14,
                    vertical: 12,
                  ),
                  decoration: BoxDecoration(
                    color: Colors.white.withValues(alpha: 0.13),
                    borderRadius: BorderRadius.circular(13),
                    border: Border.all(
                      color: Colors.white.withValues(alpha: 0.2),
                    ),
                  ),
                  child: const Row(
                    children: [
                      Icon(
                        Icons.local_cafe_rounded,
                        color: Colors.white,
                        size: 19,
                      ),
                      SizedBox(width: 9),
                      Expanded(
                        child: Text(
                          'Nikmati setiap momen di Kedai Kopi Senja.',
                          style: TextStyle(
                            color: Colors.white,
                            fontSize: 11,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 23),
          const Text(
            'Akses cepat',
            style: TextStyle(
              color: AuthColors.text,
              fontSize: 17,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 11),
          Row(
            children: [
              Expanded(
                child: _buildQuickProfileCard(
                  icon: Icons.receipt_long_outlined,
                  title: 'Pesanan saya',
                  subtitle: 'Lihat transaksi',
                  onTap: () => _selectTab(1),
                ),
              ),
              const SizedBox(width: 11),
              Expanded(
                child: _buildQuickProfileCard(
                  icon: Icons.shopping_bag_outlined,
                  title: 'Keranjang',
                  subtitle: '$_cartCount item dipilih',
                  onTap: () => _selectTab(2),
                ),
              ),
            ],
          ),
          const SizedBox(height: 23),
          const Text(
            'Informasi akun',
            style: TextStyle(
              color: AuthColors.text,
              fontSize: 17,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(17),
              border: Border.all(color: AuthColors.border),
            ),
            child: Column(
              children: [
                _buildProfileAction(
                  icon: Icons.person_outline_rounded,
                  title: 'Nama lengkap',
                  subtitle: displayName,
                  onTap: () =>
                      _showAccountInformation('Nama lengkap', displayName),
                ),
                Divider(height: 1, color: AuthColors.border, indent: 65),
                _buildProfileAction(
                  icon: Icons.phone_android_rounded,
                  title: 'Nomor HP',
                  subtitle: widget.customer.phone,
                  onTap: () => _showAccountInformation(
                    'Nomor HP',
                    widget.customer.phone,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 23),
          const Text(
            'Keamanan',
            style: TextStyle(
              color: AuthColors.text,
              fontSize: 17,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          Container(
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(17),
              border: Border.all(color: AuthColors.border),
            ),
            child: _buildProfileAction(
              icon: Icons.lock_outline_rounded,
              title: 'Ubah kata sandi',
              subtitle: 'Perbarui password akunmu',
              onTap: _openPasswordChange,
            ),
          ),
          const SizedBox(height: 22),
          SizedBox(
            height: 54,
            child: OutlinedButton.icon(
              onPressed: _isLoggingOut ? null : _confirmLogout,
              style: OutlinedButton.styleFrom(
                backgroundColor: Colors.white,
                foregroundColor: AuthColors.berry,
                side: const BorderSide(color: AuthColors.border, width: 1.2),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(15),
                ),
              ),
              icon: _isLoggingOut
                  ? const SizedBox(
                      width: 17,
                      height: 17,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Icon(Icons.logout_rounded),
              label: const Text(
                'Keluar dari akun',
                style: TextStyle(fontWeight: FontWeight.w800),
              ),
            ),
          ),
          const SizedBox(height: 17),
          const Center(
            child: Text(
              'KEDAI KOPI SENJA  •  CUSTOMER APP',
              style: TextStyle(
                color: AuthColors.muted,
                fontSize: 9,
                letterSpacing: 1.2,
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildQuickProfileCard({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.white,
      borderRadius: BorderRadius.circular(16),
      child: InkWell(
        borderRadius: BorderRadius.circular(16),
        onTap: onTap,
        child: Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(16),
            border: Border.all(color: AuthColors.border),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                width: 38,
                height: 38,
                decoration: BoxDecoration(
                  color: AuthColors.blush,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: AuthColors.berry, size: 21),
              ),
              const SizedBox(height: 12),
              Text(
                title,
                style: const TextStyle(
                  color: AuthColors.text,
                  fontSize: 12,
                  fontWeight: FontWeight.w900,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                subtitle,
                style: const TextStyle(color: AuthColors.muted, fontSize: 10),
              ),
            ],
          ),
        ),
      ),
    );
  }

  void _showAccountInformation(String title, String value) {
    showDialog<void>(
      context: context,
      builder: (dialogContext) => AlertDialog(
        backgroundColor: Colors.white,
        title: Text(
          title,
          style: const TextStyle(
            color: AuthColors.berry,
            fontWeight: FontWeight.bold,
          ),
        ),
        content: SelectableText(
          value,
          style: const TextStyle(color: AuthColors.text, fontSize: 14),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(dialogContext),
            child: const Text('Tutup'),
          ),
        ],
      ),
    );
  }

  Widget _buildBottomNavigation() {
    const labels = ['Beranda', 'Riwayat', 'Keranjang', 'Akun'];
    const icons = [
      Icons.home_rounded,
      Icons.receipt_long_rounded,
      Icons.shopping_bag_rounded,
      Icons.person_rounded,
    ];

    return SafeArea(
      top: false,
      child: Padding(
        padding: const EdgeInsets.fromLTRB(17, 3, 17, 9),
        child: SizedBox(
          height: 83,
          child: LayoutBuilder(
            builder: (context, constraints) {
              final center =
                  constraints.maxWidth * ((_selectedTab + 0.5) / labels.length);

              return Stack(
                clipBehavior: Clip.none,
                children: [
                  // Dasar navbar putih dengan sudut besar dan bayangan tegas.
                  Positioned.fill(
                    top: 15,
                    child: Container(
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(24),
                        border: Border.all(color: AuthColors.border),
                        boxShadow: [
                          BoxShadow(
                            color: AuthColors.berry.withValues(alpha: 0.12),
                            blurRadius: 18,
                            offset: const Offset(0, 6),
                          ),
                        ],
                      ),
                    ),
                  ),
                  Positioned.fill(
                    top: 14,
                    bottom: 3,
                    child: Row(
                      children: List.generate(labels.length, (index) {
                        final selected = _selectedTab == index;
                        final isCart = index == 2;
                        return Expanded(
                          child: InkWell(
                            borderRadius: BorderRadius.circular(18),
                            onTap: () => _selectTab(index),
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.end,
                              children: [
                                if (selected)
                                  const SizedBox(height: 39)
                                else
                                  Stack(
                                    clipBehavior: Clip.none,
                                    children: [
                                      Icon(
                                        icons[index],
                                        size: 23,
                                        color: AuthColors.muted,
                                      ),
                                      if (isCart && _cartCount > 0)
                                        Positioned(
                                          right: -8,
                                          top: -7,
                                          child: Container(
                                            constraints: const BoxConstraints(
                                              minWidth: 16,
                                              minHeight: 16,
                                            ),
                                            padding: const EdgeInsets.all(2),
                                            decoration: const BoxDecoration(
                                              color: AuthColors.dustyRose,
                                              shape: BoxShape.circle,
                                            ),
                                            child: Text(
                                              _cartCount > 99
                                                  ? '99+'
                                                  : '$_cartCount',
                                              textAlign: TextAlign.center,
                                              style: const TextStyle(
                                                color: Colors.white,
                                                fontSize: 8,
                                                fontWeight: FontWeight.w900,
                                              ),
                                            ),
                                          ),
                                        ),
                                    ],
                                  ),
                                const SizedBox(height: 4),
                                Text(
                                  labels[index],
                                  maxLines: 1,
                                  style: TextStyle(
                                    color: selected
                                        ? AuthColors.berry
                                        : AuthColors.muted,
                                    fontSize: 9,
                                    fontWeight: selected
                                        ? FontWeight.w900
                                        : FontWeight.w600,
                                  ),
                                ),
                                const SizedBox(height: 7),
                              ],
                            ),
                          ),
                        );
                      }),
                    ),
                  ),
                  // Ikon tab aktif menonjol ke atas seperti referensi navbar.
                  Positioned(
                    left: center - 29,
                    top: 0,
                    child: IgnorePointer(
                      child: Container(
                        width: 58,
                        height: 58,
                        decoration: BoxDecoration(
                          color: Colors.white,
                          shape: BoxShape.circle,
                          border: Border.all(color: AuthColors.berry, width: 3),
                          boxShadow: [
                            BoxShadow(
                              color: AuthColors.berry.withValues(alpha: 0.20),
                              blurRadius: 9,
                              offset: const Offset(0, 3),
                            ),
                          ],
                        ),
                        child: Icon(
                          icons[_selectedTab],
                          color: AuthColors.berry,
                          size: 27,
                        ),
                      ),
                    ),
                  ),
                ],
              );
            },
          ),
        ),
      ),
    );
  }

  Widget _buildSelectedPage() {
    switch (_selectedTab) {
      case 1:
        // Halaman baru dibuat saat tab dipilih agar riwayat memuat data terbaru.
        return CustomerOrderHistoryScreen(apiService: customerApi);
      case 2:
        return CustomerCartScreen(
          initialItems: _cart.values
              .map((item) => Map<String, dynamic>.from(item))
              .toList(),
          apiService: customerApi,
          onCartChanged: _syncCart,
          onOrderCompleted: _handleOrderCompleted,
          embedded: true,
          onEmptyBack: () => _selectTab(0),
        );
      case 3:
        return _buildProfileTab();
      default:
        return _buildHomeTab();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AuthColors.ivory,
      body: AnimatedSwitcher(
        duration: const Duration(milliseconds: 180),
        switchInCurve: Curves.easeOut,
        switchOutCurve: Curves.easeIn,
        child: KeyedSubtree(
          key: ValueKey<int>(_selectedTab),
          child: _buildSelectedPage(),
        ),
      ),
      bottomNavigationBar: _buildBottomNavigation(),
    );
  }
}
