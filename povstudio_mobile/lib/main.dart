// ignore_for_file: curly_braces_in_flow_control_structures, use_build_context_synchronously

import 'dart:async';
import 'dart:typed_data';
import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:image_picker/image_picker.dart';
import 'package:mobile_scanner/mobile_scanner.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:printing/printing.dart';
import 'package:url_launcher/url_launcher.dart';
import 'core/api.dart';
import 'features/photobooth.dart';

const ink = Color(0xFF111111),
    gold = Color(0xFFB89B72),
    paper = Color(0xFFF7F7F7);
final routerProvider = Provider<GoRouter>(
  (ref) => GoRouter(
    initialLocation: '/',
    routes: [
      GoRoute(path: '/', builder: (_, __) => const SplashPage()),
      GoRoute(path: '/welcome', builder: (_, __) => const WelcomePage()),
      GoRoute(path: '/auth', builder: (_, __) => const AuthPage()),
      GoRoute(path: '/home', builder: (_, __) => const HomePage()),
      GoRoute(path: '/packages', builder: (_, __) => const PackagesPage()),
      GoRoute(path: '/bookings', builder: (_, __) => const BookingsPage()),
      GoRoute(
        path: '/notifications',
        builder: (_, __) => const NotificationsPage(),
      ),
      GoRoute(
        path: '/booking/:id',
        builder: (_, s) =>
            BookingPage(packageId: int.parse(s.pathParameters['id']!)),
      ),
      GoRoute(path: '/scan', builder: (_, __) => const ScanPage()),
      GoRoute(
        path: '/album/:token',
        builder: (_, s) => AlbumLinkPage(token: s.pathParameters['token']!),
      ),
      GoRoute(
        path: '/qr-album/:token',
        builder: (_, s) => QrGalleryPage(token: s.pathParameters['token']!),
      ),
      GoRoute(
        path: '/gallery/:id',
        builder: (_, s) =>
            GalleryPage(galleryId: int.parse(s.pathParameters['id']!)),
      ),
      GoRoute(
        path: '/compare/:left/:right',
        builder: (_, s) => ComparePage(
          leftId: int.parse(s.pathParameters['left']!),
          rightId: int.parse(s.pathParameters['right']!),
        ),
      ),
      GoRoute(path: '/assistant', builder: (_, __) => const ChatPage()),
      GoRoute(path: '/photobooth', builder: (_, __) => const FrameSelectionPage()),
      GoRoute(path: '/profile', builder: (_, __) => const ProfilePage()),
    ],
  ),
);

void main() => runApp(const ProviderScope(child: PovStudioApp()));

class PovStudioApp extends ConsumerWidget {
  const PovStudioApp({super.key});
  @override
  Widget build(BuildContext context, WidgetRef ref) => MaterialApp.router(
    title: 'POVSTUDIO',
    debugShowCheckedModeBanner: false,
    routerConfig: ref.watch(routerProvider),
    theme: ThemeData(
      colorScheme: ColorScheme.fromSeed(
        seedColor: gold,
        brightness: Brightness.light,
        surface: Colors.white,
      ),
      scaffoldBackgroundColor: paper,
      textTheme: GoogleFonts.plusJakartaSansTextTheme(),
      useMaterial3: true,
      appBarTheme: const AppBarTheme(
        backgroundColor: paper,
        foregroundColor: ink,
        elevation: 0,
        centerTitle: false,
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: Colors.white,
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(17),
          borderSide: const BorderSide(color: Color(0xFFE5E1DC)),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(17),
          borderSide: const BorderSide(color: Color(0xFFE5E1DC)),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(17),
          borderSide: const BorderSide(color: gold, width: 1.5),
        ),
        contentPadding: const EdgeInsets.symmetric(
          horizontal: 18,
          vertical: 17,
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: ink,
          foregroundColor: Colors.white,
          padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 15),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(16),
          ),
        ),
      ),
      cardTheme: CardThemeData(
        color: Colors.white,
        elevation: 2,
        shadowColor: const Color(0x12000000),
        surfaceTintColor: Colors.transparent,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(23),
          side: const BorderSide(color: Color(0xFFF0ECE6)),
        ),
      ),
      navigationBarTheme: NavigationBarThemeData(
        backgroundColor: Colors.white,
        elevation: 8,
        indicatorColor: gold.withValues(alpha: .17),
        labelTextStyle: WidgetStateProperty.resolveWith(
          (states) => TextStyle(
            fontSize: 11,
            fontWeight: states.contains(WidgetState.selected)
                ? FontWeight.w700
                : FontWeight.w500,
          ),
        ),
      ),
    ),
    darkTheme: ThemeData(
      colorScheme: ColorScheme.fromSeed(
        seedColor: gold,
        brightness: Brightness.dark,
      ),
      textTheme: GoogleFonts.plusJakartaSansTextTheme(
        ThemeData.dark().textTheme,
      ),
      useMaterial3: true,
    ),
    themeMode: ThemeMode.system,
  );
}

class SplashPage extends StatefulWidget {
  const SplashPage({super.key});
  @override
  State<SplashPage> createState() => _SplashPageState();
}

class _SplashPageState extends State<SplashPage> {
  Timer? _timer;
  @override
  void initState() {
    super.initState();
    _timer = Timer(const Duration(milliseconds: 1100), () async {
      final t = await PovApi.instance.storage.read(key: 'token');
      if (mounted) context.go(t == null ? '/welcome' : '/home');
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    backgroundColor: ink,
    body: Center(
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 70,
            height: 70,
            decoration: BoxDecoration(
              border: Border.all(color: gold, width: 1.5),
              borderRadius: BorderRadius.circular(22),
            ),
            child: const Icon(Icons.camera_alt_outlined, color: gold, size: 31),
          ),
          const SizedBox(height: 20),
          Text(
            'POVSTUDIO',
            style: GoogleFonts.plusJakartaSans(
              color: Colors.white,
              fontSize: 18,
              fontWeight: FontWeight.w700,
              letterSpacing: 5,
            ),
          ),
          const SizedBox(height: 8),
          const Text(
            'CAPTURE YOUR MOMENT, KEEP IT FOREVER',
            style: TextStyle(
              color: Color(0xFFBEBAB3),
              fontSize: 9,
              letterSpacing: 1.5,
            ),
          ),
        ],
      ),
    ),
  );
}

class WelcomePage extends StatefulWidget {
  const WelcomePage({super.key});
  @override
  State<WelcomePage> createState() => _WelcomePageState();
}

class _WelcomePageState extends State<WelcomePage> {
  final page = PageController();
  int index = 0;
  final items = [
    (
      'Setiap momen\npunya cerita.',
      'Abadikan versi terbaik dirimu dengan sesi foto yang terasa personal.',
      Icons.center_focus_strong_outlined,
    ),
    (
      'Tampil autentik,\nlebih percaya diri.',
      'Arahan yang hangat membantu setiap pose terasa nyaman dan natural.',
      Icons.photo_camera_back_outlined,
    ),
    (
      'Hasil fotomu,\nselalu dekat.',
      'Lihat galeri privat dan simpan foto favorit langsung dari aplikasi.',
      Icons.qr_code_2,
    ),
  ];

