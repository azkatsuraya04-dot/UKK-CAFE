import 'dart:async';

import 'screens/auth/auth_screens.dart';
import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';

void main() {
  runApp(const KedaiKopiSenjaApp());
}

// ============================================================
// WARNA APLIKASI
// ============================================================

class WarnaAplikasi {
  static const berry = Color(0xFF783B54);
  static const dustyRose = Color(0xFFA94F70);
  static const rosePink = Color(0xFFD77D9A);
  static const blush = Color(0xFFF0CBD6);
  static const ivory = Color(0xFFFFF8F6);
  static const text = Color(0xFF583A45);
}

// ============================================================
// KONFIGURASI UTAMA APLIKASI
// ============================================================

class KedaiKopiSenjaApp extends StatelessWidget {
  const KedaiKopiSenjaApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Kedai Kopi Senja',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        useMaterial3: true,
        scaffoldBackgroundColor: WarnaAplikasi.ivory,
        colorScheme: ColorScheme.fromSeed(
          seedColor: WarnaAplikasi.dustyRose,
          primary: WarnaAplikasi.berry,
          surface: WarnaAplikasi.ivory,
        ),
      ),
      home: const SplashScreen(),
    );
  }
}

// ============================================================
// SPLASH SCREEN
// ============================================================

class SplashScreen extends StatefulWidget {
  const SplashScreen({super.key});

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen>
    with SingleTickerProviderStateMixin {
  late final AnimationController _controller;
  late final Animation<double> _fadeAnimation;
  late final Animation<double> _scaleAnimation;

  Timer? _navigationTimer;

  @override
  void initState() {
    super.initState();

    // Menyiapkan animasi logo dan identitas aplikasi.
    _controller = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 1200),
    );

    _fadeAnimation = CurvedAnimation(
      parent: _controller,
      curve: Curves.easeOut,
    );

    _scaleAnimation = Tween<double>(
      begin: 0.82,
      end: 1.0,
    ).animate(
      CurvedAnimation(
        parent: _controller,
        curve: Curves.easeOutBack,
      ),
    );

    _controller.forward();

    // Memulai timer setelah frame pertama selesai dirender.
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;

