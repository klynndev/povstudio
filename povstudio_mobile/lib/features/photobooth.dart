import 'dart:async';
import 'dart:math' as math;
import 'dart:typed_data';

import 'package:camera/camera.dart';
import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart' show kIsWeb;
import 'package:flutter/material.dart';
import 'package:pdf/pdf.dart';
import 'package:pdf/widgets.dart' as pw;
import 'package:printing/printing.dart';
import 'package:qr_flutter/qr_flutter.dart';
import 'package:url_launcher/url_launcher.dart';

import '../core/api.dart';
import 'web_camera.dart';

const _boothGold = Color(0xFFB89B72);

class FrameSelectionPage extends StatefulWidget {
  const FrameSelectionPage({super.key, this.booking});

  final Map<String, dynamic>? booking;

  @override
  State<FrameSelectionPage> createState() => _FrameSelectionPageState();
}

class _FrameSelectionPageState extends State<FrameSelectionPage> {
  Map<String, dynamic>? get _package => widget.booking?['package'] is Map
      ? Map<String, dynamic>.from(widget.booking!['package'] as Map)
      : null;

  int? get _requiredPhotoCount {
    final count = (_package?['photo_count'] as num?)?.toInt();
    return (count != null && count > 0) ? count : null;
  }

  String get _packageName => _package?['name']?.toString() ?? 'Paket pilihan';

  late Future<List<Map<String, dynamic>>> _framesFuture =
      PovApi.instance.frames(photoCount: _requiredPhotoCount);

  void _reload() => setState(
    () => _framesFuture =
        PovApi.instance.frames(photoCount: _requiredPhotoCount),
  );