  @override
  void dispose() {
    page.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    backgroundColor: const Color(0xFF0C0C0C),
    body: Container(
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          colors: [Color(0xFF191612), Color(0xFF0C0C0C), Color(0xFF101010)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
      ),
      child: SafeArea(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(24, 16, 24, 10),
          child: Column(
            children: [
              Row(
                children: [
                  Container(
                    width: 38,
                    height: 38,
                    decoration: BoxDecoration(
                      color: gold.withValues(alpha: .12),
                      border: Border.all(color: gold.withValues(alpha: .42)),
                      borderRadius: BorderRadius.circular(13),
                    ),
                    child: const Icon(
                      Icons.camera_alt_outlined,
                      color: gold,
                      size: 19,
                    ),
                  ),
                  const SizedBox(width: 11),
                  Text(
                    'POVSTUDIO',
                    style: GoogleFonts.plusJakartaSans(
                      color: Colors.white,
                      fontWeight: FontWeight.w700,
                      letterSpacing: 3.2,
                      fontSize: 13,
                    ),
                  ),
                  const Spacer(),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 12,
                      vertical: 8,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: .06),
                      borderRadius: BorderRadius.circular(30),
                      border: Border.all(color: Colors.white12),
                    ),
                    child: const Text(
                      'PORTRAIT STUDIO',
                      style: TextStyle(
                        color: Color(0xFFD6C6AF),
                        fontSize: 9,
                        letterSpacing: 1.2,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                ],
              ),
              Expanded(
                child: PageView.builder(
                  controller: page,
                  itemCount: items.length,
                  onPageChanged: (i) => setState(() => index = i),
                  itemBuilder: (c, i) => LayoutBuilder(
                    builder: (c, constraints) {
                      final heroHeight = (constraints.maxHeight * .47).clamp(
                        220.0,
                        390.0,
                      );
                      return Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Container(
                            height: heroHeight,
                            width: double.infinity,
                            clipBehavior: Clip.antiAlias,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(30),
                              border: Border.all(
                                color: const Color(
                                  0xFF66533E,
                                ).withValues(alpha: .65),
                              ),
                              gradient: const LinearGradient(
                                colors: [
                                  Color(0xFF35302A),
                                  Color(0xFF1B1917),
                                  Color(0xFF111111),
                                ],
                                begin: Alignment.topLeft,
                                end: Alignment.bottomRight,
                              ),
                              boxShadow: const [
                                BoxShadow(
                                  color: Color(0x55000000),
                                  blurRadius: 28,
                                  offset: Offset(0, 18),
                                ),
                              ],
                            ),
                            child: Stack(
                              children: [
                                Positioned(
                                  top: -80,
                                  right: -20,
                                  child: Container(
                                    width: 260,
                                    height: 260,
                                    decoration: BoxDecoration(
                                      shape: BoxShape.circle,
                                      color: gold.withValues(alpha: .09),
                                    ),
                                  ),
                                ),
                                Positioned(
                                  bottom: -110,
                                  left: -25,
                                  child: Container(
                                    width: 260,
                                    height: 260,
                                    decoration: BoxDecoration(
                                      shape: BoxShape.circle,
                                      border: Border.all(
                                        color: gold.withValues(alpha: .13),
                                        width: 1,
                                      ),
                                    ),
                                  ),
                                ),
                                Positioned(
                                  top: 20,
                                  left: 20,
                                  child: _StudioPill(
                                    icon: Icons.auto_awesome,
                                    label: 'SERIES 0${i + 1} / 03',
                                  ),
                                ),
                                Center(
                                  child: Container(
                                    width: heroHeight * .54,
                                    height: heroHeight * .54,
                                    decoration: BoxDecoration(
                                      shape: BoxShape.circle,
                                      color: Colors.white.withValues(
                                        alpha: .035,
                                      ),
                                      border: Border.all(
                                        color: gold.withValues(alpha: .42),
                                        width: 1.2,
                                      ),
                                      boxShadow: [
                                        BoxShadow(
                                          color: gold.withValues(alpha: .12),
                                          blurRadius: 42,
                                          spreadRadius: 8,
                                        ),
                                      ],
                                    ),
                                    child: Center(
                                      child: Container(
                                        width: heroHeight * .3,
                                        height: heroHeight * .3,
                                        decoration: BoxDecoration(
                                          borderRadius: BorderRadius.circular(
                                            28,
                                          ),
                                          color: gold.withValues(alpha: .13),
                                          border: Border.all(
                                            color: gold.withValues(alpha: .32),
                                          ),
                                        ),
                                        child: Icon(
                                          items[i].$3,
                                          color: const Color(0xFFE3C69E),
                                          size: heroHeight * .13,
                                        ),
                                      ),
                                    ),
                                  ),
                                ),
                                Positioned(
                                  left: 22,
                                  right: 22,
                                  bottom: 20,
                                  child: Row(
                                    children: [
                                      const Icon(
                                        Icons.remove,
                                        color: gold,
                                        size: 20,
                                      ),
                                      const SizedBox(width: 7),
                                      Text(
                                        'MOMENT NO. 0${i + 1}',
                                        style: const TextStyle(
                                          color: Colors.white70,
                                          fontSize: 10,
                                          letterSpacing: 1.6,
                                          fontWeight: FontWeight.w600,
                                        ),
                                      ),
                                      const Spacer(),
                                      const Icon(
                                        Icons.north_east,
                                        color: gold,
                                        size: 17,
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                          const SizedBox(height: 30),
                          Text(
                            items[i].$1,
                            textAlign: TextAlign.center,
                            style: const TextStyle(
                              color: Colors.white,
                              fontSize: 34,
                              height: 1.08,
                              fontWeight: FontWeight.w700,
                              letterSpacing: -1.1,
                            ),
                          ),
                          const SizedBox(height: 12),
                          ConstrainedBox(
                            constraints: const BoxConstraints(maxWidth: 520),
                            child: Text(
                              items[i].$2,
                              textAlign: TextAlign.center,
                              style: const TextStyle(
                                color: Color(0xFFC5BEB5),
                                height: 1.55,
                                fontSize: 14,
                              ),
                            ),
                          ),
                        ],
                      );
                    },
                  ),
                ),
              ),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: List.generate(
                  items.length,
                  (i) => AnimatedContainer(
                    duration: const Duration(milliseconds: 220),
                    margin: const EdgeInsets.symmetric(horizontal: 4),
                    width: i == index ? 28 : 7,
                    height: 7,
                    decoration: BoxDecoration(
                      color: i == index ? gold : Colors.white24,
                      borderRadius: BorderRadius.circular(8),
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: () {
                    if (index == items.length - 1) {
                      context.go('/packages');
                    } else {
                      page.nextPage(
                        duration: const Duration(milliseconds: 350),
                        curve: Curves.easeOutCubic,
                      );
                    }
                  },
                  icon: Icon(
                    index == items.length - 1
                        ? Icons.arrow_forward_rounded
                        : Icons.chevron_right_rounded,
                  ),
                  label: Text(
                    index == items.length - 1 ? 'Pilih sesi foto' : 'Lanjutkan',
                  ),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: gold,
                    foregroundColor: ink,
                    elevation: 7,
                    shadowColor: gold.withValues(alpha: .25),
                    padding: const EdgeInsets.symmetric(vertical: 18),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(17),
                    ),
                  ),
                ),
              ),
              TextButton(
                onPressed: () => context.go('/auth'),
                child: const Text(
                  'Sudah punya akun? Masuk',
                  style: TextStyle(color: Colors.white60),
                ),
              ),
              TextButton(
                onPressed: () => context.go('/packages'),
                child: const Text(
                  'Jelajahi dulu tanpa akun',
                  style: TextStyle(color: Color(0xFFD6C6AF)),
                ),
              ),
              TextButton.icon(
                onPressed: () => context.push('/photobooth'),
                icon: const Icon(Icons.photo_camera_back_outlined, color: gold, size: 18),
                label: const Text(
                  'Mulai sesi Photobooth',
                  style: TextStyle(color: gold),
                ),
              ),
              TextButton.icon(
                onPressed: () => context.push('/assistant'),
                icon: const Icon(Icons.chat_bubble_outline, color: Color(0xFFD6C6AF), size: 18),
                label: const Text(
                  'Tanya Chatbot',
                  style: TextStyle(color: Color(0xFFD6C6AF)),
                ),
              ),
            ],
          ),
        ),
      ),
    ),
  );
}

class _StudioPill extends StatelessWidget {
  const _StudioPill({required this.icon, required this.label});
  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) => Container(
    padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 8),
    decoration: BoxDecoration(
      color: Colors.black.withValues(alpha: .35),
      borderRadius: BorderRadius.circular(30),
      border: Border.all(color: Colors.white.withValues(alpha: .14)),
    ),
    child: Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, color: gold, size: 13),
        const SizedBox(width: 6),
        Text(
          label,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 9,
            letterSpacing: 1.1,
            fontWeight: FontWeight.w700,
          ),
        ),
      ],
    ),
  );
}

class AuthPage extends StatefulWidget {
  const AuthPage({super.key});
  @override
  State<AuthPage> createState() => _AuthPageState();
}

class _AuthPageState extends State<AuthPage> {
  final form = GlobalKey<FormState>();
  final name = TextEditingController(),
      email = TextEditingController(),
      password = TextEditingController(),
      phone = TextEditingController();
  bool register = false, busy = false;
  String? error;
  @override
  void dispose() {
    name.dispose();
    email.dispose();
    password.dispose();
    phone.dispose();
    super.dispose();
  }