      _navigationTimer = Timer(
        const Duration(seconds: 3),
        () {
          if (!mounted) return;

          Navigator.of(context).pushReplacement(
            MaterialPageRoute(
              builder: (context) => const CustomerLoginScreen(),
            ),
          );
        },
      );
    });
  }

  @override
  void dispose() {
    // Membersihkan timer dan animasi.
    _navigationTimer?.cancel();
    _controller.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: const SystemUiOverlayStyle(
        statusBarColor: WarnaAplikasi.ivory,
        statusBarIconBrightness: Brightness.dark,
        statusBarBrightness: Brightness.light,
        systemNavigationBarColor: WarnaAplikasi.ivory,
        systemNavigationBarIconBrightness: Brightness.dark,
      ),
      child: Scaffold(
        backgroundColor: WarnaAplikasi.ivory,
        body: SafeArea(
          child: Stack(
            children: [
              // ------------------------------------------------
              // BACKGROUND GRADASI
              // ------------------------------------------------

              Positioned.fill(
                child: DecoratedBox(
                  decoration: const BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                      colors: [
                        Color(0xFFFFFBFA),
                        WarnaAplikasi.ivory,
                        Color(0xFFFFEFF3),
                      ],
                      stops: [0.0, 0.55, 1.0],
                    ),
                  ),
                ),
              ),

              // ------------------------------------------------
              // GELOMBANG KANAN ATAS
              // ------------------------------------------------

              Positioned(
                top: 0,
                left: 0,
                right: 0,
                height: 290,
                child: ClipPath(
                  clipper: GelombangAtasClipper(),
                  child: Container(
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        begin: Alignment.topRight,
                        end: Alignment.bottomLeft,
                        colors: [
                          WarnaAplikasi.blush.withValues(alpha: 0.75),
                          WarnaAplikasi.rosePink.withValues(alpha: 0.12),
                        ],
                      ),
                    ),
                  ),
                ),
              ),

              // Lapisan kedua gelombang kanan atas.
              Positioned(
                top: 0,
                left: 0,
                right: 0,
                height: 220,
                child: ClipPath(
                  clipper: GelombangAtasKeduaClipper(),
                  child: Container(
                    color: Colors.white.withValues(alpha: 0.28),
                  ),
                ),
              ),

              // ------------------------------------------------
              // GELOMBANG KIRI BAWAH
              // ------------------------------------------------

              Positioned(
                bottom: 0,
                left: 0,
                right: 0,
                height: 300,
                child: ClipPath(
                  clipper: GelombangBawahClipper(),
                  child: Container(
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        begin: Alignment.bottomLeft,
                        end: Alignment.topRight,
                        colors: [
                          WarnaAplikasi.blush.withValues(alpha: 0.75),
                          WarnaAplikasi.rosePink.withValues(alpha: 0.12),
                        ],
                      ),
                    ),
                  ),
                ),
              ),

              // Lapisan kedua gelombang kiri bawah.
              Positioned(
                bottom: 0,
                left: 0,
                right: 0,
                height: 220,
                child: ClipPath(
                  clipper: GelombangBawahKeduaClipper(),
                  child: Container(
                    color: Colors.white.withValues(alpha: 0.25),
                  ),
                ),
              ),

              // ------------------------------------------------
              // KONTEN UTAMA SPLASH SCREEN
              // ------------------------------------------------

              Center(
                child: FadeTransition(
                  opacity: _fadeAnimation,
                  child: ScaleTransition(
                    scale: _scaleAnimation,
                    child: Padding(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 28,
                      ),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          // Logo kedai kopi.
                          Container(
                            width: 112,
                            height: 112,
                            decoration: BoxDecoration(
                              color: WarnaAplikasi.berry,
                              shape: BoxShape.circle,
                              border: Border.all(
                                color: WarnaAplikasi.rosePink,
                                width: 5,
                              ),
                              boxShadow: [
                                BoxShadow(
                                  color: WarnaAplikasi.berry.withValues(
                                    alpha: 0.16,
                                  ),
                                  blurRadius: 24,
                                  offset: const Offset(0, 10),
                                ),
                              ],
                            ),
                            child: const Icon(
                              Icons.local_cafe_outlined,
                              size: 53,
                              color: WarnaAplikasi.ivory,
                            ),
                          ),

                          const SizedBox(height: 32),

                          // Identitas kedai.
                          const Text(
                            'KEDAI KOPI',
                            style: TextStyle(
                              color: WarnaAplikasi.dustyRose,
                              fontSize: 12,
                              fontWeight: FontWeight.w600,
                              letterSpacing: 4,
                            ),
                          ),

                          const SizedBox(height: 3),

                          const Text(
                            'Senja',
                            style: TextStyle(
                              color: WarnaAplikasi.berry,
                              fontSize: 54,
                              fontFamily: 'serif',
                              fontStyle: FontStyle.italic,
                              fontWeight: FontWeight.w600,
                              height: 1.15,
                            ),
                          ),

                          const SizedBox(height: 16),

                          // Garis pemisah dekoratif.
                          Container(
                            width: 48,
                            height: 2,
                            decoration: BoxDecoration(
                              color: WarnaAplikasi.rosePink,
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),

                          const SizedBox(height: 17),

                          // Slogan aplikasi.
                          const Text(
                            'Setiap cangkir punya cerita.',
                            textAlign: TextAlign.center,
                            style: TextStyle(
                              color: WarnaAplikasi.text,
                              fontSize: 14,
                              letterSpacing: 0.3,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),

              // ------------------------------------------------
              // TULISAN BAGIAN BAWAH
              // ------------------------------------------------

              const Positioned(
                left: 0,
                right: 0,
                bottom: 25,
                child: Text(
                  'KOPI • CERITA • SENJA',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: WarnaAplikasi.dustyRose,
                    fontSize: 9,
                    fontWeight: FontWeight.w600,
                    letterSpacing: 3,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

// ============================================================
// CUSTOM CLIPPER GELOMBANG
// ============================================================

// Gelombang utama kanan atas.
class GelombangAtasClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    return Path()
      ..moveTo(size.width * 0.43, 0)
      ..lineTo(size.width, 0)
      ..lineTo(size.width, size.height * 0.68)
      ..cubicTo(
        size.width * 0.78,
        size.height * 0.82,
        size.width * 0.65,
        size.height * 0.38,
        size.width * 0.43,
        0,
      )
      ..close();
  }

  @override
  bool shouldReclip(covariant GelombangAtasClipper oldClipper) {
    return false;
  }
}

// Lapisan gelombang kedua kanan atas.
class GelombangAtasKeduaClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    return Path()
      ..moveTo(size.width * 0.61, 0)
      ..lineTo(size.width, 0)
      ..lineTo(size.width, size.height * 0.48)
      ..cubicTo(
        size.width * 0.84,
        size.height * 0.50,
        size.width * 0.75,
        size.height * 0.20,
        size.width * 0.61,
        0,
      )
      ..close();
  }

  @override
  bool shouldReclip(covariant GelombangAtasKeduaClipper oldClipper) {
    return false;
  }
}

// Gelombang utama kiri bawah.
class GelombangBawahClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    return Path()
      ..moveTo(0, size.height * 0.28)
      ..cubicTo(
        size.width * 0.22,
        size.height * 0.06,
        size.width * 0.39,
        size.height * 0.57,
        size.width * 0.66,
        size.height,
      )
      ..lineTo(0, size.height)
      ..close();
  }

  @override
  bool shouldReclip(covariant GelombangBawahClipper oldClipper) {
    return false;
  }
}

// Lapisan gelombang kedua kiri bawah.
class GelombangBawahKeduaClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    return Path()
      ..moveTo(0, size.height * 0.48)
      ..cubicTo(
        size.width * 0.18,
        size.height * 0.32,
        size.width * 0.30,
        size.height * 0.72,
        size.width * 0.48,
        size.height,
      )
      ..lineTo(0, size.height)
      ..close();
  }

  @override
  bool shouldReclip(covariant GelombangBawahKeduaClipper oldClipper) {
    return false;
  }
}

