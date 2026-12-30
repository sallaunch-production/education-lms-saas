import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

import 'main.dart' show baseUrl;

// Satu fungsi untuk semua request yang butuh token.
Future<http.Response> api(String method, String path, [Map? data]) async {
  final token = await const FlutterSecureStorage().read(key: 'token');
  final request = http.Request(method, Uri.parse('$baseUrl$path'));
  request.headers.addAll({
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'Authorization': 'Bearer $token',
  });
  if (data != null) request.body = jsonEncode(data);

  final response = await request.send().timeout(const Duration(seconds: 30));
  return http.Response.fromStream(response);
}