  Future<void> submit() async {
    if (!form.currentState!.validate()) return;
    setState(() => busy = true);
    try {
      if (register) {
        await PovApi.instance.register(
          name.text,
          email.text,
          password.text,
          phone.text,
        );
      } else {
        await PovApi.instance.login(email.text, password.text);
      }
      if (mounted) context.go('/home');
    } on DioException catch (e) {
      setState(
        () => error =
            e.response?.data?['message']?.toString() ??
            'Tidak dapat terhubung. Periksa alamat API dan koneksi server.',
      );
    } catch (_) {
      setState(() => error = 'Terjadi kendala. Silakan coba lagi.');
    } finally {
      if (mounted) setState(() => busy = false);
    }
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    backgroundColor: const Color(0xFFF2EEE8),
    appBar: AppBar(
      backgroundColor: Colors.transparent,
      leading: IconButton(
        onPressed: () => context.go('/welcome'),
        icon: const Icon(Icons.arrow_back),
      ),
    ),
    body: Container(
      decoration: const BoxDecoration(
        gradient: LinearGradient(
          colors: [Color(0xFFF8F6F2), Color(0xFFECE7DE)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
      ),
      child: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(22),
            child: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 560),
              child: Card(
                clipBehavior: Clip.antiAlias,
                elevation: 5,
                shadowColor: const Color(0x1C241B10),
                child: Padding(
                  padding: const EdgeInsets.all(28),
                  child: Form(
                    key: form,
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const BrandMark(),
                        const SizedBox(height: 32),
                        Text(
                          register
                              ? 'GABUNG BERSAMA KAMI'
                              : 'PRIVATE CLIENT AREA',
                          style: const TextStyle(
                            color: gold,
                            fontSize: 10,
                            letterSpacing: 1.7,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        const SizedBox(height: 10),
                        Text(
                          register ? 'Buat akunmu' : 'Selamat datang\nkembali.',
                          style: const TextStyle(
                            fontSize: 32,
                            height: 1.08,
                            fontWeight: FontWeight.w700,
                            letterSpacing: -1,
                          ),
                        ),
                        const SizedBox(height: 9),
                        Text(
                          register
                              ? 'Mulai simpan momen terbaik bersama POVSTUDIO.'
                              : 'Masuk untuk melihat sesi dan galeri fotomu.',
                          style: const TextStyle(
                            color: Color(0xFF77716A),
                            height: 1.5,
                          ),
                        ),
                        const SizedBox(height: 25),
                        if (error != null)
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.all(13),
                            margin: const EdgeInsets.only(bottom: 14),
                            decoration: BoxDecoration(
                              color: Colors.red.withValues(alpha: .08),
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Text(
                              error!,
                              style: const TextStyle(color: Colors.red),
                            ),
                          ),
                        if (register) ...[
                          TextFormField(
                            controller: name,
                            decoration: const InputDecoration(
                              labelText: 'Nama lengkap',
                              prefixIcon: Icon(Icons.person_outline),
                            ),
                            validator: (v) => v == null || v.trim().length < 2
                                ? 'Masukkan nama lengkap'
                                : null,
                          ),
                          const SizedBox(height: 14),
                          TextFormField(
                            controller: phone,
                            decoration: const InputDecoration(
                              labelText: 'Nomor WhatsApp (opsional)',
                              prefixIcon: Icon(Icons.phone_outlined),
                            ),
                          ),
                        ],
                        if (register) const SizedBox(height: 14),
                        TextFormField(
                          controller: email,
                          keyboardType: TextInputType.emailAddress,
                          decoration: const InputDecoration(
                            labelText: 'Email',
                            prefixIcon: Icon(Icons.mail_outline),
                          ),
                          validator: (v) => v == null || !v.contains('@')
                              ? 'Masukkan email yang valid'
                              : null,
                        ),
                        const SizedBox(height: 14),
                        TextFormField(
                          controller: password,
                          obscureText: true,
                          decoration: const InputDecoration(
                            labelText: 'Password',
                            prefixIcon: Icon(Icons.lock_outline),
                          ),
                          validator: (v) => v == null || v.length < 8
                              ? 'Minimal 8 karakter'
                              : null,
                        ),
                        const SizedBox(height: 24),
                        SizedBox(
                          width: double.infinity,
                          child: ElevatedButton(
                            onPressed: busy ? null : submit,
                            child: busy
                                ? const SizedBox(
                                    width: 19,
                                    height: 19,
                                    child: CircularProgressIndicator(
                                      strokeWidth: 2,
                                      color: Colors.white,
                                    ),
                                  )
                                : Text(register ? 'Buat akun' : 'Masuk'),
                          ),
                        ),
                        const SizedBox(height: 12),
                        Center(
                          child: TextButton(
                            onPressed: () => setState(() {
                              register = !register;
                              error = null;
                            }),
                            child: Text(
                              register
                                  ? 'Sudah punya akun? Masuk'
                                  : 'Belum punya akun? Daftar',
                              style: const TextStyle(
                                color: gold,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  );
}

class BrandMark extends StatelessWidget {
  const BrandMark({super.key});
  @override
  Widget build(BuildContext c) => Row(
    children: [
      Container(
        width: 42,
        height: 42,
        decoration: BoxDecoration(
          gradient: const LinearGradient(
            colors: [Color(0xFF24211D), Color(0xFF111111)],
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
          ),
          border: Border.all(color: gold.withValues(alpha: .48)),
          borderRadius: BorderRadius.circular(15),
          boxShadow: const [
            BoxShadow(
              color: Color(0x1A000000),
              blurRadius: 10,
              offset: Offset(0, 4),
            ),
          ],
        ),
        child: const Icon(Icons.camera_alt_outlined, color: gold, size: 20),
      ),
      const SizedBox(width: 12),
      Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'POVSTUDIO',
            style: GoogleFonts.plusJakartaSans(
              letterSpacing: 2.2,
              fontWeight: FontWeight.w800,
              fontSize: 12,
            ),
          ),
          const SizedBox(height: 3),
          const Text(
            'STUDIO POTRET',
            style: TextStyle(
              color: Color(0xFF8B7964),
              letterSpacing: 1.3,
              fontSize: 8,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    ],
  );
}

String money(dynamic raw) {
  final n = int.tryParse('$raw') ?? 0;
  final s = n.toString();
  return 'Rp ${s.replaceAllMapped(RegExp(r'(?=(\d{3})+$)'), (_) => '.')}';
}

String _bookingStatus(String? value) => switch (value) {
  'pending' || 'confirmed' => 'Berhasil',
  'in_progress' => 'Sedang diproses',
  'completed' => 'Selesai',
  'cancelled' => 'Dibatalkan',
  _ => value ?? 'Berhasil',
};

Future<void> _printBookingHistory(List<Map<String, dynamic>> bookings) async {
  final document = pw.Document();
  document.addPage(
    pw.Page(
      pageFormat: PdfPageFormat.roll57,
      margin: const pw.EdgeInsets.symmetric(horizontal: 6, vertical: 10),
      build: (_) => pw.Column(
        crossAxisAlignment: pw.CrossAxisAlignment.center,
        mainAxisSize: pw.MainAxisSize.min,
        children: [
          pw.Text(
            'POVSTUDIO',
            style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 13),
          ),
          pw.Text('STRUK PEMESANAN', style: const pw.TextStyle(fontSize: 8)),
          pw.Text(
            'Dicetak: ${DateTime.now().toString().substring(0, 16)}',
            style: const pw.TextStyle(fontSize: 7),
          ),
          pw.Divider(thickness: 0.5),
          for (final booking in bookings) ...[
            pw.Align(
              alignment: pw.Alignment.centerLeft,
              child: pw.Column(
                crossAxisAlignment: pw.CrossAxisAlignment.start,
                children: [
                  pw.Text(
                    '${booking['package']?['name'] ?? 'Sesi foto'}',
                    style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 8.5),
                  ),
                  pw.Text('Kode   : ${booking['booking_code'] ?? '-'}', style: const pw.TextStyle(fontSize: 7.5)),
                  pw.Text(
                    'Jadwal : ${booking['schedule']?['date'] ?? '-'} ${booking['schedule']?['starts_at']?.toString().substring(0, 5) ?? ''}',
                    style: const pw.TextStyle(fontSize: 7.5),
                  ),
                  pw.Text(
                    'Status : ${_bookingStatus(booking['status']?.toString())}',
                    style: const pw.TextStyle(fontSize: 7.5),
                  ),
                  pw.Text('Bayar  : Cash', style: const pw.TextStyle(fontSize: 7.5)),
                  pw.Text('Total  : ${money(booking['price_snapshot'])}', style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 8)),
                ],
              ),
            ),
            if (booking['booking_code'] != null) ...[
              pw.SizedBox(height: 6),
              pw.BarcodeWidget(
                barcode: pw.Barcode.qrCode(),
                data: booking['booking_code'].toString(),
                width: 72,
                height: 72,
              ),
            ],
            pw.Divider(thickness: 0.5),
          ],
          pw.Text(
            'Tunjukkan struk ini saat tiba di studio.',
            textAlign: pw.TextAlign.center,
            style: const pw.TextStyle(fontSize: 7),
          ),
        ],
      ),
    ),
  );
  await Printing.layoutPdf(
    name: 'Struk-Booking-POVSTUDIO.pdf',
    onLayout: (_) async => document.save(),
  );
}

class _BookingCover extends StatelessWidget {
  const _BookingCover({this.coverPath});
  final String? coverPath;

  @override
  Widget build(BuildContext context) {
    final path = coverPath?.trim() ?? '';
    final baseUrl = PovApi.instance.dio.options.baseUrl.replaceFirst(
      RegExp(r'/api/v1/?$'),
      '',
    );
    final imageUrl = path.startsWith('http')
        ? path
        : '$baseUrl/storage/${path.replaceFirst(RegExp(r'^/+'), '')}';
    return ClipRRect(
      borderRadius: BorderRadius.circular(14),
      child: SizedBox(
        height: 140,
        width: double.infinity,
        child: path.isEmpty
            ? _placeholder()
            : Image.network(
                imageUrl,
                fit: BoxFit.cover,
                errorBuilder: (_, __, ___) => _placeholder(),
              ),
      ),
    );
  }

  Widget _placeholder() => Container(
    decoration: const BoxDecoration(
      gradient: LinearGradient(
        colors: [Color(0xFF31291F), Color(0xFF121212)],
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
      ),
    ),
    child: const Center(
      child: Icon(Icons.photo_camera_back_outlined, color: gold, size: 42),
    ),
  );
}

void message(BuildContext c, String text) =>
    ScaffoldMessenger.of(c).showSnackBar(
      SnackBar(content: Text(text), behavior: SnackBarBehavior.floating),
    );

class StudioShell extends StatelessWidget {
  const StudioShell({super.key, required this.child, required this.selected});
  final Widget child;
  final int selected;
  @override
  Widget build(BuildContext c) => Scaffold(
    body: child,
    bottomNavigationBar: NavigationBar(
      selectedIndex: selected.clamp(0, 2),
      onDestinationSelected: (i) =>
          ['/home', '/packages', '/bookings'][i].go(c),
      destinations: const [
        NavigationDestination(
          icon: Icon(Icons.home_outlined),
          selectedIcon: Icon(Icons.home),
          label: 'Beranda',
        ),
        NavigationDestination(
          icon: Icon(Icons.photo_library_outlined),
          label: 'Paket',
        ),
        NavigationDestination(
          icon: Icon(Icons.event_note_outlined),
          label: 'Booking',
        ),
      ],
    ),
    floatingActionButton: FloatingActionButton.small(
      heroTag: 'chatbot-fab',
      onPressed: () => c.push('/assistant'),
      backgroundColor: gold,
      foregroundColor: ink,
      tooltip: 'Chatbot POVSTUDIO',
      child: const Icon(Icons.chat_bubble_outline),
    ),
  );
}

extension Go on String {
  void go(BuildContext c) => c.go(this);
}

class HomePage extends StatelessWidget {
  const HomePage({super.key});
  @override
  Widget build(BuildContext c) => StudioShell(
    selected: 0,
    child: SafeArea(
      child: FutureBuilder<Response<dynamic>>(
        future: PovApi.instance.dio.get('/me'),
        builder: (c, user) {
          final response = user.data?.data;
          final profile = response is Map ? response['data'] : null;
          final name = profile is Map ? (profile['name'] ?? 'teman') : 'teman';
          return ListView(
            padding: const EdgeInsets.fromLTRB(22, 17, 22, 100),
            children: [
              Row(
                children: [
                  const Expanded(child: BrandMark()),
                  IconButton.filledTonal(
                    onPressed: () => c.push('/notifications'),
                    tooltip: 'Notifikasi',
                    style: IconButton.styleFrom(
                      backgroundColor: const Color(0xFFF0EBE3),
                      foregroundColor: ink,
                    ),
                    icon: const Icon(Icons.notifications_none_rounded),
                  ),
                ],
              ),
              const SizedBox(height: 34),
              Text(
                'SELAMAT DATANG, ${'$name'.split(' ').first.toUpperCase()}',
                style: const TextStyle(
                  fontSize: 10,
                  color: Color(0xFF8B7964),
                  letterSpacing: 1.5,
                  fontWeight: FontWeight.w700,
                ),
              ),
              const SizedBox(height: 9),
              const Text(
                'Simpan momen\npaling berarti.',
                style: TextStyle(
                  fontSize: 31,
                  height: 1.15,
                  fontWeight: FontWeight.w700,
                  letterSpacing: -1,
                ),
              ),
              const SizedBox(height: 24),
              _HeroCard(onBook: () => c.push('/packages')),
              const SizedBox(height: 12),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.photo_camera_back_outlined, color: gold),
                  title: const Text('Foto dengan frame'),
                  subtitle: const Text('Pilih frame, lalu ambil foto langsung dari kamera.'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => Navigator.of(c).push(
                    MaterialPageRoute<void>(
                      builder: (_) => const FrameSelectionPage(),
                    ),
                  ),
                ),
              ),
              const SizedBox(height: 15),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.notifications_none),
                  title: const Text('Notifications'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => c.push('/notifications'),
                ),
              ),
              Card(
                child: ListTile(
                  leading: const CircleAvatar(
                    backgroundColor: Color(0xFFF1ECE5),
                    child: Icon(Icons.auto_awesome, color: gold),
                  ),
                  title: const Text(
                    'POV AI Assistant',
                    style: TextStyle(fontWeight: FontWeight.w700),
                  ),
                  subtitle: const Text(
                    'Temukan konsep yang paling cocok untukmu',
                  ),
                  trailing: const Icon(Icons.arrow_forward_ios, size: 15),
                  onTap: () => c.push('/assistant'),
                ),
              ),
            ],
          );
        },
      ),
    ),
  );
}

class _HeroCard extends StatelessWidget {
  const _HeroCard({required this.onBook});
  final VoidCallback onBook;
  @override
  Widget build(BuildContext c) => Container(
    clipBehavior: Clip.antiAlias,
    decoration: BoxDecoration(
      borderRadius: BorderRadius.circular(28),
      gradient: const LinearGradient(
        colors: [Color(0xFF29231C), Color(0xFF171513), Color(0xFF101010)],
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
      ),
      border: Border.all(color: const Color(0xFF6B5A45).withValues(alpha: .45)),
      boxShadow: const [
        BoxShadow(
          color: Color(0x1D1B140D),
          blurRadius: 22,
          offset: Offset(0, 12),
        ),
      ],
    ),
    child: Stack(
      children: [
        Positioned(
          top: -68,
          right: -28,
          child: Container(
            width: 220,
            height: 220,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              color: gold.withValues(alpha: .1),
            ),
          ),
        ),
        Positioned(
          right: 24,
          top: 24,
          child: Container(
            width: 94,
            height: 94,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(27),
              color: Colors.white.withValues(alpha: .055),
              border: Border.all(color: Colors.white.withValues(alpha: .11)),
            ),
            child: const Icon(
              Icons.camera_alt_outlined,
              color: Color(0xFFD8B98E),
              size: 42,
            ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.all(23),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const _StudioPill(
                icon: Icons.auto_awesome,
                label: 'SESI FOTO PERSONAL',
              ),
              const SizedBox(height: 21),
              const Text(
                'Cerita indah,\ndalam tiap bingkai.',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 25,
                  height: 1.15,
                  fontWeight: FontWeight.w700,
                  letterSpacing: -.5,
                ),
              ),
              const SizedBox(height: 9),
              const Text(
                'Ruang nyaman, arahan hangat, hasil yang terasa kamu.',
                style: TextStyle(
                  color: Color(0xFFC8C0B5),
                  height: 1.45,
                  fontSize: 12,
                ),
              ),
              const SizedBox(height: 19),
              ElevatedButton.icon(
                onPressed: onBook,
                icon: const Icon(Icons.arrow_forward_rounded, size: 17),
                label: const Text('Jelajahi sesi'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: gold,
                  foregroundColor: ink,
                  padding: const EdgeInsets.symmetric(
                    horizontal: 16,
                    vertical: 13,
                  ),
                ),
              ),
            ],
          ),
        ),
      ],
    ),
  );
}

class PackagesPage extends StatelessWidget {
  const PackagesPage({super.key});
  @override
  Widget build(BuildContext c) => StudioShell(
    selected: 1,
    child: SafeArea(
      child: FutureBuilder<List<Map<String, dynamic>>>(
        future: PovApi.instance.packages(),
        builder: (c, s) => ListView(
          padding: const EdgeInsets.fromLTRB(21, 18, 21, 100),
          children: [
            const BrandMark(),
            const SizedBox(height: 25),
            const Text(
              'Sesi foto pilihanmu',
              style: TextStyle(
                fontSize: 30,
                height: 1.1,
                letterSpacing: -1,
                fontWeight: FontWeight.w700,
              ),
            ),
            const Text(
              'Pilih pengalaman yang paling sesuai dengan ceritamu.',
              style: TextStyle(color: Color(0xFF77716A), height: 1.5),
            ),
            const SizedBox(height: 22),
            if (s.hasError)
              const _ErrorInline(
                text:
                    'Paket tidak dapat dimuat. Pastikan server Laravel aktif di port 8000 dan database MySQL Laragon berjalan.',
              ),
            if (!s.hasData && !s.hasError)
              const Center(child: CircularProgressIndicator(color: gold)),
            if (s.hasData && s.data!.isEmpty)
              const _Empty(
                icon: Icons.photo_camera_back_outlined,
                title: 'Belum ada paket aktif',
                text:
                    'Jalankan seeder backend atau aktifkan paket dari halaman admin.',
              ),
            ...(s.data ?? []).map(
              (p) => PackageTile(
                item: p,
                onTap: () => c.push('/booking/${p['id']}'),
              ),
            ),
          ],
        ),
      ),
    ),
  );
}

class PackageTile extends StatelessWidget {
  const PackageTile({super.key, required this.item, required this.onTap});
  final Map<String, dynamic> item;
  final VoidCallback onTap;
  @override
  Widget build(BuildContext c) {
    final features = (item['features'] as List? ?? []).join(' · ');
    return Card(
      clipBehavior: Clip.antiAlias,
      margin: const EdgeInsets.only(bottom: 15),
      child: InkWell(
        borderRadius: BorderRadius.circular(23),
        onTap: onTap,
        child: Container(
          decoration: const BoxDecoration(
            gradient: LinearGradient(
              colors: [Colors.white, Color(0xFFFCFAF7)],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
          ),
          padding: const EdgeInsets.all(19),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    width: 47,
                    height: 47,
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(16),
                      gradient: const LinearGradient(
                        colors: [Color(0xFFE7D4B8), Color(0xFFF5EEE4)],
                        begin: Alignment.topLeft,
                        end: Alignment.bottomRight,
                      ),
                    ),
                    child: const Icon(
                      Icons.camera_roll_outlined,
                      color: ink,
                      size: 23,
                    ),
                  ),
                  const SizedBox(width: 13),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'PORTRAIT SESSION',
                          style: TextStyle(
                            color: Color(0xFF8B7964),
                            fontSize: 9,
                            letterSpacing: 1.2,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                        const SizedBox(height: 4),
                        Text(
                          '${item['name']}',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            fontSize: 17,
                            fontWeight: FontWeight.w700,
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 12,
                      vertical: 9,
                    ),
                    decoration: BoxDecoration(
                      color: ink,
                      borderRadius: BorderRadius.circular(14),
                    ),
                    child: Text(
                      money(item['price']),
                      style: const TextStyle(
                        color: Color(0xFFE6C69D),
                        fontSize: 12,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 15),
              Text(
                '${item['description']}',
                maxLines: 2,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  color: Color(0xFF716D67),
                  height: 1.5,
                  fontSize: 13,
                ),
              ),
              const SizedBox(height: 15),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: [
                  _PackageTag(
                    icon: Icons.schedule_rounded,
                    label: '${item['duration_minutes']} menit',
                  ),
                  _PackageTag(
                    icon: Icons.photo_library_outlined,
                    label: '${item['photo_count']} foto edit',
                  ),
                  if (item['max_included_people'] != null &&
                      ((item['extra_person_fee'] as num?) ?? 0) > 0)
                    _PackageTag(
                      icon: Icons.people_outline,
                      label:
                          'Maks. ${item['max_included_people']} orang (+${money(item['extra_person_fee'])}/orang)',
                    ),
                ],
              ),
              if (features.isNotEmpty) ...[
                const SizedBox(height: 13),
                Text(
                  features,
                  style: const TextStyle(
                    color: Color(0xFF89837A),
                    fontSize: 11,
                    height: 1.5,
                  ),
                ),
              ],
              const SizedBox(height: 15),
              Row(
                children: [
                  const Text(
                    'Lihat detail sesi',
                    style: TextStyle(
                      color: Color(0xFF8B7964),
                      fontSize: 12,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                  const Spacer(),
                  Container(
                    width: 32,
                    height: 32,
                    decoration: const BoxDecoration(
                      color: Color(0xFFF0EBE3),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(
                      Icons.arrow_forward_rounded,
                      color: ink,
                      size: 16,
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _PackageTag extends StatelessWidget {
  const _PackageTag({required this.icon, required this.label});
  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) => Container(
    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
    decoration: BoxDecoration(
      color: const Color(0xFFF2EEE8),
      borderRadius: BorderRadius.circular(30),
    ),
    child: Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Icon(icon, size: 14, color: const Color(0xFF8B7964)),
        const SizedBox(width: 6),
        Text(
          label,
          style: const TextStyle(
            color: Color(0xFF645F58),
            fontSize: 11,
            fontWeight: FontWeight.w600,
          ),
        ),
      ],
    ),
  );
}

class BookingPage extends StatefulWidget {
  const BookingPage({super.key, required this.packageId});
  final int packageId;
  @override
  State<BookingPage> createState() => _BookingPageState();
}

class _BookingPageState extends State<BookingPage> {
  DateTime day = DateUtils.dateOnly(
    DateTime.now().add(const Duration(days: 1)),
  );
  int people = 1;
  Map<String, dynamic>? slot;
  bool? signedIn;
  bool busy = false;
  @override
  void initState() {
    super.initState();
    PovApi.instance.hasToken().then((value) {
      if (mounted) setState(() => signedIn = value);
    });
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    appBar: AppBar(title: const Text('Pesan sesi foto')),
    body: signedIn == null
        ? const Center(child: CircularProgressIndicator(color: gold))
        : FutureBuilder<List<Map<String, dynamic>>>(
            future: PovApi.instance.packages(),
            builder: (c, p) {
              if (!p.hasData)
                return const Center(
                  child: CircularProgressIndicator(color: gold),
                );
              final selectedPackage = p.data!.firstWhere(
                (e) => e['id'] == widget.packageId,
              );
              return ListView(
                padding: const EdgeInsets.all(21),
                children: [
                  const Text(
                    'Pilih paket',
                    style: TextStyle(color: Colors.grey),
                  ),
                  PackageTile(item: selectedPackage, onTap: () {}),
                  const SizedBox(height: 12),
                  const Text(
                    'Tanggal pemotretan',
                    style: TextStyle(fontWeight: FontWeight.w700),
                  ),
                  const SizedBox(height: 8),
                  SizedBox(
                    height: 68,
                    child: ListView.separated(
                      scrollDirection: Axis.horizontal,
                      itemCount: 30,
                      separatorBuilder: (_, __) => const SizedBox(width: 8),
                      itemBuilder: (context, index) {
                        final date = DateUtils.dateOnly(
                          DateTime.now().add(Duration(days: index + 1)),
                        );
                        final selected = DateUtils.isSameDay(day, date);
                        const weekdays = [
                          'Sen',
                          'Sel',
                          'Rab',
                          'Kam',
                          'Jum',
                          'Sab',
                          'Min',
                        ];
                        return ChoiceChip(
                          label: SizedBox(
                            width: 48,
                            child: Column(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Text(weekdays[date.weekday - 1]),
                                Text('${date.day}/${date.month}'),
                              ],
                            ),
                          ),
                          selected: selected,
                          onSelected: (_) => setState(() {
                            day = date;
                            slot = null;
                          }),
                        );
                      },
                    ),
                  ),
                  TextButton.icon(
                    onPressed: () async {
                      final firstDate = DateUtils.dateOnly(
                        DateTime.now().add(const Duration(days: 1)),
                      );
                      final picked = await showDatePicker(
                        context: c,
                        initialDate: day.isBefore(firstDate) ? firstDate : day,
                        firstDate: firstDate,
                        lastDate: DateUtils.dateOnly(
                          DateTime.now().add(const Duration(days: 365)),
                        ),
                      );
                      if (picked != null && c.mounted) {
                        setState(() {
                          day = DateUtils.dateOnly(picked);
                          slot = null;
                        });
                      }
                    },
                    icon: const Icon(Icons.calendar_month_outlined),
                    label: const Text('Pilih tanggal lainnya (hingga 1 tahun)'),
                  ),
                  const SizedBox(height: 18),
                  const Text(
                    'Slot yang tersedia',
                    style: TextStyle(fontWeight: FontWeight.w700),
                  ),
                  FutureBuilder<List<Map<String, dynamic>>>(
                    key: ValueKey(day),
                    future: PovApi.instance.schedules(day),
                    builder: (c, s) {
                      if (s.hasError)
                        return const _ErrorInline(
                          text: 'Jadwal tidak dapat dimuat.',
                        );
                      if (!s.hasData)
                        return const Padding(
                          padding: EdgeInsets.all(14),
                          child: CircularProgressIndicator(strokeWidth: 2),
                        );
                      if (s.data!.isEmpty)
                        return const Padding(
                          padding: EdgeInsets.all(14),
                          child: Text(
                            'Belum ada slot untuk tanggal ini. Silakan hubungi studio.',
                            style: TextStyle(color: Colors.grey),
                          ),
                        );
                      return Wrap(
                        spacing: 9,
                        runSpacing: 8,
                        children: s.data!.map((e) {
                          final chosen = slot?['id'] == e['id'];
                          final time = '${e['starts_at']}'.substring(0, 5);
                          return ChoiceChip(
                            label: Text(time),
                            selected: chosen,
                            onSelected: (_) => setState(() => slot = e),
                          );
                        }).toList(),
                      );
                    },
                  ),
                  const SizedBox(height: 15),
                  const Text(
                    'Jumlah orang',
                    style: TextStyle(fontWeight: FontWeight.w700),
                  ),
                  Row(
                    children: [
                      IconButton(
                        onPressed: people > 1
                            ? () => setState(() => people--)
                            : null,
                        icon: const Icon(Icons.remove_circle_outline),
                      ),
                      Text('$people'),
                      IconButton(
                        onPressed: people < 30
                            ? () => setState(() => people++)
                            : null,
                        icon: const Icon(Icons.add_circle_outline),
                      ),
                    ],
                  ),
                  Builder(
                    builder: (_) {
                      final maxIncluded =
                          (selectedPackage['max_included_people'] as num?)?.toInt();
                      final extraFee =
                          (selectedPackage['extra_person_fee'] as num?)?.toInt() ?? 0;
                      final basePrice =
                          (selectedPackage['price'] as num?)?.toInt() ?? 0;
                      final extraPeople = (maxIncluded != null && people > maxIncluded)
                          ? people - maxIncluded
                          : 0;
                      final extraCost = extraPeople * extraFee;
                      final totalPrice = basePrice + extraCost;
                      return Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          if (maxIncluded != null && extraFee > 0)
                            Padding(
                              padding: const EdgeInsets.only(top: 4),
                              child: Text(
                                'Peraturan paket: maks. $maxIncluded orang. Tambahan orang dikenakan biaya ${money(extraFee)}/orang.',
                                style: const TextStyle(
                                  fontSize: 12,
                                  color: gold,
                                ),
                              ),
                            ),
                          if (extraPeople > 0)
                            Padding(
                              padding: const EdgeInsets.only(top: 6),
                              child: Text(
                                'Biaya tambahan ($extraPeople orang × ${money(extraFee)}): +${money(extraCost)}',
                                style: const TextStyle(
                                  fontSize: 13,
                                  fontWeight: FontWeight.w600,
                                  color: Colors.orangeAccent,
                                ),
                              ),
                            ),
                          Padding(
                            padding: const EdgeInsets.only(top: 6),
                            child: Text(
                              'Total biaya: ${money(totalPrice)}',
                              style: const TextStyle(
                                fontSize: 15,
                                fontWeight: FontWeight.w700,
                              ),
                            ),
                          ),
                        ],
                      );
                    },
                  ),
                  const SizedBox(height: 20),
                  ElevatedButton.icon(
                    onPressed: slot == null || busy
                        ? null
                        : () async {
                            setState(() => busy = true);
                            try {
                              final booking = signedIn == true
                                  ? await PovApi.instance.makeBooking(
                                      widget.packageId,
                                      slot!['id'],
                                      people,
                                      '',
                                    )
                                  : await PovApi.instance.makeGuestBooking(
                                      widget.packageId,
                                      slot!['id'],
                                      people,
                                    );
                              if (!c.mounted) return;
                              await Navigator.of(c).push(
                                MaterialPageRoute<void>(
                                  builder: (_) => FrameSelectionPage(booking: booking),
                                ),
                              );
                            } on DioException catch (e) {
                              message(
                                c,
                                e.response?.data?['message']?.toString() ??
                                    'Sesi foto belum dapat dilanjutkan.',
                              );
                            } finally {
                              if (mounted) setState(() => busy = false);
                            }
                          },
                    icon: const Icon(Icons.photo_camera_back_outlined),
                    label: Text(
                      busy ? 'Menyiapkan...' : 'Pilih Frame',
                    ),
                  ),
                ],
              );
            },
          ),
  );
}

class BookingsPage extends StatelessWidget {
  const BookingsPage({super.key});
  @override
  Widget build(BuildContext c) => StudioShell(
    selected: 2,
    child: SafeArea(
      child: FutureBuilder<List<Map<String, dynamic>>>(
        future: PovApi.instance.bookings(),
        builder: (c, s) => ListView(
          padding: const EdgeInsets.all(21),
          children: [
            const BrandMark(),
            const SizedBox(height: 25),
            const Text(
              'Riwayat pemesanan',
              style: TextStyle(fontSize: 27, fontWeight: FontWeight.w700),
            ),
            const SizedBox(height: 14),
            if (s.hasData && s.data!.isNotEmpty)
              SizedBox(
                width: double.infinity,
                child: FilledButton.icon(
                  onPressed: () async {
                    try {
                      await _printBookingHistory(s.data!);
                    } catch (_) {
                      if (c.mounted) {
                        message(c, 'Riwayat pemesanan belum bisa dicetak.');
                      }
                    }
                  },
                  icon: const Icon(Icons.print_outlined),
                  label: const Text('Cetak riwayat pemesanan'),
                ),
              ),
            if (s.hasData && s.data!.isNotEmpty) const SizedBox(height: 12),
            if (s.hasError)
              const _ErrorInline(text: 'Riwayat booking belum dapat dimuat.'),
            if (!s.hasData && !s.hasError)
              const Center(child: CircularProgressIndicator(color: gold)),
            if (s.hasData && s.data!.isEmpty)
              const _Empty(
                icon: Icons.event_note_outlined,
                title: 'Belum ada sesi',
                text: 'Sesi yang kamu pesan akan muncul di sini.',
              ),
            ...?s.data?.map((b) {
              final sch = b['schedule'] as Map?;
              final package = b['package'] as Map?;
              final session = b['session'] as Map?;
              final galleries = (session?['galleries'] as List? ?? []);
              return Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _BookingCover(
                        coverPath: package?['cover_path']?.toString(),
                      ),
                      const SizedBox(height: 12),
                      Row(
                        children: [
                          Expanded(
                            child: Text(
                              package?['name'] ?? 'Sesi foto',
                              style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 16,
                              ),
                            ),
                          ),
                          _Status(b['status'] ?? 'pending'),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(
                        '${sch?['date'] ?? 'Date pending'} · ${sch?['starts_at']?.toString().substring(0, 5) ?? ''}',
                        style: const TextStyle(color: Colors.grey),
                      ),
                      const SizedBox(height: 5),
                      Text(
                        '${b['booking_code'] ?? ''} · ${money(b['price_snapshot'])}',
                        style: const TextStyle(
                          fontSize: 12,
                          color: Colors.grey,
                        ),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        'Metode pembayaran: Cash',
                        style: const TextStyle(
                          color: Colors.grey,
                          fontSize: 12,
                        ),
                      ),
                      if (b['status'] == 'completed')
                        TextButton.icon(
                          onPressed: () => showDialog<void>(
                            context: c,
                            builder: (_) =>
                                _ReviewDialog(bookingId: b['id'] as int),
                          ),
                          icon: const Icon(Icons.star_outline),
                          label: const Text('Beri ulasan'),
                        ),
                      if (galleries.isNotEmpty) ...[
                        const SizedBox(height: 10),
                        ...galleries.map(
                          (g) => TextButton.icon(
                            onPressed: () => c.push('/gallery/${g['id']}'),
                            icon: const Icon(Icons.photo_library_outlined),
                            label: const Text('Lihat foto sesi'),
                          ),
                        ),
                      ],
                      TextButton.icon(
                        onPressed: () => c.push('/booking/${b['package_id']}'),
                        icon: const Icon(Icons.replay),
                        label: const Text('Pesan sesi lagi'),
                      ),
                    ],
                  ),
                ),
              );
            }),
          ],
        ),
      ),
    ),
  );
}

class _ReviewDialog extends StatefulWidget {
  const _ReviewDialog({required this.bookingId});
  final int bookingId;
  @override
  State<_ReviewDialog> createState() => _ReviewDialogState();
}

class _ReviewDialogState extends State<_ReviewDialog> {
  int rating = 5;
  final comment = TextEditingController();
  bool busy = false;
  @override
  void dispose() {
    comment.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext c) => AlertDialog(
    title: const Text('How was your session?'),
    content: Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: List.generate(
            5,
            (i) => IconButton(
              onPressed: () => setState(() => rating = i + 1),
              icon: Icon(
                i < rating ? Icons.star : Icons.star_border,
                color: gold,
              ),
            ),
          ),
        ),
        TextField(
          controller: comment,
          maxLines: 3,
          decoration: const InputDecoration(
            labelText: 'Your comment (optional)',
          ),
        ),
      ],
    ),
    actions: [
      TextButton(onPressed: () => c.pop(), child: const Text('Cancel')),
      ElevatedButton(
        onPressed: busy
            ? null
            : () async {
                setState(() => busy = true);
                try {
                  await PovApi.instance.review(
                    widget.bookingId,
                    rating,
                    comment.text,
                  );
                  if (c.mounted) {
                    c.pop();
                    message(c, 'Thank you for your review.');
                  }
                } on DioException catch (e) {
                  message(
                    c,
                    e.response?.data?['message']?.toString() ??
                        'Review could not be saved.',
                  );
                } finally {
                  if (mounted) setState(() => busy = false);
                }
              },
        child: Text(busy ? 'Sending…' : 'Submit'),
      ),
    ],
  );
}

class _PaymentDialog extends StatefulWidget {
  const _PaymentDialog({required this.bookingId, required this.maximum});
  final int bookingId, maximum;
  @override
  State<_PaymentDialog> createState() => _PaymentDialogState();
}

class _PaymentDialogState extends State<_PaymentDialog> {
  late final amount = TextEditingController(text: '${widget.maximum}');
  XFile? proof;
  String type = 'settlement';
  bool busy = false;
  @override
  void dispose() {
    amount.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext c) => AlertDialog(
    title: const Text('Payment proof'),
    content: Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        TextField(
          controller: amount,
          keyboardType: TextInputType.number,
          decoration: const InputDecoration(labelText: 'Amount (Rp)'),
        ),
        const SizedBox(height: 10),
        DropdownButtonFormField<String>(
          initialValue: type,
          items: const [
            DropdownMenuItem(value: 'deposit', child: Text('Deposit / DP')),
            DropdownMenuItem(value: 'settlement', child: Text('Settlement')),
          ],
          onChanged: (value) {
            if (value != null) setState(() => type = value);
          },
          decoration: const InputDecoration(labelText: 'Payment type'),
        ),
        const SizedBox(height: 10),
        OutlinedButton.icon(
          onPressed: () async {
            final image = await ImagePicker().pickImage(
              source: ImageSource.gallery,
            );
            if (image != null) setState(() => proof = image);
          },
          icon: const Icon(Icons.image_outlined),
          label: Text(proof?.name ?? 'Choose proof image'),
        ),
      ],
    ),
    actions: [
      TextButton(onPressed: () => c.pop(), child: const Text('Cancel')),
      ElevatedButton(
        onPressed: busy || proof == null
            ? null
            : () async {
                final value = int.tryParse(amount.text);
                if (value == null || value < 1 || value > widget.maximum) {
                  message(
                    c,
                    'Amount must be between Rp 1 and ${money(widget.maximum)}.',
                  );
                  return;
                }
                setState(() => busy = true);
                try {
                  await PovApi.instance.submitPayment(
                    widget.bookingId,
                    value,
                    type,
                    proof!,
                  );
                  if (c.mounted) {
                    c.pop();
                    message(c, 'Proof submitted for studio verification.');
                  }
                } on DioException catch (e) {
                  message(
                    c,
                    e.response?.data?['message']?.toString() ??
                        'Payment proof could not be uploaded.',
                  );
                } finally {
                  if (mounted) setState(() => busy = false);
                }
              },
        child: Text(busy ? 'Sending…' : 'Submit proof'),
      ),
    ],
  );
}