  @override
  Widget build(BuildContext context) => Scaffold(
    appBar: AppBar(
      title: const Text('Pilih frame'),
      actions: [
        IconButton(
          onPressed: _reload,
          tooltip: 'Muat ulang',
          icon: const Icon(Icons.refresh),
        ),
      ],
    ),
    body: FutureBuilder<List<Map<String, dynamic>>>(
      future: _framesFuture,
      builder: (context, snapshot) {
        if (snapshot.hasError) {
          return Center(
            child: Padding(
              padding: const EdgeInsets.all(24),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Text(
                    'Frame belum dapat dimuat. Periksa koneksi ke server admin.',
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 12),
                  OutlinedButton.icon(
                    onPressed: _reload,
                    icon: const Icon(Icons.refresh),
                    label: const Text('Coba lagi'),
                  ),
                ],
              ),
            ),
          );
        }
        if (!snapshot.hasData) {
          return const Center(child: CircularProgressIndicator(color: _boothGold));
        }
        final frames = snapshot.data!;
        if (frames.isEmpty) {
          return const Center(child: Text('Belum ada frame aktif di admin.'));
        }
        final requiredCount = _requiredPhotoCount;
        final exactMatches = requiredCount == null
            ? frames
            : frames
                  .where((f) => (f['photo_count'] as num?)?.toInt() == requiredCount)
                  .toList();
        final visibleFrames = exactMatches.isNotEmpty ? exactMatches : frames;
        final usingFallback = requiredCount != null && exactMatches.isEmpty;

        final grid = GridView.builder(
          padding: const EdgeInsets.all(16),
          gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
            maxCrossAxisExtent: 220,
            mainAxisExtent: 290,
            crossAxisSpacing: 12,
            mainAxisSpacing: 12,
          ),
          itemCount: visibleFrames.length,
          itemBuilder: (context, index) {
            final frame = visibleFrames[index];
            final imageUrl = PovApi.instance.kioskAssetUrl(
              frame['thumbnail_path']?.toString(),
            );
            return Card(
              clipBehavior: Clip.antiAlias,
              child: InkWell(
                onTap: () => _startSession(context, frame),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Expanded(
                      child: imageUrl.isEmpty
                          ? const Icon(Icons.crop_landscape_outlined, size: 52)
                          : Image.network(
                              imageUrl,
                              fit: BoxFit.contain,
                              errorBuilder: (_, __, ___) => const Icon(
                                Icons.broken_image_outlined,
                                size: 48,
                              ),
                            ),
                    ),
                    Padding(
                      padding: const EdgeInsets.fromLTRB(12, 10, 12, 2),
                      child: Text(
                        frame['name']?.toString() ?? 'Frame',
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(fontWeight: FontWeight.w700),
                      ),
                    ),
                    Padding(
                      padding: const EdgeInsets.fromLTRB(12, 2, 12, 12),
                      child: Text(
                        '${frame['photo_count'] ?? 1} strip · ${frame['print_size'] ?? '4r'}',
                        style: const TextStyle(color: Colors.black54, fontSize: 12),
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        );

        if (requiredCount == null) return grid;

        return Column(
          children: [
            Container(
              width: double.infinity,
              margin: const EdgeInsets.fromLTRB(16, 12, 16, 0),
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
              decoration: BoxDecoration(
                color: usingFallback
                    ? Colors.amber.withValues(alpha: .16)
                    : _boothGold.withValues(alpha: .16),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(
                  color: usingFallback
                      ? Colors.amber.shade700.withValues(alpha: .35)
                      : _boothGold.withValues(alpha: .45),
                ),
              ),
              child: Text(
                usingFallback
                    ? '$_packageName ($requiredCount foto) · Belum ada frame khusus $requiredCount strip, menampilkan semua frame'
                    : '$_packageName · Menampilkan frame $requiredCount strip',
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
            Expanded(child: grid),
          ],
        );
      },
    ),
  );

  Future<void> _startSession(
    BuildContext context,
    Map<String, dynamic> frame,
  ) async {
    try {
      final session = await PovApi.instance.createKioskSession(
        (frame['id'] as num).toInt(),
      );
      if (!context.mounted) return;
      await Navigator.of(context).push(
        MaterialPageRoute<void>(
          builder: (_) => FrameCameraPage(
            frame: frame,
            session: session,
            booking: widget.booking,
          ),
        ),
      );
    } on DioException catch (error) {
      if (!context.mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(
            error.response?.data?['message']?.toString() ??
                'Sesi foto belum dapat dimulai.',
          ),
        ),
      );
    }
  }
}

class FrameCameraPage extends StatefulWidget {
  const FrameCameraPage({
    super.key,
    required this.frame,
    required this.session,
    this.booking,
  });

  final Map<String, dynamic> frame;
  final Map<String, dynamic> session;
  final Map<String, dynamic>? booking;

  @override
  State<FrameCameraPage> createState() => _FrameCameraPageState();
}

class _FrameCameraPageState extends State<FrameCameraPage> {
  final Map<int, Uint8List> _photos = {};
  List<CameraDescription> _cameras = const [];
  int _cameraIndex = 0;
  CameraController? _camera;
  WebCameraController? _webCamera;
  bool _cameraLoading = true;
  bool _reviewingCaptured = false;
  int _slotIndex = 0;
  bool _busy = false;
  String? _error;
  String? _downloadUrl;
  Timer? _countdownTimer;
  int? _remainingSeconds;
  bool _timeUp = false;

  bool get _cameraReady => kIsWeb
      ? (_webCamera?.isInitialized ?? false)
      : (_camera != null && _camera!.value.isInitialized);

  String get _sessionCode => widget.session['session_code']?.toString() ?? '';

  Map<String, dynamic>? get _package => widget.booking?['package'] is Map
      ? Map<String, dynamic>.from(widget.booking!['package'] as Map)
      : null;

  int? get _durationMinutes {
    final raw = (_package?['duration_minutes'] as num?)?.toInt();
    return (raw != null && raw > 0) ? raw : null;
  }

  int get _photoCount {
    final pkgCount = (_package?['photo_count'] as num?)?.toInt();
    if (pkgCount != null && pkgCount > 0) return pkgCount;
    return (widget.frame['photo_count'] as num?)?.toInt() ?? 1;
  }

  String get _formattedTimer {
    final s = _remainingSeconds ?? 0;
    final mins = (s ~/ 60).toString().padLeft(2, '0');
    final secs = (s % 60).toString().padLeft(2, '0');
    return '$mins:$secs';
  }

  @override
  void initState() {
    super.initState();
    final mins = _durationMinutes;
    if (mins != null) {
      _remainingSeconds = mins * 60;
      _countdownTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
        if (!mounted || _downloadUrl != null) {
          timer.cancel();
          return;
        }
        final next = (_remainingSeconds ?? 1) - 1;
        if (next <= 0) {
          timer.cancel();
          setState(() {
            _remainingSeconds = 0;
            _timeUp = true;
          });
          if (_photos.isNotEmpty && !_busy) {
            _makeResult();
          }
        } else {
          setState(() => _remainingSeconds = next);
        }
      });
    }
    _initCamera();
  }

  Future<void> _initCamera([int? index]) async {
    final oldNative = _camera;
    final oldWeb = _webCamera;
    setState(() {
      _camera = null;
      _webCamera = null;
      _cameraLoading = true;
      _error = null;
    });
    await oldNative?.dispose();
    await oldWeb?.dispose();

    try {
      if (kIsWeb) {
        final webCam = WebCameraController();
        await webCam.initialize();
        if (!mounted) {
          await webCam.dispose();
          return;
        }
        setState(() {
          _webCamera = webCam;
          _cameraLoading = false;
        });
        return;
      }

      _cameras = await availableCameras();
      if (_cameras.isEmpty) {
        if (!mounted) return;
        setState(() {
          _cameraLoading = false;
          _error = 'Kamera tidak ditemukan pada perangkat ini.';
        });
        return;
      }

      final target = index ??
          _cameras.indexWhere((c) => c.lensDirection == CameraLensDirection.front);
      _cameraIndex = target >= 0 ? target : 0;

      CameraController? controller;
      Object? lastError;
      for (final preset in const [
        ResolutionPreset.medium,
        ResolutionPreset.high,
        ResolutionPreset.low,
      ]) {
        final candidate = CameraController(
          _cameras[_cameraIndex],
          preset,
          enableAudio: false,
        );
        try {
          await candidate.initialize();
          controller = candidate;
          break;
        } catch (e) {
          lastError = e;
          await candidate.dispose();
        }
      }

      if (controller == null) {
        throw lastError ?? StateError('Kamera gagal diinisialisasi.');
      }
      if (!mounted) {
        await controller.dispose();
        return;
      }
      setState(() {
        _camera = controller;
        _cameraLoading = false;
      });
    } on CameraException catch (e) {
      if (!mounted) return;
      setState(() {
        _cameraLoading = false;
        _error = '${e.code}: ${e.description ?? 'Gagal membuka kamera'}';
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _cameraLoading = false;
        _error = '$e';
      });
    }
  }

  @override
  void dispose() {
    _countdownTimer?.cancel();
    _camera?.dispose();
    _webCamera?.dispose();
    super.dispose();
  }

  Future<void> _takePhoto() async {
    if (_timeUp) return;
    if (!_cameraReady) {
      await _initCamera();
      return;
    }
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      final slot = _slotIndex;
      final XFile photo;
      final Uint8List bytes;
      if (kIsWeb) {
        bytes = await _webCamera!.captureJpeg();
        photo = XFile.fromData(
          bytes,
          name: 'slot_$slot.jpg',
          mimeType: 'image/jpeg',
        );
      } else {
        photo = await _camera!.takePicture();
        bytes = await photo.readAsBytes();
      }
      if (!mounted) return;
      await PovApi.instance.uploadKioskPhoto(_sessionCode, slot, photo);
      if (!mounted) return;
      setState(() {
        _photos[slot] = bytes;
        if (_slotIndex < _photoCount - 1) {
          _slotIndex++;
          _reviewingCaptured = false;
        } else {
          _reviewingCaptured = true;
        }
      });
    } on DioException catch (error) {
      if (!mounted) return;
      setState(() {
        _error = error.response?.data?['message']?.toString() ??
            'Foto gagal dikirim ke server.';
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _error = 'Gagal mengambil foto: $e');
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _openStickerEditor() async {
    if (_photos.isEmpty) return;
    final downloadUrl = await Navigator.of(context).push<String>(
      MaterialPageRoute<String>(
        builder: (_) => StickerEditorPage(
          frame: widget.frame,
          sessionCode: _sessionCode,
          photos: Map<int, Uint8List>.from(_photos),
        ),
      ),
    );
    if (!mounted || downloadUrl == null || downloadUrl.isEmpty) return;
    _countdownTimer?.cancel();
    final oldNative = _camera;
    final oldWeb = _webCamera;
    setState(() {
      _camera = null;
      _webCamera = null;
      _downloadUrl = downloadUrl;
    });
    await oldNative?.dispose();
    await oldWeb?.dispose();
  }

  Future<void> _makeResult() async {
    if (_photos.isEmpty) return;
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      final result = await PovApi.instance.renderKioskSession(_sessionCode);
      if (!mounted) return;
      _countdownTimer?.cancel();
      final oldNative = _camera;
      final oldWeb = _webCamera;
      setState(() {
        _camera = null;
        _webCamera = null;
        _downloadUrl = PovApi.instance.kioskDownloadUrl(
          result['download_url']?.toString(),
        );
      });
      await oldNative?.dispose();
      await oldWeb?.dispose();
    } on DioException catch (error) {
      if (!mounted) return;
      setState(() {
        _error = error.response?.data?['message']?.toString() ??
            'Hasil foto gagal dibuat.';
      });
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _printThermalReceipt() async {
    final url = _downloadUrl;
    if (url == null) return;
    final frameName = widget.frame['name']?.toString() ?? 'Frame';
    final now = DateTime.now().toString().substring(0, 16);
    final booking = widget.booking;
    final bookingCode = booking?['booking_code']?.toString();
    final packageName = booking?['package']?['name']?.toString();
    final scheduleDate = booking?['schedule']?['date']?.toString();
    final scheduleStart = booking?['schedule']?['starts_at']?.toString();
    final scheduleTime =
        (scheduleStart != null && scheduleStart.length >= 5) ? scheduleStart.substring(0, 5) : '';
    final peopleCount = booking?['people_count'];
    final price = booking?['price_snapshot'];
    final doc = pw.Document();
    doc.addPage(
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
            pw.Text('STRUK SESI FOTO', style: const pw.TextStyle(fontSize: 8)),
            pw.Divider(thickness: 0.5),
            pw.Align(
              alignment: pw.Alignment.centerLeft,
              child: pw.Column(
                crossAxisAlignment: pw.CrossAxisAlignment.start,
                children: [
                  pw.Text('Tanggal : $now', style: const pw.TextStyle(fontSize: 7.5)),
                  if (bookingCode != null)
                    pw.Text('Booking : $bookingCode', style: const pw.TextStyle(fontSize: 7.5)),
                  if (packageName != null)
                    pw.Text('Paket   : $packageName', style: const pw.TextStyle(fontSize: 7.5)),
                  if (scheduleDate != null)
                    pw.Text('Jadwal  : $scheduleDate $scheduleTime', style: const pw.TextStyle(fontSize: 7.5)),
                  if (peopleCount != null)
                    pw.Text('Jumlah  : $peopleCount orang', style: const pw.TextStyle(fontSize: 7.5)),
                  pw.Text('Frame   : $frameName', style: const pw.TextStyle(fontSize: 7.5)),
                  if (_durationMinutes != null)
                    pw.Text('Durasi  : $_durationMinutes menit', style: const pw.TextStyle(fontSize: 7.5)),
                  pw.Text('Foto    : ${_photos.length}/$_photoCount foto', style: const pw.TextStyle(fontSize: 7.5)),
                  if (price != null)
                    pw.Text(
                      'Total   : Rp$price (Cash)',
                      style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 8),
                    ),
                ],
              ),
            ),
            pw.SizedBox(height: 8),
            pw.BarcodeWidget(
              barcode: pw.Barcode.qrCode(),
              data: url,
              width: 96,
              height: 96,
            ),
            pw.SizedBox(height: 6),
            pw.Text(
              'Scan QR untuk unduh foto',
              style: pw.TextStyle(fontWeight: pw.FontWeight.bold, fontSize: 7.5),
            ),
            pw.Divider(thickness: 0.5),
            pw.Text(
              'Terima kasih telah berfoto di POVSTUDIO',
              textAlign: pw.TextAlign.center,
              style: const pw.TextStyle(fontSize: 7),
            ),
          ],
        ),
      ),
    );
    try {
      await Printing.layoutPdf(
        name: 'Struk-POVSTUDIO-${bookingCode ?? _sessionCode}.pdf',
        onLayout: (_) async => doc.save(),
      );
      await PovApi.instance.logKioskPrint(_sessionCode, kind: 'receipt');
    } catch (_) {
      if (!mounted) return;
      setState(() => _error = 'Cetak struk termal dibatalkan atau printer tidak tersedia.');
    }
  }

