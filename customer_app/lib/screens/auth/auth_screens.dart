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

  static bool hasUppercase(String value) =>
      RegExp(r'[A-Z]').hasMatch(value);

  static bool hasNumber(String value) =>
      RegExp(r'[0-9]').hasMatch(value);

  static bool isValid(String value) =>
      minLength(value) &&
      hasUppercase(value) &&
      hasNumber(value);
}

// ============================================================
// KOMPONEN UI BERSAMA
// ============================================================

class AuthBackground extends StatelessWidget {
  final Widget child;

  const AuthBackground({
    super.key,
    required this.child,
  });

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
            colors: [
              Color(0xFFFFFBFA),
              AuthColors.ivory,
              Color(0xFFFFF0F4),
            ],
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

  const AuthTitle({
    super.key,
    required this.title,
    required this.subtitle,
  });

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
          style: const TextStyle(
            color: AuthColors.text,
            fontSize: 14,
          ),
          decoration: InputDecoration(
            hintText: hint,
            hintStyle: const TextStyle(
              color: Color(0xFFB9A6AE),
              fontSize: 13,
            ),
            prefixIcon: prefixIcon == null
                ? null
                : Icon(
                    prefixIcon,
                    color: AuthColors.dustyRose,
                    size: 20,
                  ),
            suffixIcon: suffixIcon,
            filled: true,
            fillColor: Colors.white,
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 15,
              vertical: 16,
            ),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(
                color: AuthColors.border,
              ),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(
                color: AuthColors.border,
              ),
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
              borderSide: const BorderSide(
                color: Colors.redAccent,
              ),
            ),
            focusedErrorBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(
                color: Colors.redAccent,
                width: 1.2,
              ),
            ),
            errorStyle: const TextStyle(
              fontSize: 11,
              height: 1.4,
            ),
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

  const AuthErrorBanner({
    super.key,
    required this.message,
  });

  @override
  Widget build(BuildContext context) {
    if (message.isEmpty) return const SizedBox.shrink();

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: const Color(0xFFFFEEEE),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(
          color: const Color(0xFFFFCDD2),
        ),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Icon(
            Icons.error_outline,
            color: Colors.redAccent,
            size: 18,
          ),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              message,
              style: const TextStyle(
                color: Color(0xFFB3261E),
                fontSize: 12,
              ),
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
  State<CustomerLoginScreen> createState() =>
      _CustomerLoginScreenState();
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
            builder: (_) => CustomerHomeScreen(
              customer: result.customer,
            ),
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

                              if (!RegExp(r'^[0-9]{10,20}$')
                                  .hasMatch(value)) {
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
  State<CustomerRegisterScreen> createState() =>
      _CustomerRegisterScreenState();
}

class _CustomerRegisterScreenState
    extends State<CustomerRegisterScreen> {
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

  bool get _passwordNumber =>
      PasswordRules.hasNumber(_passwordController.text);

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
            builder: (_) => CustomerHomeScreen(
              customer: result.customer,
            ),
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
        _confirmationApiError =
            e.errors['password_confirmation']?.first;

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
                      onPressed: _loading
                          ? null
                          : () => Navigator.pop(context),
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

                          if (!RegExp(r'^[0-9]{10,20}$')
                              .hasMatch(value)) {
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
                          border: Border.all(
                            color: AuthColors.border,
                          ),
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
                              _obscureConfirmation =
                                  !_obscureConfirmation;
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

                      if (_serverError.isNotEmpty)
                        const SizedBox(height: 12),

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
                        style: TextStyle(
                          color: AuthColors.muted,
                          fontSize: 12,
                        ),
                      ),
                      GestureDetector(
                        onTap: _loading
                            ? null
                            : () => Navigator.pop(context),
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
  final String currentPassword;

  const CustomerChangePasswordScreen({
    super.key,
    required this.customer,
    required this.currentPassword,
  });

  @override
  State<CustomerChangePasswordScreen> createState() =>
      _CustomerChangePasswordScreenState();
}

class _CustomerChangePasswordScreenState
    extends State<CustomerChangePasswordScreen> {
  final _formKey = GlobalKey<FormState>();

  final _passwordController = TextEditingController();
  final _confirmationController = TextEditingController();

  bool _obscurePassword = true;
  bool _obscureConfirmation = true;
  bool _loading = false;

  @override
  void dispose() {
    _passwordController.dispose();
    _confirmationController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    FocusScope.of(context).unfocus();

    if (!_formKey.currentState!.validate()) return;

    setState(() => _loading = true);

    try {
      await customerApi.changePassword(
        currentPassword: widget.currentPassword,
        newPassword: _passwordController.text,
        passwordConfirmation: _confirmationController.text,
      );

      if (!mounted) return;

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
    } on ApiException catch (e) {
      if (!mounted) return;
      showAuthMessage(context, e.message);
    } catch (_) {
      if (!mounted) return;
      showAuthMessage(context, 'Terjadi kesalahan. Coba kembali.');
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
            const SizedBox(height: 38),

            const AuthTitle(
              title: 'Ganti password',
              subtitle:
                  'Untuk keamanan akun, buat password baru sebelum melanjutkan.',
            ),

            const SizedBox(height: 12),

            Container(
              padding: const EdgeInsets.all(13),
              decoration: BoxDecoration(
                color: AuthColors.blush.withValues(alpha: 0.4),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Text(
                'Halo, ${widget.customer.name}. '
                'Kamu perlu mengganti password sementara terlebih dahulu.',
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
                children: [
                  AuthTextField(
                    label: 'Password baru',
                    hint: 'Masukkan password baru',
                    controller: _passwordController,
                    obscureText: _obscurePassword,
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

                  const SizedBox(height: 12),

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
                        PasswordRequirement(
                          label: 'Minimal 8 karakter',
                          fulfilled: PasswordRules.minLength(
                            _passwordController.text,
                          ),
                        ),
                        const SizedBox(height: 8),
                        PasswordRequirement(
                          label: 'Minimal 1 huruf besar',
                          fulfilled: PasswordRules.hasUppercase(
                            _passwordController.text,
                          ),
                        ),
                        const SizedBox(height: 8),
                        PasswordRequirement(
                          label: 'Minimal 1 angka',
                          fulfilled: PasswordRules.hasNumber(
                            _passwordController.text,
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 18),

                  AuthTextField(
                    label: 'Konfirmasi password baru',
                    hint: 'Ulangi password baru',
                    controller: _confirmationController,
                    obscureText: _obscureConfirmation,
                    textInputAction: TextInputAction.done,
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
                    onChanged: (_) => setState(() {}),
                  ),

                  const SizedBox(height: 24),

                  AuthButton(
                    label: 'Simpan password baru',
                    loading: _loading,
                    onPressed: _submit,
                  ),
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
// BERANDA SEMENTARA UNTUK TES AUTENTIKASI
// ============================================================

class CustomerHomeScreen extends StatelessWidget {
  final Customer customer;

  const CustomerHomeScreen({
    super.key,
    required this.customer,
  });

  Future<void> _logout(BuildContext context) async {
    try {
      await customerApi.logout();

      if (!context.mounted) return;

      Navigator.of(context).pushAndRemoveUntil(
        MaterialPageRoute(
          builder: (_) => const CustomerLoginScreen(),
        ),
        (route) => false,
      );
    } on ApiException catch (e) {
      if (!context.mounted) return;
      showAuthMessage(context, e.message);
    } catch (_) {
      if (!context.mounted) return;
      showAuthMessage(context, 'Tidak dapat logout. Coba kembali.');
    }
  }

  @override
  Widget build(BuildContext context) {
    return AuthBackground(
      child: Padding(
        padding: const EdgeInsets.all(25),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Center(child: AuthBrand()),
            const SizedBox(height: 45),

            const Text(
              'Selamat datang,',
              style: TextStyle(
                color: AuthColors.muted,
                fontSize: 15,
              ),
            ),

            const SizedBox(height: 5),

            Text(
              customer.name,
              style: const TextStyle(
                color: AuthColors.berry,
                fontSize: 27,
                fontWeight: FontWeight.bold,
              ),
            ),

            const SizedBox(height: 8),

            Text(
              customer.phone,
              style: const TextStyle(
                color: AuthColors.muted,
                fontSize: 13,
              ),
            ),

            const SizedBox(height: 30),

            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(15),
                border: Border.all(color: AuthColors.border),
              ),
              child: const Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Icon(
                    Icons.check_circle_outline,
                    color: AuthColors.dustyRose,
                    size: 35,
                  ),
                  SizedBox(height: 12),
                  Text(
                    'Autentikasi berhasil',
                    style: TextStyle(
                      color: AuthColors.berry,
                      fontSize: 17,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  SizedBox(height: 6),
                  Text(
                    'Akun pelanggan sudah terhubung dengan server Kedai Kopi Senja.',
                    style: TextStyle(
                      color: AuthColors.muted,
                      fontSize: 12,
                      height: 1.5,
                    ),
                  ),
                ],
              ),
            ),

            const Spacer(),

            AuthButton(
              label: 'Keluar',
              loading: false,
              onPressed: () => _logout(context),
            ),
          ],
        ),
      ),
    );
  }
}