class _Status extends StatelessWidget {
  const _Status(this.value);
  final String value;
  @override
  Widget build(BuildContext c) => Container(
    padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 5),
    decoration: BoxDecoration(
      color: const Color(0xFFF3EEE7),
      borderRadius: BorderRadius.circular(30),
    ),
    child: Text(
      _bookingStatus(value).toUpperCase(),
      style: const TextStyle(
        color: Color(0xFF806A4A),
        fontSize: 9,
        fontWeight: FontWeight.bold,
      ),
    ),
  );
}

class AlbumLinkPage extends StatefulWidget {
  const AlbumLinkPage({super.key, required this.token});
  final String token;
  @override
  State<AlbumLinkPage> createState() => _AlbumLinkPageState();
}

class _AlbumLinkPageState extends State<AlbumLinkPage> {
  String? error;
  @override
  void initState() {
    super.initState();
    _open();
  }

  Future<void> _open() async {
    try {
      final album = await PovApi.instance.scan(widget.token);
      if (mounted) context.go('/qr-album/${album['token']}');
    } on DioException catch (e) {
      if (mounted)
        setState(
          () => error =
              e.response?.data?['message']?.toString() ??
              'Album QR is invalid or expired.',
        );
    }
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    body: Center(
      child: error == null
          ? const CircularProgressIndicator(color: gold)
          : Padding(
              padding: const EdgeInsets.all(24),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.qr_code_2, color: gold, size: 45),
                  const SizedBox(height: 16),
                  Text(error!, textAlign: TextAlign.center),
                  const SizedBox(height: 16),
                  ElevatedButton(
                    onPressed: () => c.go('/home'),
                    child: const Text('Kembali ke POVSTUDIO'),
                  ),
                ],
              ),
            ),
    ),
  );
}