// ============================================================
// HALAMAN LOGIN SEMENTARA
// ============================================================

class LoginScreen extends StatelessWidget {
  const LoginScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return AnnotatedRegion<SystemUiOverlayStyle>(
      value: const SystemUiOverlayStyle(
        statusBarColor: WarnaAplikasi.ivory,
        statusBarIconBrightness: Brightness.dark,
        statusBarBrightness: Brightness.light,
        systemNavigationBarColor: WarnaAplikasi.ivory,
        systemNavigationBarIconBrightness: Brightness.dark,
      ),
      child: Scaffold(
        backgroundColor: WarnaAplikasi.ivory,
        body: SafeArea(
          child: Center(
            child: Padding(
              padding: const EdgeInsets.all(24),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(
                    Icons.local_cafe_outlined,
                    size: 64,
                    color: WarnaAplikasi.berry,
                  ),

                  const SizedBox(height: 16),

                  const Text(
                    'Halaman Login',
                    style: TextStyle(
                      color: WarnaAplikasi.berry,
                      fontSize: 24,
                      fontWeight: FontWeight.bold,
                    ),
                  ),

                  const SizedBox(height: 8),

                  const Text(
                    'Halaman login akan dikembangkan berikutnya.',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      color: WarnaAplikasi.text,
                      fontSize: 14,
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