  Widget _buildSingleCameraBox() {
    final captured = _reviewingCaptured ? _photos[_slotIndex] : null;
    return ClipRRect(
      borderRadius: BorderRadius.circular(20),
      child: Container(
        height: 400,
        color: Colors.black,
        alignment: Alignment.center,
        child: Stack(
          fit: StackFit.expand,
          alignment: Alignment.center,
          children: [
            if (_cameraLoading)
              const Center(child: CircularProgressIndicator(color: _boothGold))
            else if (_cameraReady)
              kIsWeb
                  ? _webCamera!.buildPreview()
                  : Center(
                      child: AspectRatio(
                        aspectRatio: _camera!.value.aspectRatio > 0
                            ? _camera!.value.aspectRatio
                            : 4 / 3,
                        child: CameraPreview(_camera!),
                      ),
                    )
            else
              Center(
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      const Icon(Icons.videocam_off_outlined, color: Colors.white54, size: 46),
                      const SizedBox(height: 10),
                      if (_error != null) ...[
                        Text(
                          _error!,
                          textAlign: TextAlign.center,
                          style: const TextStyle(color: Colors.redAccent, fontSize: 13),
                        ),
                        const SizedBox(height: 10),
                      ],
                      FilledButton.tonalIcon(
                        onPressed: _initCamera,
                        icon: const Icon(Icons.refresh),
                        label: const Text('Aktifkan kamera'),
                      ),
                    ],
                  ),
                ),
              ),
            if (captured != null)
              Image.memory(captured, fit: BoxFit.cover, width: double.infinity, height: double.infinity),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.frame['name']?.toString() ?? 'Foto'),
        actions: [
          if (_downloadUrl == null && _remainingSeconds != null)
            Padding(
              padding: const EdgeInsets.only(right: 8),
              child: Chip(
                visualDensity: VisualDensity.compact,
                avatar: Icon(
                  Icons.timer_outlined,
                  size: 16,
                  color: _remainingSeconds! <= 30
                      ? Colors.redAccent
                      : _remainingSeconds! <= 120
                          ? Colors.orange
                          : _boothGold,
                ),
                label: Text(
                  _formattedTimer,
                  style: TextStyle(
                    fontWeight: FontWeight.w700,
                    color: _remainingSeconds! <= 30 ? Colors.redAccent : null,
                  ),
                ),
              ),
            ),
          if (_downloadUrl == null && !kIsWeb && _cameras.length > 1)
            IconButton(
              onPressed: _busy
                  ? null
                  : () => _initCamera((_cameraIndex + 1) % _cameras.length),
              tooltip: 'Ganti kamera',
              icon: const Icon(Icons.cameraswitch_outlined),
            ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(18),
        children: [
          if (_downloadUrl == null) ...[
            if (_package != null) ...[
              Text(
                '${_package!['name'] ?? 'Paket'} · $_photoCount foto${_durationMinutes != null ? ' · $_durationMinutes menit' : ''}',
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 13, color: _boothGold, fontWeight: FontWeight.w600),
              ),
              const SizedBox(height: 10),
            ],
            _buildSingleCameraBox(),
            const SizedBox(height: 16),
            Text(
              _timeUp
                  ? 'Waktu sesi habis (${_photos.length}/$_photoCount foto)'
                  : 'Foto ${_photos.length} dari $_photoCount',
              textAlign: TextAlign.center,
              style: TextStyle(
                fontSize: 17,
                fontWeight: FontWeight.w700,
                color: _timeUp ? Colors.redAccent : null,
              ),
            ),
            if (_photoCount > 1) ...[
              const SizedBox(height: 10),
              SizedBox(
                height: 40,
                child: ListView.separated(
                  scrollDirection: Axis.horizontal,
                  itemCount: _photoCount,
                  separatorBuilder: (_, __) => const SizedBox(width: 8),
                  itemBuilder: (_, index) {
                    final hasPhoto = _photos.containsKey(index);
                    return ChoiceChip(
                      label: Text('Foto ${index + 1}${hasPhoto ? ' ✓' : ''}'),
                      selected: _slotIndex == index,
                      onSelected: _busy
                          ? null
                          : (_) => setState(() {
                              _slotIndex = index;
                              _reviewingCaptured = hasPhoto;
                            }),
                    );
                  },
                ),
              ),
            ],
            if (_error != null && _cameraReady) ...[
              const SizedBox(height: 10),
              Text(_error!, textAlign: TextAlign.center, style: const TextStyle(color: Colors.redAccent)),
            ],
            const SizedBox(height: 14),
            if (!_timeUp)
              if (_reviewingCaptured)
                OutlinedButton.icon(
                  onPressed: _busy
                      ? null
                      : () => setState(() => _reviewingCaptured = false),
                  icon: const Icon(Icons.replay),
                  label: const Text('Foto ulang'),
                )
              else
                FilledButton.icon(
                  onPressed: _busy || _cameraLoading || !_cameraReady ? null : _takePhoto,
                  icon: _busy
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Icon(Icons.camera_alt_outlined),
                  label: Text('Ambil foto (${_slotIndex + 1}/$_photoCount)'),
                ),
            if (_photos.length == _photoCount || (_timeUp && _photos.isNotEmpty)) ...[
              const SizedBox(height: 10),
              FilledButton.icon(
                onPressed: _busy ? null : _openStickerEditor,
                icon: const Icon(Icons.emoji_emotions_outlined),
                label: const Text('Edit & Tambah Stiker'),
              ),
              const SizedBox(height: 8),
              OutlinedButton.icon(
                onPressed: _busy ? null : _makeResult,
                icon: const Icon(Icons.qr_code_2),
                label: const Text('Langsung Buat QR'),
              ),
            ] else if (_photos.isNotEmpty) ...[
              const SizedBox(height: 8),
              OutlinedButton.icon(
                onPressed: _busy ? null : _openStickerEditor,
                icon: const Icon(Icons.emoji_emotions_outlined),
                label: Text('Edit Stiker / Selesai (${_photos.length}/$_photoCount foto)'),
              ),
            ],
          ] else ...[
            Card(
              child: Padding(
                padding: const EdgeInsets.all(18),
                child: Column(
                  children: [
                    const Text(
                      'Hasil foto siap — Scan QR untuk unduh',
                      textAlign: TextAlign.center,
                      style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16),
                    ),
                    const SizedBox(height: 14),
                    Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(14),
                        border: Border.all(color: const Color(0xFFE5E1DC)),
                      ),
                      child: QrImageView(
                        data: _downloadUrl!,
                        version: QrVersions.auto,
                        size: 190,
                      ),
                    ),
                    const SizedBox(height: 10),
                    if (widget.booking?['booking_code'] != null)
                      SelectableText(
                        'Kode booking: ${widget.booking!['booking_code']}',
                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
                      ),
                    SelectableText(
                      'Kode sesi: $_sessionCode',
                      style: const TextStyle(fontSize: 12, color: Colors.black54),
                    ),
                    const SizedBox(height: 14),
                    SizedBox(
                      width: double.infinity,
                      child: FilledButton.icon(
                        onPressed: _printThermalReceipt,
                        icon: const Icon(Icons.receipt_long_outlined),
                        label: const Text('Cetak Struk Termal (58mm)'),
                      ),
                    ),
                    const SizedBox(height: 8),
                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        onPressed: () => launchUrl(
                          Uri.parse(_downloadUrl!),
                          mode: LaunchMode.externalApplication,
                        ),
                        icon: const Icon(Icons.open_in_new),
                        label: const Text('Buka hasil foto'),
                      ),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 8),
            TextButton(
              onPressed: () => Navigator.of(context).popUntil((route) => route.isFirst),
              child: const Text('Selesai'),
            ),
          ],
        ],
      ),
    );
  }
}