class QrGalleryPage extends StatefulWidget {
  const QrGalleryPage({super.key, required this.token});
  final String token;

  @override
  State<QrGalleryPage> createState() => _QrGalleryPageState();
}

class _QrGalleryPageState extends State<QrGalleryPage> {
  late Future<Map<String, dynamic>> gallery;

  @override
  void initState() {
    super.initState();
    gallery = PovApi.instance.qrGallery(widget.token);
  }

  @override
  Widget build(BuildContext context) => Scaffold(
    appBar: AppBar(title: const Text('Foto sesi')),
    body: FutureBuilder<Map<String, dynamic>>(
      future: gallery,
      builder: (context, snapshot) {
        if (snapshot.hasError) {
          return const Center(
            child: Padding(
              padding: EdgeInsets.all(24),
              child: Text('QR tidak valid atau album belum tersedia.'),
            ),
          );
        }
        if (!snapshot.hasData) {
          return const Center(child: CircularProgressIndicator(color: gold));
        }
        final photos = (snapshot.data!['photos'] as List? ?? [])
            .map((photo) => Map<String, dynamic>.from(photo as Map))
            .toList();
        if (photos.isEmpty) {
          return const Center(child: Text('Foto sesi belum diunggah studio.'));
        }
        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(18, 14, 18, 8),
              child: Text(
                '${snapshot.data!['title']} · ${photos.length} foto',
                style: const TextStyle(fontWeight: FontWeight.w700),
              ),
            ),
            Expanded(
              child: GridView.builder(
                padding: const EdgeInsets.all(12),
                itemCount: photos.length,
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 10,
                  mainAxisSpacing: 10,
                  childAspectRatio: .72,
                ),
                itemBuilder: (context, index) =>
                    _QrPhotoCard(token: widget.token, photo: photos[index]),
              ),
            ),
          ],
        );
      },
    ),
  );
}

