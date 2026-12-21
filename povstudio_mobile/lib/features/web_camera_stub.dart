import 'dart:typed_data';
import 'package:flutter/widgets.dart';

class WebCameraController {
  bool get isInitialized => false;
  Future<void> initialize() async {}
  Future<Uint8List> captureJpeg() => throw UnsupportedError('Web only');
  Widget buildPreview() => const SizedBox.shrink();
  Future<void> dispose() async {}
}