class _PlacedSticker {
  _PlacedSticker({
    required this.uid,
    required this.stickerId,
    required this.name,
    required this.imageUrl,
    required this.x,
    required this.y,
  });

  final String uid;
  final String stickerId;
  final String name;
  final String imageUrl;
  double x;
  double y;
  double size = 0.18;
  double rotation = 0;
}

class StickerEditorPage extends StatefulWidget {
  const StickerEditorPage({
    super.key,
    required this.frame,
    required this.sessionCode,
    required this.photos,
  });

  final Map<String, dynamic> frame;
  final String sessionCode;
  final Map<int, Uint8List> photos;

  @override
  State<StickerEditorPage> createState() => _StickerEditorPageState();
}

class _StickerEditorPageState extends State<StickerEditorPage> {
  late Future<List<Map<String, dynamic>>> _stickersFuture =
      PovApi.instance.stickers();
  final List<_PlacedSticker> _placed = [];
  String? _selectedUid;
  int _uidCounter = 0;
  bool _saving = false;
  String? _error;

  _PlacedSticker? get _selected {
    if (_selectedUid == null) return null;
    for (final item in _placed) {
      if (item.uid == _selectedUid) return item;
    }
    return null;
  }

  List<Map<String, dynamic>> get _slots {
    final raw = widget.frame['slots'];
    if (raw is List) {
      return raw
          .map((e) => Map<String, dynamic>.from(e as Map))
          .toList()
        ..sort((a, b) =>
            ((a['slot_index'] as num?)?.toInt() ?? 0)
                .compareTo((b['slot_index'] as num?)?.toInt() ?? 0));
    }
    return const [];
  }