class _QrPhotoCard extends StatefulWidget {
  const _QrPhotoCard({required this.token, required this.photo});
  final String token;
  final Map<String, dynamic> photo;

  @override
  State<_QrPhotoCard> createState() => _QrPhotoCardState();
}

class _QrPhotoCardState extends State<_QrPhotoCard> {
  late Future<List<int>> preview;
  bool busy = false;

  @override
  void initState() {
    super.initState();
    preview = PovApi.instance.qrPreview(
      widget.token,
      widget.photo['id'] as int,
    );
  }

  @override
  Widget build(BuildContext context) => Card(
    clipBehavior: Clip.antiAlias,
    child: Column(
      children: [
        Expanded(
          child: FutureBuilder<List<int>>(
            future: preview,
            builder: (context, snapshot) => snapshot.hasData
                ? Image.memory(
                    Uint8List.fromList(snapshot.data!),
                    fit: BoxFit.cover,
                    width: double.infinity,
                  )
                : const Center(
                    child: CircularProgressIndicator(strokeWidth: 2),
                  ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.fromLTRB(8, 4, 4, 4),
          child: Row(
            children: [
              Expanded(
                child: Text(
                  '${widget.photo['filename']}',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 11),
                ),
              ),
              IconButton(
                tooltip: 'Unduh foto',
                onPressed: busy
                    ? null
                    : () async {
                        setState(() => busy = true);
                        try {
                          final file = await PovApi.instance.qrDownload(
                            widget.token,
                            widget.photo['id'] as int,
                            '${widget.photo['filename']}',
                          );
                          if (context.mounted) {
                            message(context, 'Foto berhasil diunduh: $file');
                          }
                        } on DioException catch (e) {
                          if (context.mounted) {
                            message(
                              context,
                              e.response?.data?['message']?.toString() ??
                                  'Foto tidak dapat diunduh.',
                            );
                          }
                        } finally {
                          if (mounted) setState(() => busy = false);
                        }
                      },
                icon: busy
                    ? const SizedBox(
                        width: 17,
                        height: 17,
                        child: CircularProgressIndicator(strokeWidth: 2),
                      )
                    : const Icon(Icons.download_outlined),
              ),
            ],
          ),
        ),
      ],
    ),
  );
}

class ScanPage extends StatefulWidget {
  const ScanPage({super.key});
  @override
  State<ScanPage> createState() => _ScanPageState();
}

class _ScanPageState extends State<ScanPage> {
  bool locked = false;
  String? error;
  Future<void> detect(BarcodeCapture capture) async {
    if (locked) return;
    final raw = capture.barcodes.isEmpty
        ? null
        : capture.barcodes.first.rawValue;
    if (raw == null) return;
    setState(() => locked = true);
    try {
      final data = await PovApi.instance.scan(raw);
      if (mounted) context.go('/qr-album/${data['token']}');
    } on DioException catch (e) {
      if (mounted)
        setState(
          () => error =
              e.response?.data?['message']?.toString() ??
              'QR tidak dapat dibuka.',
        );
    } catch (_) {
      if (mounted) setState(() => error = 'QR tidak dapat dibaca.');
    } finally {
      if (mounted) setState(() => locked = false);
    }
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    backgroundColor: ink,
    appBar: AppBar(
      backgroundColor: ink,
      foregroundColor: Colors.white,
      title: const Text('Scan gallery QR'),
    ),
    body: Column(
      children: [
        Expanded(
          child: Padding(
            padding: const EdgeInsets.all(22),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(24),
              child: Stack(
                fit: StackFit.expand,
                children: [
                  MobileScanner(
                    onDetect: detect,
                    errorBuilder: (c, e, child) => Center(
                      child: Padding(
                        padding: const EdgeInsets.all(25),
                        child: Text(
                          'Kamera tidak tersedia. Izinkan akses kamera di pengaturan perangkat.\n\n${e.errorCode}',
                          textAlign: TextAlign.center,
                          style: const TextStyle(color: Colors.white),
                        ),
                      ),
                    ),
                  ),
                  Center(
                    child: IgnorePointer(
                      child: Container(
                        width: 240,
                        height: 240,
                        decoration: BoxDecoration(
                          border: Border.all(color: gold, width: 3),
                          borderRadius: BorderRadius.circular(25),
                        ),
                      ),
                    ),
                  ),
                  if (locked)
                    const Center(child: CircularProgressIndicator(color: gold)),
                ],
              ),
            ),
          ),
        ),
        if (error != null)
          Padding(
            padding: const EdgeInsets.all(16),
            child: Text(
              error!,
              style: const TextStyle(color: Colors.redAccent),
            ),
          ),
        const Padding(
          padding: EdgeInsets.fromLTRB(24, 0, 24, 28),
          child: Text(
            'Arahkan kamera ke QR code album POVSTUDIO.',
            style: TextStyle(color: Colors.white70),
            textAlign: TextAlign.center,
          ),
        ),
      ],
    ),
  );
}

