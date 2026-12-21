import 'dart:convert';
import 'dart:math';

import 'package:dio/dio.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:image_picker/image_picker.dart';
import 'file_saver.dart';

class PovApi {
  PovApi()
    : dio = Dio(
        BaseOptions(
          baseUrl: const String.fromEnvironment(
            'API_BASE_URL',
            defaultValue: 'https://povstudio.my.id/api/v1',
          ),
          connectTimeout: const Duration(seconds: 12),
          receiveTimeout: const Duration(seconds: 35),
          headers: {'Accept': 'application/json'},
        ),
      ) {
    dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          final token = await storage.read(key: 'token');
          if (token != null) options.headers['Authorization'] = 'Bearer $token';
          handler.next(options);
        },
        onError: (error, handler) async {
          if (error.response?.statusCode == 401) {
            await storage.delete(key: 'token');
          }
          handler.next(error);
        },
      ),
    );
  }
  final Dio dio;
  late final Dio kioskDio = Dio(
    BaseOptions(
      baseUrl: dio.options.baseUrl.replaceFirst(RegExp(r'/api/v1/?$'), ''),
      connectTimeout: const Duration(seconds: 12),
      receiveTimeout: const Duration(seconds: 35),
      headers: {'Accept': 'application/json'},
    ),
  );
  final storage = const FlutterSecureStorage();
  static final PovApi instance = PovApi();

  Future<Map<String, dynamic>> login(String email, String password) async {
    final r = await dio.post(
      '/auth/login',
      data: {'email': email, 'password': password},
    );
    final d = Map<String, dynamic>.from(r.data['data']);
    await storage.write(key: 'token', value: d['token']);
    return d;
  }

  Future<void> register(
    String name,
    String email,
    String password,
    String phone,
  ) async {
    final r = await dio.post(
      '/auth/register',
      data: {
        'name': name,
        'email': email,
        'password': password,
        'password_confirmation': password,
        'phone': phone,
      },
    );
    await storage.write(key: 'token', value: r.data['data']['token']);
  }

  Future<void> logout() async {
    try {
      await dio.post('/auth/logout');
    } finally {
      await storage.delete(key: 'token');
    }
  }

  Future<bool> hasToken() async => (await storage.read(key: 'token')) != null;

  Future<List<Map<String, dynamic>>> packages() async =>
      _rows((await dio.get('/packages')).data['data']);

  Future<List<Map<String, dynamic>>> frames({int? photoCount}) async => _rows(
    (await kioskDio.get(
      '/api/kiosk/frames',
      queryParameters: photoCount != null && photoCount > 0
          ? {'photo_count': photoCount}
          : null,
    )).data['data'],
  );

  Future<List<Map<String, dynamic>>> stickers() async =>
      _rows((await kioskDio.get('/api/kiosk/stickers')).data['data']);

  Future<void> saveKioskStickers(
    String sessionCode,
    List<Map<String, dynamic>> placements,
  ) async {
    await kioskDio.put(
      '/api/kiosk/sessions/$sessionCode/stickers',
      data: {'stickers': placements},
    );
  }

  Future<Map<String, dynamic>> createKioskSession(int frameId) async =>
      Map<String, dynamic>.from(
        (await kioskDio.post(
          '/api/kiosk/sessions',
          data: {'frame_id': frameId},
        )).data['data'],
      );

  Future<Map<String, dynamic>> uploadKioskPhoto(
    String sessionCode,
    int slotIndex,
    XFile photo,
  ) async {
    final rawName = photo.name;
    final filename = (rawName.endsWith('.jpg') || rawName.endsWith('.jpeg') || rawName.endsWith('.png'))
        ? rawName
        : 'slot_$slotIndex.jpg';
    final form = FormData.fromMap({
      'slot_index': slotIndex,
      'photo': MultipartFile.fromBytes(
        await photo.readAsBytes(),
        filename: filename,
        contentType: DioMediaType('image', filename.endsWith('.png') ? 'png' : 'jpeg'),
      ),
    });
    return Map<String, dynamic>.from(
      (await kioskDio.post('/api/kiosk/sessions/$sessionCode/photos', data: form))
          .data['data'],
    );
  }

  Future<Map<String, dynamic>> renderKioskSession(String sessionCode) async =>
      Map<String, dynamic>.from(
        (await kioskDio.post('/api/kiosk/sessions/$sessionCode/render')).data,
      );

  Future<void> logKioskPrint(
    String sessionCode, {
    String kind = 'receipt',
    int copies = 1,
    String? printer,
  }) async {
    await kioskDio.post(
      '/api/kiosk/sessions/$sessionCode/print',
      data: {
        'kind': kind,
        'copies': copies,
        if (printer != null) 'printer': printer,
      },
    );
  }

  String kioskAssetUrl(String? path) {
    if (path == null || path.isEmpty) return '';
    final value = path.startsWith('http')
        ? path
        : '${kioskDio.options.baseUrl}/storage/${path.replaceFirst(RegExp(r'^/+'), '')}';
    return value;
  }

  String kioskDownloadUrl(String? path) {
    if (path == null || path.isEmpty) return '';
    final returned = Uri.tryParse(path);
    if (returned == null || !returned.hasAbsolutePath) return path;
    final apiOrigin = Uri.parse(kioskDio.options.baseUrl);
    return apiOrigin.replace(path: returned.path, query: returned.query).toString();
  }
  Future<Map<String, dynamic>> studio() async =>
      Map<String, dynamic>.from((await dio.get('/studio')).data['data']);
  Future<List<Map<String, dynamic>>> bookings() async {
    if (await hasToken()) {
      return _rows((await dio.get('/bookings')).data['data']);
    }
    final saved = await storage.read(key: 'guest_bookings');
    if (saved == null || saved.isEmpty) return [];
    final decoded = jsonDecode(saved) as List;
    return decoded.map((row) => Map<String, dynamic>.from(row as Map)).toList();
  }

  Future<List<Map<String, dynamic>>> notifications() async =>
      _rows((await dio.get('/notifications')).data['data']);
  Future<void> readNotification(int id) async {
    await dio.patch('/notifications/$id/read');
  }

  Future<List<Map<String, dynamic>>> schedules(DateTime day) async {
    final date = day.toIso8601String().substring(0, 10);
    return _rows(
      (await dio.get(
        '/schedules',
        queryParameters: {'from': date, 'to': date},
      )).data['data'],
    );
  }

  Future<Map<String, dynamic>> makeBooking(
    int packageId,
    int scheduleId,
    int people,
    String note, {
    XFile? inspirationPhoto,
  }) async {
    final data = <String, dynamic>{
      'package_id': packageId,
      'schedule_id': scheduleId,
      'people_count': people,
      'customer_note': note,
    };
    if (inspirationPhoto != null) {
      data['inspiration_photo'] = MultipartFile.fromBytes(
        await inspirationPhoto.readAsBytes(),
        filename: inspirationPhoto.name.endsWith('.jpg')
            ? inspirationPhoto.name
            : 'inspiration.jpg',
        contentType: DioMediaType('image', 'jpeg'),
      );
    }
    final response = await dio.post(
      '/bookings',
      data: inspirationPhoto == null ? data : FormData.fromMap(data),
    );
    return Map<String, dynamic>.from(response.data['data']);
  }

  Future<Map<String, dynamic>> makeGuestBooking(
    int packageId,
    int scheduleId,
    int people, {
    String? guestName,
    String? guestPhone,
    String? guestEmail,
    XFile? inspirationPhoto,
  }) async {
    final data = <String, dynamic>{
      'package_id': packageId,
      'schedule_id': scheduleId,
      'people_count': people,
      if (guestName != null && guestName.isNotEmpty) 'guest_name': guestName,
      if (guestPhone != null && guestPhone.isNotEmpty) 'guest_phone': guestPhone,
      if (guestEmail != null && guestEmail.isNotEmpty) 'guest_email': guestEmail,
    };
    if (inspirationPhoto != null) {
      data['inspiration_photo'] = MultipartFile.fromBytes(
        await inspirationPhoto.readAsBytes(),
        filename: inspirationPhoto.name.endsWith('.jpg')
            ? inspirationPhoto.name
            : 'inspiration.jpg',
        contentType: DioMediaType('image', 'jpeg'),
      );
    }
    final booking = Map<String, dynamic>.from(
      (await dio.post(
        '/guest/bookings',
        data: inspirationPhoto == null ? data : FormData.fromMap(data),
      )).data['data'],
    );
    final bookings = await this.bookings();
    bookings.insert(0, booking);
    await storage.write(key: 'guest_bookings', value: jsonEncode(bookings));
    return booking;
  }

  Future<Map<String, dynamic>> scan(String raw) async {
    final uri = Uri.tryParse(raw);
    final token = uri != null && uri.scheme == 'povstudio'
        ? uri.pathSegments.last
        : raw.trim();
    return Map<String, dynamic>.from(
      (await dio.post('/qr/scan', data: {'token': token})).data['data'],
    );
  }

  Future<Map<String, dynamic>> qrGallery(String token) async =>
      Map<String, dynamic>.from(
        (await dio.get('/qr/gallery/$token')).data['data'],
      );

  Future<List<int>> qrPreview(String token, int photoId) async =>
      (await dio.get<List<int>>(
        '/qr/gallery/$token/photos/$photoId/preview',
        options: Options(responseType: ResponseType.bytes),
      )).data!;

  Future<String> qrDownload(String token, int photoId, String name) async {
    final bytes = (await dio.get<List<int>>(
      '/qr/gallery/$token/photos/$photoId/download',
      options: Options(responseType: ResponseType.bytes),
    )).data!;
    final safe = name.replaceAll(RegExp(r'[^A-Za-z0-9._-]'), '_');
    return saveBytes(bytes, safe);
  }

  Future<Map<String, dynamic>> gallery(int id) async =>
      Map<String, dynamic>.from((await dio.get('/galleries/$id')).data['data']);
  Future<List<int>> preview(int photoId) async => (await dio.get<List<int>>(
    '/photos/$photoId/preview',
    options: Options(responseType: ResponseType.bytes),
  )).data!;
  Future<String> download(int photoId, String name) async {
    final bytes = (await dio.get<List<int>>(
      '/photos/$photoId/download',
      options: Options(responseType: ResponseType.bytes),
    )).data!;
    final safe = name.replaceAll(RegExp(r'[^A-Za-z0-9._-]'), '_');
    return saveBytes(bytes, safe);
  }

  Future<String> downloadAlbumZip(int galleryId, String name) async {
    final bytes = (await dio.get<List<int>>(
      '/galleries/$galleryId/download.zip',
      options: Options(responseType: ResponseType.bytes),
    )).data!;
    final safe = name.replaceAll(RegExp(r'[^A-Za-z0-9._-]'), '_');
    return saveBytes(bytes, '$safe.zip');
  }

  Future<void> favorite(int photoId) async {
    await dio.post('/photos/$photoId/favorite');
  }

  Future<void> submitPayment(
    int bookingId,
    int amount,
    String type,
    XFile proof,
  ) async {
    final form = FormData.fromMap({
      'amount': amount,
      'type': type,
      'proof': MultipartFile.fromBytes(
        await proof.readAsBytes(),
        filename: proof.name,
      ),
    });
    await dio.post('/bookings/$bookingId/payments', data: form);
  }

  Future<void> review(int bookingId, int rating, String comment) async {
    await dio.post(
      '/reviews',
      data: {'booking_id': bookingId, 'rating': rating, 'comment': comment},
    );
  }

  static String _newUuid() {
    final rng = Random.secure();
    final b = List<int>.generate(16, (_) => rng.nextInt(256));
    b[6] = (b[6] & 0x0f) | 0x40;
    b[8] = (b[8] & 0x3f) | 0x80;
    String hex(int v) => v.toRadixString(16).padLeft(2, '0');
    final h = b.map(hex).join();
    return '${h.substring(0, 8)}-${h.substring(8, 12)}-${h.substring(12, 16)}-${h.substring(16, 20)}-${h.substring(20)}';
  }

  Future<({String reply, int conversationId})> chat(
    String text, {
    int? conversationId,
  }) async {
    final uuidRe = RegExp(
      r'^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$',
      caseSensitive: false,
    );
    var visitorId = await storage.read(key: 'chat_visitor_id');
    if (visitorId == null || !uuidRe.hasMatch(visitorId)) {
      visitorId = _newUuid();
      await storage.write(key: 'chat_visitor_id', value: visitorId);
    }
    final r = await kioskDio.post(
      '/api/chat/messages',
      data: {
        'visitor_id': visitorId,
        'message': text,
        if (conversationId != null) 'conversation_id': conversationId,
      },
    );
    final data = Map<String, dynamic>.from(r.data['data']);
    final assistant = Map<String, dynamic>.from(data['assistant_message'] as Map);
    return (
      reply: assistant['content']?.toString() ?? '',
      conversationId: (data['conversation_id'] as num).toInt(),
    );
  }

  List<Map<String, dynamic>> _rows(dynamic input) {
    final rows = input is Map ? input['data'] : input;
    return (rows as List? ?? [])
        .map((e) => Map<String, dynamic>.from(e as Map))
        .toList();
  }
}