  void _addSticker(Map<String, dynamic> sticker) {
    final id = sticker['id']?.toString() ?? '';
    final url = PovApi.instance.kioskAssetUrl(sticker['asset_path']?.toString());
    if (id.isEmpty || url.isEmpty) return;

    final offset = (_placed.length % 5) * 0.03;
    final uid = 's_${_uidCounter++}';
    setState(() {
      _placed.add(
        _PlacedSticker(
          uid: uid,
          stickerId: id,
          name: sticker['name']?.toString() ?? 'Stiker',
          imageUrl: url,
          x: (0.41 + offset).clamp(0.0, 0.82),
          y: (0.41 + offset).clamp(0.0, 0.82),
        ),
      );
      _selectedUid = uid;
      _error = null;
    });
  }

  void _removeSticker(String uid) {
    setState(() {
      _placed.removeWhere((item) => item.uid == uid);
      if (_selectedUid == uid) _selectedUid = null;
    });
  }

  Future<void> _saveAndRender() async {
    setState(() {
      _saving = true;
      _error = null;
    });
    try {
      final payload = _placed
          .map(
            (s) => <String, dynamic>{
              'sticker_id': int.parse(s.stickerId),
              'x': double.parse(s.x.toStringAsFixed(4)),
              'y': double.parse(s.y.toStringAsFixed(4)),
              'size': double.parse(s.size.toStringAsFixed(4)),
              'rotation': double.parse(s.rotation.toStringAsFixed(1)),
            },
          )
          .toList();

      await PovApi.instance.saveKioskStickers(widget.sessionCode, payload);
      final result = await PovApi.instance.renderKioskSession(widget.sessionCode);
      if (!mounted) return;
      final url = PovApi.instance.kioskDownloadUrl(
        result['download_url']?.toString(),
      );
      Navigator.of(context).pop(url);
    } on DioException catch (error) {
      if (!mounted) return;
      setState(() {
        _error = error.response?.data?['message']?.toString() ??
            'Gagal menyimpan stiker atau merender foto.';
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _error = 'Terjadi kesalahan: $e');
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final frameUrl = PovApi.instance.kioskAssetUrl(
      widget.frame['overlay_path']?.toString() ??
          widget.frame['thumbnail_path']?.toString(),
    );
    final slots = _slots;
    final photoKeys = widget.photos.keys.toList()..sort();
    final selected = _selected;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Edit & Tambah Stiker'),
        actions: [
          if (_placed.isNotEmpty)
            IconButton(
              onPressed: _saving
                  ? null
                  : () => setState(() {
                      _placed.clear();
                      _selectedUid = null;
                    }),
              tooltip: 'Hapus semua stiker',
              icon: const Icon(Icons.delete_sweep_outlined),
            ),
        ],
      ),
      body: Column(
        children: [
          Expanded(
            child: ListView(
              padding: const EdgeInsets.fromLTRB(16, 8, 16, 16),
              children: [
                const Text(
                  'Ketuk stiker di bawah untuk menambahkan. Geser di atas foto untuk mengatur posisi.',
                  textAlign: TextAlign.center,
                  style: TextStyle(fontSize: 12, color: Colors.black54),
                ),
                const SizedBox(height: 10),
                Center(
                  child: ConstrainedBox(
                    constraints: const BoxConstraints(maxWidth: 320),
                    child: AspectRatio(
                      aspectRatio: 2 / 3,
                      child: LayoutBuilder(
                        builder: (context, constraints) {
                          final w = constraints.maxWidth;
                          final h = constraints.maxHeight;

                          return GestureDetector(
                            onTap: () => setState(() => _selectedUid = null),
                            child: Container(
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(12),
                                boxShadow: const [
                                  BoxShadow(
                                    color: Color(0x22000000),
                                    blurRadius: 14,
                                    offset: Offset(0, 6),
                                  ),
                                ],
                              ),
                              clipBehavior: Clip.antiAlias,
                              child: Stack(
                                children: [
                                  if (frameUrl.isNotEmpty)
                                    Positioned.fill(
                                      child: Image.network(
                                        frameUrl,
                                        fit: BoxFit.fill,
                                        errorBuilder: (_, __, ___) =>
                                            const SizedBox.shrink(),
                                      ),
                                    ),
                                  for (var i = 0; i < slots.length; i++)
                                    if (i < photoKeys.length)
                                      Positioned(
                                        left: ((slots[i]['x'] as num?)?.toDouble() ?? 0) * w,
                                        top: ((slots[i]['y'] as num?)?.toDouble() ?? 0) * h,
                                        width: ((slots[i]['width'] as num?)?.toDouble() ?? 0) * w,
                                        height: ((slots[i]['height'] as num?)?.toDouble() ?? 0) * h,
                                        child: Image.memory(
                                          widget.photos[photoKeys[i]]!,
                                          fit: BoxFit.cover,
                                        ),
                                      ),
                                  for (final item in _placed)
                                    Positioned(
                                      left: item.x * w,
                                      top: item.y * h,
                                      width: item.size * w,
                                      height: item.size * w,
                                      child: GestureDetector(
                                        onTap: () => setState(() => _selectedUid = item.uid),
                                        onPanStart: (_) =>
                                            setState(() => _selectedUid = item.uid),
                                        onPanUpdate: (details) {
                                          final maxX = math.max(0.0, 1.0 - item.size);
                                          final maxY = math.max(0.0, 1.0 - (item.size * w / h));
                                          setState(() {
                                            item.x = (item.x + details.delta.dx / w)
                                                .clamp(0.0, maxX);
                                            item.y = (item.y + details.delta.dy / h)
                                                .clamp(0.0, maxY);
                                          });
                                        },
                                        child: Stack(
                                          clipBehavior: Clip.none,
                                          children: [
                                            Positioned.fill(
                                              child: Transform.rotate(
                                                angle: item.rotation * math.pi / 180,
                                                child: Container(
                                                  decoration: item.uid == _selectedUid
                                                      ? BoxDecoration(
                                                          border: Border.all(
                                                            color: _boothGold,
                                                            width: 1.8,
                                                          ),
                                                          borderRadius: BorderRadius.circular(8),
                                                        )
                                                      : null,
                                                  child: Image.network(
                                                    item.imageUrl,
                                                    fit: BoxFit.contain,
                                                  ),
                                                ),
                                              ),
                                            ),
                                            if (item.uid == _selectedUid)
                                              Positioned(
                                                top: -10,
                                                right: -10,
                                                child: GestureDetector(
                                                  onTap: () => _removeSticker(item.uid),
                                                  child: Container(
                                                    width: 22,
                                                    height: 22,
                                                    decoration: const BoxDecoration(
                                                      color: Colors.redAccent,
                                                      shape: BoxShape.circle,
                                                    ),
                                                    child: const Icon(
                                                      Icons.close,
                                                      size: 14,
                                                      color: Colors.white,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                          ],
                                        ),
                                      ),
                                    ),
                                ],
                              ),
                            ),
                          );
                        },
                      ),
                    ),
                  ),
                ),
                if (selected != null) ...[
                  const SizedBox(height: 12),
                  Card(
                    child: Padding(
                      padding: const EdgeInsets.fromLTRB(14, 10, 14, 10),
                      child: Column(
                        children: [
                          Row(
                            children: [
                              const SizedBox(
                                width: 54,
                                child: Text(
                                  'Ukuran',
                                  style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600),
                                ),
                              ),
                              Expanded(
                                child: Slider(
                                  value: selected.size.clamp(0.08, 0.38),
                                  min: 0.08,
                                  max: 0.38,
                                  activeColor: _boothGold,
                                  onChanged: (v) => setState(() => selected.size = v),
                                ),
                              ),
                              IconButton(
                                onPressed: () => _removeSticker(selected.uid),
                                tooltip: 'Hapus stiker',
                                icon: const Icon(Icons.delete_outline, color: Colors.redAccent),
                              ),
                            ],
                          ),
                          Row(
                            children: [
                              const SizedBox(
                                width: 54,
                                child: Text(
                                  'Putar',
                                  style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600),
                                ),
                              ),
                              Expanded(
                                child: Slider(
                                  value: selected.rotation.clamp(-45, 45),
                                  min: -45,
                                  max: 45,
                                  activeColor: _boothGold,
                                  onChanged: (v) => setState(() => selected.rotation = v),
                                ),
                              ),
                              SizedBox(
                                width: 48,
                                child: Text(
                                  '${selected.rotation.round()}°',
                                  textAlign: TextAlign.center,
                                  style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600),
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
                const SizedBox(height: 12),
                const Text(
                  'Pilih Stiker',
                  style: TextStyle(fontSize: 13, fontWeight: FontWeight.w700),
                ),
                const SizedBox(height: 8),
                SizedBox(
                  height: 98,
                  child: FutureBuilder<List<Map<String, dynamic>>>(
                    future: _stickersFuture,
                    builder: (context, snapshot) {
                      if (snapshot.hasError) {
                        return Center(
                          child: TextButton.icon(
                            onPressed: () => setState(
                              () => _stickersFuture = PovApi.instance.stickers(),
                            ),
                            icon: const Icon(Icons.refresh),
                            label: const Text('Gagal memuat stiker, coba lagi'),
                          ),
                        );
                      }
                      if (!snapshot.hasData) {
                        return const Center(
                          child: CircularProgressIndicator(color: _boothGold),
                        );
                      }
                      final stickers = snapshot.data!;
                      if (stickers.isEmpty) {
                        return const Center(
                          child: Text(
                            'Belum ada stiker aktif di admin.',
                            style: TextStyle(color: Colors.black54, fontSize: 12),
                          ),
                        );
                      }
                      return ListView.separated(
                        scrollDirection: Axis.horizontal,
                        itemCount: stickers.length,
                        separatorBuilder: (_, __) => const SizedBox(width: 10),
                        itemBuilder: (_, index) {
                          final sticker = stickers[index];
                          final imgUrl = PovApi.instance.kioskAssetUrl(
                            sticker['asset_path']?.toString(),
                          );
                          return InkWell(
                            borderRadius: BorderRadius.circular(14),
                            onTap: _saving ? null : () => _addSticker(sticker),
                            child: Container(
                              width: 78,
                              padding: const EdgeInsets.all(6),
                              decoration: BoxDecoration(
                                color: Colors.white,
                                borderRadius: BorderRadius.circular(14),
                                border: Border.all(color: const Color(0xFFE7DFD5)),
                              ),
                              child: Column(
                                children: [
                                  Expanded(
                                    child: imgUrl.isEmpty
                                        ? const Icon(Icons.emoji_emotions_outlined)
                                        : Image.network(
                                            imgUrl,
                                            fit: BoxFit.contain,
                                            errorBuilder: (_, __, ___) => const Icon(
                                              Icons.broken_image_outlined,
                                            ),
                                          ),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    sticker['name']?.toString() ?? 'Stiker',
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                    style: const TextStyle(
                                      fontSize: 10,
                                      fontWeight: FontWeight.w600,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          );
                        },
                      );
                    },
                  ),
                ),
                if (_error != null) ...[
                  const SizedBox(height: 10),
                  Text(
                    _error!,
                    textAlign: TextAlign.center,
                    style: const TextStyle(color: Colors.redAccent, fontSize: 12),
                  ),
                ],
              ],
            ),
          ),
          SafeArea(
            top: false,
            child: Padding(
              padding: const EdgeInsets.fromLTRB(16, 8, 16, 14),
              child: SizedBox(
                width: double.infinity,
                child: FilledButton.icon(
                  onPressed: _saving ? null : _saveAndRender,
                  icon: _saving
                      ? const SizedBox(
                          width: 18,
                          height: 18,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : const Icon(Icons.auto_awesome),
                  label: Text(
                    _saving
                        ? 'Menyimpan & Merender...'
                        : _placed.isEmpty
                            ? 'Selesai & Buat QR'
                            : 'Simpan (${_placed.length} Stiker) & Buat QR',
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