class GalleryPage extends StatefulWidget {
  const GalleryPage({super.key, required this.galleryId});
  final int galleryId;
  @override
  State<GalleryPage> createState() => _GalleryPageState();
}

class _GalleryPageState extends State<GalleryPage> {
  final selected = <int>{};
  @override
  Widget build(BuildContext c) => Scaffold(
    appBar: AppBar(
      title: Text(
        selected.isEmpty ? 'Private gallery' : '${selected.length} selected',
      ),
      actions: [
        IconButton(
          tooltip: 'Compare two photos',
          onPressed: selected.length == 2
              ? () => c.push('/compare/${selected.first}/${selected.last}')
              : null,
          icon: const Icon(Icons.compare_outlined),
        ),
        IconButton(
          tooltip: 'Download all',
          onPressed: () async {
            try {
              final file = await PovApi.instance.downloadAlbumZip(
                widget.galleryId,
                'povstudio-gallery-${widget.galleryId}',
              );
              if (c.mounted) message(c, 'Album ZIP download started: $file');
            } on DioException catch (e) {
              if (c.mounted)
                message(
                  c,
                  e.response?.data?['message']?.toString() ??
                      'Album download failed.',
                );
            }
          },
          icon: const Icon(Icons.download_for_offline_outlined),
        ),
      ],
    ),
    body: FutureBuilder<Map<String, dynamic>>(
      future: PovApi.instance.gallery(widget.galleryId),
      builder: (c, s) {
        if (s.hasError)
          return const _ErrorInline(
            text: 'Gallery unavailable or QR access has expired.',
          );
        if (!s.hasData)
          return const Center(child: CircularProgressIndicator(color: gold));
        final photos = (s.data!['photos'] as List? ?? []);
        return CustomScrollView(
          slivers: [
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(20, 8, 20, 18),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      s.data!['title'] ?? 'POVSTUDIO / PRIVATE ALBUM',
                      style: const TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                    Text(
                      '${photos.length} photographs · long-press two images to compare',
                      style: const TextStyle(color: Colors.grey),
                    ),
                  ],
                ),
              ),
            ),
            SliverPadding(
              padding: const EdgeInsets.symmetric(horizontal: 10),
              sliver: SliverGrid.builder(
                itemCount: photos.length,
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 8,
                  mainAxisSpacing: 8,
                  childAspectRatio: .78,
                ),
                itemBuilder: (c, i) {
                  final photo = Map<String, dynamic>.from(photos[i]);
                  final id = photo['id'] as int;
                  return _PhotoCard(
                    photo: photo,
                    selected: selected.contains(id),
                    onSelect: () {
                      setState(() {
                        if (selected.contains(id)) {
                          selected.remove(id);
                        } else if (selected.length < 2) {
                          selected.add(id);
                        } else {
                          message(c, 'Select two photos to compare.');
                        }
                      });
                    },
                  );
                },
              ),
            ),
          ],
        );
      },
    ),
  );
}

class _PhotoCard extends StatefulWidget {
  const _PhotoCard({
    required this.photo,
    required this.selected,
    required this.onSelect,
  });
  final Map<String, dynamic> photo;
  final bool selected;
  final VoidCallback onSelect;
  @override
  State<_PhotoCard> createState() => _PhotoCardState();
}

class _PhotoCardState extends State<_PhotoCard> {
  bool favorite = false, busy = false;
  @override
  void initState() {
    super.initState();
    favorite = widget.photo['is_favorite'] == true;
  }

