// ignore_for_file: avoid_web_libraries_in_flutter, deprecated_member_use

import 'dart:convert';
import 'dart:html' as html;
import 'dart:typed_data';
import 'dart:ui_web' as ui_web;

import 'package:flutter/widgets.dart';

class WebCameraController {
  static int _nextId = 0;

  html.VideoElement? _video;
  html.MediaStream? _stream;
  String? _viewType;

  bool get isInitialized => _video != null && _stream != null && _viewType != null;

  Future<void> initialize() async {
    await dispose();
    final mediaDevices = html.window.navigator.mediaDevices;
    if (mediaDevices == null) {
      throw StateError('Browser tidak mendukung akses kamera.');
    }

    // Prioritaskan kamera fisik (lewati OBS Virtual Camera / virtual camera lainnya).
    final devices = await mediaDevices.enumerateDevices();
    final videoInputs = devices
        .whereType<html.MediaDeviceInfo>()
        .where((d) => d.kind == 'videoinput' && (d.deviceId ?? '').isNotEmpty)
        .toList()
      ..sort((a, b) {
        final aVirtual = _isVirtual(a.label ?? '') ? 1 : 0;
        final bVirtual = _isVirtual(b.label ?? '') ? 1 : 0;
        return aVirtual.compareTo(bVirtual);
      });

    final candidates = <Map<String, Object>>[
      for (final d in videoInputs)
        {
          'video': {'deviceId': {'exact': d.deviceId!}},
          'audio': false,
        },
      {'video': {'facingMode': 'user'}, 'audio': false},
      {'video': true, 'audio': false},
    ];

    html.MediaStream? stream;
    Object? lastError;
    for (final constraints in candidates) {
      try {
        stream = await mediaDevices.getUserMedia(constraints);
        break;
      } catch (e) {
        lastError = e;
      }
    }

    if (stream == null) {
      throw lastError ?? StateError('Tidak dapat membuka kamera.');
    }

    final video = html.VideoElement()
      ..srcObject = stream
      ..autoplay = true
      ..muted = true
      ..setAttribute('playsinline', 'true')
      ..style.width = '100%'
      ..style.height = '100%'
      ..style.objectFit = 'cover';

    await video.play();

    final viewType = 'povstudio-web-camera-${_nextId++}';
    ui_web.platformViewRegistry.registerViewFactory(viewType, (int _) => video);

    _stream = stream;
    _video = video;
    _viewType = viewType;
  }

  static bool _isVirtual(String label) {
    final lower = label.toLowerCase();
    return lower.contains('obs') || lower.contains('virtual');
  }

  Future<Uint8List> captureJpeg() async {
    final video = _video;
    if (video == null || video.videoWidth == 0 || video.videoHeight == 0) {
      throw StateError('Video kamera belum siap.');
    }
    final canvas = html.CanvasElement(
      width: video.videoWidth,
      height: video.videoHeight,
    );
    canvas.context2D.drawImage(video, 0, 0);
    final dataUrl = canvas.toDataUrl('image/jpeg', 0.92);
    return base64Decode(dataUrl.split(',').last);
  }

  Widget buildPreview() {
    final viewType = _viewType;
    if (viewType == null) return const SizedBox.shrink();
    return HtmlElementView(viewType: viewType);
  }

  Future<void> dispose() async {
    final stream = _stream;
    if (stream != null) {
      for (final track in stream.getTracks()) {
        track.stop();
      }
    }
    _video?.srcObject = null;
    _stream = null;
    _video = null;
    _viewType = null;
  }
}