  @override
  Widget build(BuildContext c) {
    final id = widget.photo['id'] as int;
    return Card(
      clipBehavior: Clip.antiAlias,
      child: GestureDetector(
        onLongPress: widget.onSelect,
        onTap: () async {
          try {
            final bytes = await PovApi.instance.preview(id);
            if (!c.mounted) return;
            await showDialog<void>(
              context: c,
              builder: (_) => Dialog(
                backgroundColor: Colors.black,
                child: InteractiveViewer(
                  child: Image.memory(Uint8List.fromList(bytes)),
                ),
              ),
            );
          } on DioException catch (e) {
            if (c.mounted)
              message(
                c,
                e.response?.data?['message']?.toString() ??
                    'Photo preview unavailable.',
              );
          }
        },
        child: Stack(
          fit: StackFit.expand,
          children: [
            FutureBuilder<List<int>>(
              future: PovApi.instance.preview(id),
              builder: (c, s) => s.hasData
                  ? Image.memory(
                      Uint8List.fromList(s.data!),
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => const ColoredBox(
                        color: Color(0xFFE8E4DD),
                        child: Icon(Icons.photo_outlined),
                      ),
                    )
                  : const ColoredBox(
                      color: Color(0xFFE8E4DD),
                      child: Center(
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: gold,
                        ),
                      ),
                    ),
            ),
            if (widget.selected)
              const Positioned(
                left: 6,
                top: 6,
                child: CircleAvatar(
                  radius: 16,
                  backgroundColor: gold,
                  child: Icon(Icons.check, color: ink, size: 17),
                ),
              ),
            Positioned(
              right: 6,
              top: 6,
              child: CircleAvatar(
                radius: 17,
                backgroundColor: Colors.black54,
                child: IconButton(
                  padding: EdgeInsets.zero,
                  onPressed: () async {
                    await PovApi.instance.favorite(id);
                    setState(() => favorite = !favorite);
                  },
                  icon: Icon(
                    favorite ? Icons.favorite : Icons.favorite_border,
                    color: favorite ? Colors.red : Colors.white,
                    size: 17,
                  ),
                ),
              ),
            ),
            Positioned(
              left: 6,
              right: 6,
              bottom: 6,
              child: Row(
                children: [
                  Expanded(
                    child: Text(
                      '${widget.photo['filename']}',
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 10,
                        shadows: [Shadow(blurRadius: 6, color: Colors.black)],
                      ),
                    ),
                  ),
                  IconButton(
                    onPressed: busy
                        ? null
                        : () async {
                            setState(() => busy = true);
                            try {
                              final file = await PovApi.instance.download(
                                id,
                                '${widget.photo['filename']}',
                              );
                              if (c.mounted)
                                message(c, 'Unduhan foto dimulai: $file');
                            } on DioException catch (e) {
                              if (c.mounted)
                                message(
                                  c,
                                  e.response?.data?['message']?.toString() ??
                                      'Unduhan gagal.',
                                );
                            } finally {
                              if (mounted) setState(() => busy = false);
                            }
                          },
                    icon: busy
                        ? const SizedBox(
                            width: 16,
                            height: 16,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: Colors.white,
                            ),
                          )
                        : const Icon(
                            Icons.download,
                            color: Colors.white,
                            size: 20,
                          ),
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

class ComparePage extends StatelessWidget {
  const ComparePage({super.key, required this.leftId, required this.rightId});
  final int leftId, rightId;
  @override
  Widget build(BuildContext c) => Scaffold(
    appBar: AppBar(title: const Text('Photo comparison')),
    body: FutureBuilder<List<List<int>>>(
      future: Future.wait([
        PovApi.instance.preview(leftId),
        PovApi.instance.preview(rightId),
      ]),
      builder: (c, s) {
        if (s.hasError)
          return const _ErrorInline(text: 'Could not load both photos.');
        if (!s.hasData)
          return const Center(child: CircularProgressIndicator(color: gold));
        return Row(
          children: [
            for (final bytes in s.data!)
              Expanded(
                child: Padding(
                  padding: const EdgeInsets.all(4),
                  child: InteractiveViewer(
                    child: Image.memory(
                      Uint8List.fromList(bytes),
                      fit: BoxFit.contain,
                    ),
                  ),
                ),
              ),
          ],
        );
      },
    ),
  );
}

class ChatPage extends StatefulWidget {
  const ChatPage({super.key});
  @override
  State<ChatPage> createState() => _ChatPageState();
}

class _ChatPageState extends State<ChatPage> {
  final input = TextEditingController();
  final scroll = ScrollController();
  final messages = <({String text, bool user})>[];
  bool busy = false;
  int? conversationId;

  @override
  void dispose() {
    input.dispose();
    scroll.dispose();
    super.dispose();
  }

  Future<void> send([String? preset]) async {
    final text = (preset ?? input.text).trim();
    if (text.isEmpty || busy) return;
    setState(() {
      messages.add((text: text, user: true));
      busy = true;
    });
    input.clear();
    try {
      final answer = await PovApi.instance.chat(
        text,
        conversationId: conversationId,
      );
      if (mounted) {
        setState(() {
          conversationId = answer.conversationId;
          messages.add((text: answer.reply, user: false));
        });
      }
    } on DioException catch (e) {
      final id = e.response?.data is Map
          ? e.response?.data['conversation_id']
          : null;
      if (id is int) conversationId = id;
      if (mounted)
        setState(
          () => messages.add((
            text:
                e.response?.data?['message']?.toString() ??
                'Chatbot belum dapat merespons.',
            user: false,
          )),
        );
    } finally {
      if (mounted) {
        setState(() => busy = false);
        WidgetsBinding.instance.addPostFrameCallback((_) {
          if (scroll.hasClients) {
            scroll.animateTo(
              scroll.position.maxScrollExtent,
              duration: const Duration(milliseconds: 250),
              curve: Curves.easeOut,
            );
          }
        });
      }
    }
  }

  @override
  Widget build(BuildContext c) => Scaffold(
    appBar: AppBar(
      title: const Text('Chatbot POVSTUDIO'),
      actions: [
        if (messages.isNotEmpty)
          IconButton(
            onPressed: busy
                ? null
                : () => setState(() {
                    messages.clear();
                    conversationId = null;
                  }),
            tooltip: 'Mulai chat baru',
            icon: const Icon(Icons.refresh),
          ),
      ],
    ),
    body: Column(
      children: [
        Expanded(
          child: messages.isEmpty
              ? ListView(
                  padding: const EdgeInsets.all(20),
                  children: [
                    const BrandMark(),
                    const SizedBox(height: 20),
                    const Text(
                      'Halo, ada yang bisa dibantu?',
                      style: TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                    const SizedBox(height: 8),
                    const Text(
                      'Tanyakan apa saja soal paket, jadwal, frame, kamera, QR, atau cetak struk.',
                      style: TextStyle(color: Colors.grey),
                    ),
                    const SizedBox(height: 20),
                    ...[
                      'Berapa harga paket foto?',
                      'Bagaimana cara booking & foto?',
                      'Frame apa saja yang tersedia?',
                      'Bagaimana cara cetak struk & QR?',
                      'Mengapa kamera tidak bisa dibuka?',
                    ].map(
                      (q) => Padding(
                        padding: const EdgeInsets.only(bottom: 8),
                        child: ActionChip(
                          label: Text(q),
                          onPressed: () => send(q),
                        ),
                      ),
                    ),
                  ],
                )
              : ListView(
                  controller: scroll,
                  padding: const EdgeInsets.all(16),
                  children: messages
                      .map(
                        (m) => Align(
                          alignment: m.user
                              ? Alignment.centerRight
                              : Alignment.centerLeft,
                          child: Container(
                            margin: const EdgeInsets.only(bottom: 10),
                            padding: const EdgeInsets.all(13),
                            constraints: const BoxConstraints(maxWidth: 310),
                            decoration: BoxDecoration(
                              color: m.user
                                  ? gold
                                  : Theme.of(c).colorScheme.surfaceContainerHighest,
                              borderRadius: BorderRadius.circular(17),
                            ),
                            child: Text(
                              m.text,
                              style: TextStyle(
                                color: m.user
                                    ? ink
                                    : Theme.of(c).colorScheme.onSurface,
                                height: 1.45,
                              ),
                            ),
                          ),
                        ),
                      )
                      .toList(),
                ),
        ),
        if (busy) const LinearProgressIndicator(color: gold),
        SafeArea(
          child: Padding(
            padding: const EdgeInsets.fromLTRB(12, 8, 12, 12),
            child: Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: input,
                    onSubmitted: (_) => send(),
                    decoration: const InputDecoration(
                      hintText: 'Tulis pertanyaan…',
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                IconButton.filled(
                  onPressed: busy ? null : () => send(),
                  style: IconButton.styleFrom(
                    backgroundColor: ink,
                    foregroundColor: gold,
                  ),
                  icon: const Icon(Icons.arrow_upward),
                ),
              ],
            ),
          ),
        ),
      ],
    ),
  );
}

class NotificationsPage extends StatefulWidget {
  const NotificationsPage({super.key});
  @override
  State<NotificationsPage> createState() => _NotificationsPageState();
}

class _NotificationsPageState extends State<NotificationsPage> {
  late Future<List<Map<String, dynamic>>> future = PovApi.instance
      .notifications();
  @override
  Widget build(BuildContext c) => Scaffold(
    appBar: AppBar(title: const Text('Notifications')),
    body: FutureBuilder<List<Map<String, dynamic>>>(
      future: future,
      builder: (c, s) {
        if (s.hasError)
          return const _ErrorInline(text: 'Notifications could not be loaded.');
        if (!s.hasData)
          return const Center(child: CircularProgressIndicator(color: gold));
        if (s.data!.isEmpty)
          return const _Empty(
            icon: Icons.notifications_none,
            title: 'You are all caught up',
            text: 'Booking and gallery updates will appear here.',
          );
        return ListView(
          padding: const EdgeInsets.all(16),
          children: s.data!
              .map(
                (n) => Card(
                  child: ListTile(
                    leading: Icon(
                      n['read_at'] == null
                          ? Icons.notifications_active_outlined
                          : Icons.notifications_none,
                      color: n['read_at'] == null ? gold : Colors.grey,
                    ),
                    title: Text(n['title'] ?? 'POVSTUDIO'),
                    subtitle: Text(n['body'] ?? ''),
                    trailing: Text(
                      '${n['created_at'] ?? ''}'.substring(0, 10),
                      style: const TextStyle(fontSize: 10, color: Colors.grey),
                    ),
                    onTap: () async {
                      if (n['read_at'] == null) {
                        await PovApi.instance.readNotification(n['id'] as int);
                        setState(
                          () => future = PovApi.instance.notifications(),
                        );
                      }
                    },
                  ),
                ),
              )
              .toList(),
        );
      },
    ),
  );
}

class ProfilePage extends StatelessWidget {
  const ProfilePage({super.key});
  @override
  Widget build(BuildContext c) => StudioShell(
    selected: 3,
    child: SafeArea(
      child: FutureBuilder<Response<dynamic>>(
        future: PovApi.instance.dio.get('/me'),
        builder: (c, s) {
          final payload = s.data?.data;
          final data = payload is Map ? payload['data'] : null;
          final name = data is Map ? '${data['name'] ?? ''}' : '';
          final email = data is Map ? '${data['email'] ?? ''}' : '';
          final profile = data is Map ? data['profile'] : null;
          final phone = profile is Map ? '${profile['phone'] ?? ''}' : '';
          return ListView(
            padding: const EdgeInsets.all(21),
            children: [
              const BrandMark(),
              const SizedBox(height: 27),
              const Text(
                'Your profile',
                style: TextStyle(fontSize: 27, fontWeight: FontWeight.w700),
              ),
              if (s.hasData) ...[
                const SizedBox(height: 20),
                CircleAvatar(
                  radius: 32,
                  backgroundColor: const Color(0xFFEDE6DC),
                  child: Text(
                    name.isEmpty ? 'P' : name.substring(0, 1).toUpperCase(),
                    style: const TextStyle(fontSize: 23, color: ink),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  name,
                  textAlign: TextAlign.center,
                  style: const TextStyle(
                    fontWeight: FontWeight.w700,
                    fontSize: 18,
                  ),
                ),
                Text(
                  email,
                  textAlign: TextAlign.center,
                  style: const TextStyle(color: Colors.grey),
                ),
                const SizedBox(height: 20),
              ],
              Card(
                child: ListTile(
                  leading: const Icon(Icons.edit_outlined),
                  title: const Text('Edit profil'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => showDialog(
                    context: c,
                    builder: (_) =>
                        _EditProfileDialog(name: name, phone: phone),
                  ),
                ),
              ),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.event_note_outlined),
                  title: const Text('Booking saya'),
                  trailing: const Icon(Icons.chevron_right),
                  onTap: () => c.go('/bookings'),
                ),
              ),
              Card(
                child: ListTile(
                  leading: const Icon(Icons.support_agent_outlined),
                  title: const Text('Hubungi studio'),
                  subtitle: const Text('WhatsApp support'),
                  onTap: () async {
                    try {
                      final details = await PovApi.instance.studio();
                      final number = '${details['whatsapp_number'] ?? ''}'
                          .replaceAll(RegExp(r'[^0-9]'), '');
                      if (number.isEmpty) {
                        if (c.mounted)
                          message(c, 'Nomor WhatsApp belum diatur studio.');
                        return;
                      }
                      final url = Uri.parse('https://wa.me/$number');
                      if (!await launchUrl(
                            url,
                            mode: LaunchMode.externalApplication,
                          ) &&
                          c.mounted)
                        message(c, 'Tidak dapat membuka WhatsApp.');
                    } on DioException catch (_) {
                      if (c.mounted)
                        message(c, 'Informasi studio belum dapat dimuat.');
                    }
                  },
                ),
              ),
              const SizedBox(height: 20),
              OutlinedButton.icon(
                onPressed: () async {
                  await PovApi.instance.logout();
                  if (c.mounted) c.go('/welcome');
                },
                icon: const Icon(Icons.logout),
                label: const Text('Keluar dari akun'),
              ),
            ],
          );
        },
      ),
    ),
  );
}

class _EditProfileDialog extends StatefulWidget {
  const _EditProfileDialog({required this.name, required this.phone});
  final String name, phone;
  @override
  State<_EditProfileDialog> createState() => _EditProfileDialogState();
}

class _EditProfileDialogState extends State<_EditProfileDialog> {
  late final name = TextEditingController(text: widget.name);
  late final phone = TextEditingController(text: widget.phone);
  bool busy = false;
  @override
  Widget build(BuildContext c) => AlertDialog(
    title: const Text('Edit profil'),
    content: Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        TextField(
          controller: name,
          decoration: const InputDecoration(labelText: 'Nama'),
        ),
        TextField(
          controller: phone,
          decoration: const InputDecoration(labelText: 'Nomor telepon'),
        ),
      ],
    ),
    actions: [
      TextButton(onPressed: () => c.pop(), child: const Text('Batal')),
      ElevatedButton(
        onPressed: busy
            ? null
            : () async {
                setState(() => busy = true);
                try {
                  await PovApi.instance.dio.patch(
                    '/me',
                    data: {'name': name.text, 'phone': phone.text},
                  );
                  if (c.mounted) {
                    c.pop();
                    message(c, 'Profil diperbarui.');
                  }
                } on DioException catch (e) {
                  message(
                    c,
                    e.response?.data?['message']?.toString() ??
                        'Profil belum dapat disimpan.',
                  );
                } finally {
                  if (mounted) setState(() => busy = false);
                }
              },
        child: Text(busy ? 'Menyimpan…' : 'Simpan'),
      ),
    ],
  );
}

class _Empty extends StatelessWidget {
  const _Empty({required this.icon, required this.title, required this.text});
  final IconData icon;
  final String title, text;
  @override
  Widget build(BuildContext c) => Padding(
    padding: const EdgeInsets.symmetric(vertical: 70),
    child: Column(
      children: [
        Icon(icon, size: 44, color: gold),
        const SizedBox(height: 12),
        Text(title, style: const TextStyle(fontWeight: FontWeight.w700)),
        Text(
          text,
          style: const TextStyle(color: Colors.grey),
          textAlign: TextAlign.center,
        ),
      ],
    ),
  );
}

class _ErrorInline extends StatelessWidget {
  const _ErrorInline({required this.text});
  final String text;
  @override
  Widget build(BuildContext c) => Padding(
    padding: const EdgeInsets.all(17),
    child: Text(text, style: const TextStyle(color: Colors.red)),
  );
}
